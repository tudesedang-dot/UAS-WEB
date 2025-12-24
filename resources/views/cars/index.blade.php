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

        <!-- Advanced Filter -->
        <div class="mb-12 glass-effect rounded-2xl p-6 shadow-xl border-white/5">
            <form method="GET" action="{{ route('cars.index') }}" class="space-y-6">
                <div class="flex flex-col lg:flex-row gap-4">
                    <!-- Search -->
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-white/40">
                            <i class="fas fa-search"></i>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search brand, model, or description..." 
                               class="w-full bg-white/5 border border-white/10 rounded-xl pl-12 pr-4 py-4 text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    </div>
                    
                    <!-- Submit -->
                    <button type="submit" class="bg-white text-purple-600 px-8 py-4 rounded-xl font-bold hover:shadow-xl hover:-translate-y-0.5 transition duration-300">
                        Apply Filters
                    </button>
                    <a href="{{ route('cars.index') }}" class="bg-white/10 text-white px-8 py-4 rounded-xl font-bold hover:bg-white/20 transition duration-300 text-center">
                        Reset
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Brand -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-white/60 uppercase tracking-wider ml-1">Brand</label>
                        <select name="brand" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition [&>option]:text-black">
                            <option value="all">All Brands</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Type -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-white/60 uppercase tracking-wider ml-1">Vehicle Type</label>
                        <select name="type" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition [&>option]:text-black">
                            <option value="all">All Types</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Fuel -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-white/60 uppercase tracking-wider ml-1">Fuel</label>
                        <select name="fuel" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition [&>option]:text-black">
                            <option value="all">Any Fuel</option>
                            @foreach($fuels as $fuel)
                                <option value="{{ $fuel }}" {{ request('fuel') == $fuel ? 'selected' : '' }}>{{ ucfirst($fuel) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Max Price -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-white/60 uppercase tracking-wider ml-1">Max Price (IDR)</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="e.g. 5000000000"
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    </div>
                </div>
            </form>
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