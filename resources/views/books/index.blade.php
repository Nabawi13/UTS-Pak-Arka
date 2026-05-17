@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="bg-white rounded-2xl shadow-2xl p-8 border border-gray-100">
    <!-- Buttons -->
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
            <i class="fas fa-book text-blue-500 mr-3"></i>
            Daftar Buku
        </h2>
        <a href="{{ route('books.create') }}" 
           class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all">
            <i class="fas fa-plus mr-2"></i>Tambah Buku
        </a>
    </div>

    <!-- Search & Filter -->
    <form method="GET" class="mb-8 p-4 bg-gray-50 rounded-xl">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="🔍 Cari judul/penulis..." 
                   class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            <input type="number" name="year" value="{{ request('year') }}" 
                   placeholder="Tahun" min="1900" max="2026"
                   class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-3 px-4 rounded-xl">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="{{ route('books.index') }}" class="px-4 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-xl">
                    Clear
                </a>
            </div>
        </div>
    </form>

    <!-- Books Table -->
    <div class="overflow-x-auto">
        <table class="w-full bg-white rounded-xl shadow-lg">
            <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left rounded-tl-xl">Judul</th>
                    <th class="px-6 py-4 text-left">Penulis</th>
                    <th class="px-6 py-4 text-left">Tahun</th>
                    <th class="px-6 py-4 text-left">ISBN</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($books as $book)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $book->title }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $book->author }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $book->year }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $book->isbn }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('books.edit', $book) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" 
                                    class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-book-open text-4xl mb-4 block"></i>
                        Belum ada buku
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $books->links() }}
    </div>
</div>
@endsection