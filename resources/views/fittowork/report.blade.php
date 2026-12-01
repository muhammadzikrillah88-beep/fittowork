@extends('layouts.hse')

@section('title', 'Laporan Kepatuhan Fit to Work - HSE PT Thriveni Indo Mining')

@section('content')
<div class="space-y-6">

    <!-- Screen-only Controls & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 no-print">
        <div>
            <div class="flex items-center space-x-2">
                <span class="text-xs font-semibold uppercase px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Menu HSE &bull; Dokumen K3</span>
                <span class="text-xs text-slate-400">/</span>
                <span class="text-xs font-medium text-slate-500">Laporan Resmi</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Laporan Pemeriksaan Fit to Work</h1>
            <p class="text-sm text-slate-600">Dokumen audit kepatuhan kesiapan kerja harian untuk inspektur tambang & manajemen K3</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('fittowork.report.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-xl text-emerald-700 bg-white border border-emerald-300 hover:bg-emerald-50 shadow-xs transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                <span>Export CSV/Excel</span>
            </a>
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak Dokumen (Print/PDF)</span>
            </button>
        </div>
    </div>

    <!-- Filter Bar (Screen only) -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs no-print">
        <form method="GET" action="{{ route('fittowork.report') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Departemen</label>
                <select name="department" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300">
                    <option value="">Semua Departemen</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ $department === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Shift</label>
                <select name="shift" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300">
                    <option value="">Semua Shift</option>
                    <option value="Shift 1 (Siang)" {{ $shift === 'Shift 1 (Siang)' ? 'selected' : '' }}>Shift 1 (Siang)</option>
                    <option value="Shift 2 (Malam)" {{ $shift === 'Shift 2 (Malam)' ? 'selected' : '' }}>Shift 2 (Malam)</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 px-4 py-2 text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 transition">
                    Terapkan
                </button>
                <a href="{{ route('fittowork.report') }}" class="px-3 py-2 text-sm font-semibold rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Official Report Document Container (Formatted for both screen & print) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        
        <!-- Company & HSE Header -->
        <div class="border-b-2 border-slate-900 pb-5 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-700 text-white flex items-center justify-center font-black text-2xl shadow-sm">
                    TIM
                </div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">PT THRIVENI INDO MINING</h2>
                    <p class="text-xs font-semibold text-slate-700 uppercase tracking-wider">Health, Safety and Environment (HSE) Department &bull; Mining Division</p>
                    <p class="text-xs text-slate-500">Site Satui Coal Project, Kalimantan Selatan &bull; Standard Operasional Prosedur K3 No. SOP-HSE-FTW-01</p>
                </div>
            </div>
            <div class="text-right text-xs text-slate-600 border-l sm:border-l-0 pl-4 sm:pl-0">
                <div class="font-bold text-slate-800">LAPORAN KEPATUHAN FIT TO WORK</div>
                <div>Periode: <strong>{{ Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong> s/d <strong>{{ Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong></div>
                <div class="text-slate-400 mt-1">Dicetak pada: {{ date('d M Y H:i') }} WITA</div>
            </div>
        </div>

        <!-- Period Summary KPI Ribbon -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200 mb-6 text-xs">
            <div>
                <span class="text-slate-500 block">Total Pemeriksaan:</span>
                <span class="text-lg font-black text-slate-900">{{ number_format($totalRecords) }}</span>
            </div>
            <div>
                <span class="text-emerald-700 block font-semibold">Tingkat Layak (FIT):</span>
                <span class="text-lg font-black text-emerald-600">{{ number_format($fitCount) }}</span>
            </div>
            <div>
                <span class="text-amber-700 block font-semibold">Dengan Catatan:</span>
                <span class="text-lg font-black text-amber-600">{{ number_format($noteCount) }}</span>
            </div>
            <div>
                <span class="text-rose-700 block font-semibold">Tidak Layak (UNFIT):</span>
                <span class="text-lg font-black text-rose-600">{{ number_format($unfitCount) }}</span>
            </div>
            <div>
                <span class="text-slate-700 block font-semibold">Compliance Rate:</span>
                <span class="text-lg font-black text-slate-900">{{ $complianceRate }}%</span>
            </div>
        </div>

        <!-- Report Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-300 font-bold text-slate-700 uppercase">
                        <th class="py-2.5 px-3">No</th>
                        <th class="py-2.5 px-3">Tanggal / Shift</th>
                        <th class="py-2.5 px-3">NIK & Nama Pekerja</th>
                        <th class="py-2.5 px-3">Departemen / Jabatan</th>
                        <th class="py-2.5 px-3">Tidur</th>
                        <th class="py-2.5 px-3">Tanda Vital</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3">Keterangan / Tindakan</th>
                        <th class="py-2.5 px-3">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($records as $idx => $r)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-2 px-3 text-slate-500 font-mono">{{ $records->firstItem() + $idx }}</td>
                            <td class="py-2 px-3 whitespace-nowrap">
                                <strong>{{ $r->check_date->format('d/m/Y') }}</strong>
                                <div class="text-[10px] text-slate-500">{{ $r->shift }}</div>
                            </td>
                            <td class="py-2 px-3">
                                <div class="font-bold text-slate-900">{{ $r->employee->name ?? '-' }}</div>
                                <div class="text-[10px] font-mono text-slate-500">{{ $r->employee->nik ?? '-' }}</div>
                            </td>
                            <td class="py-2 px-3">
                                <div>{{ $r->employee->position ?? '-' }}</div>
                                <div class="text-[10px] text-slate-500">{{ $r->employee->department ?? '-' }}</div>
                            </td>
                            <td class="py-2 px-3 whitespace-nowrap font-medium {{ $r->sleep_hours < 6 ? 'text-rose-600 font-bold' : '' }}">
                                {{ $r->sleep_hours }} jam
                            </td>
                            <td class="py-2 px-3 whitespace-nowrap">
                                <div>{{ $r->blood_pressure_systolic }}/{{ $r->blood_pressure_diastolic }} mmHg</div>
                                <div class="text-[10px] text-slate-500">{{ $r->temperature }}°C &bull; {{ $r->pulse_rate }} bpm</div>
                            </td>
                            <td class="py-2 px-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full font-bold text-[10px] {{ $r->status === 'FIT' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : ($r->status === 'UNFIT' ? 'bg-rose-100 text-rose-800 border border-rose-300' : 'bg-amber-100 text-amber-800 border border-amber-300') }}">
                                    {{ $r->status }}
                                </span>
                            </td>
                            <td class="py-2 px-3 max-w-xs">
                                <div class="font-medium text-slate-800">{{ $r->notes ?: '-' }}</div>
                                @if($r->action_taken)
                                    <div class="text-[10px] text-slate-500 italic mt-0.5">{{ $r->action_taken }}</div>
                                @endif
                            </td>
                            <td class="py-2 px-3 text-slate-600 whitespace-nowrap text-[11px]">
                                {{ $r->examiner_name }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400">Tidak ada catatan pemeriksaan pada filter periode yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="mt-4 no-print">
                {{ $records->links() }}
            </div>
        @endif

        <!-- Audit Formal Sign-off Section -->
        <div class="mt-12 pt-6 border-t border-slate-300 grid grid-cols-3 gap-6 text-center text-xs">
            <div>
                <p class="text-slate-500">Dipersiapkan Oleh:</p>
                <div class="h-20 flex items-end justify-center font-bold text-slate-900 border-b border-dashed border-slate-400 pb-1">
                    Paramedic Site / Safety Officer
                </div>
                <p class="text-[10px] text-slate-400 mt-1">Tim Medis K3 Site Satui</p>
            </div>

            <div>
                <p class="text-slate-500">Diverifikasi Oleh:</p>
                <div class="h-20 flex items-end justify-center font-bold text-slate-900 border-b border-dashed border-slate-400 pb-1">
                    dr. Arif Wicaksono
                </div>
                <p class="text-[10px] text-slate-400 mt-1">Dokter Perusahaan / Occupational Health</p>
            </div>

            <div>
                <p class="text-slate-500">Disetujui Oleh:</p>
                <div class="h-20 flex items-end justify-center font-bold text-slate-900 border-b border-dashed border-slate-400 pb-1">
                    HSE Manager / KTT
                </div>
                <p class="text-[10px] text-slate-400 mt-1">Kepala Teknik Tambang (KTT)</p>
            </div>
        </div>

    </div>

</div>
@endsection
