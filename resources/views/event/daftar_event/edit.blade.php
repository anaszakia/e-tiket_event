@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fas fa-edit text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Event</h1>
                        <p class="text-sm text-gray-600">Perbarui informasi event "{{ $event->title }}"</p>
                    </div>
                </div>
                <a href="{{ route('events.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Informasi Event</h2>
                <p class="text-sm text-gray-600">Perbarui detail event di bawah ini</p>
            </div>

            <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Title Field -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-heading mr-1 text-gray-400"></i>
                        Judul Event <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title', $event->title) }}"
                               class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out @error('title') border-red-300 @enderror"
                               placeholder="Masukkan judul event..."
                               required>
                        @if($errors->has('title'))
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                            </div>
                        @endif
                    </div>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Description Field -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-1 text-gray-400"></i>
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out resize-none @error('description') border-red-300 @enderror"
                                  placeholder="Jelaskan event ini secara detail...">{{ old('description', $event->description) }}</textarea>
                        @if($errors->has('description'))
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                            </div>
                        @endif
                    </div>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Category and Date Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category Field -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag mr-1 text-gray-400"></i>
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id"
                                id="category_id"
                                class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out @error('category_id') border-red-300 @enderror">
                            <option value="">Pilih kategori...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Date Field -->
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt mr-1 text-gray-400"></i>
                            Tanggal & Waktu <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local"
                               name="date"
                               id="date"
                               value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}"
                               class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out @error('date') border-red-300 @enderror"
                               required>
                        @error('date')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

<!-- Location Field -->
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt mr-1 text-gray-400"></i>
                        Lokasi <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text"
                               name="location"
                               id="location"
                               value="{{ old('location', $event->location) }}"
                               class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out @error('location') border-red-300 @enderror"
                               placeholder="Masukkan lokasi event..."
                               required>
                        @if($errors->has('location'))
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                            </div>
                        @endif
                    </div>
                    @error('location')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Capacity and Status Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Capacity Field -->
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-users mr-1 text-gray-400"></i>
                            Kapasitas
                        </label>
                        <input type="number"
                               name="capacity"
                               id="capacity"
                               value="{{ old('capacity', $event->capacity) }}"
                               min="1"
                               class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out @error('capacity') border-red-300 @enderror"
                               placeholder="Jumlah maksimal peserta...">
                        @error('capacity')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ada batas kapasitas</p>
                    </div>

                    <!-- Status Field -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-info-circle mr-1 text-gray-400"></i>
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status"
                                id="status"
                                class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out @error('status') border-red-300 @enderror">
                            <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $event->status) == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Ticket Types Section -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            <i class="fas fa-ticket-alt mr-1 text-gray-400"></i>
                            Jenis Tiket <span class="text-red-500">*</span>
                        </label>
                        <button type="button" id="add-ticket-type" class="inline-flex items-center px-3 py-1.5 border border-blue-300 rounded-md shadow-sm text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            <i class="fas fa-plus mr-1"></i>
                            Tambah Jenis Tiket
                        </button>
                    </div>

                    <div id="ticket-types-container" class="space-y-4">
                        @if($event->ticketTypes->count() > 0)
                            @foreach($event->ticketTypes as $index => $ticketType)
                                <div class="ticket-type-item bg-gray-50 rounded-lg p-4 border border-gray-200">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-sm font-medium text-gray-900">Jenis Tiket {{ $index + 1 }}</h4>
                                        <button type="button" class="remove-ticket-type text-red-600 hover:text-red-800 {{ $event->ticketTypes->count() <= 1 ? 'hidden' : '' }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- Ticket Name -->
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kelas</label>
                                            <input type="text"
                                                   name="ticket_types[{{ $index }}][name]"
                                                   value="{{ old('ticket_types.' . $index . '.name', $ticketType->name) }}"
                                                   class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="Contoh: VVIP, VIP, Regular"
                                                   required>
                                        </div>

                                        <!-- Ticket Price -->
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                            <input type="number"
                                                   name="ticket_types[{{ $index }}][price]"
                                                   value="{{ old('ticket_types.' . $index . '.price', $ticketType->price) }}"
                                                   min="0"
                                                   step="1000"
                                                   class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="0"
                                                   required>
                                        </div>

                                        <!-- Ticket Capacity -->
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Kapasitas</label>
                                            <input type="number"
                                                   name="ticket_types[{{ $index }}][capacity]"
                                                   value="{{ old('ticket_types.' . $index . '.capacity', $ticketType->capacity) }}"
                                                   min="1"
                                                   class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="Jumlah tiket tersedia">
                                        </div>

                                        <!-- Ticket Description -->
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi</label>
                                            <input type="text"
                                                   name="ticket_types[{{ $index }}][description]"
                                                   value="{{ old('ticket_types.' . $index . '.description', $ticketType->description) }}"
                                                   class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="Fasilitas yang didapat...">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Default ticket type if no existing ones -->
                            <div class="ticket-type-item bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="text-sm font-medium text-gray-900">Jenis Tiket 1</h4>
                                    <button type="button" class="remove-ticket-type text-red-600 hover:text-red-800 hidden">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Ticket Name -->
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kelas</label>
                                        <input type="text"
                                               name="ticket_types[0][name]"
                                               value="{{ old('ticket_types.0.name', 'Regular') }}"
                                               class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                               placeholder="Contoh: VVIP, VIP, Regular"
                                               required>
                                    </div>

                                    <!-- Ticket Price -->
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                        <input type="number"
                                               name="ticket_types[0][price]"
                                               value="{{ old('ticket_types.0.price', $event->price) }}"
                                               min="0"
                                               step="1000"
                                               class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                               placeholder="0"
                                               required>
                                    </div>

                                    <!-- Ticket Capacity -->
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Kapasitas</label>
                                        <input type="number"
                                               name="ticket_types[0][capacity]"
                                               value="{{ old('ticket_types.0.capacity') }}"
                                               min="1"
                                               class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                               placeholder="Jumlah tiket tersedia">
                                    </div>

                                    <!-- Ticket Description -->
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi</label>
                                        <input type="text"
                                               name="ticket_types[0][description]"
                                               value="{{ old('ticket_types.0.description') }}"
                                               class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                               placeholder="Fasilitas yang didapat...">
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @error('ticket_types')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="mt-2 text-xs text-gray-500">Setidaknya satu jenis tiket harus ditambahkan</p>
                </div>
                @if($event->image)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-image mr-1 text-gray-400"></i>
                            Gambar Saat Ini
                        </label>
                        <div class="mt-1">
                            <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="h-32 w-auto rounded-lg border border-gray-300">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Upload gambar baru untuk mengganti gambar saat ini</p>
                    </div>
                @endif

                <!-- Image Field -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-image mr-1 text-gray-400"></i>
                        {{ $event->image ? 'Ganti' : 'Upload' }} Gambar Event
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-gray-400 transition duration-150 ease-in-out">
                        <div class="space-y-1 text-center">
                            <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl"></i>
                            <div class="flex text-sm text-gray-600">
                                <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Upload gambar</span>
                                    <input id="image" name="image" type="file" accept="image/*" class="sr-only">
                                </label>
                                <p class="pl-1">atau drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 2MB</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Current Info -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <h3 class="text-sm font-medium text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-400"></i>
                        Informasi Saat Ini
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Dibuat:</span>
                            <span class="text-gray-600">{{ $event->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Diupdate:</span>
                            <span class="text-gray-600">{{ $event->updated_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('events.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-save mr-2"></i>
                        Update Event
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-amber-50 rounded-lg p-6 border border-amber-200">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-lightbulb text-amber-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-amber-800">Tips Mengedit Event</h3>
                    <div class="mt-2 text-sm text-amber-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Pastikan perubahan tanggal tidak berdampak pada peserta yang sudah membeli tiket</li>
                            <li>Update status dengan hati-hati - published event akan terlihat oleh publik</li>
                            <li>Perubahan harga akan mempengaruhi penjualan tiket selanjutnya</li>
                            <li>Berikan pemberitahuan kepada peserta jika ada perubahan signifikan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    let ticketTypeIndex = {{ $event->ticketTypes->count() > 0 ? $event->ticketTypes->count() : 1 }};

    // Add ticket type
    document.getElementById('add-ticket-type').addEventListener('click', function() {
        const container = document.getElementById('ticket-types-container');
        const newTicketType = createTicketTypeElement(ticketTypeIndex);
        container.appendChild(newTicketType);
        ticketTypeIndex++;

        // Show remove buttons if more than 1 ticket type
        updateRemoveButtons();
    });

    // Remove ticket type
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-ticket-type') || e.target.closest('.remove-ticket-type')) {
            e.target.closest('.ticket-type-item').remove();
            updateRemoveButtons();
            renumberTicketTypes();
        }
    });

    function createTicketTypeElement(index) {
        const div = document.createElement('div');
        div.className = 'ticket-type-item bg-gray-50 rounded-lg p-4 border border-gray-200';
        div.innerHTML = `
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-sm font-medium text-gray-900">Jenis Tiket ${index + 1}</h4>
                <button type="button" class="remove-ticket-type text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Ticket Name -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kelas</label>
                    <input type="text"
                           name="ticket_types[${index}][name]"
                           class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: VVIP, VIP, Regular"
                           required>
                </div>

                <!-- Ticket Price -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number"
                           name="ticket_types[${index}][price]"
                           min="0"
                           step="1000"
                           class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="0"
                           required>
                </div>

                <!-- Ticket Capacity -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kapasitas</label>
                    <input type="number"
                           name="ticket_types[${index}][capacity]"
                           min="1"
                           class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Jumlah tiket tersedia">
                </div>

                <!-- Ticket Description -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi</label>
                    <input type="text"
                           name="ticket_types[${index}][description]"
                           class="block w-full pl-3 pr-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Fasilitas yang didapat...">
                </div>
            </div>
        `;
        return div;
    }

    function updateRemoveButtons() {
        const ticketTypes = document.querySelectorAll('.ticket-type-item');
        const removeButtons = document.querySelectorAll('.remove-ticket-type');

        if (ticketTypes.length > 1) {
            removeButtons.forEach(button => button.classList.remove('hidden'));
        } else {
            removeButtons.forEach(button => button.classList.add('hidden'));
        }
    }

    function renumberTicketTypes() {
        const ticketTypes = document.querySelectorAll('.ticket-type-item');
        ticketTypes.forEach((item, index) => {
            const title = item.querySelector('h4');
            title.textContent = `Jenis Tiket ${index + 1}`;

            // Update input names
            const inputs = item.querySelectorAll('input');
            inputs.forEach(input => {
                const name = input.name;
                const newName = name.replace(/\[\d+\]/, `[${index}]`);
                input.name = newName;
            });
        });
        ticketTypeIndex = ticketTypes.length;
    }

    // Initialize remove buttons
    updateRemoveButtons();
});
</script>