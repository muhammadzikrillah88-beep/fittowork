@extends('layouts.hse')

@section('title', "Dashboard Fit to Work Tahun $year - HSE K3 Tambang")

@section('content')
<div class="space-y-6">

    <!-- Top Breadcrumb & Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="text-xs font-semibold uppercase px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Menu HSE &bull; Analytics</span>
                <span class="text-xs text-slate-400">/</span>
                <span class="text-xs font-medium text-slate-500">Dashboard Fit to Work</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Dashboard Kesiapan Kerja (Fit to Work) — Tahun {{ $year }}</h1>
            <p class="text-sm text-slate-600">Analisis tren kebugaran karyawan, deteksi kelelahan (fatigue), dan evaluasi risiko K3 Site Satui</p>
        </div>

        <!-- Year Selector matching http://localhost:8000/dashboard/fittowork?year=2026 -->
        <div class="flex items-center space-x-2 bg-white p-1.5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 px-2">Tahun:</span>
            @foreach([2024, 2025, 2026, 2027] as $y)
                <a href="{{ route('fittowork.dashboard', ['year' => $y]) }}" 
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $year == $y ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $y }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Main Annual KPI Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Checks -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Total Pemeriksaan {{ $year }}</span>
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-3xl font-black text-slate-900">{{ number_format($totalYear) }}</span>
                <span class="text-xs text-slate-400">Total Cleared</span>
            </div>
            <div class="mt-3 text-xs text-slate-500 flex items-center justify-between border-t border-slate-100 pt-2">
                <span>Rata-rata Tidur:</span>
                <span class="font-bold text-slate-700">{{ $avgSleep }} jam / hari</span>
            </div>
        </div>

        <!-- FIT Rate -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-200 shadow-xs bg-linear-to-b from-white to-emerald-50/20">
            <div class="flex items-center justify-between text-emerald-800">
                <span class="text-xs font-bold uppercase tracking-wider">Tingkat Layak (FIT)</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                    ✓
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-3xl font-black text-emerald-600">{{ $fitRate }}%</span>
                <span class="text-xs font-bold text-emerald-700">{{ number_format($fitCount) }} Pekerja</span>
            </div>
            <div class="mt-3 text-xs text-emerald-600 flex items-center justify-between border-t border-emerald-100 pt-2">
                <span>Standar K3 Minimum:</span>
                <span class="font-semibold text-emerald-800">&gt; 80% (Terpenuhi)</span>
            </div>
        </div>

        <!-- Fit with Note -->
        <div class="bg-white p-5 rounded-2xl border border-amber-200 shadow-xs bg-linear-to-b from-white to-amber-50/20">
            <div class="flex items-center justify-between text-amber-800">
                <span class="text-xs font-bold uppercase tracking-wider">Fit With Note</span>
                <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                    !
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-3xl font-black text-amber-600">{{ $noteRate }}%</span>
                <span class="text-xs font-bold text-amber-700">{{ number_format($noteCount) }} Kasus</span>
            </div>
            <div class="mt-3 text-xs text-amber-600 flex items-center justify-between border-t border-amber-100 pt-2">
                <span>Pengawasan Khusus:</span>
                <span class="font-semibold text-amber-800">Peregangan berkala</span>
            </div>
        </div>

        <!-- UNFIT Rate -->
        <div class="bg-white p-5 rounded-2xl border border-rose-200 shadow-xs bg-linear-to-b from-white to-rose-50/20">
            <div class="flex items-center justify-between text-rose-800">
                <span class="text-xs font-bold uppercase tracking-wider">Tidak Layak (UNFIT)</span>
                <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center">
                    ✕
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-3xl font-black text-rose-600">{{ $unfitRate }}%</span>
                <span class="text-xs font-bold text-rose-700">{{ number_format($unfitCount) }} Kasus</span>
            </div>
            <div class="mt-3 text-xs text-rose-600 flex items-center justify-between border-t border-rose-100 pt-2">
                <span>Fatigue / Hipertensi:</span>
                <span class="font-semibold text-rose-800">{{ $fatigueCount }} / {{ $hypertensionCount }}</span>
            </div>
        </div>
    </div>

    <!-- Charts Row 1: Monthly Trend & Status Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Monthly Trend Chart -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Tren Status Kelayakan Kerja Bulanan (Jan – Des {{ $year }})</h3>
                    <p class="text-xs text-slate-500">Jumlah pekerja FIT, FIT WITH NOTE, dan UNFIT per bulan</p>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-slate-100 text-slate-600">Tahun {{ $year }}</span>
            </div>
            <div class="h-72">
                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Proportion Chart -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Rasio Status Kebugaran</h3>
                <p class="text-xs text-slate-500">Persentase agregat tahun {{ $year }}</p>
                <div class="h-56 mt-4 relative flex items-center justify-center">
                    <canvas id="statusDoughnutChart"></canvas>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2 border-t border-slate-100 pt-4 text-center mt-2">
                <div>
                    <div class="w-3 h-3 rounded-full bg-emerald-500 mx-auto mb-1"></div>
                    <div class="text-xs font-bold text-slate-700">FIT</div>
                    <div class="text-xs text-slate-500">{{ $fitRate }}%</div>
                </div>
                <div>
                    <div class="w-3 h-3 rounded-full bg-amber-500 mx-auto mb-1"></div>
                    <div class="text-xs font-bold text-slate-700">WITH NOTE</div>
                    <div class="text-xs text-slate-500">{{ $noteRate }}%</div>
                </div>
                <div>
                    <div class="w-3 h-3 rounded-full bg-rose-500 mx-auto mb-1"></div>
                    <div class="text-xs font-bold text-slate-700">UNFIT</div>
                    <div class="text-xs text-slate-500">{{ $unfitRate }}%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 2: Department Breakdown & Shift Comparison -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Department Stats -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
            <h3 class="font-bold text-slate-800 text-base mb-1">Pemeriksaan per Departemen</h3>
            <p class="text-xs text-slate-500 mb-4">Volume pemeriksaan dan rasio kepatuhan K3 per divisi</p>
            <div class="h-64">
                <canvas id="deptChart"></canvas>
            </div>
        </div>

        <!-- Shift Comparison Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
            <h3 class="font-bold text-slate-800 text-base mb-1">Komparasi Shift 1 (Siang) vs Shift 2 (Malam)</h3>
            <p class="text-xs text-slate-500 mb-4">Evaluasi potensi fatigue pada shift malam</p>
            <div class="grid grid-cols-2 gap-4 my-2">
                @foreach($shiftStats as $ss)
                    <div class="p-4 rounded-xl border {{ str_contains($ss->shift, 'Malam') ? 'border-indigo-200 bg-indigo-50/30' : 'border-amber-200 bg-amber-50/30' }}">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold uppercase tracking-wider {{ str_contains($ss->shift, 'Malam') ? 'text-indigo-800' : 'text-amber-800' }}">
                                {{ $ss->shift }}
                            </span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ str_contains($ss->shift, 'Malam') ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $ss->total }} checks
                            </span>
                        </div>
                        <div class="space-y-1 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-600">FIT Count:</span>
                                <span class="font-bold text-emerald-600">{{ $ss->fit_count }} ({{ $ss->total > 0 ? round(($ss->fit_count / $ss->total) * 100) : 0 }}%)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-600">UNFIT Count:</span>
                                <span class="font-bold text-rose-600">{{ $ss->unfit_count }} ({{ $ss->total > 0 ? round(($ss->unfit_count / $ss->total) * 100) : 0 }}%)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-600">Rata-rata Tidur:</span>
                                <span class="font-bold text-slate-800">{{ round($ss->avg_sleep, 1) }} jam</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 mt-4">
                <strong>Catatan Safety Officer HSE:</strong> Shift 2 (Malam) wajib mendapatkan inspeksi fatigue intensif pada jam 01.00 – 03.00 dini hari. Pastikan penyediaan suplemen vitamin & minuman hangat di pit stop.
            </div>
        </div>
    </div>

    <!-- Recent Critical UNFIT Cases Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800 text-sm">Daftar Kasus Kritis & UNFIT Terkini (Tahun {{ $year }})</h3>
                <p class="text-xs text-slate-500">Tindakan pencegahan dan rujukan medis yang telah dilakukan tim HSE</p>
            </div>
            <a href="{{ route('fittowork.index', ['status' => 'UNFIT']) }}" class="text-xs font-semibold text-rose-600 hover:text-rose-800">
                Lihat Semua UNFIT &rarr;
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Karyawan</th>
                        <th class="py-3 px-4">Departemen & Posisi</th>
                        <th class="py-3 px-4">Indikator Vital</th>
                        <th class="py-3 px-4">Catatan Medis</th>
                        <th class="py-3 px-4">Tindakan Diambil</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($recentUnfit as $unfit)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4 whitespace-nowrap font-medium text-slate-700">
                                {{ $unfit->check_date->format('d M Y') }}
                                <div class="text-slate-400 font-normal">{{ $unfit->shift }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $unfit->employee->name ?? '-' }}</div>
                                <div class="font-mono text-slate-400">{{ $unfit->employee->nik ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-800">{{ $unfit->employee->position ?? '-' }}</div>
                                <div class="text-slate-500">{{ $unfit->employee->department ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-bold text-rose-600">{{ $unfit->blood_pressure_systolic }}/{{ $unfit->blood_pressure_diastolic }} mmHg</span>
                                <div class="text-slate-500">Tidur: {{ $unfit->sleep_hours }} jam &bull; {{ $unfit->temperature }}°C</div>
                            </td>
                            <td class="py-3 px-4 text-rose-700 font-medium">
                                {{ $unfit->notes }}
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                <span class="inline-block px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-semibold mb-1">Dilarang Bekerja</span>
                                <div>{{ $unfit->action_taken }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada kasus UNFIT pada tahun {{ $year }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthlyData = @json($monthlyData);
    const deptStats = @json($deptStats);

    // 1. Monthly Trend Bar Chart
    const ctxMonthly = document.getElementById('monthlyTrendChart').getContext('2d');
    new Chart(ctxMonthly, {
        type: 'bar',
        data: {
            labels: monthlyData.map(d => d.month),
            datasets: [
                {
                    label: 'FIT',
                    data: monthlyData.map(d => d.fit),
                    backgroundColor: '#10b981',
                    borderRadius: 4
                },
                {
                    label: 'WITH NOTE',
                    data: monthlyData.map(d => d.note),
                    backgroundColor: '#f59e0b',
                    borderRadius: 4
                },
                {
                    label: 'UNFIT',
                    data: monthlyData.map(d => d.unfit),
                    backgroundColor: '#ef4444',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                x: { stacked: true },
                y: { stacked: true, beginAtZero: true }
            }
        }
    });

    // 2. Status Doughnut Chart
    const ctxDoughnut = document.getElementById('statusDoughnutChart').getContext('2d');
    new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: ['FIT', 'WITH NOTE', 'UNFIT'],
            datasets: [{
                data: [{{ $fitCount }}, {{ $noteCount }}, {{ $unfitCount }}],
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            cutout: '70%'
        }
    });

    // 3. Department Chart
    const ctxDept = document.getElementById('deptChart').getContext('2d');
    new Chart(ctxDept, {
        type: 'bar',
        data: {
            labels: deptStats.map(d => d.department),
            datasets: [
                {
                    label: 'FIT',
                    data: deptStats.map(d => d.fit_count),
                    backgroundColor: '#10b981'
                },
                {
                    label: 'UNFIT',
                    data: deptStats.map(d => d.unfit_count),
                    backgroundColor: '#ef4444'
                }
            ]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                x: { beginAtZero: true }
            }
        }
    });
});
</script>
@endpush
@endsection
