@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">습관 수정</h1>

    <form action="{{ route('habits.update', $habit) }}" method="POST" class="bg-white rounded-lg shadow-sm border p-6 max-w-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">습관 이름</label>
            <input type="text" name="name" id="name" value="{{ old('name', $habit->name) }}" required
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="color" class="block text-sm font-medium text-gray-700 mb-1">색상</label>
            <input type="color" name="color" id="color" value="{{ old('color', $habit->color) }}"
                   class="w-16 h-10 border-gray-300 rounded cursor-pointer">
            @error('color')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition">
                수정
            </button>
            <a href="{{ route('habits.index') }}" class="text-gray-500 hover:text-gray-700 px-4 py-2">취소</a>
        </div>
    </form>
@endsection
