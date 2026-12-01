@extends('layouts.hse')

@section('title', 'Fit To Work - PT Thriveni Indo Mining')

@section('content')
<div class="w-full max-w-6xl mx-auto"
     x-data="{
        selectedEmpId: '{{ old('employee_id', $employees->first()->id ?? '') }}',
        employees: @js($employees),
        q1_answer: 'NO',
        q2_answer: 'NO',
        q3_answer: 'NO',
        q4_answer: 'NO',
        q5_answer: 'NO',
        showVitals: false,

        get currentEmployee() {
            return this.employees.find(e => e.id == this.selectedEmpId) || {};
        }
     }">

    <!-- Alert Banner (Police line animation style from Thriveni Davai) -->
    <style>
        .input-mandatory {
            border-color: #ef4444 !important;
            background-color: #fff1f2 !important;
        }
    </style>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-6 md:p-8">
        
        <!-- Header: exact icon & typography from Thriveni -->
        <div class="flex items-center gap-4 mb-8">
            <div class="p-3 bg-red-600 rounded-2xl shadow-lg shadow-red-200 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                    <path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Fit To Work</h2>
                <p class="text-[12px] text-slate-400 font-bold uppercase tracking-[0.2em] mt-0.5">Assessment Mandiri Kesehatan & Kelelahan</p>
            </div>
        </div>

        <!-- Main Daily Form -->
        <form action="{{ route('fittowork.daily.store') }}" method="POST" id="ftw-daily-form" class="space-y-6">
            @csrf

            <!-- Form Grid: Transaction, NIK, Name, Position, Department, Site Code, Company Code, Date, Shift, Supervisor -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                
                <!-- Transaction -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Transaction</label>
                    <input type="text" name="transaction_no" value="{{ $transactionNo }}" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-500 cursor-not-allowed outline-none" readonly />
                </div>

                <!-- NIK -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">
                        <span>NIK <span class="text-red-500">*</span></span>
                    </label>
                    <select name="employee_id" x-model="selectedEmpId" required
                            class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-700 outline-none focus:border-red-500 transition-all">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->nik }} — {{ $emp->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Name (Auto-fill) -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Name</label>
                    <input type="text" :value="currentEmployee.name || ''" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-500 cursor-not-allowed outline-none" readonly />
                </div>

                <!-- Position (Auto-fill) -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Position</label>
                    <input type="text" :value="currentEmployee.position || ''" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-500 cursor-not-allowed outline-none" readonly />
                </div>

                <!-- Department (Auto-fill) -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Department</label>
                    <input type="text" :value="currentEmployee.department || ''" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-500 cursor-not-allowed outline-none" readonly />
                </div>

                <!-- Site Code (Auto-fill) -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Site Code</label>
                    <input type="text" value="STC" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-500 cursor-not-allowed outline-none" readonly />
                </div>

                <!-- Company Code -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Company Code</label>
                    <input type="text" value="TIM" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-500 cursor-not-allowed outline-none" readonly />
                </div>

                <!-- Date -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Date</label>
                    <input type="date" name="check_date" value="{{ $today }}" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-500 cursor-not-allowed outline-none" readonly />
                </div>

                <!-- Shift* -->
                <div class="form-control w-full">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">
                        <span>Shift <span class="text-red-500">*</span></span>
                    </label>
                    <select name="shift" required 
                            class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-700 outline-none focus:border-red-500 transition-all">
                        <option value="Shift 1" {{ $defaultShift === 'Shift 1' ? 'selected' : '' }}>Shift 1 (Day Shift)</option>
                        <option value="Shift 2" {{ $defaultShift === 'Shift 2' ? 'selected' : '' }}>Shift 2 (Night Shift)</option>
                    </select>
                </div>

                <!-- Supervisor* -->
                <div class="form-control w-full md:col-span-2 xl:col-span-3">
                    <label class="block text-[12px] font-black text-slate-400 uppercase tracking-widest mb-1.5">
                        <span>Supervisor <span class="text-red-500">*</span></span>
                    </label>
                    <select name="supervisor" required 
                            class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-700 outline-none focus:border-red-500 transition-all">
                        @foreach($supervisors as $spv)
                            <option value="{{ $spv }}">{{ $spv }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <!-- QUESTIONS 1 - 5 (Identical cards from Thriveni Fit To Work) -->
            <div class="space-y-4 pt-4">

                <!-- Question 1: Sleep Duration -->
                <div class="bg-white rounded-3xl border border-slate-200 hover:border-slate-300 shadow-xs transition-all p-6 md:p-8 flex flex-col md:flex-row md:items-center gap-6 group">
                    <div class="flex items-center gap-6 flex-1">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-sm font-black transition-all shrink-0 bg-slate-100 text-slate-400">
                            1
                        </div>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed max-w-xl">
                            Apakah Anda tidur/istirahat kurang dari 6 jam?
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="flex items-center bg-slate-100 p-1.5 rounded-2xl border border-slate-200">
                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q1_answer" value="NO" x-model="q1_answer" checked>
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-slate-800 peer-checked:text-white peer-checked:shadow-lg">
                                    TIDAK
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q1_answer" value="YES" x-model="q1_answer">
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:shadow-lg">
                                    YA
                                </div>
                            </label>
                        </div>

                        <div class="h-10 w-[1px] bg-slate-200 hidden sm:block"></div>

                        <div class="relative w-full sm:w-64" id="note_0">
                            <span class="text-red-500 text-[10px] absolute -top-5 left-2" x-show="q1_answer === 'YES'">* Wajib diisi</span>
                            <select name="q1_sleep" 
                                    class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-3.5 text-xs font-bold outline-none appearance-none focus:border-red-500 transition-all"
                                    :class="{'input-mandatory': q1_answer === 'YES'}">
                                <option value="">--Select--</option>
                                <option value="1 jam">1 jam</option>
                                <option value="2 jam">2 jam</option>
                                <option value="3 jam">3 jam</option>
                                <option value="4 jam">4 jam</option>
                                <option value="5 jam" selected>5 jam</option>
                                <option value="Tidak tidur">Tidak tidur</option>
                            </select>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Question 2: Medication -->
                <div class="bg-white rounded-3xl border border-slate-200 hover:border-slate-300 shadow-xs transition-all p-6 md:p-8 flex flex-col md:flex-row md:items-center gap-6 group">
                    <div class="flex items-center gap-6 flex-1">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-sm font-black transition-all shrink-0 bg-slate-100 text-slate-400">
                            2
                        </div>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed max-w-xl">
                            Apakah Anda sedang mengkonsumsi obat yang dapat menyebabkan kantuk?
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="flex items-center bg-slate-100 p-1.5 rounded-2xl border border-slate-200">
                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q2_answer" value="NO" x-model="q2_answer" checked>
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-slate-800 peer-checked:text-white peer-checked:shadow-lg">
                                    TIDAK
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q2_answer" value="YES" x-model="q2_answer">
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:shadow-lg">
                                    YA
                                </div>
                            </label>
                        </div>

                        <div class="h-10 w-[1px] bg-slate-200 hidden sm:block"></div>

                        <div class="relative w-full sm:w-64" id="note_1">
                            <span class="text-red-500 text-[10px] absolute -top-5 left-2" x-show="q2_answer === 'YES'">* Wajib diisi</span>
                            <input type="text" name="q2_notes" placeholder="Keterangan obat..."
                                   class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-3.5 text-xs font-bold outline-none focus:border-red-500 transition-all"
                                   :class="{'input-mandatory': q2_answer === 'YES'}" />
                        </div>
                    </div>
                </div>

                <!-- Question 3: Personal Problems -->
                <div class="bg-white rounded-3xl border border-slate-200 hover:border-slate-300 shadow-xs transition-all p-6 md:p-8 flex flex-col md:flex-row md:items-center gap-6 group">
                    <div class="flex items-center gap-6 flex-1">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-sm font-black transition-all shrink-0 bg-slate-100 text-slate-400">
                            3
                        </div>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed max-w-xl">
                            Apakah Anda Memiliki Masalah pribadi yang menganggu pekerjaan?
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="flex items-center bg-slate-100 p-1.5 rounded-2xl border border-slate-200">
                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q3_answer" value="NO" x-model="q3_answer" checked>
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-slate-800 peer-checked:text-white peer-checked:shadow-lg">
                                    TIDAK
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q3_answer" value="YES" x-model="q3_answer">
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:shadow-lg">
                                    YA
                                </div>
                            </label>
                        </div>

                        <div class="h-10 w-[1px] bg-slate-200 hidden sm:block"></div>

                        <div class="relative w-full sm:w-64" id="note_2">
                            <span class="text-red-500 text-[10px] absolute -top-5 left-2" x-show="q3_answer === 'YES'">* Wajib diisi</span>
                            <input type="text" name="q3_notes" placeholder="Keterangan..."
                                   class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-3.5 text-xs font-bold outline-none focus:border-red-500 transition-all"
                                   :class="{'input-mandatory': q3_answer === 'YES'}" />
                        </div>
                    </div>
                </div>

                <!-- Question 4: Under Ongoing Medical Treatment -->
                <div class="bg-white rounded-3xl border border-slate-200 hover:border-slate-300 shadow-xs transition-all p-6 md:p-8 flex flex-col md:flex-row md:items-center gap-6 group">
                    <div class="flex items-center gap-6 flex-1">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-sm font-black transition-all shrink-0 bg-slate-100 text-slate-400">
                            4
                        </div>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed max-w-xl">
                            Apakah Anda sedang dalam masa pengobatan?
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="flex items-center bg-slate-100 p-1.5 rounded-2xl border border-slate-200">
                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q4_answer" value="NO" x-model="q4_answer" checked>
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-slate-800 peer-checked:text-white peer-checked:shadow-lg">
                                    TIDAK
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q4_answer" value="YES" x-model="q4_answer">
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:shadow-lg">
                                    YA
                                </div>
                            </label>
                        </div>

                        <div class="h-10 w-[1px] bg-slate-200 hidden sm:block"></div>

                        <div class="relative w-full sm:w-64" id="note_3">
                            <span class="text-red-500 text-[10px] absolute -top-5 left-2" x-show="q4_answer === 'YES'">* Wajib diisi</span>
                            <input type="text" name="q4_notes" placeholder="Keterangan masa pengobatan..."
                                   class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-3.5 text-xs font-bold outline-none focus:border-red-500 transition-all"
                                   :class="{'input-mandatory': q4_answer === 'YES'}" />
                        </div>
                    </div>
                </div>

                <!-- Question 5: Fatigue -->
                <div class="bg-white rounded-3xl border border-slate-200 hover:border-slate-300 shadow-xs transition-all p-6 md:p-8 flex flex-col md:flex-row md:items-center gap-6 group">
                    <div class="flex items-center gap-6 flex-1">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-sm font-black transition-all shrink-0 bg-slate-100 text-slate-400">
                            5
                        </div>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed max-w-xl">
                            Apakah Anda merasa tidak siap untuk bekerja (fatigue)?
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="flex items-center bg-slate-100 p-1.5 rounded-2xl border border-slate-200">
                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q5_answer" value="NO" x-model="q5_answer" checked>
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-slate-800 peer-checked:text-white peer-checked:shadow-lg">
                                    TIDAK
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" class="hidden peer" name="q5_answer" value="YES" x-model="q5_answer">
                                <div class="px-8 py-2.5 rounded-xl text-[12px] font-black uppercase tracking-widest transition-all text-slate-400 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:shadow-lg">
                                    YA
                                </div>
                            </label>
                        </div>

                        <div class="h-10 w-[1px] bg-slate-200 hidden sm:block"></div>

                        <div class="relative w-full sm:w-64" id="note_4">
                            <span class="text-red-500 text-[10px] absolute -top-5 left-2" x-show="q5_answer === 'YES'">* Wajib diisi</span>
                            <input type="text" name="q5_notes" placeholder="Keterangan keluhan fisik / fatigue..."
                                   class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-3.5 text-xs font-bold outline-none focus:border-red-500 transition-all"
                                   :class="{'input-mandatory': q5_answer === 'YES'}" />
                        </div>
                    </div>
                </div>

            </div>

            <!-- Optional Medical Tensi Check (Collapsible) -->
            <div class="pt-2">
                <button type="button" @click="showVitals = !showVitals" class="text-xs font-bold text-slate-500 hover:text-slate-800 flex items-center space-x-1">
                    <span x-text="showVitals ? '− Sembunyikan Data Pemeriksaan Paramedis / Tensi' : '+ Tambah Pemeriksaan Tensi / Vital Sign (Opsional)'"></span>
                </button>

                <div x-show="showVitals" class="mt-4 p-5 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Tensi Sistolik (mmHg)</label>
                        <input type="number" name="blood_pressure_systolic" value="120" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 font-bold bg-white" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Tensi Diastolik (mmHg)</label>
                        <input type="number" name="blood_pressure_diastolic" value="80" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 font-bold bg-white" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Suhu Tubuh (°C)</label>
                        <input type="number" step="0.1" name="temperature" value="36.5" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 font-bold bg-white" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Denyut Nadi (bpm)</label>
                        <input type="number" name="pulse_rate" value="76" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 font-bold bg-white" />
                    </div>
                </div>
            </div>

            <!-- Pernyataan Kejujuran (Honesty Clause) - Exact code from Thriveni -->
            <div class="bg-slate-900 rounded-[2rem] p-8 md:p-10 my-8 border border-slate-800 shadow-2xl relative overflow-hidden group">
                <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#4f46e5 1px, transparent 1px); background-size: 30px 30px"></div>
                <div class="relative z-10 flex items-start gap-6">
                    <div class="p-3.5 bg-amber-500/20 rounded-[1.5rem] border border-amber-500/30 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-500">
                            <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-black text-white uppercase tracking-[0.2em] mb-2 text-justify">Pernyataan Kejujuran (Honesty Clause)</h4>
                        <p class="text-[12px] text-slate-400 font-medium leading-relaxed italic text-justify">
                            "Saya menyatakan dengan sejujur-jujurnya bahwa data yang saya inputkan adalah benar adanya sesuai kondisi fisik saya saat ini. Saya memahami bahwa bekerja dalam kondisi tidak fit dapat membahayakan diri sendiri dan rekan kerja saya di area operasional saya."
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons: Save & Cancel -->
            <div class="flex flex-wrap items-center gap-4 pt-2">
                <button type="submit" 
                        class="flex items-center gap-3 px-16 py-5 bg-red-600 text-white rounded-full text-[11px] font-black uppercase tracking-widest hover:bg-red-700 shadow-2xl shadow-red-500/30 transition-all hover:scale-105 active:scale-95 group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="group-hover:animate-bounce">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v13a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Save
                </button>

                <a href="{{ route('fittowork.index') }}" 
                   class="flex items-center gap-3 px-12 py-5 bg-white text-slate-800 border-2 border-slate-200 rounded-full text-[11px] font-black uppercase tracking-widest hover:bg-slate-50 transition-all shadow-xl active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>
                    </svg>
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>
@endsection
