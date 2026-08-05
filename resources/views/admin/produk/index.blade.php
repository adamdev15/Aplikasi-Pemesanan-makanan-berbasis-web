@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-dark">Manajemen Produk</h1>
        <p class="text-gray-500 mt-1">Kelola data makanan, cemilan, harga, dan stok</p>
    </div>
    <button type="button" onclick="openModal('modalAdd')" class="bg-primary hover:bg-orange-600 text-white px-6 py-2.5 rounded-xl font-semibold shadow-lg shadow-orange-200 transition-all flex items-center">
        <i class="ph ph-plus mr-2 text-lg"></i> Tambah Produk
    </button>
</div>

<!-- Table Container -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <form action="{{ route('admin.produk.index') }}" method="GET" class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex space-x-2">
            <select name="kategori_id" onchange="this.form.submit()" class="border-gray-200 rounded-lg focus:ring-primary focus:border-primary text-sm text-gray-600">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-full md:w-72 relative flex">
            <i class="ph ph-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama..." class="w-full pl-10 pr-4 py-2 border-gray-200 rounded-l-lg focus:ring-primary focus:border-primary text-sm">
            <button type="submit" class="bg-primary hover:bg-orange-600 text-white px-4 rounded-r-lg transition-colors">
                Cari
            </button>
        </div>
    </form>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead class="bg-white text-gray-500 text-sm border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-semibold w-20">Foto</th>
                    <th class="px-6 py-4 font-semibold">Produk</th>
                    <th class="px-6 py-4 font-semibold">Kategori</th>
                    <th class="px-6 py-4 font-semibold text-right">Harga</th>
                    <th class="px-6 py-4 font-semibold text-center">Stok</th>
                    <th class="px-6 py-4 font-semibold text-center">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($produks as $p)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 overflow-hidden">
                                @if($p->gambar_produks->count() > 0)
                                    <img src="{{ Storage::url($p->gambar_produks->first()->path_gambar) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <i class="ph ph-image text-2xl"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-dark">{{ $p->nama_produk }}</div>
                            <div class="text-xs text-gray-500 font-mono">{{ $p->kode_produk }}</div>
                            @if($p->produk_unggulan)
                                <span class="bg-secondary text-dark text-[10px] font-bold px-2 py-0.5 rounded-full mt-1 inline-block">Unggulan</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $p->kategori->nama_kategori }}</td>
                        <td class="px-6 py-4 text-right font-semibold text-dark">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($p->stok <= 5)
                                <span class="bg-red-100 text-red-700 px-2 py-1 text-xs font-bold rounded">{{ $p->stok }}</span>
                            @else
                                <span class="text-gray-600">{{ $p->stok }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($p->status_produk == 'aktif')
                                <span class="bg-green-100 text-green-700 px-3 py-1 text-xs font-bold rounded-full">Aktif</span>
                            @else
                                <span class="bg-gray-100 text-gray-500 px-3 py-1 text-xs font-bold rounded-full">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button type="button" onclick="window.showData({{ $p->id }})" class="w-8 h-8 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 flex items-center justify-center transition-colors">
                                    <i class="ph ph-eye text-lg"></i>
                                </button>
                                <button type="button" onclick="window.editData({{ $p->id }})" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors">
                                    <i class="ph ph-pencil-simple text-lg"></i>
                                </button>
                                <form id="delete-form-{{ $p->id }}" action="{{ route('admin.produk.destroy', $p->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $p->id }})" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors">
                                        <i class="ph ph-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <i class="ph ph-package text-4xl mb-2 text-gray-300 block"></i>
                            Belum ada data produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($produks->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $produks->links() }}
        </div>
    @endif
</div>

