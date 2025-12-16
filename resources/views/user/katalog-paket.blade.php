@extends('layouts.user')

@section('title', 'Katalog Paket - X Adventure')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Katalog Paket</h1>
    <p class="text-gray-600 mb-8">Jumlah: {{ $pakets->total() }} Produk</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($pakets as $paket)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
            <div class="relative h-48 bg-gray-300">
                <img src="{{ asset('storage/' . ($paket->gambar_paket ?? 'placeholder.jpg')) }}" alt="{{ $paket->nama_paket }}" class="w-full h-full object-cover">
                @php
                    $status = $paket->status->first();
                @endphp
                <span class="absolute top-2 left-2 px-3 py-1 rounded text-xs text-white {{ $status && $status->status_ketersediaan == 'Available' ? 'bg-green-500' : 'bg-gray-500' }}">
                    {{ $status ? $status->status_ketersediaan : 'Unknown' }}
                </span>
            </div>
            <div class="p-4">
                <div class="bg-gray-800 text-white text-center py-2 mb-3 font-bold">
                    {{ strtoupper($paket->nama_paket) }}
                </div>
                <div class="text-sm text-gray-600 mb-2 max-h-20 overflow-y-auto">
                    @foreach($paket->peralatan as $alat)
                        • {{ $alat->nama_alat }}<br>
                    @endforeach
                </div>
                <div class="text-orange-500 font-bold text-xl mb-4">
                    Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}
                </div>
                <div class="flex gap-2">
                    @if($status && $status->status_ketersediaan == 'Available')
                    <button onclick="showAddToCartModalPaket({{ $paket->id_paket }}, '{{ $paket->nama_paket }}', {{ $paket->harga_paket }})" class="flex-1 border border-orange-500 text-orange-500 py-2 rounded text-center hover:bg-orange-50">
                        Tambah
                    </button>
                    <button onclick="showAddToCartModalPaket({{ $paket->id_paket }}, '{{ $paket->nama_paket }}', {{ $paket->harga_paket }})" class="flex-1 bg-orange-500 text-white py-2 rounded hover:bg-orange-600">
                        Sewa
                    </button>
                    @else
                    <button disabled class="w-full bg-gray-400 text-white py-2 rounded cursor-not-allowed">
                        Tidak Tersedia
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $pakets->links() }}
    </div>
</div>


<div id="addToCartModalPaket" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
        <h3 class="text-xl font-bold mb-4">Tambah Paket ke Keranjang</h3>
        <form action="{{ route('keranjang.tambah') }}" method="POST">
            @csrf
            <input type="hidden" name="tipe" value="paket">
            <input type="hidden" name="id" id="modal_paket_id">
            
            <div class="mb-4">
                <p class="text-gray-700 font-semibold" id="modal_paket_nama"></p>
                <p class="text-orange-500 font-bold text-xl" id="modal_paket_harga"></p>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Tanggal Mulai Peminjaman</label>
                <input type="date" name="mulai_peminjaman" required min="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border rounded focus:ring-2 focus:ring-orange-500">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">Tanggal Selesai Peminjaman</label>
                <input type="date" name="selesai_peminjaman" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full px-4 py-2 border rounded focus:ring-2 focus:ring-orange-500">
            </div>
            
            <div class="flex gap-4">
                <button type="button" onclick="closeAddToCartModalPaket()" class="flex-1 bg-gray-500 text-white py-2 rounded hover:bg-gray-600">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-orange-500 text-white py-2 rounded hover:bg-orange-600">
                    Tambah ke Keranjang
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddToCartModalPaket(id, nama, harga) {
    document.getElementById('modal_paket_id').value = id;
    document.getElementById('modal_paket_nama').textContent = nama;
    document.getElementById('modal_paket_harga').textContent = 'Rp ' + harga.toLocaleString('id-ID');
    document.getElementById('addToCartModalPaket').classList.remove('hidden');
}

function closeAddToCartModalPaket() {
    document.getElementById('addToCartModalPaket').classList.add('hidden');
}


document.getElementById('addToCartModalPaket').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddToCartModalPaket();
    }
});
</script>
@endsection