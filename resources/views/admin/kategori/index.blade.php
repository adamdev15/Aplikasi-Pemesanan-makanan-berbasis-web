@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-dark">Manajemen Kategori</h1>
        <p class="text-gray-500 mt-1">Kelola data kategori produk Anda</p>
    </div>
    <button type="button" onclick="openModal('modalAdd')" class="bg-primary hover:bg-orange-600 text-white px-6 py-2.5 rounded-xl font-semibold shadow-lg shadow-orange-200 transition-all flex items-center">
        <i class="ph ph-plus mr-2 text-lg"></i> Tambah Kategori
    </button>
</div>

<!-- Table Container -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <form action="{{ route('admin.kategori.index') }}" method="GET" class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="w-full md:w-72 relative flex">
            <i class="ph ph-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..." class="w-full pl-10 pr-4 py-2 border-gray-200 rounded-l-lg focus:ring-primary focus:border-primary text-sm">
            <button type="submit" class="bg-primary hover:bg-orange-600 text-white px-4 rounded-r-lg transition-colors">
                Cari
            </button>
        </div>
    </form>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead class="bg-white text-gray-500 text-sm border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-semibold w-16">#</th>
                    <th class="px-6 py-4 font-semibold">Gambar</th>
                    <th class="px-6 py-4 font-semibold">Nama Kategori</th>
                    <th class="px-6 py-4 font-semibold">Slug</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($kategoris as $k)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 text-gray-500">{{ $loop->iteration + $kategoris->firstItem() - 1 }}</td>
                        <td class="px-6 py-4">
                            @if($k->gambar)
                                <img src="{{ Storage::url($k->gambar) }}" alt="{{ $k->nama_kategori }}" class="w-12 h-12 rounded-lg object-cover">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                    <i class="ph ph-image text-xl"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-dark">{{ $k->nama_kategori }}</span>
                            <p class="text-xs text-gray-500 truncate w-48">{{ $k->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">{{ $k->slug }}</td>
                        <td class="px-6 py-4">
                            @if($k->status_aktif)
                                <span class="bg-green-100 text-green-700 px-3 py-1 text-xs font-bold rounded-full">Aktif</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 text-xs font-bold rounded-full">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button type="button" onclick="editData({{ $k->id }})" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors">
                                    <i class="ph ph-pencil-simple text-lg"></i>
                                </button>
                                <form id="delete-form-{{ $k->id }}" action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $k->id }})" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors">
                                        <i class="ph ph-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="ph ph-squares-four text-4xl mb-2 text-gray-300 block"></i>
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($kategoris->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $kategoris->links() }}
        </div>
    @endif
</div>

<!-- Modal Add -->
<div id="modalAdd" class="fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl leading-6 font-bold text-dark">Tambah Kategori Baru</h3>
                    <button onclick="closeModal('modalAdd')" class="text-gray-400 hover:text-gray-500">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>
                
                <form action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_kategori" id="nama_kategori_add" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                            <input type="text" name="slug" id="slug_add" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm bg-gray-50" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Kategori</label>
                            <input type="file" name="gambar" accept="image/*" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm p-2 border">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <div class="flex items-center space-x-4">
                                <label class="flex items-center text-sm">
                                    <input type="radio" name="status_aktif" value="1" checked class="text-primary focus:ring-primary h-4 w-4 border-gray-300">
                                    <span class="ml-2 text-dark">Aktif</span>
                                </label>
                                <label class="flex items-center text-sm">
                                    <input type="radio" name="status_aktif" value="0" class="text-primary focus:ring-primary h-4 w-4 border-gray-300">
                                    <span class="ml-2 text-dark">Nonaktif</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 sm:flex sm:flex-row-reverse">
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
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl leading-6 font-bold text-dark">Edit Kategori</h3>
                    <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-500">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>
                
                <form id="formEdit" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_kategori" id="edit_nama" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                            <input type="text" name="slug" id="edit_slug" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm bg-gray-50" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Kategori (Biarkan kosong jika tidak diubah)</label>
                            <input type="file" name="gambar" accept="image/*" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm p-2 border">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <div class="flex items-center space-x-4">
                                <label class="flex items-center text-sm">
                                    <input type="radio" name="status_aktif" id="edit_status_1" value="1" class="text-primary focus:ring-primary h-4 w-4 border-gray-300">
                                    <span class="ml-2 text-dark">Aktif</span>
                                </label>
                                <label class="flex items-center text-sm">
                                    <input type="radio" name="status_aktif" id="edit_status_0" value="0" class="text-primary focus:ring-primary h-4 w-4 border-gray-300">
                                    <span class="ml-2 text-dark">Nonaktif</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 sm:flex sm:flex-row-reverse">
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

@push('scripts')
<script>
    // Auto generate slug
    const namaInput = document.getElementById('nama_kategori_add');
    const slugInput = document.getElementById('slug_add');
    
    if(namaInput) {
        namaInput.addEventListener('input', function() {
            slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
        });
    }

    const editNamaInput = document.getElementById('edit_nama');
    const editSlugInput = document.getElementById('edit_slug');
    
    if(editNamaInput) {
        editNamaInput.addEventListener('input', function() {
            editSlugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
        });
    }

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    async function editData(id) {
        try {
            const response = await fetch(`/admin/kategori/${id}`);
            const data = await response.json();
            
            document.getElementById('edit_nama').value = data.nama_kategori;
            document.getElementById('edit_slug').value = data.slug;
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            
            if (data.status_aktif) {
                document.getElementById('edit_status_1').checked = true;
            } else {
                document.getElementById('edit_status_0').checked = true;
            }
            
            document.getElementById('formEdit').action = `/admin/kategori/${id}`;
            openModal('modalEdit');
        } catch (error) {
            console.error('Error fetching data:', error);
            Toast.fire({
                icon: 'error',
                title: 'Gagal mengambil data'
            });
        }
    }
</script>
@endpush
@endsection
