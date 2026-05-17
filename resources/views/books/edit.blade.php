@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 flex items-center">
            <i class="fas fa-edit text-blue-500 mr-3"></i>
            Edit Buku
        </h2>

        <form action="{{ route('books.update', $book) }}" method="POST">
            @csrf
            @method('PUT')
            <!-- FORM SAMA PERSIS seperti create.blade.php, tapi value="$book->field" -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Buku *</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" required
                           class="w-full px-4 py-3 border @error('title') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-blue-500">
                </div>
                <!-- ... SEMUA FIELD SAMA, ganti value="{{ old('field', $book->field) }}" ... -->
            </div>
            <!-- Buttons sama -->
        </form>
    </div>
</div>
@endsection