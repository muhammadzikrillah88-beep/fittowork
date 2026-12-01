@extends('layouts.hse')

@section('title', 'Fit to Work - Daftar Pemeriksaan')

@section('content')
<div class="space-y-6" x-data="{ modalOpen: false, selectedRecord: null }">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="text-xs font-semibold uppercase px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Menu HSE &bull; Operation</span>
                <span class="text-xs text-slate-400">/</span>
                <span class="text-xs font-medium text-slate-500">Fit to Work</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Pemeriksaan Kesiapan Kerja (Fit to Work)</h1>
            <p class="text-sm text-slate-600">Monitoring status kebugaran harian operator & karyawan PT Thriveni Indo Mining</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('fittowork.dashboard', ['year' => 2026]) }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-xl text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition shadow-xs">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span>Dashboard 2026</span>
            </a>
            <a href="{{ route('fittowork.daily') }}" class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition hover:shadow-md">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>+ Input Daily Check</span>
            </a>
        </div>
    </div>

    <!-- Quick KPI Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Today Total -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Hari Ini</span>
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <div class="text-2xl font-black text-slate-900">{{ $todayTotal }}</div>
                <span class="text-xs text-slate-500">Pemeriksaan</span>
            </div>
        </div>

        <!-- FIT -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-200 shadow-xs bg-linear-to-b from-white to-emerald-50/20">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">FIT (Layak Kerja)</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <div class="text-2xl font-black text-emerald-600">{{ $todayFit }}</div>
                <span class="text-xs font-semibold text-emerald-600">{{ $todayTotal > 0 ? round(($todayFit / $todayTotal) * 100) : 0 }}%</span>
            </div>
        </div>

        <!-- FIT WITH NOTE -->
        <div class="bg-white p-5 rounded-2xl border border-amber-200 shadow-xs bg-linear-to-b from-white to-amber-50/20">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Fit With Note</span>
                <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <div class="text-2xl font-black text-amber-600">{{ $todayNote }}</div>
                <span class="text-xs font-semibold text-amber-600">Perlu Pantauan</span>
            </div>
        </div>

        <!-- UNFIT -->
        <div class="bg-white p-5 rounded-2xl border border-rose-200 shadow-xs bg-linear-to-b from-white to-rose-50/20">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-700">UNFIT (Dilarang)</span>
                <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <div class="text-2xl font-black text-rose-600">{{ $todayUnfit }}</div>
                <span class="text-xs font-semibold text-rose-600">Rujuk Klinik</span>
            </div>
        </div>

        <!-- Total All-time Records -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Karyawan</span>
                <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <div class="text-2xl font-black text-slate-900">{{ $totalEmployees }}</div>
                <span class="text-xs text-slate-500">Terdaftar Aktif</span>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('fittowork.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search -->
            <div class="lg:col-span-1">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Karyawan / NIK</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Nama, NIK, atau Posisi..." 
                       class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Status Kelayakan</label>
                <select name="status" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    <option value="FIT" {{ $status === 'FIT' ? 'selected' : '' }}>FIT (Layak)</option>
                    <option value="FIT_WITH_NOTE" {{ $status === 'FIT_WITH_NOTE' ? 'selected' : '' }}>FIT WITH NOTE</option>
                    <option value="UNFIT" {{ $status === 'UNFIT' ? 'selected' : '' }}>UNFIT (Tidak Layak)</option>
                </select>
            </div>

            <!-- Shift Filter -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Shift Kerja</label>
                <select name="shift" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Shift</option>
                    <option value="Shift 1 (Siang)" {{ $shift === 'Shift 1 (Siang)' ? 'selected' : '' }}>Shift 1 (Siang)</option>
                    <option value="Shift 2 (Malam)" {{ $shift === 'Shift 2 (Malam)' ? 'selected' : '' }}>Shift 2 (Malam)</option>
                </select>
            </div>

            <!-- Department Filter -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Departemen</label>
                <select name="department" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Departemen</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ $department === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Action buttons -->
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 px-4 py-2 text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 transition">
                    Filter
                </button>
                <a href="{{ route('fittowork.index') }}" class="px-3 py-2 text-sm font-semibold rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Records Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <h3 class="font-bold text-slate-800 text-sm">Riwayat Pemeriksaan Fit to Work</h3>
                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">{{ $records->total() }} Data</span>
            </div>
            <a href="{{ route('fittowork.report') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-800 flex items-center">
                <span>Lihat Format Laporan Audit</span>
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3 px-4">Tanggal & Shift</th>
                        <th class="py-3 px-4">Karyawan</th>
                        <th class="py-3 px-4">Departemen & Posisi</th>
                        <th class="py-3 px-4">Jam Tidur</th>
                        <th class="py-3 px-4">Tensi & Suhu</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Catatan / Tindakan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($records as $rec)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-800">{{ $rec->check_date->format('d M Y') }}</div>
                                <span class="inline-block mt-0.5 px-2 py-0.5 text-xs font-medium rounded-full {{ str_contains($rec->shift, 'Malam') ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $rec->shift }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $rec->employee->name ?? 'N/A' }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $rec->employee->nik ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-slate-800">{{ $rec->employee->position ?? '-' }}</div>
                                <span class="text-xs text-slate-500">{{ $rec->employee->department ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="font-bold {{ $rec->sleep_hours < 6 ? 'text-rose-600' : 'text-emerald-700' }}">
                                    {{ $rec->sleep_hours }} jam
                                </span>
                                <div class="text-xs text-slate-400">Bangun {{ substr($rec->wake_up_time, 0, 5) }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-medium {{ ($rec->blood_pressure_systolic >= 140 || $rec->blood_pressure_diastolic >= 90) ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                    {{ $rec->blood_pressure_systolic }}/{{ $rec->blood_pressure_diastolic }} mmHg
                                </div>
                                <div class="text-xs text-slate-500">{{ $rec->temperature }}°C &bull; {{ $rec->pulse_rate }} bpm</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($rec->status === 'FIT')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        FIT
                                    </span>
                                @elseif($rec->status === 'FIT_WITH_NOTE')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        WITH NOTE
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                        UNFIT
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 max-w-xs">
                                <div class="font-medium truncate text-slate-800" title="{{ $rec->notes }}">{{ $rec->notes ?: '-' }}</div>
                                <div class="text-slate-400 truncate mt-0.5">{{ $rec->action_taken }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('fittowork.clearance', $rec->id) }}" class="inline-flex items-center px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                    <span>Pass</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <p class="font-medium text-slate-600">Tidak ada data pemeriksaan ditemukan</p>
                                <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($records->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $records->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
