@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-dark">Manajemen User</h1>
        <p class="text-gray-500 mt-1">Kelola data pelanggan dan admin</p>
    </div>
    <button type="button" onclick="openModal('modalAdd')" class="bg-primary hover:bg-orange-600 text-white px-6 py-2.5 rounded-xl font-semibold shadow-lg shadow-orange-200 transition-all flex items-center">
        <i class="ph ph-plus mr-2 text-lg"></i> Tambah Admin
    </button>
</div>

<!-- Table Container -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <form action="{{ route('admin.users.index') }}" method="GET" class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex space-x-2">
            <select name="role" onchange="this.form.submit()" class="border-gray-200 rounded-lg focus:ring-primary focus:border-primary text-sm text-gray-600">
                <option value="">Semua Role</option>
                <option value="Admin" {{ request('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                <option value="User" {{ request('role') == 'User' ? 'selected' : '' }}>User</option>
            </select>
        </div>
        <div class="w-full md:w-72 relative flex">
            <i class="ph ph-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="w-full pl-10 pr-4 py-2 border-gray-200 rounded-l-lg focus:ring-primary focus:border-primary text-sm">
            <button type="submit" class="bg-primary hover:bg-orange-600 text-white px-4 rounded-r-lg transition-colors">
                Cari
            </button>
        </div>
    </form>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead class="bg-white text-gray-500 text-sm border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-semibold w-16">Profile</th>
                    <th class="px-6 py-4 font-semibold">Nama Lengkap</th>
                    <th class="px-6 py-4 font-semibold">Email & WhatsApp</th>
                    <th class="px-6 py-4 font-semibold">Role</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="w-10 h-10 rounded-full bg-gray-200 overflow-hidden">
                                @if($user->foto_profil)
                                    <img src="{{ Storage::url($user->foto_profil) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-primary text-white font-bold text-sm">
                                        {{ substr($user->nama, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-dark">{{ $user->nama }}</div>
                            <div class="text-xs text-gray-500">Bergabung: {{ $user->created_at->format('d M Y') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-dark">{{ $user->email }}</div>
                            <div class="text-xs text-gray-500">{{ $user->nomor_whatsapp ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->hasRole('Admin'))
                                <span class="bg-purple-100 text-purple-700 px-3 py-1 text-xs font-bold rounded-full border border-purple-200">Admin</span>
                            @else
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 text-xs font-bold rounded-full border border-blue-200">User</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button type="button" onclick="editData({{ $user->id }})" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors">
                                    <i class="ph ph-pencil-simple text-lg"></i>
                                </button>
                            @if($user->id !== Auth::id())
                                <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $user->id }})" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors">
                                        <i class="ph ph-trash text-lg"></i>
                                    </button>
                                </form>
                            @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="ph ph-users text-4xl mb-2 text-gray-300 block"></i>
                            Belum ada data user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $users->links() }}
        </div>
    @endif
</div>

<!-- Modal Add Admin -->
<div id="modalAdd" class="fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl leading-6 font-bold text-dark">Tambah Admin Baru</h3>
                    <button onclick="closeModal('modalAdd')" class="text-gray-400 hover:text-gray-500">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>
                
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="Admin">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" required minlength="8" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                    </div>
                    <div class="mt-6 sm:flex sm:flex-row-reverse border-t border-gray-100 pt-4">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Simpan Admin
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

<!-- Modal Edit Admin -->
<div id="modalEdit" class="fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl leading-6 font-bold text-dark">Edit User</h3>
                    <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-500">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>
                
                <form id="formEditUser" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="edit_nama" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="edit_email" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                            <select name="role" id="edit_role" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                                <option value="Admin">Admin</option>
                                <option value="User">User</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru <span class="text-xs text-gray-400">(Kosongkan jika tidak diubah)</span></label>
                            <input type="password" name="password" minlength="8" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                        </div>
                    </div>
                    <div class="mt-6 sm:flex sm:flex-row-reverse border-t border-gray-100 pt-4">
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
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    async function editData(id) {
        try {
            const response = await fetch(`/admin/users/${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) throw new Error('Network response was not ok');
            const data = await response.json();
            
            document.getElementById('formEditUser').action = `/admin/users/${id}`;
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_email').value = data.email;
            if (data.roles && data.roles.length > 0) {
                document.getElementById('edit_role').value = data.roles[0].name;
            }
            
            openModal('modalEdit');
        } catch (error) {
            console.error('Error in editData:', error);
            alert('Gagal mengambil data user: ' + error.message);
        }
    }
</script>
@endpush
@endsection
