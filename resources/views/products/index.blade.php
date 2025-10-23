<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- ✅ Notifikasi sukses --}}
                @if (session('success'))
                    <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-md">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- 🔘 Tombol tambah produk --}}
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium">Semua Produk</h3>
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                        + Tambah Produk
                    </a>

                    <form action="{{ route('products.index') }}" method="GET" class="flex space-x-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama produk..." 
                            class="border border-gray-300 rounded-md px-3 py-1">
                        
                        <select name="category_id" class="rounded-md border-gray-300">
                            <option value="all">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->name }}" 
                                    {{ request('category_id') == $category->name ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" 
                                class="bg-blue-600 text-white px-3 py-1 rounded-md hover:bg-blue-700">
                            Cari
                        </button>
                    </form>
                </div>


                {{-- 📋 Tabel daftar produk --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">No</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Product</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Category</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-600 uppercase tracking-wider">Price $</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-600 uppercase tracking-wider">Stock</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($products as $product)
                                <tr>
                                    <td class="px-4 py-2 text-gray-700">
                                        {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                                    </td>
                                    <td class="px-4 py-2 text-gray-900">{{ $product->name }}</td>
                                    <td class="px-4 py-2 text-gray-600">{{ $product->category->name ?? '-' }}</td>
                                    <td class="px-4 py-2 text-right text-gray-700"> {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-right text-gray-700">{{ $product->stock }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="text-yellow-600 hover:text-yellow-800 font-medium mr-3">Edit</a>

                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-3 text-center text-gray-500">Belum ada produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- 📄 Pagination --}}
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
