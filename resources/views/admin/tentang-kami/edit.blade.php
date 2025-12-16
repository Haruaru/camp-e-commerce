@extends('layouts.admin')

@section('title', 'Edit - Siapa Kami')

@section('content')
<div class="container mx-auto">
   
    <div class="flex items-center gap-2 mb-6 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
        <span class="text-gray-400">/</span>
        <a href="{{ route('admin.tentang-kami.index') }}" class="text-gray-600 hover:text-gray-900">Tentang Kami</a>
        <span class="text-gray-400">/</span>
        <span class="font-semibold text-gray-900">Edit - {{ ucfirst(str_replace('-', ' ', $section)) }}</span>
    </div>

  
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.tentang-kami.index') }}" class="text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Dashboard / Tentang Kami / Edit - {{ ucfirst(str_replace('-', ' ', $section)) }}</h1>
    </div>

  
    <form action="{{ route('admin.tentang-kami.update', $section) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ ucfirst(str_replace('-', ' ', $section)) }}</h2>
            
            <textarea 
                name="content" 
                rows="10" 
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('content') border-red-500 @enderror"
                placeholder="Masukkan konten..."
            >{{ old('content', $content ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis et tortor fringilla, ambatukam') }}</textarea>
            
            @error('content')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <a href="{{ route('admin.tentang-kami.index') }}" class="flex-1 bg-red-500 text-white py-3 rounded-lg text-center hover:bg-red-600 transition font-semibold">
                Cancel
            </a>
            <button type="submit" class="flex-1 bg-green-500 text-white py-3 rounded-lg hover:bg-green-600 transition font-semibold">
                Save
            </button>
        </div>
    </form>
</div>
@endsection


