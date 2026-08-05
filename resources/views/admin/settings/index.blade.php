@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-dark">Pengaturan Toko</h1>
        <p class="text-gray-500 mt-1">Konfigurasi informasi website Ghezka Kue</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 max-w-4xl">
    
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Logo Section -->
            <div class="col-span-1 md:col-span-2 mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-4">Logo Toko</label>
                <div class="flex items-center space-x-6">
                    <div class="w-24 h-24 bg-gray-100 rounded-2xl border border-gray-200 flex items-center justify-center overflow-hidden">
                        @if($setting && $setting->logo)
                            <img src="{{ Storage::url($setting->logo) }}" class="w-full h-full object-cover">
                        @else
                            <i class="ph ph-storefront text-4xl text-gray-400"></i>
                        @endif
                    </div>
                    <div>
                        <input type="file" name="logo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-primary hover:file:bg-orange-100">
                        <p class="text-xs text-gray-500 mt-2">Maksimal ukuran 2MB. Format JPG, PNG.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-span-1 md:col-span-2">
                <hr class="border-gray-100">
            </div>

            <!-- General Info -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Toko <span class="text-red-500">*</span></label>
                <input type="text" name="nama_toko" value="{{ $setting->nama_toko ?? 'Ghezka Kue' }}" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                <input type="text" name="nomor_whatsapp" value="{{ $setting->nomor_whatsapp ?? '' }}" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
            </div>
            
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Toko <span class="text-red-500">*</span></label>
                <textarea name="alamat" rows="3" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">{{ $setting->alamat ?? '' }}</textarea>
            </div>
            
            <div class="col-span-1 md:col-span-2">
                <hr class="border-gray-100">
            </div>
            
            <!-- Social Media -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Link Instagram</label>
                <div class="relative">
                    <i class="ph ph-instagram-logo absolute left-3 top-2.5 text-gray-400 text-lg"></i>
                    <input type="url" name="instagram" value="{{ $setting->instagram ?? '' }}" class="w-full pl-10 rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm" placeholder="https://instagram.com/...">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Link Facebook</label>
                <div class="relative">
                    <i class="ph ph-facebook-logo absolute left-3 top-2.5 text-gray-400 text-lg"></i>
                    <input type="url" name="facebook" value="{{ $setting->facebook ?? '' }}" class="w-full pl-10 rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm" placeholder="https://facebook.com/...">
                </div>
            </div>

            <!-- Description -->
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat (Footer)</label>
                <textarea name="deskripsi_toko" rows="3" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">{{ $setting->deskripsi_toko ?? '' }}</textarea>
            </div>
            
        </div>
        
        <div class="mt-8 flex justify-end">
            <button type="submit" class="bg-primary hover:bg-orange-600 text-white font-semibold px-8 py-3 rounded-xl shadow-lg shadow-orange-200 transition-all flex items-center">
                <i class="ph ph-floppy-disk mr-2 text-lg"></i> Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
