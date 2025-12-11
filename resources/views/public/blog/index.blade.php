@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Blog & Artikel</h2>
                    <div class="flex space-x-4">
                        <form method="GET" action="{{ route('blog.index') }}" class="flex space-x-2">
                            <input type="text" name="search" placeholder="Cari artikel..." value="{{ request('search') }}" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm rounded-md">
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                Cari
                            </button>
                        </form>
                    </div>
                </div>

                @if($blogs->count() > 0)
                    <div class="grid grid-cols-1 gap-8">
                        @foreach($blogs as $blog)
                            <div class="flex flex-col md:flex-row overflow-hidden rounded-lg shadow-md">
                                @if($blog->image)
                                    <div class="md:w-1/3">
                                        <img class="h-48 w-full object-cover" src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                                    </div>
                                @endif
                                <div class="p-6 {{ $blog->image ? 'md:w-2/3' : 'w-full' }}">
                                    <div class="flex items-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ $blog->published_at ? $blog->published_at->format('d M Y') : 'Draft' }}
                                        </span>
                                        @if($blog->user)
                                            <span class="ml-2 text-sm text-gray-500">Oleh {{ $blog->user->name }}</span>
                                        @endif
                                    </div>
                                    <h3 class="mt-2 text-xl font-bold text-gray-900">{{ $blog->title }}</h3>
                                    @if($blog->excerpt)
                                        <p class="mt-3 text-gray-600">{{ $blog->excerpt }}</p>
                                    @endif
                                    <div class="mt-4">
                                        <a href="{{ route('blog.show', $blog) }}" class="text-green-600 hover:text-green-800 font-medium">
                                            Baca selengkapnya →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $blogs->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada artikel</h3>
                        <p class="mt-1 text-sm text-gray-500">Tidak ada artikel yang sesuai dengan pencarian Anda.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection