@extends('layouts.frontend')

@section('title', 'Home - E-Tiket Event')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="absolute inset-0">
        <div class="absolute top-0 left-0 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 right-0 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-0 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>
    
    <div class="container mx-auto px-4 py-24 lg:py-32 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-5xl lg:text-7xl font-bold mb-6 animate-fade-in-up">
                Jelajahi Event <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-pink-300">Tak Terlupakan</span>
            </h1>
            <p class="text-xl lg:text-2xl mb-10 text-gray-100 animate-fade-in-up animation-delay-200">
                Temukan pengalaman baru, hubungkan dengan komunitas, dan ciptakan kenangan indah
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up animation-delay-400">
                <a href="#events" class="bg-white text-indigo-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl smooth-scroll">
                    Jelajahi Event
                </a>
                <a href="#" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-indigo-600 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl">
                    Cara Kerja
                </a>
            </div>
        </div>
    </div>
    
    <!-- Wave Divider -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0L60 10C120 20 240 40 360 46.7C480 53 600 47 720 43.3C840 40 960 40 1080 46.7C1200 53 1320 67 1380 73.3L1440 80V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0V0Z" fill="white"/>
        </svg>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 max-w-5xl mx-auto">
            <div class="text-center">
                <div class="text-4xl lg:text-5xl font-bold text-indigo-600 mb-2">500+</div>
                <div class="text-gray-600">Event Aktif</div>
            </div>
            <div class="text-center">
                <div class="text-4xl lg:text-5xl font-bold text-indigo-600 mb-2">50K+</div>
                <div class="text-gray-600">Pengguna</div>
            </div>
            <div class="text-center">
                <div class="text-4xl lg:text-5xl font-bold text-indigo-600 mb-2">100K+</div>
                <div class="text-gray-600">Tiket Terjual</div>
            </div>
            <div class="text-center">
                <div class="text-4xl lg:text-5xl font-bold text-indigo-600 mb-2">4.9/5</div>
                <div class="text-gray-600">Rating</div>
            </div>
        </div>
    </div>
</section>

<!-- Events Section -->
<section id="events" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Event Populer</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Pilihan event terbaik minggu ini yang tidak boleh Anda lewatkan</p>
        </div>

        <!-- Category Filter -->
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <button class="px-6 py-2 bg-indigo-600 text-white rounded-full font-medium hover:bg-indigo-700 transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg category-filter active" data-category="all">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    Semua
                </span>
            </button>
            @foreach($categories as $category)
                <button class="px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-indigo-50 border border-gray-200 hover:border-indigo-300 transition-all duration-300 transform hover:scale-105 shadow-sm hover:shadow-md category-filter" data-category="{{ $category->id }}">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        @if($events->isEmpty())
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Event Tidak Tersedia</h3>
            <p class="text-gray-600 mb-6">Maaf, saat ini tidak ada event yang tersedia.</p>
        </div>
        @else
        <!-- Events Grid -->
        <div id="events-grid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto transition-all duration-500">
            @foreach($events as $event)
            <div class="event-card group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 opacity-100" data-category="{{ $event->category->id }}">
                <div class="relative h-56 bg-gradient-to-br from-blue-400 to-indigo-600 overflow-hidden">
                    @if($event->image)
                        <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="w-full h-full object-cover transition-opacity duration-300">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-gray-400 to-gray-600">
                            <svg class="w-16 h-16 text-white opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                    @if($event->ticketTypes->isNotEmpty() && $event->ticketTypes->min('price') < 100000)
                        <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Promo
                        </div>
                    @elseif($event->created_at->diffInDays(now()) < 7)
                        <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Hot
                        </div>
                    @endif
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-800 text-xs font-semibold rounded-full">
                            {{ $event->category->name }}
                        </span>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $event->location }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors">{{ $event->title }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($event->description, 100) }}</p>
                    <div class="mb-4">
                        <div class="text-sm text-gray-500">Mulai dari</div>
                        <div class="text-2xl font-bold text-indigo-600">
                            @if($event->ticketTypes->isNotEmpty())
                                Rp {{ number_format($event->ticketTypes->min('price'), 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    @auth
                    <a href="{{ route('events.show', $event->id) }}" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-all transform hover:scale-105 shadow-md hover:shadow-lg flex items-center justify-center gap-2 group">
                        <span>Beli</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    @else
                    <a href="{{ route('user.login') }}?redirect={{ urlencode(route('events.show', $event->id)) }}" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-all transform hover:scale-105 shadow-md hover:shadow-lg flex items-center justify-center gap-2 group">
                        <span>Beli</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('events.index') }}" class="inline-block bg-indigo-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-indigo-700 transition-all transform hover:scale-105 shadow-lg">
                Lihat Semua Event →
            </a>
        </div>
        @endif

        <!-- No Results Message -->
        <div id="no-results" class="hidden text-center py-16">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Tidak Ada Event Ditemukan</h3>
            <p class="text-gray-600 mb-6">Maaf, tidak ada event untuk kategori ini saat ini.</p>
            <button onclick="document.querySelector('[data-category=\"all\"]').click()" class="bg-indigo-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-indigo-700 transition-all transform hover:scale-105">
                Lihat Semua Event
            </button>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Category filter functionality
    const categoryButtons = document.querySelectorAll('.category-filter');
    const eventCards = document.querySelectorAll('.event-card');
    const eventsGrid = document.getElementById('events-grid');
    const noResults = document.getElementById('no-results');

    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            const categoryId = this.getAttribute('data-category');
            
            // Remove active class from all buttons
            categoryButtons.forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white', 'shadow-lg', 'active');
                btn.classList.add('bg-white', 'text-gray-700', 'shadow-sm');
            });
            
            // Add active class to clicked button
            this.classList.remove('bg-white', 'text-gray-700', 'shadow-sm');
            this.classList.add('bg-indigo-600', 'text-white', 'shadow-lg', 'active');
            
            // Add subtle animation to the button
            this.style.transform = 'scale(1.1)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
            
            // Filter events with animation
            let visibleCount = 0;
            eventCards.forEach((card, index) => {
                const cardCategory = card.getAttribute('data-category');
                
                if (categoryId === 'all' || cardCategory === categoryId) {
                    visibleCount++;
                    // Fade in animation
                    card.style.opacity = '0';
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.transition = 'opacity 0.5s ease-in-out';
                        card.style.opacity = '1';
                    }, index * 50); // Stagger animation
                } else {
                    // Fade out animation
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
            
            // Show/hide no results message
            setTimeout(() => {
                if (visibleCount === 0) {
                    eventsGrid.classList.add('hidden');
                    noResults.classList.remove('hidden');
                } else {
                    eventsGrid.classList.remove('hidden');
                    noResults.classList.add('hidden');
                }
            }, 400);
        });
    });

    // Add scroll reveal animation for stats and features
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe sections for scroll animations
    document.querySelectorAll('.text-center, .grid').forEach(el => {
        observer.observe(el);
    });

    // Add loading animation for images with error handling
    document.querySelectorAll('img').forEach(img => {
        // Create a placeholder for failed images
        const placeholder = document.createElement('div');
        placeholder.className = 'absolute inset-0 flex items-center justify-center bg-gradient-to-br from-gray-400 to-gray-600';
        placeholder.innerHTML = `
            <svg class="w-16 h-16 text-white opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        `;

        img.addEventListener('load', function() {
            this.classList.add('loaded');
        });

        img.addEventListener('error', function() {
            // Hide the broken image and show placeholder
            this.style.display = 'none';
            this.parentElement.appendChild(placeholder);
        });

        // If image is already cached/loaded
        if (img.complete && img.naturalHeight !== 0) {
            img.classList.add('loaded');
        } else if (img.complete && img.naturalHeight === 0) {
            // Image failed to load
            img.style.display = 'none';
            img.parentElement.appendChild(placeholder);
        }
    });

    // Add hover effect for event cards
    eventCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
});
</script>

<!-- Features Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Mengapa Pilih Kami?</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Platform terpercaya dengan fitur terbaik untuk pengalaman event yang sempurna</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Feature 1 -->
            <div class="text-center group">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl mb-6 transform group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Proses Cepat</h3>
                <p class="text-gray-600">Beli tiket dalam hitungan detik dengan antarmuka yang intuitif dan user-friendly</p>
            </div>

            <!-- Feature 2 -->
            <div class="text-center group">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-pink-500 to-red-600 rounded-2xl mb-6 transform group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Akses Mobile</h3>
                <p class="text-gray-600">Kelola tiket Anda kapan saja dan di mana saja melalui aplikasi mobile kami</p>
            </div>

            <!-- Feature 3 -->
            <div class="text-center group">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-green-500 to-teal-600 rounded-2xl mb-6 transform group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">100% Aman</h3>
                <p class="text-gray-600">Keamanan data dan transaksi terjamin dengan enkripsi tingkat tinggi</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold mb-6">Siap Memulai Petualangan?</h2>
        <p class="text-xl mb-10 max-w-2xl mx-auto text-indigo-100">Daftar sekarang dan dapatkan akses ke ribuan event menarik di seluruh Indonesia</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('user.login') }}" class="bg-white text-indigo-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl">
                Masuk
            </a>
            <a href="{{ route('user.register') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-indigo-600 transition-all transform hover:scale-105">
                Daftar Gratis
            </a>
        </div>
    </div>
</section>

<style>
/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Blob animation */
@keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0px, 0px) scale(1); }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

/* Fade in up animation */
@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up, .fade-in-up {
    animation: fade-in-up 0.6s ease-out;
}

.animation-delay-200 {
    animation-delay: 0.2s;
    animation-fill-mode: backwards;
}

.animation-delay-400 {
    animation-delay: 0.4s;
    animation-fill-mode: backwards;
}

/* Image loading animation */
img {
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
}

img.loaded {
    opacity: 1;
}

/* Card hover effects */
.event-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.event-card:hover {
    transform: translateY(-8px) scale(1.02);
}

/* Category button active state */
.category-filter {
    position: relative;
    transition: all 0.3s ease;
}

.category-filter.active::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 50%;
    height: 3px;
    background: linear-gradient(90deg, #4f46e5, #7c3aed);
    border-radius: 2px;
}

/* Pulse animation for featured badges */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.8;
    }
}

.bg-green-500, .bg-red-500 {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Skeleton loading for better UX */
@keyframes shimmer {
    0% {
        background-position: -468px 0;
    }
    100% {
        background-position: 468px 0;
    }
}

.skeleton {
    animation-duration: 1.2s;
    animation-fill-mode: forwards;
    animation-iteration-count: infinite;
    animation-name: shimmer;
    animation-timing-function: linear;
    background: linear-gradient(to right, #f6f7f8 0%, #edeef1 20%, #f6f7f8 40%, #f6f7f8 100%);
    background-size: 800px 104px;
}

/* Better focus states for accessibility */
.category-filter:focus,
a:focus,
button:focus {
    outline: 2px solid #4f46e5;
    outline-offset: 2px;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .event-card:hover {
        transform: translateY(-4px);
    }
}
</style>
@endsection