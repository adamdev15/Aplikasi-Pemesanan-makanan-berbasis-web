@extends('layouts.website')

@section('content')
<div class="bg-gray-50 py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-8">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-primary"><i class="ph ph-house"></i></a></li>
                <li><span class="mx-2">/</span></li>
                <li class="font-semibold text-dark">Daftar Kategori</li>
            </ol>
        </nav>

        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-dark mb-4">Pilihan Kategori Ghezka Kue</h1>
            <p class="text-gray-500 max-w-2xl mx-auto">
                Jelajahi berbagai pilihan makanan dan cemilan lezat yang kami sediakan. 
                Mulai dari camilan manis hingga makanan gurih, semuanya dibuat dengan bahan berkualitas.
            </p>
        </div>

        @if($kategoris->isEmpty())
            <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                    <i class="ph ph-squares-four text-4xl"></i>
                </div>
                <h3 class="text-lg font-bold text-dark mb-2">Kategori Kosong</h3>
                <p class="text-gray-500">Maaf, saat ini belum ada kategori produk yang tersedia.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($kategoris as $kategori)
                    <a href="{{ route('katalog.index', ['kategori' => $kategori->slug]) }}" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 relative block">
                        <!-- Background Pattern/Decoration -->
                        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-primary opacity-5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        
                        <div class="p-8 text-center relative z-10">
                            <!-- Icon/Illustration placeholder -->
                            <div class="w-20 h-20 mx-auto bg-orange-50 text-primary rounded-full flex items-center justify-center mb-6 group-hover:-translate-y-2 transition-transform duration-300 overflow-hidden">
                                @if($kategori->gambar)
                                    <img src="{{ Storage::url($kategori->gambar) }}" alt="{{ $kategori->nama_kategori }}" class="w-full h-full object-cover">
                                @else
                                    @if(str_contains(strtolower($kategori->nama_kategori), 'kue') || str_contains(strtolower($kategori->nama_kategori), 'cake'))
                                        <i class="ph ph-cake text-4xl"></i>
                                    @elseif(str_contains(strtolower($kategori->nama_kategori), 'minuman') || str_contains(strtolower($kategori->nama_kategori), 'drink'))
                                        <i class="ph ph-coffee text-4xl"></i>
                                    @elseif(str_contains(strtolower($kategori->nama_kategori), 'snack') || str_contains(strtolower($kategori->nama_kategori), 'cemilan'))
                                        <i class="ph ph-cookie text-4xl"></i>
                                    @else
                                        <i class="ph ph-cooking-pot text-4xl"></i>
                                    @endif
                                @endif
                            </div>
                            
                            <h3 class="text-xl font-bold text-dark mb-2 group-hover:text-primary transition-colors">
                                {{ $kategori->nama_kategori }}
                            </h3>
                            
                            <p class="text-sm text-gray-500 mb-4 line-clamp-2">
                                {{ $kategori->deskripsi ?? 'Berbagai produk terbaik untuk kategori ini.' }}
                            </p>
                            
                            <div class="inline-block bg-gray-50 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full border border-gray-100 group-hover:bg-primary group-hover:text-white transition-colors">
                                {{ $kategori->produks_count ?? 0 }} Produk
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
        
    </div>
</div>
@endsection
