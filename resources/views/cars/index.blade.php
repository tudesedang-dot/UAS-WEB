@extends('layouts.app')

@section('title', 'LuxuryDrive - Premium Car Showcase')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[80vh] flex items-center justify-center text-white">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
            Discover Your
            <span class="text-gradient">Dream Car</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-white/90 max-w-3xl mx-auto">
            Explore our exclusive collection of luxury and high-performance vehicles from the world's most prestigious brands
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#showroom" 
               class="bg-white text-purple-600 px-8 py-4 rounded-xl font-semibold text-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
               <i class="fas fa-search mr-2"></i>Explore Collection
            </a>
            <a href="#brands" 
               class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-white hover:text-purple-600 transition duration-300">
               <i class="fas fa-star mr-2"></i>View Brands
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white/10 backdrop-blur-sm">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="text-white">
                <div class="text-3xl md:text-4xl font-bold mb-2">{{ count($cars) }}+</div>
                <div class="text-white/70">Premium Cars</div>
            </div>
            <div class="text-white">
                <div class="text-3xl md:text-4xl font-bold mb-2">{{ count($brands) }}+</div>
                <div class="text-white/70">Luxury Brands</div>
            </div>
            <div class="text-white">
                <div class="text-3xl md:text-4xl font-bold mb-2">100%</div>
                <div class="text-white/70">Verified</div>
            </div>
            <div class="text-white">
                <div class="text-3xl md:text-4xl font-bold mb-2">24/7</div>
                <div class="text-white/70">Support</div>
            </div>
        </div>
    </div>
</section>

<!-- Showroom Section -->
<section id="showroom" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Premium <span class="text-gradient">Showroom</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Curated selection of the world's most exceptional automobiles
            </p>
        </div>

        <!-- Simple Filter -->
        <div class="mb-12 bg-gray-50 rounded-2xl p-6">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="flex-1 w-full">
                    <form method="GET" action="{{ route('cars.index') }}" class="flex gap-2">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search brand, model, or feature..." 
                               class="flex-1 px-6 py-4 border-0 rounded-xl focus:ring-2 focus:ring-purple-500 bg-white shadow-sm">
                        <button type="submit" class="bg-purple-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-purple-700 transition duration-300">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cars Grid -->
        @if(count($cars) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                @foreach($cars as $car)
                    <x-car-card :car="$car" />
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div class="w-24 h-24 mx-auto mb-6 text-gray-400">
                    <i class="fas fa-car text-6xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">No vehicles found</h3>
                <p class="text-gray-600 mb-8">Try adjusting your search criteria</p>
                <a href="/" class="bg-purple-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-purple-700">
                    Browse All Cars
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Brands Section -->
<section id="brands" class="py-20 gradient-bg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Premium <span class="text-white">Brands</span>
            </h2>
            <p class="text-xl text-white/80 max-w-2xl mx-auto">
                Discover the world's most prestigious automotive manufacturers
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @foreach($brands as $brand)
                <a href="?brand={{ $brand }}" 
                   class="glass-effect p-6 rounded-2xl text-center hover:bg-white/20 transition duration-300 group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-white/10 rounded-xl flex items-center justify-center group-hover:bg-white/20 transition duration-300">
                        <i class="fas fa-car text-2xl text-white"></i>
                    </div>
                    <h3 class="font-semibold text-white group-hover:text-white transition duration-300">{{ $brand }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection