@extends('layouts.hse')

@section('title', 'Master Pertanyaan Assessment - HSE Fit to Work')

@section('content')
<div class="space-y-6" x-data="{ 
    modalOpen: false, 
    editMode: false,
    formAction: '{{ route('fittowork.master.questions.store') }}',
    formData: {
        id: '',
        question_code: '',
        question_indonesian: '',
        question_english: '',
        question_type: 'text',
        category: 'FATIGUE',
        risk_level: 'FIT_WITH_NOTE',
        sort_order: 1,
        placeholder: '',
        options_raw: '',
        is_mandatory_when_yes: true,
        is_active: true
    },
    openCreate() {
        this.editMode = false;
        this.formAction = '{{ route('fittowork.master.questions.store') }}';
        this.formData = {
            id: '',
            question_code: 'FTW-Q0' + ({{ $questions->count() }} + 1),
            question_indonesian: '',
            question_english: '',
            question_type: 'text',
            category: 'FATIGUE',
            risk_level: 'FIT_WITH_NOTE',
            sort_order: {{ $questions->count() + 1 }},
            placeholder: '',
            options_raw: '',
            is_mandatory_when_yes: true,
            is_active: true
        };
        this.modalOpen = true;
    },
    openEdit(item) {
        this.editMode = true;
        this.formAction = '/fittowork/master/questions/' + item.id;
        this.formData = {
            id: item.id,
            question_code: item.question_code,
            question_indonesian: item.question_indonesian,
            question_english: item.question_english || '',
            question_type: item.question_type,
            category: item.category,
            risk_level: item.risk_level,
            sort_order: item.sort_order,
            placeholder: item.placeholder || '',
            options_raw: item.options ? item.options.join(', ') : '',
            is_mandatory_when_yes: Boolean(item.is_mandatory_when_yes),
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
                <span class="text-slate-800">Pertanyaan Assessment</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Master Pertanyaan Assessment</h1>
            <p class="text-xs text-slate-500 font-medium">Daftar pertanyaan yang tampil pada Formulir Fit to Work Harian.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('fittowork.master.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                &larr; Kembali
            </a>
            <button @click="openCreate()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition-all flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Pertanyaan</span>
            </button>
        </div>
    </div>

    <!-- Questions Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-sm text-slate-800 uppercase tracking-wider">Daftar Pertanyaan ({{ $questions->count() }})</h3>
            <span class="text-xs text-slate-400 font-bold">Urutan otomatis sesuai nomor</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 font-black uppercase text-[11px] tracking-wider border-b border-slate-200/80">
                        <th class="py-3.5 px-4 text-center w-16">No</th>
                        <th class="py-3.5 px-4 w-28">Kode</th>
                        <th class="py-3.5 px-4">Pertanyaan (Bahasa Indonesia & English)</th>
                        <th class="py-3.5 px-4 w-32">Kategori</th>
                        <th class="py-3.5 px-4 w-36">Tipe Jawaban</th>
                        <th class="py-3.5 px-4 w-28">Trigger Resiko</th>
                        <th class="py-3.5 px-4 text-center w-24">Status</th>
                        <th class="py-3.5 px-4 text-right w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($questions as $q)
                        <tr class="hover:bg-slate-50/60 transition-colors {{ !$q->is_active ? 'opacity-60 bg-slate-50/40' : '' }}">
                            <td class="py-4 px-4 text-center font-bold text-slate-400">{{ $q->sort_order }}</td>
                            <td class="py-4 px-4 font-black text-slate-800">{{ $q->question_code }}</td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900 text-sm">{{ $q->question_indonesian }}</p>
                                @if($q->question_english)
                                    <p class="text-[11px] text-slate-400 italic mt-0.5">{{ $q->question_english }}</p>
                                @endif
                                @if($q->options)
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        <span class="text-[10px] text-slate-400 font-bold uppercase">Pilihan Opsi:</span>
                                        @foreach($q->options as $opt)
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-semibold">{{ $opt }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $q->category }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $q->question_type === 'sleep' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                    {{ strtoupper($q->question_type) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @if($q->risk_level === 'UNFIT')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">UNFIT</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">WITH NOTE</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <form action="{{ route('fittowork.master.questions.toggle', $q->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cursor-pointer" title="Klik untuk ubah status">
                                        @if($q->is_active)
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
                                    <button @click="openEdit({{ json_encode($q) }})" class="p-1.5 text-slate-600 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('fittowork.master.questions.delete', $q->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertanyaan ini?');">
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
                            <td colspan="8" class="py-8 text-center text-slate-400">Belum ada data pertanyaan master.</td>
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
            <div class="relative w-full max-w-2xl p-6 my-8 overflow-hidden text-left bg-white shadow-2xl rounded-3xl border border-slate-200">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="text-lg font-black text-slate-900" x-text="editMode ? 'Edit Pertanyaan Assessment' : 'Tambah Pertanyaan Baru'"></h3>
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
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kode Pertanyaan</label>
                            <input type="text" name="question_code" x-model="formData.question_code" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                            <select name="category" x-model="formData.category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none">
                                <option value="FATIGUE">FATIGUE (Kelelahan)</option>
                                <option value="MEDICAL">MEDICAL (Obat/Medis)</option>
                                <option value="PSYCHOSOCIAL">PSYCHOSOCIAL (Pribadi)</option>
                                <option value="FITNESS">FITNESS (Kesiapan Kerja)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. Urut</label>
                            <input type="number" name="sort_order" x-model="formData.sort_order" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Teks Pertanyaan (Bahasa Indonesia) *</label>
                        <textarea name="question_indonesian" x-model="formData.question_indonesian" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-500 outline-none" placeholder="Contoh: Apakah Anda tidur/istirahat kurang dari 6 jam?"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Teks Pertanyaan (English) [Opsional]</label>
                        <input type="text" name="question_english" x-model="formData.question_english" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-500 outline-none" placeholder="Did you sleep less than 6 hours?" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Input / Jawaban</label>
                            <select name="question_type" x-model="formData.question_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none">
                                <option value="text">Text Note (Input keterangan teks)</option>
                                <option value="sleep">Sleep Duration (Pilihan jam tidur)</option>
                                <option value="select">Dropdown Options</option>
                                <option value="boolean">Yes / No Saja</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status Resiko Jika 'YA'</label>
                            <select name="risk_level" x-model="formData.risk_level" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-500 outline-none">
                                <option value="FIT_WITH_NOTE">FIT WITH NOTE (Layak dengan Catatan)</option>
                                <option value="UNFIT">UNFIT (Tidak Layak Bekerja)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilihan Opsi Dropdown (Pisahkan dengan koma jika ada)</label>
                        <input type="text" name="options_raw" x-model="formData.options_raw" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-500 outline-none" placeholder="Contoh: 1 jam, 2 jam, 3 jam, 4 jam, 5 jam, Tidak tidur" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Placeholder Input Teks</label>
                        <input type="text" name="placeholder" x-model="formData.placeholder" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-500 outline-none" placeholder="Contoh: Keterangan obat..." />
                    </div>

                    <div class="flex items-center space-x-6 pt-2">
                        <label class="flex items-center space-x-2 text-xs font-bold text-slate-700 cursor-pointer">
                            <input type="hidden" name="is_mandatory_when_yes" value="0">
                            <input type="checkbox" name="is_mandatory_when_yes" value="1" x-model="formData.is_mandatory_when_yes" class="rounded text-emerald-600 focus:ring-emerald-500">
                            <span>Wajib Isi Catatan Saat Jawaban 'YA'</span>
                        </label>

                        <label class="flex items-center space-x-2 text-xs font-bold text-slate-700 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" x-model="formData.is_active" class="rounded text-emerald-600 focus:ring-emerald-500">
                            <span>Aktifkan Pertanyaan</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                        <button type="button" @click="modalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition-all">
                            Simpan Pertanyaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
