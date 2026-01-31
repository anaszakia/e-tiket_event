@extends('layouts.app')

@section('title', 'Edit Kategori Event')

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
                        <h1 class="text-2xl font-bold text-gray-900">Edit Kategori Event</h1>
                        <p class="text-sm text-gray-600">Perbarui informasi kategori "{{ $category->name }}"</p>
                    </div>
                </div>
                <a href="{{ route('categories.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Informasi Kategori</h2>
                <p class="text-sm text-gray-600">Perbarui detail kategori event di bawah ini</p>
            </div>

            <form action="{{ route('categories.update', $category) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tag mr-1 text-gray-400"></i>
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $category->name) }}"
                               class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out @error('name') border-red-300 @enderror"
                               placeholder="Masukkan nama kategori..."
                               required>
                        @if($errors->has('name'))
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                            </div>
                        @endif
                    </div>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Nama kategori harus unik dan deskriptif</p>
                </div>

                <!-- Description Field -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-1 text-gray-400"></i>
                        Deskripsi
                    </label>
                    <div class="relative">
                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="block w-full pl-3 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out resize-none @error('description') border-red-300 @enderror"
                                  placeholder="Jelaskan kategori ini secara detail...">{{ old('description', $category->description) }}</textarea>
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
                    <p class="mt-1 text-xs text-gray-500">Deskripsi opsional untuk memberikan informasi tambahan</p>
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
                            <span class="text-gray-600">{{ $category->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Diupdate:</span>
                            <span class="text-gray-600">{{ $category->updated_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Preview Section -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <h3 class="text-sm font-medium text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-eye mr-2 text-gray-400"></i>
                        Pratinjau Kategori
                    </h3>
                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                        <div class="flex items-center mb-2">
                            <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                <i class="fas fa-tag text-blue-600"></i>
                            </div>
                            <h4 id="preview-name" class="text-lg font-semibold text-gray-900">
                                {{ old('name', $category->name) }}
                            </h4>
                        </div>
                        <p id="preview-description" class="text-sm text-gray-600">
                            {{ old('description', $category->description ?: 'Deskripsi kategori akan muncul di sini...') }}
                        </p>
                        <div class="flex items-center mt-3 text-xs text-gray-500">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            Dibuat {{ $category->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('categories.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-save mr-2"></i>
                        Update Kategori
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
                    <h3 class="text-sm font-medium text-amber-800">Tips Mengedit Kategori</h3>
                    <div class="mt-2 text-sm text-amber-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Pastikan perubahan nama tidak mengganggu event yang sudah ada</li>
                            <li>Update deskripsi jika ada informasi baru yang perlu ditambahkan</li>
                            <li>Perubahan akan langsung terlihat di semua event yang menggunakan kategori ini</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Live preview functionality
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const descriptionInput = document.getElementById('description');
    const previewName = document.getElementById('preview-name');
    const previewDescription = document.getElementById('preview-description');

    function updatePreview() {
        const name = nameInput.value.trim() || '{{ $category->name }}';
        const description = descriptionInput.value.trim() || '{{ $category->description ?: "Deskripsi kategori akan muncul di sini..." }}';

        previewName.textContent = name;
        previewDescription.textContent = description;
    }

    nameInput.addEventListener('input', updatePreview);
    descriptionInput.addEventListener('input', updatePreview);

    // Initial preview update
    updatePreview();
});
</script>
@endsection