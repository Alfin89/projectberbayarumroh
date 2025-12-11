@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Paket Umroh & Haji</h2>
                    <div class="flex-1 min-w-0"></div>
                    <form method="GET" action="{{ route('paket.index') }}" class="flex flex-col md:flex-row md:items-center space-y-2 md:space-y-0 md:space-x-2 mt-4 md:mt-0">
                        <select name="jenis" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm rounded-md">
                            <option value="">Semua Jenis</option>
                            <option value="umroh" {{ request('jenis') == 'umroh' ? 'selected' : '' }}>Umroh</option>
                            <option value="haji" {{ request('jenis') == 'haji' ? 'selected' : '' }}>Haji</option>
                        </select>
                        <input type="text" name="search" placeholder="Cari paket..." value="{{ request('search') }}" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm rounded-md">
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Filter
                        </button>
                    </form>
                </div>

                @if($packages->count() > 0)
                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($packages as $package)
                            <x-paket-card :paket="$package" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $packages->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada paket</h3>
                        <p class="mt-1 text-sm text-gray-500">Tidak ada paket yang sesuai dengan filter yang Anda pilih.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection