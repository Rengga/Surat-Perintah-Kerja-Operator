@extends('layouts.app')

@section('content')
    <!-- Header Page & Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Detail Surat Perintah Kerja</h1>
            <p class="text-sm text-slate-500 mt-1">Rincian informasi utama dan daftar item produk SPK.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('workallocation.index') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-700 text-sm font-semibold rounded-xl transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                <span>Kembali</span>
            </a>
            <a href="{{ route('workallocation.print', $workAllocation->ID) }}" target="_blank"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-sky-600 hover:bg-sky-700 active:bg-sky-800 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                    </path>
                </svg>
                <span>Cetak SPK</span>
            </a>
        </div>
    </div>

    <!-- Summary Information Cards -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 bg-slate-50/70 rounded-xl border border-slate-100">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Nomor SPK</span>
                <span class="text-base font-bold text-slate-900">{{ $workAllocation->SW }}</span>
            </div>

            <div class="p-4 bg-slate-50/70 rounded-xl border border-slate-100">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Tanggal
                    Transaksi</span>
                <span class="text-base font-semibold text-slate-800">
                    {{ $workAllocation->TransDate ? \Carbon\Carbon::parse($workAllocation->TransDate)->format('d-m-Y') : '-' }}
                </span>
            </div>

            <div class="p-4 bg-slate-50/70 rounded-xl border border-slate-100">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Operator</span>
                <span class="text-base font-semibold text-slate-800">{{ $workAllocation->employee?->nama ?? '-' }}</span>
            </div>

            <div class="p-4 bg-slate-50/70 rounded-xl border border-slate-100">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Proses</span>
                <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ $workAllocation->Process ?? '-' }}
                </span>
            </div>
        </div>

        <!-- Remarks Section -->
        <div class="mt-6 pt-6 border-t border-slate-100">
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Remarks / Catatan</span>
            <div class="text-sm text-slate-700 bg-slate-50/50 p-4 rounded-xl border border-slate-200/60 leading-relaxed">
                {{ $workAllocation->Remarks ?: '-' }}
            </div>
        </div>
    </div>

    <!-- Product Detail Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden mb-6">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Detail Product</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar item produk yang dialokasikan dalam transaksi ini.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead
                    class="bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500 font-semibold border-b border-slate-200">
                    <tr>
                        <th scope="col" class="px-6 py-4 w-16 text-center">No</th>
                        <th scope="col" class="px-6 py-4">Product</th>
                        <th scope="col" class="px-6 py-4 text-center w-36">Carat</th>
                        <th scope="col" class="px-6 py-4 text-right w-32">Qty</th>
                        <th scope="col" class="px-6 py-4 text-right w-40">Weight (Gram)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($workAllocation->items as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4 text-center font-medium text-slate-400">
                                {{ $item->Ordinal ?? $loop->iteration }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $item->product?->description ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center text-slate-600">
                                {{ $item->product?->carat ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-slate-800">
                                {{ number_format($item->Qty) }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-slate-800">
                                {{ number_format($item->Weight, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-10 h-10 mb-2 text-slate-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                        </path>
                                    </svg>
                                    <p class="text-sm font-medium">Tidak ada detail item product.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($workAllocation->items->isNotEmpty())
                    <tfoot class="bg-slate-50/80 border-t-2 border-slate-200 text-slate-900 font-bold">
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-right uppercase text-xs tracking-wider text-slate-500">
                                Total:
                            </td>
                            <td class="px-6 py-4 text-right text-slate-900">
                                {{ number_format($workAllocation->items->sum('Qty')) }}
                            </td>
                            <td class="px-6 py-4 text-right text-indigo-600">
                                {{ number_format($workAllocation->items->sum('Weight'), 2) }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
