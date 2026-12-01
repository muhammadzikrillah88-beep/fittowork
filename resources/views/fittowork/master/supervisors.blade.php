@extends('layouts.hse')

@section('title', 'Master Pengawas & Paramedis - HSE Fit to Work')

@section('content')
<div class="space-y-6" x-data="{
    modalOpen: false,
    editMode: false,
    formAction: '{{ route('fittowork.master.supervisors.store') }}',
    formData: {
        id: '',
        nik: '',
        name: '',
        position: '',
        department: 'Mining Operation',
        phone: '',
        email: '',
        site_code: 'STC',
        company_code: 'TIM',
        is_active: true
    },
    openCreate() {
        this.editMode = false;
        this.formAction = '{{ route('fittowork.master.supervisors.store') }}';
        this.formData = {
            id: '',
            nik: 'SPV-00' + ({{ $supervisors->count() }} + 1),
            name: '',
            position: '',
            department: 'Mining Operation',
            phone: '',
            email: '',
            site_code: 'STC',
            company_code: 'TIM',
            is_active: true
        };
        this.modalOpen = true;
    },
    openEdit(item) {
        this.editMode = true;
        this.formAction = '/fittowork/master/supervisors/' + item.id;
        this.formData = {
            id: item.id,
            nik: item.nik || '',
            name: item.name,
            position: item.position,
            department: item.department,
            phone: item.phone || '',
            email: item.email || '',
            site_code: item.site_code,
            company_code: item.company_code,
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
                <span class="text-slate-800">Pengawas & Paramedis</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Master Pengawas & Paramedis</h1>
            <p class="text-xs text-slate-500 font-medium">Daftar Supervisor, Safety Officer, dan Paramedis yang tampil pada formulir verifikasi Fit to Work.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('fittowork.master.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                &larr; Kembali
            </a>
            <button @click="openCreate()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition-all flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Pengawas</span>
            </button>
        </div>
    </div>

    <!-- Supervisors Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-sm text-slate-800 uppercase tracking-wider">Daftar Pengawas & Paramedis ({{ $supervisors->count() }})</h3>
            <span class="text-xs text-slate-400 font-bold">PT Thriveni Indo Mining &bull; Satui</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 font-black uppercase text-[11px] tracking-wider border-b border-slate-200/80">
                        <th class="py-3.5 px-4 w-24">NIK</th>
                        <th class="py-3.5 px-4">Nama Lengkap & Jabatan</th>
                        <th class="py-3.5 px-4 w-44">Departemen</th>
                        <th class="py-3.5 px-4 w-36">Kontak / HP</th>
                        <th class="py-3.5 px-4 w-24">Site / Co</th>
                        <th class="py-3.5 px-4 text-center w-24">Status</th>
                        <th class="py-3.5 px-4 text-right w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($supervisors as $spv)
                        <tr class="hover:bg-slate-50/60 transition-colors {{ !$spv->is_active ? 'opacity-60 bg-slate-50/40' : '' }}">
                            <td class="py-4 px-4 font-black text-slate-800">{{ $spv->nik ?? '-' }}</td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900 text-sm">{{ $spv->name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $spv->position }}</p>
                                @if($spv->email)
                                    <p class="text-[10px] text-slate-400">{{ $spv->email }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $spv->department }}
                                </span>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-600">
                                {{ $spv->phone ?? '-' }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $spv->site_code }} &bull; {{ $spv->company_code }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <form action="{{ route('fittowork.master.supervisors.toggle', $spv->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cursor-pointer" title="Klik untuk ubah status">
                                        @if($spv->is_active)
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
                                    <button @click="openEdit({{ json_encode($spv) }})" class="p-1.5 text-slate-600 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('fittowork.master.supervisors.delete', $spv->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pengawas ini?');">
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
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada data supervisor / pengawas.</td>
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
                    <h3 class="text-lg font-black text-slate-900" x-text="editMode ? 'Edit Pengawas / Paramedis' : 'Tambah Pengawas / Paramedis'"></h3>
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
                            <label class="block text-xs font-bold text-slate-700 mb-1">NIK Pengawas / Medic</label>
                            <input type="text" name="nik" x-model="formData.nik" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="SPV-001" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap & Gelar *</label>
                            <input type="text" name="name" x-model="formData.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="Contoh: Budi Santoso" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan (Position) *</label>
                            <input type="text" name="position" x-model="formData.position" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" placeholder="Pit Supervisor Mining" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Departemen *</label>
                            <select name="department" x-model="formData.department" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none">
                                <option value="Mining Operation">Mining Operation</option>
                                <option value="HSE & Safety">HSE & Safety</option>
                                <option value="HSE & Medical">HSE & Medical</option>
                                <option value="Plant & Workshop">Plant & Workshop</option>
                                <option value="Hauling & Logistic">Hauling & Logistic</option>
                                <option value="Pit Engineering">Pit Engineering</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. HP / WhatsApp</label>
                            <input type="text" name="phone" x-model="formData.phone" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-500 outline-none" placeholder="081234567818" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Perusahaan</label>
                            <input type="email" name="email" x-model="formData.email" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-500 outline-none" placeholder="nama@thriveni.co.id" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Site Code</label>
                            <input type="text" name="site_code" x-model="formData.site_code" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Company Code</label>
                            <input type="text" name="company_code" x-model="formData.company_code" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" />
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center space-x-2 text-xs font-bold text-slate-700 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" x-model="formData.is_active" class="rounded text-emerald-600 focus:ring-emerald-500">
                            <span>Status Aktif (Tampil pada Pilihan Form Daily)</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                        <button type="button" @click="modalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition-all">
                            Simpan Pengawas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