<!-- Modal Add -->
<div id="modalAdd" class="fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-2xl w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl leading-6 font-bold text-dark">Tambah Produk Baru</h3>
                    <button onclick="closeModal('modalAdd')" class="text-gray-400 hover:text-gray-500">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>
                
                <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                            <select name="kategori_id" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                                <option value="">Pilih Kategori</option>
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="kode_produk" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm" value="PRD-{{ strtoupper(Str::random(5)) }}">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_produk" id="nama_produk_add" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                            <input type="text" name="slug" id="slug_produk_add" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm bg-gray-50" readonly>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
                            <textarea name="deskripsi" rows="3" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" name="harga" required min="0" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
                            <input type="number" name="stok" required min="0" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Berat (gram)</label>
                            <input type="number" name="berat" min="0" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Produk</label>
                            <select name="status_produk" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 pt-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="produk_unggulan" value="1" class="w-5 h-5 text-primary focus:ring-primary border-gray-300 rounded">
                                <span class="ml-2 text-dark font-medium">Jadikan Produk Unggulan</span>
                            </label>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Produk (Bisa lebih dari 1)</label>
                            <input type="file" name="gambar[]" multiple accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-primary hover:file:bg-orange-100">
                        </div>
                    </div>
                    <div class="mt-8 sm:flex sm:flex-row-reverse border-t border-gray-100 pt-4">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Simpan
                        </button>
                        <button type="button" onclick="closeModal('modalAdd')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-2xl w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl leading-6 font-bold text-dark">Edit Produk</h3>
                    <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-500">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>
                
                <form id="formEditProduk" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                            <select name="kategori_id" id="edit_kategori_id" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="kode_produk" id="edit_kode_produk" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_produk" id="edit_nama_produk" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                            <input type="text" name="slug" id="edit_slug" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm bg-gray-50" readonly>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
                            <textarea name="deskripsi" id="edit_deskripsi" rows="3" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" name="harga" id="edit_harga" required min="0" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
                            <input type="number" name="stok" id="edit_stok" required min="0" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Berat (gram)</label>
                            <input type="number" name="berat" id="edit_berat" min="0" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Produk</label>
                            <select name="status_produk" id="edit_status" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 pt-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="produk_unggulan" id="edit_unggulan" value="1" class="w-5 h-5 text-primary focus:ring-primary border-gray-300 rounded">
                                <span class="ml-2 text-dark font-medium">Jadikan Produk Unggulan</span>
                            </label>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Produk Baru (Kosongkan jika tidak ingin mengubah)</label>
                            <input type="file" name="gambar[]" multiple accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-primary hover:file:bg-orange-100">
                        </div>
                    </div>
                    <div class="mt-8 sm:flex sm:flex-row-reverse border-t border-gray-100 pt-4">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="closeModal('modalEdit')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Show -->
