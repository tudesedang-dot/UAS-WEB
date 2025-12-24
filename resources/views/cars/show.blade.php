@extends('layouts.app')

@section('title', $car['brand'] . ' ' . $car['model'] . ' - LuxuryDrive')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <!-- Breadcrumb & Back -->
    <div class="mb-8 flex items-center justify-between transition-all">
        <a href="{{ route('cars.index') }}" class="text-white/60 hover:text-white flex items-center group">
            <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition"></i>
            Back to Collection
        </a>
        <div class="hidden md:flex items-center space-x-2 text-white/40 text-sm">
            <span>Showroom</span>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span>{{ $car['brand'] }}</span>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-white/80">{{ $car['model'] }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Left: Image Gallery -->
        <div class="space-y-6">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl group">
                <img src="{{ $car['images'][0] ?? 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80' }}" 
                     alt="{{ $car['brand'] }} {{ $car['model'] }}" 
                     class="w-full h-[500px] object-cover transform group-hover:scale-105 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                
                @if(isset($car['images']) && count($car['images']) > 1)
                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center space-x-2">
                        @foreach($car['images'] as $index => $img)
                            <div class="w-2 h-2 rounded-full border border-white {{ $index === 0 ? 'bg-white' : 'bg-white/20' }}"></div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if(isset($car['images']) && count($car['images']) > 1)
                <div class="grid grid-cols-4 gap-4">
                    @foreach(array_slice($car['images'], 1, 4) as $img)
                        <div class="rounded-xl overflow-hidden h-24 shadow-lg hover:shadow-2xl transition cursor-pointer group">
                            <img src="{{ $img }}" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Details -->
        <div class="space-y-8">
            <div>
                <span class="inline-block px-4 py-1 bg-purple-500/20 border border-purple-500/30 text-purple-300 rounded-full text-sm font-semibold mb-4 backdrop-blur-sm">
                    {{ strtoupper($car['type']) }}
                </span>
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-2">{{ $car['brand'] }}</h1>
                <h2 class="text-3xl md:text-4xl font-light text-white/80">{{ $car['model'] }}</h2>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-4xl font-bold text-white">Rp {{ number_format($car['price'], 0, ',', '.') }}</div>
                <div class="h-8 w-px bg-white/20"></div>
                <div class="text-xl text-purple-300 font-semibold">{{ $car['year'] }}</div>
            </div>

            <p class="text-white/70 text-lg leading-relaxed">
                {{ $car['description'] }}
            </p>

            <!-- Quick Specs Blocks -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div class="glass-effect p-4 rounded-2xl text-center border-white/5">
                    <i class="fas fa-bolt text-yellow-400 mb-2"></i>
                    <div class="text-white font-bold text-lg">{{ $car['horsepower'] }}</div>
                    <div class="text-white/40 text-xs uppercase tracking-widest">Horsepower</div>
                </div>
                <div class="glass-effect p-4 rounded-2xl text-center border-white/5">
                    <i class="fas fa-tachometer-alt text-blue-400 mb-2"></i>
                    <div class="text-white font-bold text-lg">{{ $car['acceleration'] }}</div>
                    <div class="text-white/40 text-xs uppercase tracking-widest">0-100 km/h</div>
                </div>
                <div class="glass-effect p-4 rounded-2xl text-center border-white/5">
                    <i class="fas fa-road text-red-400 mb-2"></i>
                    <div class="text-white font-bold text-lg">{{ $car['top_speed'] }}</div>
                    <div class="text-white/40 text-xs uppercase tracking-widest">Top Speed</div>
                </div>
            </div>

            <!-- CTA -->
            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                <button class="flex-1 bg-white text-purple-600 px-8 py-4 rounded-2xl font-bold text-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex items-center justify-center">
                    <i class="fas fa-calendar-check mr-3"></i>Book Test Drive
                </button>
                <button class="bg-white/10 text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-white/20 transition duration-300 flex items-center justify-center border border-white/10">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Tabs/Sections -->
    <div class="mt-20">
        <div class="flex space-x-8 border-b border-white/10 mb-10 overflow-x-auto pb-px">
            <button class="text-white border-b-2 border-purple-500 pb-4 font-bold tracking-wide whitespace-nowrap">Technical Specs</button>
            <button class="text-white/50 hover:text-white pb-4 font-bold tracking-wide transition whitespace-nowrap">Premium Features</button>
            <button class="text-white/50 hover:text-white pb-4 font-bold tracking-wide transition whitespace-nowrap">Highlights</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @if(isset($car['specifications']) && count($car['specifications']) > 0)
                @foreach($car['specifications'] as $label => $value)
                    <div class="glass-effect p-6 rounded-2xl border-white/5 flex items-center justify-between group hover:bg-white/10 transition">
                        <span class="text-white/40 font-medium">{{ $label }}</span>
                        <span class="text-white font-bold">{{ $value }}</span>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Features List -->
            <div class="glass-effect p-10 rounded-3xl border-white/5">
                <h3 class="text-2xl font-bold text-white mb-8 flex items-center">
                    <i class="fas fa-star text-purple-400 mr-3"></i>Premium Features
                </h3>
                <div class="grid grid-cols-1 gap-4">
                    @foreach($car['features'] as $feature)
                        <div class="flex items-center space-x-4 text-white/80 group">
                            <i class="fas fa-check-circle text-purple-500 group-hover:scale-110 transition"></i>
                            <span>{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Highlights -->
            @if(isset($car['highlights']) && count($car['highlights']) > 0)
            <div class="space-y-6">
                <h3 class="text-2xl font-bold text-white mb-2">Highlights</h3>
                @foreach($car['highlights'] as $highlight)
                    <div class="p-6 bg-gradient-to-r from-purple-600/20 to-pink-600/20 border border-white/10 rounded-2xl backdrop-blur-md">
                        <div class="text-white font-medium text-lg leading-relaxed">
                            <i class="fas fa-quote-left text-white/20 mr-2"></i>
                            {{ $highlight }}
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Related Section -->
    @if(isset($relatedCars) && count($relatedCars) > 0)
        <div class="mt-32">
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-4xl font-bold text-white">More from {{ $car['brand'] }}</h2>
                <a href="{{ route('cars.index', ['brand' => $car['brand']]) }}" class="text-purple-400 font-semibold hover:text-purple-300 transition">View All <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($relatedCars as $relatedCar)
                    <x-car-card :car="$relatedCar" />
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection