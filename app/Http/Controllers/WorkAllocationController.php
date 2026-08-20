<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Product;
use App\Models\WorkAllocation;
use App\Models\WorkAllocationItem;
use App\Models\WorkCompletion;
use App\Models\WorkCompletionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class WorkAllocationController extends Controller
{
    public function index()
    {
        $workAllocations = WorkAllocation::with('employee')->orderByDesc('ID')->paginate(10);

        return view('workallocation.index', compact('workAllocations'));
    }

    public function create()
    {
        $employees = Employee::orderBy('nama')->get();
        $products = Product::orderBy('description')->get();

        return view('workallocation.create', compact('employees', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Employee' => ['required', 'exists:employee,Id_employee'],
            'TransDate' => ['required', 'date'],
            'Process' => ['required', 'in:Cor,Brush,Bombing,Slep'],
            'Remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.FG' => ['required', 'exists:product,Id_product', 'distinct'],
            'items.*.Qty' => ['required', 'integer', 'min:1'],
            'items.*.Weight' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $spkNumber = $this->generateSpkNumber($validated['TransDate']);

            // 1. Simpan Header SPKO (WorkAllocation)
            $workAllocation = WorkAllocation::create([
                'Remarks' => $validated['Remarks'] ?? null,
                'Employee' => $validated['Employee'],
                'TransDate' => $validated['TransDate'],
                'Process' => $validated['Process'],
                'SW' => $spkNumber,
            ]);

            // 2. Simpan Detail SPKO (WorkAllocationItem)
            foreach ($validated['items'] as $index => $item) {
                WorkAllocationItem::create([
                    'IDM' => $workAllocation->ID,
                    'Ordinal' => $index + 1,
                    'Qty' => $item['Qty'],
                    'Weight' => $item['Weight'],
                    'FG' => $item['FG'],
                ]);
            }

            // 3. Simpan Header NTHKO (WorkCompletion)
            $workCompletion = WorkCompletion::create([
                'Remarks' => $workAllocation->Remarks,
                'Employee' => $workAllocation->Employee,
                'TransDate' => $workAllocation->TransDate,
                'Process' => $workAllocation->Process,
                'WorkAllocation' => $workAllocation->SW,
            ]);

            // 4. Simpan Detail NTHKO (WorkCompletionItem) dengan Link Terikat!
            foreach ($validated['items'] as $index => $item) {
                WorkCompletionItem::create([
                    'IDM' => $workCompletion->ID,
                    'Ordinal' => $index + 1,
                    'Qty' => $item['Qty'],
                    'Weight' => $item['Weight'],
                    'LinkID' => $workAllocation->ID,   // PERBAIKAN: Mengacu ke ID Header SPKO
                    'LinkOrd' => $index + 1,             // PERBAIKAN: Mengacu ke Ordinal SPKO Item
                    'FG' => $item['FG'],
                ]);
            }
        });

        return redirect()->route('workallocation.index')->with('success', 'Surat Perintah Kerja berhasil dibuat.');
    }

    public function show($id)
    {
        $workAllocation = WorkAllocation::with(['employee', 'items.product', 'workCompletion.items.product'])->findOrFail($id);

        return view('workallocation.show', compact('workAllocation'));
    }

    public function edit($id)
    {
        $workAllocation = WorkAllocation::with('items')->findOrFail($id);
        $employees = Employee::orderBy('nama')->get();
        $products = Product::orderBy('description')->get();

        return view('workallocation.edit', compact('workAllocation', 'employees', 'products'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'Employee' => ['required', 'exists:employee,Id_employee'],
            'TransDate' => ['required', 'date'],
            'Process' => ['required', 'in:Cor,Brush,Bombing,Slep'],
            'Remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.FG' => ['required', 'exists:product,Id_product', 'distinct'],
            'items.*.Qty' => ['required', 'integer', 'min:1'],
            'items.*.Weight' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $id) {
            $workAllocation = WorkAllocation::findOrFail($id);

            // Update SPKO Header
            $workAllocation->update([
                'Employee' => $validated['Employee'],
                'TransDate' => $validated['TransDate'],
                'Process' => $validated['Process'],
                'Remarks' => $validated['Remarks'] ?? null,
            ]);

            // Re-create SPKO Items
            WorkAllocationItem::where('IDM', $workAllocation->ID)->delete();

            foreach ($validated['items'] as $index => $item) {
                WorkAllocationItem::create([
                    'IDM' => $workAllocation->ID,
                    'Ordinal' => $index + 1,
                    'Qty' => $item['Qty'],
                    'Weight' => $item['Weight'],
                    'FG' => $item['FG'],
                ]);
            }

            // Sync NTHKO jika sudah ada
            $workCompletion = WorkCompletion::where('WorkAllocation', $workAllocation->SW)->first();
            if ($workCompletion) {
                $workCompletion->update([
                    'Employee' => $validated['Employee'],
                    'TransDate' => $validated['TransDate'],
                    'Process' => $validated['Process'],
                    'Remarks' => $validated['Remarks'] ?? null,
                ]);

                WorkCompletionItem::where('IDM', $workCompletion->ID)->delete();

                foreach ($validated['items'] as $index => $item) {
                    WorkCompletionItem::create([
                        'IDM' => $workCompletion->ID,
                        'Ordinal' => $index + 1,
                        'Qty' => $item['Qty'],
                        'Weight' => $item['Weight'],
                        'LinkID' => $workAllocation->ID, // PERBAIKAN: Terikat ke SPKO Header ID
                        'LinkOrd' => $index + 1,           // PERBAIKAN: Terikat ke Ordinal SPKO
                        'FG' => $item['FG'],
                    ]);
                }
            }
        });

        return redirect()->route('workallocation.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $workAllocation = WorkAllocation::findOrFail($id);

            // Hapus NTHKO terkait jika ada
            $workCompletion = WorkCompletion::where('WorkAllocation', $workAllocation->SW)->first();
            if ($workCompletion) {
                WorkCompletionItem::where('IDM', $workCompletion->ID)->delete();
                $workCompletion->delete();
            }

            WorkAllocationItem::where('IDM', $workAllocation->ID)->delete();
            $workAllocation->delete();
        });

        return redirect()->route('workallocation.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function print($id)
    {
        $workAllocation = WorkAllocation::with([
            'employee',
            'items.product',
            'workCompletion.employee',
            'workCompletion.items.product',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('workallocation.pdf', compact('workAllocation'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('SPKO-' . $workAllocation->SW . '.pdf');
    }

    private function generateSpkNumber(string $date): string
    {
        $transactionDate = \Carbon\Carbon::parse($date);
        $year = $transactionDate->format('y');
        $month = $transactionDate->format('m');
        $prefix = "SPKO{$year}{$month}";

        $lastSpk = WorkAllocation::where('SW', 'like', $prefix . '%')
            ->orderByDesc('SW')
            ->lockForUpdate()
            ->first();

        $number = 1;
        if ($lastSpk) {
            $number = (int) substr($lastSpk->SW, -3) + 1;
        }

        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
