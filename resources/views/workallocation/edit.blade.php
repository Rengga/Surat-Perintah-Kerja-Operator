@extends('layouts.app')

@section('content')
    <!-- Header Page -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Surat Perintah Kerja</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui informasi data transaksi work allocation.</p>
    </div>

    <form action="{{ route('workallocation.update', $workAllocation->ID) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Form Utama Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 mb-8 space-y-6">
            <!-- Nomor SPK (Readonly Field) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor SPK</label>
                <input type="text" value="{{ $workAllocation->SW }}"
                    class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500 font-semibold cursor-not-allowed focus:outline-none"
                    readonly>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tanggal Transaksi -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Transaksi</label>
                    <input type="date" name="TransDate"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-800 transition-all duration-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                        value="{{ old('TransDate', $workAllocation->TransDate ? \Carbon\Carbon::parse($workAllocation->TransDate)->format('Y-m-d') : '') }}"
                        required>
                </div>

                <!-- Operator -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Operator</label>
                    <select name="Employee"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-800 transition-all duration-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                        required>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->Id_employee }}" @selected(old('Employee', $workAllocation->Employee) == $employee->Id_employee)>
                                {{ $employee->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Proses -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Proses</label>
                    <select name="Process"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-800 transition-all duration-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                        required>
                        <option value="">-- Pilih Proses --</option>
                        @foreach (['Cor', 'Brush', 'Bombing', 'Slep'] as $proc)
                            <option value="{{ $proc }}" @selected(old('Process', $workAllocation->Process) == $proc)>{{ $proc }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Remarks -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Remarks</label>
                <textarea name="Remarks" rows="3" placeholder="Catatan tambahan (opsional)..."
                    class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-800 transition-all duration-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">{{ old('Remarks', $workAllocation->Remarks) }}</textarea>
            </div>
        </div>

        <!-- Detail Product Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden mb-8">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Detail Product</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola dan sesuaikan daftar produk untuk transaksi ini.</p>
                </div>
                <button type="button" id="addItem"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow-sm transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Product</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead
                        class="bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500 font-semibold border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 w-14 text-center">No</th>
                            <th scope="col" class="px-4 py-3.5">Product</th>
                            <th scope="col" class="px-4 py-3.5 w-32">Qty</th>
                            <th scope="col" class="px-4 py-3.5 w-44">Weight (Berat)</th>
                            <th scope="col" class="px-4 py-3.5 w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemContainer" class="divide-y divide-slate-100">
                        @foreach ($workAllocation->items as $index => $item)
                            <tr class="item-row hover:bg-slate-50/50 transition-colors">
                                <td class="ordinal px-4 py-3 text-center align-middle font-medium text-slate-400">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <select name="items[{{ $index }}][FG]"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                                        required>
                                        <option value="">-- Pilih Product --</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->Id_product }}" @selected($item->FG == $product->Id_product)>
                                                {{ $product->description }}
                                                @if ($product->carat)
                                                    - {{ $product->carat }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <input type="number" name="items[{{ $index }}][Qty]" min="1"
                                        value="{{ $item->Qty }}"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                                        required>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <input type="number" step="0.01" min="0"
                                        name="items[{{ $index }}][Weight]" value="{{ $item->Weight }}"
                                        placeholder="0.00"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                                        required>
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    <button type="button"
                                        class="remove-item px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Action Form Buttons -->
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('workallocation.index') }}"
                class="px-5 py-2.5 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 rounded-xl transition-colors">
                Batal
            </a>
            <button type="submit"
                class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 rounded-xl shadow-sm hover:shadow transition-all duration-200">
                Update Transaksi
            </button>
        </div>
    </form>

    <!-- Item Row Template -->
    <template id="itemTemplate">
        <tr class="item-row hover:bg-slate-50/50 transition-colors">
            <td class="ordinal px-4 py-3 text-center align-middle font-medium text-slate-400"></td>
            <td class="px-4 py-3 align-middle">
                <select name="items[INDEX][FG]"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    required>
                    <option value="">-- Pilih Product --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->Id_product }}">
                            {{ $product->description }}
                            @if ($product->carat)
                                - {{ $product->carat }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </td>
            <td class="px-4 py-3 align-middle">
                <input type="number" name="items[INDEX][Qty]" min="1" value="1"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    required>
            </td>
            <td class="px-4 py-3 align-middle">
                <input type="number" step="0.01" min="0" name="items[INDEX][Weight]" value="0.00"
                    placeholder="0.00"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    required>
            </td>
            <td class="px-4 py-3 text-center align-middle">
                <button type="button"
                    class="remove-item px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors">
                    Hapus
                </button>
            </td>
        </tr>
    </template>

    <!-- JavaScript Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('itemContainer');
            const template = document.getElementById('itemTemplate');
            const addButton = document.getElementById('addItem');

            function updateIndex() {
                const rows = container.querySelectorAll('.item-row');
                rows.forEach(function(row, index) {
                    row.querySelector('.ordinal').textContent = index + 1;
                    row.querySelectorAll('[name]').forEach(function(input) {
                        input.name = input.name.replace(/items\[\d+\]/, `items[${index}]`);
                    });
                });
            }

            addButton.addEventListener('click', function() {
                const index = container.children.length;
                const content = template.innerHTML.replaceAll('INDEX', index);
                container.insertAdjacentHTML('beforeend', content);
                updateIndex();
            });

            container.addEventListener('click', function(event) {
                if (event.target.classList.contains('remove-item')) {
                    event.target.closest('tr').remove();
                    updateIndex();
                }
            });
        });
    </script>
@endsection
