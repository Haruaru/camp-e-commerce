@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-900">Dashboard</h1>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
      
        <a href="#" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 hover:shadow-md transition text-center">
            <h3 class="text-xl font-bold text-gray-900">Masukan</h3>
        </a>


        <a href="{{ route('admin.tentang-kami.index') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 hover:shadow-md transition text-center">
            <h3 class="text-xl font-bold text-gray-900">Tentang Kami</h3>
        </a>

        <a href="#" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 hover:shadow-md transition text-center">
            <h3 class="text-xl font-bold text-gray-900">Layanan Pelanggan</h3>
        </a>

 
        <a href="#" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 hover:shadow-md transition text-center">
            <h3 class="text-xl font-bold text-gray-900">Lokasi</h3>
        </a>

       
        <a href="#" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 hover:shadow-md transition text-center">
            <h3 class="text-xl font-bold text-gray-900">Proses Pembayaran</h3>
        </a>


        <a href="#" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 hover:shadow-md transition text-center">
            <h3 class="text-xl font-bold text-gray-900">Proses Pengambilan Peralatan</h3>
        </a>

      
        <a href="#" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 hover:shadow-md transition text-center">
            <h3 class="text-xl font-bold text-gray-900">Kebijakan Peminjaman Peralatan</h3>
        </a>


        <a href="#" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 hover:shadow-md transition text-center">
            <h3 class="text-xl font-bold text-gray-900">Kebijakan Privasi</h3>
        </a>

    </div>
</div>
@endsection