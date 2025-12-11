@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="text-center mb-12">
                    <h1 class="text-3xl font-bold text-gray-900">Tentang Kami</h1>
                    <div class="mt-4 h-1 w-20 bg-green-600 mx-auto"></div>
                </div>
                
                <div class="prose max-w-none">
                    <div class="bg-gray-50 rounded-lg p-8 mb-12">
                        <p class="text-lg text-gray-700 text-center">
                            Kami adalah perusahaan penyelenggara ibadah umroh dan haji yang berkomitmen tinggi dalam memberikan pelayanan terbaik kepada jamaah. Dengan pengalaman lebih dari 10 tahun, kami telah melayani ribuan jamaah dari berbagai penjuru Indonesia.
                        </p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <span class="h-8 w-1 bg-green-600 mr-3"></span>
                                Visi
                            </h2>
                            <p class="text-gray-700">
                                Menjadi penyelenggara ibadah umroh dan haji terbaik di Indonesia yang dapat diandalkan dan memberikan pelayanan prima kepada setiap jamaah.
                            </p>
                            
                            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-6 flex items-center">
                                <span class="h-8 w-1 bg-green-600 mr-3"></span>
                                Misi
                            </h2>
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <svg class="h-6 w-6 text-green-500 mr-2 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700">Memberikan pelayanan terbaik dengan fasilitas lengkap</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="h-6 w-6 text-green-500 mr-2 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700">Menyediakan paket umroh dan haji dengan harga terjangkau</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="h-6 w-6 text-green-500 mr-2 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700">Memastikan kenyamanan dan keamanan jamaah selama perjalanan</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="h-6 w-6 text-green-500 mr-2 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700">Meningkatkan kualitas SDM dan sistem pelayanan</span>
                                </li>
                            </ul>
                        </div>
                        
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <span class="h-8 w-1 bg-green-600 mr-3"></span>
                                Nilai-nilai Perusahaan
                            </h2>
                            <div class="space-y-6">
                                <div class="border-l-4 border-green-500 pl-4 py-1">
                                    <h3 class="text-xl font-semibold text-gray-900">Integritas</h3>
                                    <p class="text-gray-700 mt-2">Menjalankan bisnis dengan jujur dan transparan</p>
                                </div>
                                
                                <div class="border-l-4 border-green-500 pl-4 py-1">
                                    <h3 class="text-xl font-semibold text-gray-900">Komitmen</h3>
                                    <p class="text-gray-700 mt-2">Berkomitmen tinggi terhadap kepuasan jamaah</p>
                                </div>
                                
                                <div class="border-l-4 border-green-500 pl-4 py-1">
                                    <h3 class="text-xl font-semibold text-gray-900">Profesionalisme</h3>
                                    <p class="text-gray-700 mt-2">Memberikan pelayanan dengan standar profesional</p>
                                </div>
                                
                                <div class="border-l-4 border-green-500 pl-4 py-1">
                                    <h3 class="text-xl font-semibold text-gray-900">Kepedulian</h3>
                                    <p class="text-gray-700 mt-2">Peduli terhadap kebutuhan dan kenyamanan jamaah</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection