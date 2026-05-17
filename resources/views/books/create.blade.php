@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 flex items-center">
            <i class="fas fa-plus-circle text-green-500 mr-3"></i>
            Tambah Buku Baru
        </h2>

        <form action="{{ route('books.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Buku *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           class="w-full px-4 py-3 border @error('title') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-blue-500">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penulis *</label>
                    <input type="text" name="author" value="{{ old('author') }}" required
                           class="w-full px-4 py-3 border @error('author') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Terbit *</label>
                    <input type="number" name="year" value="{{ old('year') }}" min="1900" max="2026" required
                           class="w-full px-4 py-3 border @error('year') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ISBN *</label>
                    <input type="text" name="isbn" value="{{ old('isbn') }}" required
                           class="w-full px-4 py-3 border @error('isbn') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="mt-8 flex gap-4">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg">
                    <i class="fas fa-save mr-2"></i>Simpan Buku
                </button>
                <a href="{{ route('books.index') }}" 
                   class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-4 px-8 rounded-xl shadow-lg text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection