@props(['paket'])

<div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 h-full flex flex-col">
    @if($paket->image)
        <img class="w-full h-48 object-cover" src="{{ asset('storage/' . $paket->image) }}" alt="{{ $paket->nama_paket }}">
    @else
        <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-48 flex items-center justify-center">
            <span class="text-gray-500">No Image</span>
        </div>
    @endif
    <div class="p-4 sm:p-6 flex-grow flex flex-col">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 sm:gap-0">
            <div class="flex-1">
                <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-medium bg-green-100 text-green-800">
                    {{ ucfirst($paket->jenis_paket) }}
                </span>
                <h3 class="mt-2 text-lg sm:text-xl font-bold text-gray-900 break-words">{{ $paket->nama_paket }}</h3>
            </div>
            <span class="text-xl sm:text-2xl font-bold text-green-600 whitespace-nowrap">Rp{{ number_format($paket->harga, 0, ',', '.') }}</span>
        </div>
        <div class="mt-3 flex items-center text-xs sm:text-sm text-gray-500">
            <svg class="flex-shrink-0 mr-1 sm:mr-1.5 h-4 sm:h-5 w-4 sm:w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
            </svg>
            {{ $paket->durasi }}
        </div>
        <div class="mt-1 sm:mt-2 flex items-center text-xs sm:text-sm text-gray-500">
            <svg class="flex-shrink-0 mr-1 sm:mr-1.5 h-4 sm:h-5 w-4 sm:w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
            </svg>
            Tersedia: {{ $paket->tersedia }} / {{ $paket->kuota }}
        </div>
        <p class="mt-3 sm:mt-4 text-xs sm:text-sm text-gray-600 line-clamp-2 flex-grow break-words">{{ Str::limit($paket->deskripsi, 100) }}</p>
        <div class="mt-4 sm:mt-6">
            <a href="{{ route('paket.show', $paket) }}" class="w-full inline-flex justify-center items-center px-3 sm:px-4 py-2 border border-transparent text-xs sm:text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Detail & Daftar
            </a>
        </div>
    </div>
</div>