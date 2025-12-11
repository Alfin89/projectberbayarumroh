@extends('layouts.admin')

@section('header')
    Detail Artikel Blog
@endsection

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $blog->title }}</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin.blog.edit', $blog) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Edit
                </a>
                <form action="{{ route('admin.blog.destroy', $blog) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="px-4 py-5 sm:px-6">
        <div class="grid grid-cols-1 gap-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($blog->status == 'draft')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Draft
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Published
                                </span>
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Penulis</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $blog->user->name }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Tanggal Publikasi</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $blog->published_at ? $blog->published_at->format('d F Y') : '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Tanggal Dibuat</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $blog->created_at->format('d F Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
            
            @if($blog->image)
                <div>
                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-auto rounded-lg">
                </div>
            @endif
            
            @if($blog->excerpt)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Ringkasan</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $blog->excerpt }}</dd>
                </div>
            @endif
            
            <div>
                <dt class="text-sm font-medium text-gray-500">Konten</dt>
                <dd class="mt-1 text-sm text-gray-900 prose max-w-none">
                    {!! nl2br(e($blog->content)) !!}
                </dd>
            </div>
        </div>
    </div>
</div>
@endsection