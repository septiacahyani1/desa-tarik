@extends('layouts.admin')

@section('title', 'Manajemen Potensi Desa - Admin Desa Tarik')
@section('header-title', 'Manajemen Potensi Desa')

@section('admin-content')
    <!-- Sub-header & Tombol Tambah -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Daftar Potensi & Sumber Daya Desa</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola informasi potensi unggulan, UMKM, dan sumber daya Desa Tarik.</p>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="px-5 py-2.5 bg-[#0f172a] text-white text-xs font-semibold rounded-xl hover:bg-slate-800 transition cursor-pointer">
            + Tambah Potensi Desa
        </button>
    </div>

    <!-- Notifikasi Sukses / Error -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Grid Kartu Potensi -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($potensis as $item)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
                <div class="relative h-48 bg-slate-100">
                    @if($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs">Tanpa Gambar</div>
                    @endif
                    <span class="absolute top-3 left-3 bg-[#0f172a] text-white text-[10px] font-bold px-3 py-1 rounded-md uppercase">
                        {{ $item->kategori }}
                    </span>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h4 class="text-base font-bold text-slate-900 mb-1.5">{{ $item->judul }}</h4>
                        <p class="text-xs text-slate-600 leading-relaxed mb-3">{{ Str::limit($item->deskripsi, 120) }}</p>

                        @if($item->alamat || $item->no_wa || $item->link_maps)
                            <div class="space-y-1.5 mb-4 pt-2 border-t border-slate-100">
                                @if($item->alamat)
                                    <p class="text-[11px] text-slate-500 flex items-start gap-1.5">
                                        <span class="text-rose-500 shrink-0">📍</span>
                                        <span>{{ Str::limit($item->alamat, 55) }}</span>
                                    </p>
                                @endif
                                <div class="flex flex-wrap gap-1.5">
                                    @if($item->no_wa)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            WA: {{ $item->no_wa }}
                                        </span>
                                    @endif
                                    @if($item->link_maps)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                            Google Maps ✓
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 pt-3 border-t border-slate-100">
                        <button type="button"
                            data-item="{{ json_encode([
                                'id' => $item->id,
                                'judul' => $item->judul,
                                'kategori' => $item->kategori,
                                'deskripsi' => $item->deskripsi,
                                'alamat' => $item->alamat,
                                'no_wa' => $item->no_wa,
                                'link_maps' => $item->link_maps,
                            ]) }}"
                            onclick="openEditModal(this)"
                            class="flex-1 py-2 px-3 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50 transition cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('admin.potensi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data potensi ini?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2 px-3 bg-rose-50 text-rose-600 border border-rose-200 text-xs font-semibold rounded-lg hover:bg-rose-100 transition cursor-pointer">
                                Hapus Item
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500 text-sm">
                Belum ada data potensi desa. Klik tombol <strong>+ Tambah Potensi Desa</strong> untuk mulai mengisi.
            </div>
        @endforelse
    </div>

    <!-- Modal Tambah Potensi -->
    <div id="modalTambah" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-slate-900">Tambah Potensi Desa</h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>

            <form action="{{ route('admin.potensi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul Potensi</label>
                    <input type="text" name="judul" required placeholder="Contoh: Sentra Pertanian Padi & Palawija"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori</label>
                    <select name="kategori" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                        <option value="Pertanian & Pangan">Pertanian & Pangan</option>
                        <option value="UMKM & Ekonomi">UMKM & Ekonomi</option>
                        <option value="Budaya & Tradisi">Budaya & Tradisi</option>
                        <option value="Potensi Strategis">Potensi Strategis</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Jelaskan detail potensi desa..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Lokasi <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="alamat" placeholder="Contoh: Dusun Tempuran, Desa Tarik, Kec. Tarik"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">No. WhatsApp <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="text" name="no_wa" placeholder="Contoh: 6281234567890"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Link Google Maps <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="url" name="link_maps" placeholder="https://maps.app.goo.gl/..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Foto Dokumentasi</label>
                    <label for="inputGambarTambah" class="flex flex-col items-center justify-center w-full border-2 border-dashed border-slate-300 rounded-xl p-4 bg-slate-50/70 hover:bg-slate-100/70 hover:border-slate-400 transition cursor-pointer text-center">
                        <img id="previewTambah" class="hidden w-full h-36 object-cover rounded-lg mb-3 border border-slate-200">
                        <div id="placeholderTambah" class="flex flex-col items-center">
                            <svg class="w-7 h-7 text-slate-400 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                            <span class="text-xs font-semibold text-slate-700">Klik untuk pilih foto dokumentasi</span>
                            <span id="fileNameTambah" class="text-[11px] text-emerald-600 font-medium mt-0.5"></span>
                        </div>
                        <input id="inputGambarTambah" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="hidden"
                            onchange="previewImage(this, 'previewTambah', 'fileNameTambah')">
                    </label>
                    <div class="mt-2 bg-slate-50 border border-slate-200/80 rounded-lg px-3 py-2 text-[11px] text-slate-500 space-y-0.5">
                        <p>• <strong>Format file:</strong> JPG, JPEG, PNG, atau WEBP (maks. 2 MB)</p>
                        <p>• <strong>Status:</strong> Opsional (boleh dikosongkan jika belum ada foto)</p>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')"
                        class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 text-sm font-semibold bg-[#0f172a] text-white rounded-xl hover:bg-slate-800 cursor-pointer">Simpan Potensi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Potensi -->
    <div id="modalEdit" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-slate-900">Edit Potensi Desa</h3>
                <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>

            <form id="formEdit" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul Potensi</label>
                    <input type="text" name="judul" id="editJudul" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori</label>
                    <select name="kategori" id="editKategori" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                        <option value="Pertanian & Pangan">Pertanian & Pangan</option>
                        <option value="UMKM & Ekonomi">UMKM & Ekonomi</option>
                        <option value="Budaya & Tradisi">Budaya & Tradisi</option>
                        <option value="Potensi Strategis">Potensi Strategis</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi</label>
                    <textarea name="deskripsi" id="editDeskripsi" rows="3" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Lokasi <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="alamat" id="editAlamat" placeholder="Contoh: Dusun Tempuran, Desa Tarik, Kec. Tarik"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">No. WhatsApp <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="text" name="no_wa" id="editNoWa" placeholder="Contoh: 6281234567890"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Link Google Maps <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="url" name="link_maps" id="editLinkMaps" placeholder="https://maps.app.goo.gl/..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-slate-900">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Ganti Foto Dokumentasi (Opsional)</label>
                    <label for="inputGambarEdit" class="flex flex-col items-center justify-center w-full border-2 border-dashed border-slate-300 rounded-xl p-4 bg-slate-50/70 hover:bg-slate-100/70 hover:border-slate-400 transition cursor-pointer text-center">
                        <img id="previewEdit" class="hidden w-full h-36 object-cover rounded-lg mb-3 border border-slate-200">
                        <div class="flex flex-col items-center">
                            <svg class="w-7 h-7 text-slate-400 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                            <span class="text-xs font-semibold text-slate-700">Klik untuk unggah foto baru</span>
                            <span id="fileNameEdit" class="text-[11px] text-emerald-600 font-medium mt-0.5"></span>
                        </div>
                        <input id="inputGambarEdit" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="hidden"
                            onchange="previewImage(this, 'previewEdit', 'fileNameEdit')">
                    </label>
                    <div class="mt-2 bg-slate-50 border border-slate-200/80 rounded-lg px-3 py-2 text-[11px] text-slate-500 space-y-0.5">
                        <p>• <strong>Format file:</strong> JPG, JPEG, PNG, atau WEBP (maks. 2 MB)</p>
                        <p>• <strong>Catatan:</strong> Biarkan kosong jika tidak ingin mengganti foto lama</p>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
                        class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 text-sm font-semibold bg-[#0f172a] text-white rounded-xl hover:bg-slate-800 cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openEditModal(button) {
        const data = JSON.parse(button.getAttribute('data-item'));
        document.getElementById('formEdit').action = '/admin/potensi/' + data.id;
        document.getElementById('editJudul').value = data.judul || '';
        document.getElementById('editKategori').value = data.kategori || 'Pertanian & Pangan';
        document.getElementById('editDeskripsi').value = data.deskripsi || '';
        document.getElementById('editAlamat').value = data.alamat || '';
        document.getElementById('editNoWa').value = data.no_wa || '';
        document.getElementById('editLinkMaps').value = data.link_maps || '';
        document.getElementById('previewEdit').classList.add('hidden');
        document.getElementById('fileNameEdit').textContent = '';
        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function previewImage(input, previewId, fileNameId) {
        const preview = document.getElementById(previewId);
        const fileNameLabel = document.getElementById(fileNameId);

        if (input.files && input.files[0]) {
            const file = input.files[0];
            fileNameLabel.textContent = 'File dipilih: ' + file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
    </script>
@endsection