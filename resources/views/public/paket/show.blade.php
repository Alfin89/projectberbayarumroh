@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            {{ ucfirst($paket->jenis_paket) }}
                        </span>
                        <h1 class="mt-2 text-3xl font-bold text-gray-900">{{ $paket->nama_paket }}</h1>
                    </div>
                    <span class="text-3xl font-bold text-green-600">Rp{{ number_format($paket->harga, 0, ',', '.') }}</span>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        @if($paket->image)
                            <img class="w-full h-64 object-cover rounded-lg" src="{{ asset('storage/' . $paket->image) }}" alt="{{ $paket->nama_paket }}">
                        @else
                            <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-64 flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif
                    </div>
                    <div>
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900">Detail Paket</h3>
                            <dl class="mt-4 space-y-3">
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-500">Durasi</dt>
                                    <dd class="text-sm text-gray-900">{{ $paket->durasi }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-500">Keberangkatan</dt>
                                    <dd class="text-sm text-gray-900">{{ $paket->keberangkatan->format('d F Y') }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-500">Kuota</dt>
                                    <dd class="text-sm text-gray-900">{{ $paket->kuota }} Jamaah</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-500">Tersedia</dt>
                                    <dd class="text-sm text-gray-900">{{ $paket->tersedia }} Jamaah</dd>
                                </div>
                            </dl>
                            <div class="mt-6">
                                @if($paket->tersedia > 0)
                                    <a href="{{ route('jamaah.create') }}?paket={{ $paket->id }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        Daftar Sekarang
                                    </a>
                                @else
                                    <button disabled class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-gray-400 cursor-not-allowed">
                                        Kuota Penuh
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-lg font-medium text-gray-900">Deskripsi</h3>
                    <div class="mt-2 text-gray-600 prose max-w-none">
                        {{ $paket->deskripsi }}
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-lg font-medium text-gray-900">Fasilitas</h3>
                    <div class="mt-2 text-gray-600 prose max-w-none">
                        {{ $paket->fasilitas }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection