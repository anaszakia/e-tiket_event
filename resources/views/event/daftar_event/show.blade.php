@extends('layouts.app')

@section('title', 'Detail Event')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fas fa-eye text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Detail Event</h1>
                        <p class="text-sm text-gray-600">{{ $event->title }}</p>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('events.edit', $event) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                    </a>
                    <a href="{{ route('events.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Event Details Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Event Image -->
            @if($event->image)
                <div class="relative h-64 bg-gray-200">
                    <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4">
                        {!! $event->status_badge !!}
                    </div>
                </div>
            @else
                <div class="h-32 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                    <div class="text-center text-white">
                        <i class="fas fa-calendar-alt text-4xl mb-2"></i>
                        <p class="text-lg font-semibold">{{ $event->title }}</p>
                    </div>
                </div>
            @endif

            <div class="p-6">
                <!-- Title and Category -->
                <div class="mb-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ $event->title }}</h2>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-tag mr-1"></i>
                                    {{ $event->category->name }}
                                </span>
                                {!! $event->status_badge !!}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-align-left mr-2 text-gray-400"></i>
                        Deskripsi
                    </h3>
                    <div class="prose prose-gray max-w-none">
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
                    </div>
                </div>

                <!-- Event Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Date & Time -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>
                            <h4 class="font-semibold text-gray-900">Tanggal & Waktu</h4>
                        </div>
                        <p class="text-gray-700">
                            {{ $event->date->format('l, d F Y') }}<br>
                            <span class="text-sm text-gray-600">{{ $event->date->format('H:i') }} WIB</span>
                        </p>
                        @if($event->date->isPast())
                            <span class="inline-flex items-center mt-2 px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-clock mr-1"></i>
                                Event Sudah Berakhir
                            </span>
                        @elseif($event->date->isToday())
                            <span class="inline-flex items-center mt-2 px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-play mr-1"></i>
                                Hari Ini
                            </span>
                        @else
                            <span class="inline-flex items-center mt-2 px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-calendar mr-1"></i>
                                {{ $event->date->diffForHumans() }}
                            </span>
                        @endif
                    </div>

                    <!-- Location -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                            <h4 class="font-semibold text-gray-900">Lokasi</h4>
                        </div>
                        <p class="text-gray-700">{{ $event->location }}</p>
                    </div>

                    <!-- Ticket Types -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-ticket-alt text-green-600 mr-2"></i>
                            <h4 class="font-semibold text-gray-900">Jenis Tiket</h4>
                        </div>
                        <div class="space-y-3">
                            @forelse($event->ticketTypes as $ticketType)
                                <div class="bg-white rounded-lg p-3 border border-gray-200">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h5 class="font-medium text-gray-900">{{ $ticketType->name }}</h5>
                                            @if($ticketType->description)
                                                <p class="text-sm text-gray-600">{{ $ticketType->description }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <p class="text-lg font-bold text-green-600">
                                                Rp {{ number_format($ticketType->price, 0, ',', '.') }}
                                            </p>
                                            @if($ticketType->capacity)
                                                <p class="text-xs text-gray-500">
                                                    {{ $ticketType->available_quantity }}/{{ $ticketType->capacity }} tersedia
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-ticket-alt text-gray-400 text-2xl mb-2"></i>
                                    <p class="text-gray-500">Belum ada jenis tiket</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Capacity -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-users text-purple-600 mr-2"></i>
                            <h4 class="font-semibold text-gray-900">Kapasitas</h4>
                        </div>
                        <p class="text-gray-700">
                            @if($event->capacity)
                                {{ number_format($event->capacity, 0, ',', '.') }} orang
                            @else
                                Tidak terbatas
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="bg-blue-50 rounded-lg p-4 mb-6">
                    <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
                        Statistik Event
                    </h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">0</div>
                            <div class="text-sm text-gray-600">Tiket Terjual</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">0</div>
                            <div class="text-sm text-gray-600">Pendapatan</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">
                                @if($event->capacity)
                                    {{ number_format($event->capacity, 0, ',', '.') }}
                                @else
                                    ∞
                                @endif
                            </div>
                            <div class="text-sm text-gray-600">Kapasitas</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600">
                                {{ $event->date->diffForHumans() }}
                            </div>
                            <div class="text-sm text-gray-600">Waktu</div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-200">
                    @if($event->status === 'published')
                        <a href="#" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
                            <i class="fas fa-eye mr-2"></i>
                            Lihat di Frontend
                        </a>
                    @endif
                    <a href="{{ route('events.edit', $event) }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Event
                    </a>
                    <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out">
                            <i class="fas fa-trash mr-2"></i>
                            Hapus Event
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Metadata -->
        <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-info-circle mr-2 text-gray-400"></i>
                Informasi Sistem
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-700">ID Event:</span>
                        <span class="text-sm text-gray-600">#{{ $event->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-700">Dibuat:</span>
                        <span class="text-sm text-gray-600">{{ $event->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-700">Diupdate:</span>
                        <span class="text-sm text-gray-600">{{ $event->updated_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-700">Slug:</span>
                        <span class="text-sm text-gray-600 font-mono">{{ $event->slug ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-700">Status:</span>
                        <span class="text-sm text-gray-600">{{ ucfirst($event->status) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-700">Kategori ID:</span>
                        <span class="text-sm text-gray-600">{{ $event->category_id }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection