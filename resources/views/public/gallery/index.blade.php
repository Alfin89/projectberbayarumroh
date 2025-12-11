@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Gallery</h2>
                    <div class="flex space-x-4">
                        <form method="GET" action="{{ route('gallery.index') }}" class="flex space-x-2">
                            <select name="kategori" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm rounded-md">
                                <option value="">Semua Kategori</option>
                                <option value="umroh" {{ request('kategori') == 'umroh' ? 'selected' : '' }}>Umroh</option>
                                <option value="haji" {{ request('kategori') == 'haji' ? 'selected' : '' }}>Haji</option>
                                <option value="fasilitas" {{ request('kategori') == 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                                <option value="kegiatan" {{ request('kategori') == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                            </select>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                Filter
                            </button>
                        </form>
                    </div>
                </div>

                @if($galleries->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($galleries as $gallery)
                            <div class="overflow-hidden rounded-lg shadow-md">
                                @if($gallery->image)
                                    <img class="h-48 w-full object-cover" src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
                                @else
                                    <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-48 flex items-center justify-center">
                                        <span class="text-gray-500">No Image</span>
                                    </div>
                                @endif
                                <div class="p-4 bg-white">
                                    <h3 class="text-lg font-medium text-gray-900">{{ $gallery->title }}</h3>
                                    <p class="mt-1 text-sm text-gray-500">{{ $gallery->description }}</p>
                                    <div class="mt-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ ucfirst($gallery->kategori) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $galleries->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada gambar</h3>
                        <p class="mt-1 text-sm text-gray-500">Tidak ada gambar yang sesuai dengan filter yang Anda pilih.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection