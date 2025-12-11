@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        {{ $blog->published_at ? $blog->published_at->format('d M Y') : 'Draft' }}
                    </span>
                    @if($blog->user)
                        <span class="ml-2 text-sm text-gray-500">Oleh {{ $blog->user->name }}</span>
                    @endif
                </div>
                <h1 class="mt-2 text-3xl font-bold text-gray-900">{{ $blog->title }}</h1>

                @if($blog->image)
                    <div class="mt-6">
                        <img class="w-full h-64 object-cover rounded-lg" src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                    </div>
                @endif

                <div class="mt-6 prose max-w-none">
                    {!! nl2br(e($blog->content)) !!}
                </div>

                <div class="mt-8">
                    <a href="{{ route('blog.index') }}" class="text-green-600 hover:text-green-800 font-medium">
                        ← Kembali ke blog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection