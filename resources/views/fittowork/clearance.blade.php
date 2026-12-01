@extends('layouts.hse')

@section('title', 'Fit to Work Clearance Pass - ' . ($check->employee->name ?? 'Slip'))

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Action Toolbar (Hidden during print) -->
    <div class="flex items-center justify-between no-print">
        <a href="{{ route('fittowork.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-600 hover:text-slate-900">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>

        <div class="flex items-center space-x-2">
            <a href="{{ route('fittowork.daily') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200">
                + Input Pemeriksaan Baru
            </a>
            <button onclick="window.print()" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm flex items-center space-x-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak Clearance Pass</span>
            </button>
        </div>
    </div>

    <!-- Official Clearance Pass Slip -->
    <div class="bg-white rounded-3xl border-2 {{ $check->status === 'FIT' ? 'border-emerald-500' : ($check->status === 'UNFIT' ? 'border-rose-500' : 'border-amber-500') }} shadow-xl p-6 sm:p-8 relative overflow-hidden">
        
        <!-- Top Status Banner -->
        <div class="absolute top-0 inset-x-0 py-2 text-center text-xs font-black uppercase tracking-widest text-white {{ $check->status === 'FIT' ? 'bg-emerald-600' : ($check->status === 'UNFIT' ? 'bg-rose-600' : 'bg-amber-600') }}">
            SURAT KETERANGAN KELAYAKAN BEKERJA (FIT TO WORK CLEARANCE)
        </div>

        <!-- Header -->
        <div class="pt-6 pb-4 border-b border-slate-200 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-700 text-white flex items-center justify-center font-black text-xl shadow-xs">
                    TIM
                </div>
                <div>
                    <h2 class="text-base font-black text-slate-900 tracking-tight">PT THRIVENI INDO MINING</h2>
                    <p class="text-xs text-slate-500 font-medium">Satui Mining Project &bull; Departemen K3 / HSE</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-[10px] text-slate-400 uppercase font-mono">No. Clearance</div>
                <div class="text-xs font-mono font-bold text-slate-800">FTW-{{ $check->check_date->format('ymd') }}-{{ str_pad($check->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- Worker Information -->
        <div class="my-6 grid grid-cols-2 gap-4 text-xs">
            <div class="space-y-2">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Nama Karyawan</span>
                    <span class="text-sm font-black text-slate-900">{{ $check->employee->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Nomor Induk Karyawan (NIK)</span>
                    <span class="font-mono font-bold text-slate-800">{{ $check->employee->nik ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Departemen & Divisi</span>
                    <span class="font-semibold text-slate-700">{{ $check->employee->department ?? '-' }}</span>
                </div>
            </div>

            <div class="space-y-2">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Jabatan / Posisi Kerja</span>
                    <span class="text-sm font-bold text-slate-900">{{ $check->employee->position ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Tanggal & Shift Kerja</span>
                    <span class="font-bold text-slate-800">{{ $check->check_date->format('d M Y') }} &bull; {{ $check->shift }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Lokasi Operasional</span>
                    <span class="font-semibold text-emerald-800">Pit & Hauling Road Satui</span>
                </div>
            </div>
        </div>

        <!-- Vital Signs Summary Box -->
        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 my-6">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Hasil Pemeriksaan Fisik & Tanda Vital</div>
            <div class="grid grid-cols-4 gap-2 text-center text-xs">
                <div class="p-2 rounded-xl bg-white border border-slate-100">
                    <span class="text-slate-400 block text-[10px]">Tensi Darah</span>
                    <span class="font-black text-slate-800">{{ $check->blood_pressure_systolic }}/{{ $check->blood_pressure_diastolic }}</span>
                    <span class="text-[9px] text-slate-400 block">mmHg</span>
                </div>
                <div class="p-2 rounded-xl bg-white border border-slate-100">
                    <span class="text-slate-400 block text-[10px]">Suhu Tubuh</span>
                    <span class="font-black text-slate-800">{{ $check->temperature }}</span>
                    <span class="text-[9px] text-slate-400 block">°Celsius</span>
                </div>
                <div class="p-2 rounded-xl bg-white border border-slate-100">
                    <span class="text-slate-400 block text-[10px]">Denyut Nadi</span>
                    <span class="font-black text-slate-800">{{ $check->pulse_rate }}</span>
                    <span class="text-[9px] text-slate-400 block">bpm</span>
                </div>
                <div class="p-2 rounded-xl bg-white border border-slate-100">
                    <span class="text-slate-400 block text-[10px]">Durasi Tidur</span>
                    <span class="font-black {{ $check->sleep_hours < 6 ? 'text-rose-600' : 'text-slate-800' }}">{{ $check->sleep_hours }}</span>
                    <span class="text-[9px] text-slate-400 block">Jam</span>
                </div>
            </div>
        </div>

        <!-- Status Big Badge -->
        <div class="my-6 p-4 rounded-2xl text-center border-2 {{ $check->status === 'FIT' ? 'bg-emerald-50 border-emerald-400 text-emerald-900' : ($check->status === 'UNFIT' ? 'bg-rose-50 border-rose-400 text-rose-900' : 'bg-amber-50 border-amber-400 text-amber-900') }}">
            <div class="text-xs uppercase font-extrabold tracking-widest">Keputusan Status Kelayakan Kerja:</div>
            <div class="text-2xl sm:text-3xl font-black mt-1">
                {{ $check->status === 'FIT' ? 'FIT TO WORK (LAYAK BEKERJA)' : ($check->status === 'UNFIT' ? 'UNFIT (DILARANG BEKERJA)' : 'FIT WITH NOTE (DENGAN CATATAN)') }}
            </div>
            <p class="text-xs mt-2 font-medium">
                {{ $check->notes ?: 'Telah memenuhi standar kelayakan fisik operasional penambangan K3 PT Thriveni Indo Mining.' }}
            </p>
            @if($check->action_taken)
                <div class="text-[11px] font-semibold mt-1">
                    Tindakan: {{ $check->action_taken }}
                </div>
            @endif
        </div>

        <!-- Validity & Signatures -->
        <div class="mt-6 pt-4 border-t border-slate-200 grid grid-cols-2 gap-6 text-center text-xs">
            <div>
                <p class="text-slate-400 text-[10px] uppercase">Petugas Paramedis / HSE</p>
                <div class="h-16 flex items-end justify-center font-bold text-slate-800 border-b border-dashed border-slate-300 pb-1">
                    {{ $check->examiner_name }}
                </div>
                <p class="text-[9px] text-slate-400 mt-1">Sertifikasi Paramedis Tambang</p>
            </div>

            <div>
                <p class="text-slate-400 text-[10px] uppercase">Pengawas Lapangan (Supervisor)</p>
                <div class="h-16 flex items-end justify-center font-bold text-slate-800 border-b border-dashed border-slate-300 pb-1">
                    ( Tanda Tangan & Nama Terang )
                </div>
                <p class="text-[9px] text-slate-400 mt-1">Verifikasi Izin Operasi Unit</p>
            </div>
        </div>

        <div class="mt-4 text-center text-[10px] text-slate-400">
            Masa berlaku pass clearance ini adalah 1 (satu) shift operasional (12 jam) sejak diterbitkan.
        </div>
    </div>

</div>
@endsection
