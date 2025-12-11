@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="text-center mb-12">
                    <h1 class="text-3xl font-bold text-gray-900">Kontak Kami</h1>
                    <div class="mt-4 h-1 w-20 bg-green-600 mx-auto"></div>
                    <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto">
                        Punya pertanyaan atau ingin informasi lebih lanjut? Jangan ragu untuk menghubungi kami.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-1">
                        <div class="bg-gray-50 rounded-lg p-8 h-full">
                            <h2 class="text-2xl font-bold text-gray-900 mb-8">Informasi Kontak</h2>
                            
                            <div class="space-y-8">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                                        <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">Alamat</h3>
                                        <p class="mt-1 text-gray-600">Jl. Contoh Alamat No. 123</p>
                                        <p class="text-gray-600">Jakarta, Indonesia 12345</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                                        <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">Telepon</h3>
                                        <p class="mt-1 text-gray-600">(021) 12345678</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                                        <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">Email</h3>
                                        <p class="mt-1 text-gray-600">info@umrohmanagement.com</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-12">
                                <h2 class="text-2xl font-bold text-gray-900 mb-6">Jam Operasional</h2>
                                <div class="space-y-4">
                                    <div class="flex justify-between border-b border-gray-200 pb-3">
                                        <span class="text-gray-600">Senin - Jumat</span>
                                        <span class="font-medium text-gray-900">08:00 - 17:00</span>
                                    </div>
                                    <div class="flex justify-between border-b border-gray-200 pb-3">
                                        <span class="text-gray-600">Sabtu</span>
                                        <span class="font-medium text-gray-900">08:00 - 15:00</span>
                                    </div>
                                    <div class="flex justify-between border-b border-gray-200 pb-3">
                                        <span class="text-gray-600">Minggu</span>
                                        <span class="font-medium text-gray-900">09:00 - 14:00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="lg:col-span-2">
                        <div class="bg-white border border-gray-200 rounded-lg p-8 shadow-sm">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
                            <form class="space-y-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                                        <input type="text" id="name" name="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                    </div>
                                    
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" id="email" name="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="subject" class="block text-sm font-medium text-gray-700">Subjek</label>
                                    <input type="text" id="subject" name="subject" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                </div>
                                
                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700">Pesan</label>
                                    <textarea id="message" name="message" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm"></textarea>
                                </div>
                                
                                <div>
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        Kirim Pesan
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="mt-12 bg-green-50 rounded-lg p-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Lokasi Kami</h2>
                            <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.277413906115!2d106.8251233147689!3d-6.227111995483201!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3a1d0a0a0a1%3A0x2e69f3a1d0a0a0a1!2sJakarta!5e0!3m2!1sen!2sid!4v1612345678901!5m2!1sen!2sid" class="w-full h-full rounded-lg border-0" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection