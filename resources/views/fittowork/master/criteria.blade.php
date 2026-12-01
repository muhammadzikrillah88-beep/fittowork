@extends('layouts.hse')

@section('title', 'Master Parameter & Kriteria Kebugaran - HSE Fit to Work')

@section('content')
<div class="space-y-6" x-data="{
    modalOpen: false,
    editMode: false,
    formAction: '{{ route('fittowork.master.criteria.store') }}',
    formData: {
        id: '',
        criteria_code: '',
        name: '',
        category: 'Tekanan Darah',
        normal_min: '',
        normal_max: '',
        warning_min: '',
        warning_max: '',
        unfit_threshold: '',
        unit: 'mmHg',
        action_guideline: '',
        is_active: true
    },
    openCreate() {
        this.editMode = false;
        this.formAction = '{{ route('fittowork.master.criteria.store') }}';
        this.formData = {
            id: '',
            criteria_code: 'CRIT-' + ({{ $criteria->count() }} + 1),
            name: '',
            category: 'Tekanan Darah',
            normal_min: '',
            normal_max: '',
            warning_min: '',
            warning_max: '',
            unfit_threshold: '',
            unit: 'mmHg',
            action_guideline: '',
            is_active: true
        };
        this.modalOpen = true;
    },
    openEdit(item) {
        this.editMode = true;
        this.formAction = '/fittowork/master/criteria/' + item.id;
        this.formData = {
            id: item.id,
            criteria_code: item.criteria_code,
            name: item.name,
            category: item.category,
            normal_min: item.normal_min,
            normal_max: item.normal_max,
            warning_min: item.warning_min,
            warning_max: item.warning_max,
            unfit_threshold: item.unfit_threshold || '',
            unit: item.unit || '',
            action_guideline: item.action_guideline || '',
            is_active: Boolean(item.is_active)
        };
        this.modalOpen = true;
    }
}">

    <!-- Top Breadcrumb & Actions -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs text-slate-500 font-bold mb-1">
                <a href="{{ route('fittowork.master.index') }}" class="hover:text-emerald-600">Master Fit to Work</a>
                <span>&bull;</span>
                <span class="text-slate-800">Parameter & Kriteria Kebugaran</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Master Parameter Kebugaran</h1>
            <p class="text-xs text-slate-500 font-medium">Batas ambang medis (Normal, Warning / Note, Unfit) untuk tensi darah, istirahat, suhu, dan nadi.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('fittowork.master.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                &larr; Kembali
            </a>
            <button @click="openCreate()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition-all flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Parameter</span>
            </button>
        </div>
    </div>

    <!-- Criteria Cards & Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-sm text-slate-800 uppercase tracking-wider">Standar Ambang Batas K3 ({{ $criteria->count() }})</h3>
            <span class="text-xs text-slate-400 font-bold">Occupational Health & Mining Safety Protocol</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 font-black uppercase text-[11px] tracking-wider border-b border-slate-200/80">
                        <th class="py-3.5 px-4 w-32">Kode</th>
                        <th class="py-3.5 px-4">Nama Parameter & Kategori</th>
                        <th class="py-3.5 px-4 text-center w-36">Batas Normal</th>
                        <th class="py-3.5 px-4 text-center w-36">Warning / Catatan</th>
                        <th class="py-3.5 px-4 w-52">Ambang Batas UNFIT</th>
                        <th class="py-3.5 px-4 text-center w-24">Status</th>
                        <th class="py-3.5 px-4 text-right w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($criteria as $c)
                        <tr class="hover:bg-slate-50/60 transition-colors {{ !$c->is_active ? 'opacity-60 bg-slate-50/40' : '' }}">
                            <td class="py-4 px-4 font-black text-slate-800">{{ $c->criteria_code }}</td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900 text-sm">{{ $c->name }}</p>
                                <span class="inline-block mt-0.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $c->category }}</span>
                                @if($c->action_guideline)
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $c->action_guideline }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $c->normal_min }} - {{ $c->normal_max }} {{ $c->unit }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if($c->warning_min !== null)
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ $c->warning_min }} - {{ $c->warning_max }} {{ $c->unit }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-rose-50 text-rose-700 border border-rose-200">
                                    {{ $c->unfit_threshold ?? 'Sesuai SOP' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <form action="{{ route('fittowork.master.criteria.toggle', $c->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cursor-pointer" title="Klik untuk ubah status">
                                        @if($c->is_active)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-200 text-slate-600">
                                                Non-aktif
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button @click="openEdit({{ json_encode($c) }})" class="p-1.5 text-slate-600 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('fittowork.master.criteria.delete', $c->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus parameter ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada data parameter kebugaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create / Edit Modal -->
    <div x-show="modalOpen" x-cloak @keydown.escape.window="modalOpen = false" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] transition-opacity" aria-hidden="true" @click="modalOpen = false"></div>

        <!-- Centered Modal Container -->
        <div class="relative z-10 flex min-h-screen items-center justify-center p-4" @click.self="modalOpen = false">
            <div class="relative w-full max-w-xl p-6 my-8 overflow-hidden text-left bg-white shadow-2xl rounded-3xl border border-slate-200">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="text-lg font-black text-slate-900" x-text="editMode ? 'Edit Parameter Kebugaran' : 'Tambah Parameter Baru'"></h3>
                    <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="formAction" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kode Parameter</label>
                            <input type="text" name="criteria_code" x-model="formData.criteria_code" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                            <input type="text" name="category" x-model="formData.category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="Tekanan Darah, Tidur, dll" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Parameter *</label>
                            <input type="text" name="name" x-model="formData.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="Tekanan Darah Sistolik" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Satuan (Unit)</label>
                            <input type="text" name="unit" x-model="formData.unit" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="mmHg, Jam, °C, bpm" />
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <span class="block text-[11px] font-black text-slate-500 uppercase tracking-wider">Rentang Nilai Ambang</span>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Batas Normal Min</label>
                                <input type="number" step="0.1" name="normal_min" x-model="formData.normal_min" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white" />
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Batas Normal Max</label>
                                <input type="number" step="0.1" name="normal_max" x-model="formData.normal_max" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Warning Min</label>
                                <input type="number" step="0.1" name="warning_min" x-model="formData.warning_min" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white" />
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Warning Max</label>
                                <input type="number" step="0.1" name="warning_max" x-model="formData.warning_max" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white" />
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kriteria Nilai UNFIT (Tidak Layak Kerja)</label>
                        <input type="text" name="unfit_threshold" x-model="formData.unfit_threshold" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="Contoh: >= 160 mmHg atau <= 3 Jam" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Panduan Tindakan SOP Medis</label>
                        <textarea name="action_guideline" x-model="formData.action_guideline" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-500 outline-none" placeholder="Prosedur saat nilai melewati batas..."></textarea>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center space-x-2 text-xs font-bold text-slate-700 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" x-model="formData.is_active" class="rounded text-emerald-600 focus:ring-emerald-500">
                            <span>Status Aktif</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                        <button type="button" @click="modalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition-all">
                            Simpan Parameter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
