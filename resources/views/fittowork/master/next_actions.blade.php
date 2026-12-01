@extends('layouts.hse')

@section('title', 'Master Tindak Lanjut (Next Action) - HSE Fit to Work')

@section('content')
<div class="space-y-6" x-data="{
    modalOpen: false,
    editMode: false,
    formAction: '{{ route('fittowork.master.next-actions.store') }}',
    formData: {
        id: '',
        action_code: '',
        action_name: '',
        action_type: 'REST',
        severity_trigger: 'ALL',
        target_role: 'Paramedic Site HSE',
        description: '',
        duration_minutes: 30,
        sort_order: 1,
        is_active: true
    },
    openCreate() {
        this.editMode = false;
        this.formAction = '{{ route('fittowork.master.next-actions.store') }}';
        this.formData = {
            id: '',
            action_code: 'ACT-0' + ({{ $actions->count() }} + 1),
            action_name: '',
            action_type: 'REST',
            severity_trigger: 'ALL',
            target_role: 'Paramedic Site HSE',
            description: '',
            duration_minutes: 30,
            sort_order: {{ $actions->count() + 1 }},
            is_active: true
        };
        this.modalOpen = true;
    },
    openEdit(item) {
        this.editMode = true;
        this.formAction = '/fittowork/master/next-actions/' + item.id;
        this.formData = {
            id: item.id,
            action_code: item.action_code,
            action_name: item.action_name,
            action_type: item.action_type,
            severity_trigger: item.severity_trigger,
            target_role: item.target_role,
            description: item.description || '',
            duration_minutes: item.duration_minutes || 30,
            sort_order: item.sort_order,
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
                <span class="text-slate-800">Tindak Lanjut (Next Action)</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Master Tindak Lanjut (Next Action)</h1>
            <p class="text-xs text-slate-500 font-medium">SOP tindakan medis dan pengawas bagi pekerja berkondisi Unfit atau Fit dengan Catatan.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('fittowork.master.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                &larr; Kembali
            </a>
            <button @click="openCreate()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition-all flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Tindak Lanjut</span>
            </button>
        </div>
    </div>

    <!-- Next Actions Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-sm text-slate-800 uppercase tracking-wider">Daftar Tindak Lanjut ({{ $actions->count() }})</h3>
            <span class="text-xs text-slate-400 font-bold">Standard Operating Procedure (SOP) K3</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 font-black uppercase text-[11px] tracking-wider border-b border-slate-200/80">
                        <th class="py-3.5 px-4 text-center w-16">No</th>
                        <th class="py-3.5 px-4 w-32">Kode Aksi</th>
                        <th class="py-3.5 px-4">Nama Tindak Lanjut & Keterangan</th>
                        <th class="py-3.5 px-4 w-36">Tipe Tindakan</th>
                        <th class="py-3.5 px-4 w-36">PIC / Target Role</th>
                        <th class="py-3.5 px-4 w-28">Trigger</th>
                        <th class="py-3.5 px-4 text-center w-24">Status</th>
                        <th class="py-3.5 px-4 text-right w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($actions as $act)
                        <tr class="hover:bg-slate-50/60 transition-colors {{ !$act->is_active ? 'opacity-60 bg-slate-50/40' : '' }}">
                            <td class="py-4 px-4 text-center font-bold text-slate-400">{{ $act->sort_order }}</td>
                            <td class="py-4 px-4 font-black text-slate-800">{{ $act->action_code }}</td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900 text-sm">{{ $act->action_name }}</p>
                                @if($act->description)
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $act->description }}</p>
                                @endif
                                @if($act->duration_minutes)
                                    <span class="inline-block mt-1 text-[10px] font-bold text-slate-400">Durasi estimasi: {{ $act->duration_minutes }} menit</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $act->action_type }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-bold text-slate-700">{{ $act->target_role }}</span>
                            </td>
                            <td class="py-4 px-4">
                                @if($act->severity_trigger === 'UNFIT')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">UNFIT</span>
                                @elseif($act->severity_trigger === 'FIT_WITH_NOTE')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">WITH NOTE</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-100 text-blue-800">SEMUA STATUS</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <form action="{{ route('fittowork.master.next-actions.toggle', $act->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cursor-pointer" title="Klik untuk ubah status">
                                        @if($act->is_active)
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
                                    <button @click="openEdit({{ json_encode($act) }})" class="p-1.5 text-slate-600 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('fittowork.master.next-actions.delete', $act->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tindak lanjut ini?');">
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
                            <td colspan="8" class="py-8 text-center text-slate-400">Belum ada data tindak lanjut.</td>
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
                    <h3 class="text-lg font-black text-slate-900" x-text="editMode ? 'Edit Tindak Lanjut' : 'Tambah Tindak Lanjut Baru'"></h3>
                    <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="formAction" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kode Aksi</label>
                            <input type="text" name="action_code" x-model="formData.action_code" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Aksi</label>
                            <select name="action_type" x-model="formData.action_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none">
                                <option value="REST">REST (Istirahat Posko)</option>
                                <option value="MEDICAL_CHECK">MEDICAL_CHECK (Periksa Dokter)</option>
                                <option value="REFERRAL">REFERRAL (Rujuk RS/Faskes)</option>
                                <option value="REASSIGNMENT">REASSIGNMENT (Ganti Driver)</option>
                                <option value="COUNSELING">COUNSELING (Konseling)</option>
                                <option value="MONITORING">MONITORING (Pengawasan)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. Urut</label>
                            <input type="number" name="sort_order" x-model="formData.sort_order" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Tindak Lanjut *</label>
                        <input type="text" name="action_name" x-model="formData.action_name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="Contoh: Istirahat 30 Menit di Ruang Medis" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Trigger Kondisi</label>
                            <select name="severity_trigger" x-model="formData.severity_trigger" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none">
                                <option value="ALL">ALL (Semua Status)</option>
                                <option value="UNFIT">UNFIT (Hanya untuk Tidak Layak)</option>
                                <option value="FIT_WITH_NOTE">FIT_WITH_NOTE (Layak dengan Catatan)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Estimasi Durasi (Menit)</label>
                            <input type="number" name="duration_minutes" x-model="formData.duration_minutes" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">PIC / Target Role Yang Bertanggung Jawab *</label>
                        <input type="text" name="target_role" x-model="formData.target_role" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="Contoh: Paramedic Site / Pit Supervisor" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi & Prosedur Tindakan</label>
                        <textarea name="description" x-model="formData.description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-500 outline-none" placeholder="Instruksi dan alur tindak lanjut SOP..."></textarea>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center space-x-2 text-xs font-bold text-slate-700 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" x-model="formData.is_active" class="rounded text-emerald-600 focus:ring-emerald-500">
                            <span>Aktifkan Tindak Lanjut</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                        <button type="button" @click="modalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition-all">
                            Simpan Tindak Lanjut
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
