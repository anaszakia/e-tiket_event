@extends('layouts.app')

@section('title', 'Daftar Event')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Daftar Event</h1>
                    <p class="mt-1 text-sm text-gray-600">Kelola semua event yang tersedia di platform</p>
                </div>
                @can('create events')
                    <a href="{{ route('events.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Event
                    </a>
                @endcan
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Event</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $events->total() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Published</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $events->where('status', 'published')->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Draft</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $events->where('status', 'draft')->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Halaman</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $events->lastPage() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <label for="search" class="sr-only">Cari event</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="search" name="search" placeholder="Cari event..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="flex gap-2">
                    <select class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <option>Semua Status</option>
                        <option>Draft</option>
                        <option>Published</option>
                        <option>Cancelled</option>
                    </select>
                    <button type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-filter mr-2"></i>
                        Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Events Grid -->
        @if($events->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($events as $event)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition duration-150 ease-in-out">
                        <div class="relative">
                            @if($event->image)
                                <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="w-full h-48 object-cover rounded-t-lg">
                            @else
                                <div class="w-full h-48 bg-gradient-to-r from-blue-400 to-purple-500 rounded-t-lg flex items-center justify-center">
                                    <i class="fas fa-calendar-alt text-white text-4xl"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 right-4">
                                {!! $event->status_badge !!}
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-2">
                                <h3 class="text-lg font-semibold text-gray-900 line-clamp-2">{{ $event->title }}</h3>
                            </div>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $event->description }}</p>

                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    {{ $event->date->format('d M Y H:i') }}
                                </div>
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    {{ $event->location }}
                                </div>
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-tag mr-2"></i>
                                    {{ $event->category->name }}
                                </div>
                            </div>

                            <div class="flex items-center justify-between mb-4">
                                @if($event->ticketTypes->count() > 0)
                                    @php
                                        $minPrice = $event->ticketTypes->min('price');
                                        $maxPrice = $event->ticketTypes->max('price');
                                    @endphp
                                    @if($minPrice == $maxPrice)
                                        <span class="text-2xl font-bold text-green-600">Rp {{ number_format($minPrice, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-2xl font-bold text-green-600">Rp {{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }}</span>
                                    @endif
                                @else
                                    <span class="text-2xl font-bold text-green-600">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                                @endif
                                @if($event->capacity)
                                    <span class="text-sm text-gray-500">{{ $event->capacity }} orang</span>
                                @endif
                            </div>

                            <div class="flex justify-between items-center">
                                <div class="flex space-x-2">
                                    @can('view events')
                                        <a href="{{ route('events.show', $event) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-indigo-700 bg-indigo-100 rounded-md hover:bg-indigo-200 transition duration-150 ease-in-out">
                                            <i class="fas fa-eye mr-1"></i>
                                            Lihat
                                        </a>
                                    @endcan
                                    @can('edit events')
                                        <a href="{{ route('events.edit', $event) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 rounded-md hover:bg-blue-200 transition duration-150 ease-in-out">
                                            <i class="fas fa-edit mr-1"></i>
                                            Edit
                                        </a>
                                    @endcan
                                </div>
                                @can('delete events')
                                    <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-100 rounded-md hover:bg-red-200 transition duration-150 ease-in-out">
                                            <i class="fas fa-trash mr-1"></i>
                                            Hapus
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12">
                <div class="text-center">
                    <div class="mx-auto h-24 w-24 text-gray-400">
                        <i class="fas fa-calendar-alt text-6xl"></i>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Belum ada event</h3>
                    <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat event pertama untuk menarik pengunjung.</p>
                    @can('create events')
                        <div class="mt-6">
                            <a href="{{ route('events.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Event Pertama
                            </a>
                        </div>
                    @endcan
                </div>
            </div>
        @endif

        <!-- Pagination -->
        @if($events->hasPages())
            <div class="mt-8">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection