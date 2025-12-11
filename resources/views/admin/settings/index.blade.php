@extends('layouts.admin')

@section('header')
    Pengaturan Website
@endsection

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        @if(session('success'))
            <div class="mb-4 rounded-md bg-green-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-md bg-red-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Ada beberapa kesalahan dalam formulir:</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('POST')
            
            <!-- Tab Navigation -->
            <div class="border-b border-gray-200 mb-6">
                <nav class="flex space-x-8" aria-label="Tabs">
                    <button type="button" data-tab="home" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm active">
                        Beranda
                    </button>
                    <button type="button" data-tab="theme" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Tema
                    </button>
                    <button type="button" data-tab="info" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Informasi Situs
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <!-- Home Settings Tab -->
            <div class="tab-content active" id="home-tab">
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="border-b border-gray-200 pb-5">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Pengaturan Halaman Beranda</h3>
                        <p class="mt-1 text-sm text-gray-500">Sesuaikan tampilan dan konten halaman beranda.</p>
                    </div>

                    <!-- Hero Section Settings -->
                    <div class="mt-6">
                        <h4 class="text-md font-medium text-gray-800 mb-4">Hero Section</h4>
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-6">
                                <label for="home_hero_title" class="block text-sm font-medium text-gray-700">Judul Hero</label>
                                <input type="text" name="home_hero_title" id="home_hero_title" value="{{ old('home_hero_title', $settings['home_hero_title'] ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-6">
                                <label for="home_hero_subtitle" class="block text-sm font-medium text-gray-700">Subjudul Hero</label>
                                <textarea name="home_hero_subtitle" id="home_hero_subtitle" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">{{ old('home_hero_subtitle', $settings['home_hero_subtitle'] ?? '') }}</textarea>
                            </div>
                            
                            <div class="sm:col-span-6">
                                <label class="block text-sm font-medium text-gray-700">Gambar Hero</label>
                                <div class="mt-2 flex flex-col md:flex-row items-start md:items-center">
                                    <div class="flex-shrink-0 mb-4 md:mb-0">
                                        @if(!empty($settings['home_hero_image']))
                                            <img class="h-32 w-32 rounded-md object-cover" src="{{ $settings['home_hero_image'] }}" alt="Hero image">
                                        @else
                                            <div class="h-32 w-32 rounded-md bg-gray-200 border-2 border-dashed flex items-center justify-center">
                                                <span class="text-gray-500 text-xs text-center">No Image</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="md:ml-5 w-full">
                                        <div class="flex flex-col sm:flex-row items-start sm:items-center">
                                            <label for="home_hero_image" class="bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 cursor-pointer mb-2 sm:mb-0 sm:mr-3">
                                                Upload Gambar
                                            </label>
                                            <input type="file" name="home_hero_image" id="home_hero_image" accept="image/*" class="sr-only">
                                            <p class="text-sm text-gray-500">PNG, JPG, JPEG hingga 2MB</p>
                                        </div>
                                        <div class="mt-4">
                                            <label for="home_hero_image_url" class="block text-sm font-medium text-gray-700">Atau masukkan URL gambar</label>
                                            <input type="url" name="home_hero_image_url" id="home_hero_image_url" value="{{ old('home_hero_image_url', $settings['home_hero_image'] ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Featured Packages Settings -->
                    <div class="mt-8">
                        <h4 class="text-md font-medium text-gray-800 mb-4">Section Paket Unggulan</h4>
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-6">
                                <label for="home_featured_packages_title" class="block text-sm font-medium text-gray-700">Judul Section</label>
                                <input type="text" name="home_featured_packages_title" id="home_featured_packages_title" value="{{ old('home_featured_packages_title', $settings['home_featured_packages_title'] ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-6">
                                <label for="home_featured_packages_subtitle" class="block text-sm font-medium text-gray-700">Subjudul Section</label>
                                <textarea name="home_featured_packages_subtitle" id="home_featured_packages_subtitle" rows="2" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">{{ old('home_featured_packages_subtitle', $settings['home_featured_packages_subtitle'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats Section Settings -->
                    <div class="mt-8">
                        <h4 class="text-md font-medium text-gray-800 mb-4">Section Statistik</h4>
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-3">
                                <label for="home_stats_title" class="block text-sm font-medium text-gray-700">Judul Section</label>
                                <input type="text" name="home_stats_title" id="home_stats_title" value="{{ old('home_stats_title', $settings['home_stats_title'] ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-3">
                                <label for="home_stats_subtitle" class="block text-sm font-medium text-gray-700">Subjudul Section</label>
                                <input type="text" name="home_stats_subtitle" id="home_stats_subtitle" value="{{ old('home_stats_subtitle', $settings['home_stats_subtitle'] ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="home_jamaah_terlayani" class="block text-sm font-medium text-gray-700">Jamaah Terlayani</label>
                                <input type="text" name="home_jamaah_terlayani" id="home_jamaah_terlayani" value="{{ old('home_jamaah_terlayani', $settings['home_jamaah_terlayani'] ?? '5000+') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="home_tahun_pengalaman" class="block text-sm font-medium text-gray-700">Tahun Pengalaman</label>
                                <input type="text" name="home_tahun_pengalaman" id="home_tahun_pengalaman" value="{{ old('home_tahun_pengalaman', $settings['home_tahun_pengalaman'] ?? '10+') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="home_destinasi" class="block text-sm font-medium text-gray-700">Destinasi</label>
                                <input type="text" name="home_destinasi" id="home_destinasi" value="{{ old('home_destinasi', $settings['home_destinasi'] ?? '20+') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Theme Settings Tab -->
            <div class="tab-content" id="theme-tab">
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="border-b border-gray-200 pb-5">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Warna Tema Website</h3>
                        <p class="mt-1 text-sm text-gray-500">Sesuaikan warna tema website.</p>
                    </div>

                    <!-- Color Settings -->
                    <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <div class="sm:col-span-6">
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                                <div>
                                    <label for="site_primary_color" class="block text-sm font-medium text-gray-700">Warna Utama</label>
                                    <div class="mt-1 flex rounded-md shadow-sm">
                                        <input type="color" name="site_primary_color" id="site_primary_color" value="{{ old('site_primary_color', $settings['site_primary_color'] ?? '#22C55E') }}" class="h-10 w-16 border border-gray-300 rounded-l-md focus:ring-green-500 focus:border-green-500">
                                        <span class="inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">#</span>
                                    </div>
                                    <div class="mt-2 flex items-center">
                                        <div class="w-8 h-8 rounded border border-gray-300" style="background-color: {{ $settings['site_primary_color'] ?? '#22C55E' }}"></div>
                                        <span class="ml-2 text-sm text-gray-500">{{ $settings['site_primary_color'] ?? '#22C55E' }}</span>
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="site_secondary_color" class="block text-sm font-medium text-gray-700">Warna Sekunder</label>
                                    <div class="mt-1 flex rounded-md shadow-sm">
                                        <input type="color" name="site_secondary_color" id="site_secondary_color" value="{{ old('site_secondary_color', $settings['site_secondary_color'] ?? '#F59E0B') }}" class="h-10 w-16 border border-gray-300 rounded-l-md focus:ring-green-500 focus:border-green-500">
                                        <span class="inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">#</span>
                                    </div>
                                    <div class="mt-2 flex items-center">
                                        <div class="w-8 h-8 rounded border border-gray-300" style="background-color: {{ $settings['site_secondary_color'] ?? '#F59E0B' }}"></div>
                                        <span class="ml-2 text-sm text-gray-500">{{ $settings['site_secondary_color'] ?? '#F59E0B' }}</span>
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="site_accent_color" class="block text-sm font-medium text-gray-700">Warna Aksen</label>
                                    <div class="mt-1 flex rounded-md shadow-sm">
                                        <input type="color" name="site_accent_color" id="site_accent_color" value="{{ old('site_accent_color', $settings['site_accent_color'] ?? '#10B981') }}" class="h-10 w-16 border border-gray-300 rounded-l-md focus:ring-green-500 focus:border-green-500">
                                        <span class="inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">#</span>
                                    </div>
                                    <div class="mt-2 flex items-center">
                                        <div class="w-8 h-8 rounded border border-gray-300" style="background-color: {{ $settings['site_accent_color'] ?? '#10B981' }}"></div>
                                        <span class="ml-2 text-sm text-gray-500">{{ $settings['site_accent_color'] ?? '#10B981' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Site Info Settings Tab -->
            <div class="tab-content" id="info-tab">
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="border-b border-gray-200 pb-5">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Informasi Situs</h3>
                        <p class="mt-1 text-sm text-gray-500">Informasi dasar tentang situs web.</p>
                    </div>

                    <!-- Site Info Settings -->
                    <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <div class="sm:col-span-6">
                            <label for="site_name" class="block text-sm font-medium text-gray-700">Nama Situs</label>
                            <input type="text" name="site_name" id="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Umroh Management') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                        </div>
                        
                        <div class="sm:col-span-6">
                            <label for="site_description" class="block text-sm font-medium text-gray-700">Deskripsi Situs</label>
                            <textarea name="site_description" id="site_description" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                        </div>
                        
                        <div class="sm:col-span-6">
                            <h4 class="text-md font-medium text-gray-800 mb-4">Informasi Kontak</h4>
                            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                <div class="sm:col-span-6 md:col-span-2">
                                    <label for="site_contact_address" class="block text-sm font-medium text-gray-700">Alamat</label>
                                    <input type="text" name="site_contact_address" id="site_contact_address" value="{{ old('site_contact_address', $settings['site_contact_address'] ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                </div>
                                
                                <div class="sm:col-span-6 md:col-span-2">
                                    <label for="site_contact_phone" class="block text-sm font-medium text-gray-700">Telepon</label>
                                    <input type="text" name="site_contact_phone" id="site_contact_phone" value="{{ old('site_contact_phone', $settings['site_contact_phone'] ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                </div>
                                
                                <div class="sm:col-span-6 md:col-span-2">
                                    <label for="site_contact_email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="site_contact_email" id="site_contact_email" value="{{ old('site_contact_email', $settings['site_contact_email'] ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab navigation
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => btn.classList.remove('active', 'border-green-500', 'text-green-600'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked button
            button.classList.add('active', 'border-green-500', 'text-green-600');
            
            // Show corresponding content
            const tabId = button.getAttribute('data-tab') + '-tab';
            document.getElementById(tabId).classList.add('active');
        });
    });
    
    // Preview image when file is selected
    const imageInput = document.getElementById('home_hero_image');
    imageInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Update preview image
                const preview = document.querySelector('.flex-shrink-0 img') || document.querySelector('.flex-shrink-0 div');
                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    // Create new image element
                    const img = document.createElement('img');
                    img.className = 'h-32 w-32 rounded-md object-cover';
                    img.src = e.target.result;
                    preview.parentNode.replaceChild(img, preview);
                }
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });
    
    // Update color preview when color picker changes
    const colorPickers = document.querySelectorAll('input[type="color"]');
    colorPickers.forEach(picker => {
        picker.addEventListener('input', function() {
            const colorValue = this.value;
            const colorPreview = this.closest('div').nextElementSibling.querySelector('div');
            const colorText = this.closest('div').nextElementSibling.querySelector('span');
            
            if (colorPreview) {
                colorPreview.style.backgroundColor = colorValue;
            }
            
            if (colorText) {
                colorText.textContent = colorValue;
            }
        });
    });
});
</script>
@endsection