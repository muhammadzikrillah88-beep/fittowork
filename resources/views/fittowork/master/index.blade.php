@extends('layouts.hse')

@section('title', 'Master Fit to Work - HSE PT Thriveni Indo Mining')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-emerald-600 flex items-center justify-center text-white shadow-lg shadow-emerald-600/20 shrink-0">
                <!-- Master Crown Icon -->
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .55-.45 1-1 1H6c-.55 0-1-.45-1-1s.45-1 1-1h12c.55 0 1 .45 1 1z"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">Master Data Fit to Work</h1>
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">HSE Control</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1">Konfigurasi pusat pertanyaan assessment harian, tindak lanjut medis, supervisor, dan ambang batas kebugaran kerja tambang.</p>
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('fittowork.daily') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-red-600 hover:bg-red-700 shadow-md shadow-red-600/20 transition-all">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Buka Form Daily</span>
            </a>
            <a href="{{ url('/admin') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-300 transition-all">
                <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                <span>Filament CMS</span>
            </a>
        </div>
    </div>

    <!-- 4 Core Master Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- 1. Master Pertanyaan -->
        <a href="{{ route('fittowork.master.questions') }}" class="group bg-white rounded-3xl p-6 border border-slate-200/80 hover:border-emerald-500 hover:shadow-lg transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-200/60 flex items-center justify-center text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-2xl font-black text-slate-800">{{ $totalQuestions }}</span>
            </div>
            <h3 class="font-extrabold text-slate-900 text-base group-hover:text-emerald-700 transition-colors">Pertanyaan Assessment</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Formulir 5 kuesioner kelelahan, obat, dan durasi istirahat pekerja.</p>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-emerald-600 font-bold">{{ $activeQuestions }} Aktif</span>
                <span class="text-slate-400 group-hover:translate-x-1 transition-transform">&rarr;</span>
            </div>
        </a>

        <!-- 2. Master Next Actions -->
        <a href="{{ route('fittowork.master.next-actions') }}" class="group bg-white rounded-3xl p-6 border border-slate-200/80 hover:border-emerald-500 hover:shadow-lg transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200/60 flex items-center justify-center text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <span class="text-2xl font-black text-slate-800">{{ $totalActions }}</span>
            </div>
            <h3 class="font-extrabold text-slate-900 text-base group-hover:text-emerald-700 transition-colors">Tindak Lanjut (Next Action)</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">SOP medis, rujukan faskes, istirahat posko, dan penggantian driver un-fit.</p>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-emerald-600 font-bold">{{ $activeActions }} Aktif</span>
                <span class="text-slate-400 group-hover:translate-x-1 transition-transform">&rarr;</span>
            </div>
        </a>

        <!-- 3. Master Supervisors -->
        <a href="{{ route('fittowork.master.supervisors') }}" class="group bg-white rounded-3xl p-6 border border-slate-200/80 hover:border-emerald-500 hover:shadow-lg transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 border border-blue-200/60 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <span class="text-2xl font-black text-slate-800">{{ $totalSupervisors }}</span>
            </div>
            <h3 class="font-extrabold text-slate-900 text-base group-hover:text-emerald-700 transition-colors">Pengawas & Paramedis</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Daftar Pit Supervisor, Dokter Site, dan Paramedis yang berwenang verifikasi.</p>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-emerald-600 font-bold">{{ $activeSupervisors }} Aktif</span>
                <span class="text-slate-400 group-hover:translate-x-1 transition-transform">&rarr;</span>
            </div>
        </a>

        <!-- 4. Master Criteria -->
        <a href="{{ route('fittowork.master.criteria') }}" class="group bg-white rounded-3xl p-6 border border-slate-200/80 hover:border-emerald-500 hover:shadow-lg transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 border border-purple-200/60 flex items-center justify-center text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <span class="text-2xl font-black text-slate-800">{{ $totalCriteria }}</span>
            </div>
            <h3 class="font-extrabold text-slate-900 text-base group-hover:text-emerald-700 transition-colors">Parameter & Threshold</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Batas tensi darah sistolik/diastolik, suhu maksimal, dan batas minimal tidur.</p>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-emerald-600 font-bold">{{ $activeCriteria }} Parameter</span>
                <span class="text-slate-400 group-hover:translate-x-1 transition-transform">&rarr;</span>
            </div>
        </a>

    </div>

    <!-- Related Master Data Sections (Employees & Departments) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <h2 class="text-lg font-black text-slate-900 tracking-tight mb-4">Integrasi Data Master Terkait</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-sm text-slate-800">Master Data Pekerja (Employees)</h4>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $totalEmployees }} pekerja terdaftar dengan NIK, Posisi, Departemen & Status aktif.</p>
                </div>
                <a href="{{ url('/admin/employees') }}" class="px-3.5 py-2 text-xs font-bold rounded-xl bg-slate-800 text-white hover:bg-slate-900 transition-colors">
                    Kelola di Admin &rarr;
                </a>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-sm text-slate-800">Master Departemen & Project</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Mining Operation, Plant & Workshop, Hauling & Logistic, HSE, Pit Engineering.</p>
                </div>
                <a href="{{ route('fittowork.dashboard', ['year' => 2026]) }}" class="px-3.5 py-2 text-xs font-bold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition-colors">
                    Lihat Kepatuhan &rarr;
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
