@extends('layouts.admin')

@section('content')
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center space-x-4">
            <div class="bg-gradient-to-r from-[#b48a60] to-[#d4a574] p-4 rounded-2xl shadow-lg">
                <i data-lucide="list" class="w-8 h-8 text-white"></i>
            </div>
            <div>
                <h1 class="text-4xl font-bold text-gray-800">Manajemen Kategori</h1>
                <p class="text-gray-600 mt-1">Kelola kategori produk toko Anda</p>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm">
            <div class="bg-green-100 p-2 rounded-lg mr-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
            </div>
            <div>
                <p class="font-semibold">Berhasil!</p>
                <p class="text-sm">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-sm">
            <div class="flex items-start">
                <div class="bg-red-100 p-2 rounded-lg mr-3">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold mb-2">Terjadi Kesalahan:</p>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Kategori -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-[#b48a60] to-[#d4a574] px-6 py-5">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                            <i data-lucide="plus-circle" class="w-5 h-5 text-white"></i>
                        </div>
                        <h2 class="text-xl font-bold text-white">Tambah Kategori</h2>
                    </div>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Nama Kategori
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="tag" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <input 
                                    type="text" 
                                    name="name" 
                                    class="w-full border-2 border-gray-200 rounded-xl pl-10 pr-4 py-3 focus:border-[#b48a60] focus:ring focus:ring-[#b48a60] focus:ring-opacity-20 transition-all" 
                                    placeholder="Contoh: Dress, Blouse, Pants" 
                                    required>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Masukkan nama kategori yang deskriptif</p>
                        </div>
                        <button 
                            type="submit" 
                            class="w-full bg-gradient-to-r from-[#b48a60] to-[#d4a574] text-white px-5 py-3 rounded-xl hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 font-semibold flex items-center justify-center space-x-2">
                            <i data-lucide="plus" class="w-5 h-5"></i>
                            <span>Tambah Kategori</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Kategori -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-[#b48a60] to-[#d4a574] px-6 py-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                                <i data-lucide="layers" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-white">Daftar Kategori</h2>
                        </div>
                        <span class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-full text-sm font-semibold self-start sm:self-auto">
                            {{ $categories->count() }} Kategori
                        </span>
                    </div>
                </div>
                
                <!-- Mobile View - Card Layout -->
                <div class="block lg:hidden">
                    <div class="p-4 space-y-4">
                        @forelse($categories as $index => $category)
                            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-[#b48a60] bg-opacity-10 p-2 rounded-lg">
                                            <i data-lucide="tag" class="w-5 h-5 text-[#b48a60]"></i>
                                        </div>
                                        <div>
                                            <p class="text-base font-bold text-gray-900">{{ $category->name }}</p>
                                            <p class="text-xs text-gray-500">Kategori Produk</p>
                                        </div>
                                    </div>
                                    <div class="text-sm text-gray-500 font-semibold">
                                        #{{ $index + 1 }}
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    @if($category->products->isEmpty())
                                        <div class="flex items-center text-gray-400 text-sm">
                                            <i data-lucide="inbox" class="w-4 h-4 mr-2"></i>
                                            <span>Belum ada produk</span>
                                        </div>
                                    @else
                                        <div class="flex flex-wrap gap-2 mb-2">
                                            @foreach($category->products->take(3) as $product)
                                                <span class="inline-flex items-center bg-[#c9a36d] text-white text-xs font-bold px-2 py-1 rounded-full">
                                                    <i data-lucide="package" class="w-3 h-3 mr-1"></i>
                                                    {{ Str::limit($product->nama, 12) }}
                                                </span>
                                            @endforeach
                                            @if($category->products->count() > 3)
                                                <span class="inline-flex items-center bg-[#8b6f47] text-white text-xs font-bold px-2 py-1 rounded-full">
                                                    +{{ $category->products->count() - 3 }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-gray-700 font-semibold">
                                            Total: {{ $category->products->count() }} produk
                                        </p>
                                    @endif
                                </div>
                                
                                <div class="flex justify-end">
                                    <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini? Produk yang terkait tidak akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit"
                                            class="inline-flex items-center px-3 py-2 bg-red-50 text-red-600 text-sm font-semibold rounded-lg hover:bg-red-100 transition-all duration-200 border border-red-200">
                                            <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="bg-gray-100 p-6 rounded-full inline-flex mb-4">
                                    <i data-lucide="inbox" class="w-16 h-16 text-gray-400"></i>
                                </div>
                                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Kategori</h3>
                                <p class="text-gray-500">Silakan tambahkan kategori pertama Anda menggunakan form di atas.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Desktop View - Table Layout -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-16">No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Nama Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Produk di Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($categories as $index => $category)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-[#b48a60] bg-opacity-10 text-[#b48a60] font-bold">
                                            {{ $index + 1 }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center">
                                            <div class="bg-[#b48a60] bg-opacity-10 p-2 rounded-lg mr-3">
                                                <i data-lucide="tag" class="w-5 h-5 text-[#b48a60]"></i>
                                            </div>
                                            <div>
                                                <p class="text-base font-bold text-gray-900">{{ $category->name }}</p>
                                                <p class="text-xs text-gray-500">Kategori Produk</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($category->products->isEmpty())
                                            <div class="flex items-center text-gray-400">
                                                <i data-lucide="inbox" class="w-4 h-4 mr-2"></i>
                                                <span class="text-sm italic">Belum ada produk</span>
                                            </div>
                                        @else
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($category->products->take(5) as $product)
                                                    <span class="inline-flex items-center bg-[#c9a36d] text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                                                        <i data-lucide="package" class="w-3 h-3 mr-1"></i>
                                                        {{ Str::limit($product->nama, 15) }}
                                                    </span>
                                                @endforeach
                                                @if($category->products->count() > 5)
                                                    <span class="inline-flex items-center bg-[#8b6f47] text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                                                        +{{ $category->products->count() - 5 }} lainnya
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-700 font-semibold mt-2">
                                                Total: {{ $category->products->count() }} produk
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kategori ini? Produk yang terkait tidak akan terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button 
                                                type="submit"
                                                class="inline-flex items-center px-4 py-2 bg-red-50 text-red-600 text-sm font-semibold rounded-lg hover:bg-red-100 transition-all duration-200 border border-red-200">
                                                <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-16">
                                        <div class="flex flex-col items-center">
                                            <div class="bg-gray-100 p-6 rounded-full mb-4">
                                                <i data-lucide="inbox" class="w-16 h-16 text-gray-400"></i>
                                            </div>
                                            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Kategori</h3>
                                            <p class="text-gray-500">Silakan tambahkan kategori pertama Anda menggunakan form di sebelah kiri.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk inisialisasi Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
@endsection