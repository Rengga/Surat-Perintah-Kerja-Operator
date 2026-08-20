@extends('layouts.app')

@section('content')
    <!-- Header Page & Action Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Detail Informasi Transaksi</h1>
            <p class="text-sm text-slate-500 mt-1">
                Tanggal: <span
                    class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</span>
            </p>
        </div>

        <a href="{{ route('information.index') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-700 text-sm font-semibold rounded-xl transition-all duration-200 w-full sm:w-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <!-- SPKO Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden mb-8">
        <div class="p-5 border-b border-slate-100 bg-indigo-50/40 flex items-center gap-3">
            <div class="p-2 bg-indigo-600 rounded-xl text-white shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Surat Perintah Kerja Operator (SPKO)</h2>
                <p class="text-xs text-slate-500">Daftar alokasi perintah kerja pada tanggal ini.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead
                    class="bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500 font-semibold border-b border-slate-200">
                    <tr>
                        <th scope="col" class="px-6 py-4 w-16 text-center">No</th>
                        <th scope="col" class="px-6 py-4">No SPKO</th>
                        <th scope="col" class="px-6 py-4">Operator</th>
                        <th scope="col" class="px-6 py-4">Proses</th>
                        <th scope="col" class="px-6 py-4 text-center">Total Item</th>
                        <th scope="col" class="px-6 py-4 text-center">Total Qty</th>
                        <th scope="col" class="px-6 py-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($spko as $index => $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4 text-center font-medium text-slate-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">
                                {{ $item->SW }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ $item->employee_name }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $item->Process }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-slate-800">
                                {{ $item->total_item }}
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-indigo-600">
                                {{ $item->total_qty }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-xs">
                                {{ $item->Remarks ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-8 h-8 mb-2 text-slate-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                        </path>
                                    </svg>
                                    <p class="text-xs font-medium">Tidak ada data SPKO.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- NTHKO Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-emerald-50/40 flex items-center gap-3">
            <div class="p-2 bg-emerald-600 rounded-xl text-white shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                    </path>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Nota Terima Hasil Kerja Operator (NTHKO)</h2>
                <p class="text-xs text-slate-500">Daftar penerimaan hasil kerja operator pada tanggal ini.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead
                    class="bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500 font-semibold border-b border-slate-200">
                    <tr>
                        <th scope="col" class="px-6 py-4 w-16 text-center">No</th>
                        <th scope="col" class="px-6 py-4">No NTHKO / SPKO</th>
                        <th scope="col" class="px-6 py-4">Operator</th>
                        <th scope="col" class="px-6 py-4">Proses</th>
                        <th scope="col" class="px-6 py-4 text-center">Total Item</th>
                        <th scope="col" class="px-6 py-4 text-center">Total Qty</th>
                        <th scope="col" class="px-6 py-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($nthko as $index => $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4 text-center font-medium text-slate-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">
                                {{ $item->WorkAllocation }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ $item->employee_name }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    {{ $item->Process }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-slate-800">
                                {{ $item->total_item }}
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-emerald-600">
                                {{ $item->total_qty }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-xs">
                                {{ $item->Remarks ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-8 h-8 mb-2 text-slate-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                        </path>
                                    </svg>
                                    <p class="text-xs font-medium">Tidak ada data NTHKO.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
