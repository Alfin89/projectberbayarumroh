@extends('layouts.app')

@section('content')
<div class="relative bg-white overflow-hidden min-h-screen md:min-h-[800px] flex items-center">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 w-full mb-10 md:mb-0 md:pr-10">
                <main class="mx-auto max-w-3xl">
                    <div class="text-left">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl tracking-tight font-extrabold text-gray-900">
                            <span class="block">{{ $site_settings['home_hero_title'] ?? 'Pelayanan Umroh &' }}</span>
                            <span class="block text-primary mt-2 md:mt-4">{{ $site_settings['home_hero_subtitle'] ?? 'Haji Terbaik' }}</span>
                        </h1>
                        <p class="mt-6 text-lg md:text-xl lg:text-2xl text-gray-500 max-w-2xl">
                            {{ $site_settings['home_hero_subtitle'] ?? 'Kami menyediakan paket umroh dan haji dengan fasilitas lengkap, pelayanan profesional, dan harga terjangkau untuk memudahkan ibadah Anda.' }}
                        </p>
                        <div class="mt-8 md:mt-10 space-y-4 md:space-y-0 md:space-x-4 md:flex md:justify-start">
                            <div class="rounded-md shadow">
                                <a href="{{ route('paket.index') }}" class="w-full flex items-center justify-center px-8 py-4 md:py-5 border border-transparent text-lg font-medium rounded-md text-white bg-primary hover:bg-secondary transition duration-300">
                                    Lihat Paket
                                </a>
                            </div>
                            <div class="mt-3 md:mt-0">
                                <a href="{{ route('jamaah.create') }}" class="w-full flex items-center justify-center px-8 py-4 md:py-5 border border-transparent text-lg font-medium rounded-md shadow-sm text-primary bg-primary-100 hover:bg-primary-200 transition duration-300">
                                    Daftar Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div class="md:w-1/2 w-full flex justify-center">
                <div class="relative overflow-hidden rounded-3xl shadow-2xl transform transition-all duration-700 hover:scale-[1.02] w-full max-w-2xl">
                    <img class="h-64 sm:h-80 md:h-96 lg:h-[500px] xl:h-[600px] w-full object-cover rounded-3xl transition-opacity duration-300 hover:opacity-90" src="{{ $site_settings['home_hero_image'] ?? 'https://images.unsplash.com/photo-1564769662533-4f00a87547ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80' }}" alt="Hero Image">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-60 rounded-3xl"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Packages -->
@if($packages->count() > 0)
<div class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="text-center">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                        {{ $site_settings['home_featured_packages_title'] ?? 'Paket Unggulan' }}
                    </h2>
                    <p class="mt-3 max-w-2xl mx-auto text-lg md:text-xl text-gray-500">
                        {{ $site_settings['home_featured_packages_subtitle'] ?? 'Paket umroh dan haji terbaik dengan fasilitas lengkap' }}
                    </p>
                </div>

                <div class="mt-10">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($packages as $package)
                            <x-paket-card :paket="$package" />
                        @endforeach
                    </div>
                </div>

                <div class="mt-10 text-center">
                    <a href="{{ route('paket.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-300">
                        Lihat Semua Paket
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Stats -->
<div class="py-12 bg-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-2xl md:text-3xl font-extrabold text-white">
                {{ $site_settings['home_stats_title'] ?? 'Statistik Kami' }}
            </h2>
            <p class="mt-3 text-lg md:text-xl text-primary-200">
                {{ $site_settings['home_stats_subtitle'] ?? 'Pengalaman dan kepercayaan dari ribuan jamaah' }}
            </p>
        </div>
    </div>
    <div class="mt-10 bg-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto">
                <dl class="rounded-lg bg-secondary shadow-lg grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="flex flex-col border-b border-primary-500 p-6 text-center sm:border-0 sm:border-r">
                        <dt class="order-2 mt-2 text-base md:text-lg leading-6 font-medium text-primary-200">
                            Jamaah Terlayani
                        </dt>
                        <dd class="order-1 text-4xl md:text-5xl font-extrabold text-white">
                            {{ $site_settings['home_jamaah_terlayani'] ?? '5000+' }}
                        </dd>
                    </div>
                    <div class="flex flex-col border-t border-b border-primary-500 p-6 text-center sm:border-0 sm:border-l sm:border-r">
                        <dt class="order-2 mt-2 text-base md:text-lg leading-6 font-medium text-primary-200">
                            Tahun Pengalaman
                        </dt>
                        <dd class="order-1 text-4xl md:text-5xl font-extrabold text-white">
                            {{ $site_settings['home_tahun_pengalaman'] ?? '10+' }}
                        </dd>
                    </div>
                    <div class="flex flex-col border-t border-primary-500 p-6 text-center sm:border-0 sm:border-l">
                        <dt class="order-2 mt-2 text-base md:text-lg leading-6 font-medium text-primary-200">
                            Destinasi
                        </dt>
                        <dd class="order-1 text-4xl md:text-5xl font-extrabold text-white">
                            {{ $site_settings['home_destinasi'] ?? '20+' }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection