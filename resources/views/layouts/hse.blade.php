<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fit to Work') - HSE PT Thriveni Indo Mining</title>
    <!-- Tailwind CSS Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Chart.js CDN for Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- SweetAlert2 CDN matching Thriveni Davai -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.3/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.3/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; color: black !important; }
        }
        /* Custom scrollbar matching Davai sidebar screenshot */
        .custom-sidebar-scroll::-webkit-scrollbar {
            width: 7px;
        }
        .custom-sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-sidebar-scroll::-webkit-scrollbar-thumb {
            background: #64748b;
            border-radius: 9999px;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen flex flex-col" 
      x-data="{ 
        sidebarOpen: false, 
        hseOpen: true, 
        operationOpen: true, 
        ftwSubOpen: true,
        masterFtwOpen: true,
        internalOpen: false, 
        sapOpen: false, 
        masterOpen: true,
        inductionOpen: false 
      }">

    <!-- Top Navigation Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 no-print shadow-xs">
        <div class="px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <div class="flex items-center space-x-3">
                <!-- Mobile sidebar toggle -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <a href="{{ route('fittowork.index') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-md shadow-emerald-600/20">
                        <!-- Safety Helmet Icon -->
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.98.97 4.29L1 20h22l-1.97-3.71c.61-1.31.97-2.75.97-4.29 0-5.52-4.48-10-10-10zm-1 3.08c0-.6.4-1.08 1-1.08s1 .48 1 1.08V8h-2V5.08zM4 12c0-4.08 3.06-7.44 7-7.93V8h2V4.07c3.94.49 7 3.85 7 7.93 0 1.25-.31 2.42-.83 3.47L17.7 18H6.3l-1.47-2.53C4.31 14.42 4 13.25 4 12z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-lg text-slate-900 tracking-tight">Fit to Work</span>
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">HSE K3 Tambang</span>
                        </div>
                        <span class="text-xs text-slate-500 font-medium">PT Thriveni Indo Mining • Satui Project</span>
                    </div>
                </a>
            </div>

            <!-- Quick Navigation & Admin Panel -->
            <div class="flex items-center space-x-2 sm:space-x-4">
                <div class="hidden md:flex items-center space-x-1 text-xs text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse mr-1"></span>
                    <span>Date: <strong>{{ date('d M Y') }}</strong></span>
                    <span class="mx-1">•</span>
                    <span>Shift: <strong>{{ (date('H') >= 6 && date('H') < 18) ? 'Shift 1' : 'Shift 2' }}</strong></span>
                </div>

                <a href="{{ route('fittowork.daily') }}" class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-semibold rounded-lg text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition-all duration-150">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Check-In Harian</span>
                </a>

                <a href="{{ url('/admin') }}" class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-semibold rounded-lg text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-300 transition-all duration-150" title="Buka Panel Filament">
                    <svg class="w-4 h-4 mr-1.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Filament Panel</span>
                </a>
            </div>
        </div>
    </header>

    <div class="flex-1 flex overflow-hidden">
        
        <!-- SIDEBAR: EXACT REPLICATION OF USER'S SCREENSHOT + ADDED FITTOWORK MENU -->
        <aside class="w-64 sm:w-72 bg-white border-r border-slate-200 shrink-0 no-print overflow-y-auto custom-sidebar-scroll relative"
               :class="{'block fixed inset-y-0 left-0 z-50 shadow-2xl': sidebarOpen, 'hidden lg:block': !sidebarOpen}">
            
            <div class="p-4 border-b border-slate-100 flex items-center justify-between lg:hidden">
                <span class="font-bold text-slate-800">Menu Navigasi HSE</span>
                <button @click="sidebarOpen = false" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Menu Content exactly as shown in screenshot -->
            <div class="py-3 px-3 space-y-1 font-sans">

                <!-- 1. HSE Top Item (Green Hardhat + Bold Text + Chevron Up) -->
                <div>
                    <button @click="hseOpen = !hseOpen" 
                            class="w-full flex items-center justify-between px-3 py-2 text-slate-900 font-bold hover:bg-slate-50 transition-colors rounded-xl text-left">
                        <div class="flex items-center space-x-3">
                            <!-- Green Safety Helmet Icon (Identical to screenshot) -->
                            <div class="w-6 h-6 flex items-center justify-center text-emerald-600 shrink-0">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.98.97 4.29L1 20h22l-1.97-3.71c.61-1.31.97-2.75.97-4.29 0-5.52-4.48-10-10-10zm-1 3.08c0-.6.4-1.08 1-1.08s1 .48 1 1.08V8h-2V5.08zM4 12c0-4.08 3.06-7.44 7-7.93V8h2V4.07c3.94.49 7 3.85 7 7.93 0 1.25-.31 2.42-.83 3.47L17.7 18H6.3l-1.47-2.53C4.31 14.42 4 13.25 4 12z"/>
                                </svg>
                            </div>
                            <span class="text-base font-extrabold text-slate-900 tracking-tight">HSE</span>
                        </div>
                        <!-- Chevron toggle (up when open) -->
                        <svg class="w-4 h-4 text-slate-800 transition-transform duration-200 shrink-0" 
                             :class="{'rotate-180': !hseOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path>
                        </svg>
                    </button>

                    <!-- HSE Submenus Container -->
                    <div x-show="hseOpen" class="mt-1 space-y-1 relative">
                        
                        <!-- Left indicator line as seen in screenshot -->
                        <div class="absolute left-0 top-3 bottom-12 w-0.5 bg-slate-200/80 rounded-full"></div>

                        <!-- 2. Operation (Highlighted rounded gray pill matching screenshot) -->
                        <div class="pl-2">
                            <div class="bg-slate-100/80 rounded-2xl p-1.5 transition-all">
                                <button @click="operationOpen = !operationOpen" 
                                        class="w-full flex items-center justify-between px-3 py-2 text-slate-900 font-bold hover:bg-slate-200/50 rounded-xl transition-colors text-left">
                                    <div class="flex items-center space-x-3">
                                        <!-- Green Checklist Icon matching screenshot -->
                                        <div class="w-5 h-5 flex items-center justify-center text-emerald-600 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-extrabold text-slate-900">Operation</span>
                                    </div>
                                    <!-- Chevron down matching screenshot -->
                                    <svg class="w-4 h-4 text-slate-800 transition-transform duration-200 shrink-0" 
                                         :class="{'rotate-180': !operationOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <!-- Items inside Operation -->
                                <div x-show="operationOpen" class="mt-1 space-y-1 pl-4 pr-1">
                                    
                                    <!-- 2.1 Daily Activity (Green gear icon matching screenshot) -->
                                    <a href="{{ route('fittowork.index') }}" 
                                       class="flex items-center space-x-3 px-3 py-2 rounded-xl text-slate-700 hover:text-slate-900 hover:bg-white/80 transition-colors text-left group">
                                        <!-- Green Gear Icon -->
                                        <div class="w-5 h-5 flex items-center justify-center text-emerald-600 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-semibold text-slate-800">Daily Activity</span>
                                    </a>

                                    <!-- 2.2 FIT TO WORK (THE NEWLY ADDED MENU ITEM) -->
                                    <div class="mt-0.5">
                                        <div class="flex items-center justify-between rounded-xl px-3 py-2 {{ request()->is('fittowork*') || request()->is('dashboard/fittowork*') ? 'bg-white shadow-xs' : 'hover:bg-white/80' }}">
                                            <a href="{{ route('fittowork.index') }}" class="flex items-center space-x-3 flex-1 text-left">
                                                <!-- Green Heart Pulse Icon for Fit to Work -->
                                                <div class="w-5 h-5 flex items-center justify-center text-emerald-600 shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                                    </svg>
                                                </div>
                                                <span class="text-sm font-bold text-slate-900">Fit to work</span>
                                            </a>
                                            <button @click="ftwSubOpen = !ftwSubOpen" class="text-slate-400 hover:text-slate-600 p-0.5">
                                                <svg class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': !ftwSubOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                            </button>
                                        </div>

                                        <!-- Sub-links for Fit to Work -->
                                        <div x-show="ftwSubOpen" class="mt-1 space-y-1 pl-9 pr-1 text-xs">
                                            <!-- Daily form: https://thriveni.co.id/fittowork/daily -->
                                            <a href="{{ route('fittowork.daily') }}" 
                                               class="block px-2.5 py-1.5 rounded-lg font-semibold {{ request()->is('fittowork/daily') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                                                &bull; Daily Assessment Form
                                            </a>
                                            <!-- Overview: http://localhost:8000/fittowork -->
                                            <a href="{{ route('fittowork.index') }}" 
                                               class="block px-2.5 py-1.5 rounded-lg font-semibold {{ request()->is('fittowork') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                                                &bull; Daftar Pemeriksaan
                                            </a>
                                            <!-- Dashboard: http://localhost:8000/dashboard/fittowork?year=2026 -->
                                            <a href="{{ route('fittowork.dashboard', ['year' => 2026]) }}" 
                                               class="block px-2.5 py-1.5 rounded-lg font-semibold {{ request()->is('dashboard/fittowork*') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                                                &bull; Dashboard 2026
                                            </a>
                                            <!-- Report: http://localhost:8000/fittowork/report -->
                                            <a href="{{ route('fittowork.report') }}" 
                                               class="block px-2.5 py-1.5 rounded-lg font-semibold {{ request()->is('fittowork/report*') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                                                &bull; Laporan Kepatuhan
                                            </a>
                                            <!-- Master Fit to Work -->
                                            <a href="{{ route('fittowork.master.index') }}" 
                                               class="block px-2.5 py-1.5 rounded-lg font-semibold {{ request()->is('fittowork/master*') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                                                &bull; Master Fit to Work
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- 3. Internal (Focus frame with people icon matching screenshot) -->
                        <div class="pl-2">
                            <button @click="internalOpen = !internalOpen" 
                                    class="w-full flex items-center justify-between px-3 py-2 text-slate-800 font-bold hover:bg-slate-50 rounded-xl transition-colors text-left">
                                <div class="flex items-center space-x-3">
                                    <!-- Focus frame with people icon identical to screenshot -->
                                    <div class="w-5 h-5 flex items-center justify-center text-emerald-600 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <!-- Focus corners -->
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 7V5a2 2 0 012-2h2m10 0h2a2 2 0 012 2v2m0 10v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2"></path>
                                            <!-- Team silhouettes inside -->
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a2 2 0 100-4 2 2 0 000 4zm-4 7a4 4 0 018 0H8z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-extrabold text-slate-900">Internal</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-800 transition-transform duration-200 shrink-0" 
                                     :class="{'rotate-180': internalOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- 4. SAP (Green Safety Helmet Icon matching screenshot) -->
                        <div class="pl-2">
                            <button @click="sapOpen = !sapOpen" 
                                    class="w-full flex items-center justify-between px-3 py-2 text-slate-800 font-bold hover:bg-slate-50 rounded-xl transition-colors text-left">
                                <div class="flex items-center space-x-3">
                                    <!-- Green Hardhat Icon -->
                                    <div class="w-5 h-5 flex items-center justify-center text-emerald-600 shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.98.97 4.29L1 20h22l-1.97-3.71c.61-1.31.97-2.75.97-4.29 0-5.52-4.48-10-10-10zm-1 3.08c0-.6.4-1.08 1-1.08s1 .48 1 1.08V8h-2V5.08zM4 12c0-4.08 3.06-7.44 7-7.93V8h2V4.07c3.94.49 7 3.85 7 7.93 0 1.25-.31 2.42-.83 3.47L17.7 18H6.3l-1.47-2.53C4.31 14.42 4 13.25 4 12z"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-extrabold text-slate-900">SAP</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-800 transition-transform duration-200 shrink-0" 
                                     :class="{'rotate-180': sapOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- 5. Master (Green Crown Icon matching screenshot) -->
                        <div class="pl-2">
                            <button @click="masterOpen = !masterOpen" 
                                    class="w-full flex items-center justify-between px-3 py-2 text-slate-800 font-bold hover:bg-slate-50 rounded-xl transition-colors text-left">
                                <div class="flex items-center space-x-3">
                                    <!-- Green Crown Icon identical to screenshot -->
                                    <div class="w-5 h-5 flex items-center justify-center text-emerald-600 shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .55-.45 1-1 1H6c-.55 0-1-.45-1-1s.45-1 1-1h12c.55 0 1 .45 1 1z"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-extrabold text-slate-900">Master</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-800 transition-transform duration-200 shrink-0" 
                                     :class="{'rotate-180': masterOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="masterOpen" class="mt-1 space-y-1 pl-9 pr-1 text-xs">
                                <!-- Fit to Work Master Group -->
                                <div class="py-1">
                                    <div class="flex items-center justify-between text-slate-700 font-bold hover:text-emerald-700 cursor-pointer mb-1" @click="masterFtwOpen = !masterFtwOpen">
                                        <span class="flex items-center space-x-1">
                                            <span class="text-emerald-600 font-black">&bull;</span>
                                            <span>Fit to Work Master</span>
                                        </span>
                                        <svg class="w-3 h-3 transition-transform text-slate-400" :class="{'rotate-180': masterFtwOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                    <div x-show="masterFtwOpen" class="pl-3 space-y-1 border-l border-emerald-200/80 my-1">
                                        <a href="{{ route('fittowork.master.index') }}" class="block px-2 py-1 rounded-md text-[11px] {{ request()->is('fittowork/master') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium' }}">
                                            Overview Master
                                        </a>
                                        <a href="{{ route('fittowork.master.questions') }}" class="block px-2 py-1 rounded-md text-[11px] {{ request()->is('fittowork/master/questions*') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium' }}">
                                            Pertanyaan Assessment
                                        </a>
                                        <a href="{{ route('fittowork.master.next-actions') }}" class="block px-2 py-1 rounded-md text-[11px] {{ request()->is('fittowork/master/next-actions*') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium' }}">
                                            Tindak Lanjut (Next Action)
                                        </a>
                                        <a href="{{ route('fittowork.master.supervisors') }}" class="block px-2 py-1 rounded-md text-[11px] {{ request()->is('fittowork/master/supervisors*') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium' }}">
                                            Pengawas & Paramedis
                                        </a>
                                        <a href="{{ route('fittowork.master.criteria') }}" class="block px-2 py-1 rounded-md text-[11px] {{ request()->is('fittowork/master/criteria*') ? 'text-emerald-700 bg-emerald-50 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium' }}">
                                            Parameter Kebugaran
                                        </a>
                                    </div>
                                </div>

                                <a href="{{ url('/admin/employees') }}" class="block px-2.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium">
                                    &bull; Data Pekerja (Employee)
                                </a>
                                <a href="{{ url('/admin') }}" class="block px-2.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium">
                                    &bull; Master Departemen
                                </a>
                            </div>
                        </div>

                        <!-- 6. IKP (Green Gear Icon, No Chevron matching screenshot) -->
                        <div class="pl-2">
                            <a href="#" class="w-full flex items-center px-3 py-2 text-slate-800 font-bold hover:bg-slate-50 rounded-xl transition-colors text-left">
                                <div class="flex items-center space-x-3">
                                    <!-- Green Gear Icon identical to screenshot -->
                                    <div class="w-5 h-5 flex items-center justify-center text-emerald-600 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-extrabold text-slate-900">IKP</span>
                                </div>
                            </a>
                        </div>

                        <!-- 7. Induction (Green ID Card / Zipper Badge Icon matching screenshot) -->
                        <div class="pl-2">
                            <button @click="inductionOpen = !inductionOpen" 
                                    class="w-full flex items-center justify-between px-3 py-2 text-slate-800 font-bold hover:bg-slate-50 rounded-xl transition-colors text-left">
                                <div class="flex items-center space-x-3">
                                    <!-- Green ID Badge / Zipper Icon identical to screenshot -->
                                    <div class="w-5 h-5 flex items-center justify-center text-emerald-600 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2H9.17A3.001 3.001 0 0112 14z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-extrabold text-slate-900">Induction</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-800 transition-transform duration-200 shrink-0" 
                                     :class="{'rotate-180': inductionOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Filament Admin CMS Quick Link -->
                <div class="pt-6 mt-6 border-t border-slate-200">
                    <span class="px-3 text-[11px] font-bold uppercase text-slate-400 tracking-wider">Backoffice Admin</span>
                    <a href="{{ url('/admin') }}" class="mt-2 flex items-center space-x-3 px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-100 transition-colors">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                        <span class="text-xs font-bold text-slate-700">Filament Backoffice</span>
                    </a>
                </div>

            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 bg-slate-50">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-xs">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start justify-between shadow-xs">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <ul class="text-sm font-medium list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-3 px-6 text-center text-xs text-slate-500 no-print">
        <p>&copy; 2026 PT Thriveni Indo Mining — Departemen HSE & K3 Pertambangan. Sistem Kebugaran Kerja Terpadu (Fit to Work).</p>
    </footer>

    @stack('scripts')
</body>
</html>
