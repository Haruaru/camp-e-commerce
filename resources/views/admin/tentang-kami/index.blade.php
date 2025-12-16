@extends('layouts.admin')

@section('title', 'Tentang Kami')

@section('content')
<div class="container mx-auto">
    
    <div class="flex items-center gap-2 mb-6 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
        <span class="text-gray-400">/</span>
        <span class="font-semibold text-gray-900">Tentang Kami</span>
    </div>

    <!-- Page Title with Back Button -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Dashboard / Tentang Kami</h1>
    </div>

    <div class="space-y-6">
        
       
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-2xl font-bold text-gray-900">Siapa Kami</h2>
                <a href="{{ route('admin.tentang-kami.edit', 'siapa-kami') }}" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    <span>Edit</span>
                </a>
            </div>
            <p class="text-gray-700 leading-relaxed">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis et tortor fringilla, ambatukam
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-2xl font-bold text-gray-900">Visi</h2>
                <a href="{{ route('admin.tentang-kami.edit', 'visi') }}" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    <span>Edit</span>
                </a>
            </div>
            <p class="text-gray-700 leading-relaxed">
                Menjadi penyedia layanan terbaik di bidang sewa perlengkapan
            </p>
        </div>

    
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-2xl font-bold text-gray-900">Misi</h2>
                <a href="{{ route('admin.tentang-kami.edit', 'misi') }}" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    <span>Edit</span>
                </a>
            </div>
            <p class="text-gray-700 leading-relaxed">
                Memberikan layanan cepat, berkualitas, dan ramah kepada pelanggan.
            </p>
        </div>

    </div>
</div>
@endsection