<div id="modalShow" class="fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-3xl w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-4">
                    <h3 class="text-xl leading-6 font-bold text-dark">Detail Produk</h3>
                    <button onclick="closeModal('modalShow')" class="text-gray-400 hover:text-gray-500">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <!-- Image Gallery placeholder -->
                        <div id="show_gambar_container" class="grid grid-cols-2 gap-2">
                            <!-- Images will be injected here -->
                        </div>
                    </div>
                    <div>
                        <div class="mb-4">
                            <span id="show_kode" class="text-sm font-mono text-gray-500"></span>
                            <h2 id="show_nama" class="text-2xl font-bold text-dark mt-1"></h2>
                            <span id="show_kategori" class="bg-orange-100 text-primary text-xs font-bold px-2 py-1 rounded mt-2 inline-block"></span>
                        </div>
                        
                        <div class="text-2xl font-bold text-primary mb-4" id="show_harga"></div>
                        
                        <p class="text-gray-600 mb-6 text-sm leading-relaxed" id="show_deskripsi"></p>
                        
                        <div class="grid grid-cols-2 gap-4 border-t border-gray-100 pt-4">
                            <div>
                                <span class="block text-xs text-gray-500 uppercase tracking-wider font-semibold">Stok</span>
                                <span class="font-bold text-dark text-lg" id="show_stok"></span>
                            </div>
                            <div>
                                <span class="block text-xs text-gray-500 uppercase tracking-wider font-semibold">Berat</span>
                                <span class="font-bold text-dark text-lg" id="show_berat"></span>
                            </div>
                            <div>
                                <span class="block text-xs text-gray-500 uppercase tracking-wider font-semibold">Status</span>
                                <span class="font-bold text-dark" id="show_status"></span>
                            </div>
                            <div>
                                <span class="block text-xs text-gray-500 uppercase tracking-wider font-semibold">Unggulan</span>
                                <span class="font-bold text-dark" id="show_unggulan"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                <button type="button" onclick="closeModal('modalShow')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:w-auto sm:text-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const namaInput = document.getElementById('nama_produk_add');
    const slugInput = document.getElementById('slug_produk_add');
    
    if(namaInput) {
        namaInput.addEventListener('input', function() {
            slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
        });
    }

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    const editNamaInput = document.getElementById('edit_nama_produk');
    const editSlugInput = document.getElementById('edit_slug');
    
    if(editNamaInput) {
        editNamaInput.addEventListener('input', function() {
            editSlugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
        });
    }

    window.editData = async function(id) {
        try {
            const response = await fetch(`/admin/produk/${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) {
    const text = await response.text();
    console.log(text);
    throw new Error(`Status ${response.status}`);
}
            const data = await response.json();
            
            document.getElementById('formEditProduk').action = `/admin/produk/${id}`;
            document.getElementById('edit_kategori_id').value = data.kategori_id;
            document.getElementById('edit_kode_produk').value = data.kode_produk;
            document.getElementById('edit_nama_produk').value = data.nama_produk;
            document.getElementById('edit_slug').value = data.slug;
            document.getElementById('edit_deskripsi').value = data.deskripsi;
            document.getElementById('edit_harga').value = data.harga;
            document.getElementById('edit_stok').value = data.stok;
            document.getElementById('edit_berat').value = data.berat || '';
            document.getElementById('edit_status').value = data.status_produk;
            document.getElementById('edit_unggulan').checked = data.produk_unggulan;
            
            openModal('modalEdit');
        } catch (error) {
            console.error('Error in editData:', error);
            alert('Gagal mengambil data produk: ' + error.message);
        }
    };

    window.showData = async function(id) {
        try {
            const response = await fetch(`/admin/produk/${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) throw new Error('Network response was not ok');
            const data = await response.json();
            
            document.getElementById('show_kode').textContent = data.kode_produk;
            document.getElementById('show_nama').textContent = data.nama_produk;
            document.getElementById('show_kategori').textContent = data.kategori ? data.kategori.nama_kategori : '-';
            document.getElementById('show_harga').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.harga);
            document.getElementById('show_deskripsi').textContent = data.deskripsi;
            document.getElementById('show_stok').textContent = data.stok;
            document.getElementById('show_berat').textContent = data.berat ? data.berat + ' g' : '-';
            document.getElementById('show_status').innerHTML = data.status_produk == 'aktif' 
                ? '<span class="text-green-600">Aktif</span>' 
                : '<span class="text-red-600">Nonaktif</span>';
            document.getElementById('show_unggulan').innerHTML = data.produk_unggulan 
                ? '<span class="text-yellow-600"><i class="ph-fill ph-star"></i> Ya</span>' 
                : 'Tidak';

            // Generate images
            const imgContainer = document.getElementById('show_gambar_container');
            imgContainer.innerHTML = '';
            if (data.gambar_produks && data.gambar_produks.length > 0) {
                data.gambar_produks.forEach(img => {
                    const url = img.path_gambar.startsWith('http') ? img.path_gambar : `/storage/${img.path_gambar}`;
                    imgContainer.innerHTML += `<div class="aspect-square rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                        <img src="${url}" class="w-full h-full object-cover">
                    </div>`;
                });
            } else {
                imgContainer.innerHTML = `<div class="aspect-square rounded-xl overflow-hidden bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400 col-span-2">
                    <i class="ph ph-image text-4xl"></i>
                </div>`;
            }
            
            openModal('modalShow');
        } catch (error) {
            console.error('Error in showData:', error);
            alert('Gagal mengambil data produk: ' + error.message);
        }
    }
</script>
@endpush
@endsection
