@extends('layouts.app')

@section('title', 'Detail Kategori Event')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fas fa-tag text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Detail Kategori</h1>
                        <p class="text-sm text-gray-600">{{ $category->name }}</p>
                    </div>
                </div>
                <div class="flex space-x-3">
                    @can('edit categories')
                        <a href="{{ route('categories.edit', $category) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            <i class="fas fa-edit mr-2"></i>
                            Edit Kategori
                        </a>
                    @endcan
                    <a href="{{ route('categories.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Category Info Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-gray-400"></i>
                    Informasi Kategori
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">ID Kategori</label>
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                    #{{ $category->id }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $category->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <p class="text-gray-600 {{ $category->description ? '' : 'text-gray-400 italic' }}">
                                {{ $category->description ?: 'Tidak ada deskripsi' }}
                            </p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Dibuat</label>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar-plus mr-2 text-gray-400"></i>
                                {{ $category->created_at->format('d M Y \p\a\d\a H:i') }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Terakhir Diupdate</label>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar-check mr-2 text-gray-400"></i>
                                {{ $category->updated_at->format('d M Y \p\a\d\a H:i') }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Total Event</label>
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ $category->events->count() }} Event
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events in Category Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-calendar-alt mr-2 text-gray-400"></i>
                    Event dalam Kategori Ini
                </h2>
            </div>
            <div class="p-6">
                @if($category->events && $category->events->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($category->events as $event)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition duration-150 ease-in-out">
                                <div class="flex items-start justify-between mb-2">
                                    <h3 class="text-sm font-semibold text-gray-900 line-clamp-1">{{ $event->title }}</h3>
                                    {!! $event->status_badge !!}
                                </div>
                                <div class="space-y-1 text-xs text-gray-600">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                                        {{ $event->date->format('d M Y H:i') }}
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                                        {{ $event->location }}
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-users mr-2 text-gray-400"></i>
                                        Kapasitas: {{ $event->capacity ?: 'Tidak terbatas' }}
                                    </div>
                                </div>
                                <div class="mt-3 flex justify-between items-center">
                                    @if($event->ticketTypes->count() > 0)
                                        @php
                                            $minPrice = $event->ticketTypes->min('price');
                                            $maxPrice = $event->ticketTypes->max('price');
                                        @endphp
                                        @if($minPrice == $maxPrice)
                                            <span class="text-sm font-semibold text-green-600">
                                                Rp {{ number_format($minPrice, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-sm font-semibold text-green-600">
                                                Rp {{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-sm font-semibold text-green-600">
                                            Rp {{ number_format($event->price, 0, ',', '.') }}
                                        </span>
                                    @endif
                                    @can('view events')
                                        <a href="{{ route('events.show', $event) }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                            Lihat Detail →
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="mx-auto h-16 w-16 text-gray-400 mb-4">
                            <i class="fas fa-calendar-times text-4xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada event</h3>
                        <p class="text-gray-500 mb-4">Kategori ini belum memiliki event yang terkait.</p>
                        @can('create events')
                            <a href="{{ route('events.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Event Pertama
                            </a>
                        @endcan
                    </div>
                @endif
            </div>
        </div>

        <!-- Statistics Card -->
        @if($category->events->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-green-100 rounded-lg">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Event Published</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $category->events->where('status', 'published')->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-yellow-100 rounded-lg">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Event Draft</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $category->events->where('status', 'draft')->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-red-100 rounded-lg">
                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Event Cancelled</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $category->events->where('status', 'cancelled')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Danger Zone -->
        @can('delete categories')
            <div class="bg-white rounded-lg shadow-sm border border-red-200">
                <div class="px-6 py-4 border-b border-red-200 bg-red-50">
                    <h2 class="text-lg font-semibold text-red-900 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Zona Berbahaya
                    </h2>
                </div>
                <div class="p-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Penghapusan Permanen</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <p>Menghapus kategori ini akan:</p>
                                    <ul class="list-disc list-inside mt-1 space-y-1">
                                        <li>Menghapus kategori secara permanen</li>
                                        <li>Menghapus semua event yang terkait dengan kategori ini</li>
                                        <li>Tindakan ini tidak dapat dibatalkan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua event terkait akan ikut terhapus dan tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out">
                                <i class="fas fa-trash mr-2"></i>
                                Hapus Kategori
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endcan
    </div>
</div>

<style>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection