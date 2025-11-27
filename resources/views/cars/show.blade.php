@extends('layouts.app')

@section('title', $car['brand'] . ' ' . $car['model'] . ' - LuxuryDrive')

@section('content')
<!-- Hero Image -->
<div class="relative h-96 overflow-hidden">
    <img src="{{ $car['images'][0] }}" 
         alt="{{ $car['brand'] }} {{ $car['model'] }}" 
         class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
    <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-4xl md:text-5xl font-bold mb-2">{{ $car['brand'] }} {{ $car['model'] }}</h1>
            <p class="text-2xl font-bold text-purple-300">{{ $car['year'] }} • {{ $car['horsepower'] }} HP</p>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 py-12 -mt-20 relative z-10">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <!-- Price & Actions -->
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 p-8 text-white">
            <div class="flex flex-col lg:flex-row justify-between items-center">
                <div class="text-center lg:text-left mb-6 lg:mb-0">
                    <div class="text-4xl font-bold">Rp {{ number_format($car['price'], 0, ',', '.') }}</div>
                    <p class="text-purple-200">Exclusive Price</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <button class="bg-white text-purple-600 px-8 py-4 rounded-xl font-semibold hover:shadow-2xl transition duration-300">
                        <i class="fas fa-phone mr-2"></i>Contact Dealer
                    </button>
                    <button class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-purple-600 transition duration-300">
                        <i class="fas fa-calendar mr-2"></i>Test Drive
                    </button>
                </div>
            </div>
        </div>

        <!-- Specifications Grid -->
        <div class="p-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Specifications</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($car['specifications'] as $key => $value)
                    <div class="bg-gray-50 p-6 rounded-2xl hover:bg-purple-50 transition duration-300">
                        <div class="text-sm text-gray-500 mb-2">{{ $key }}</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $value }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Features -->
        <div class="border-t border-gray-200 p-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Premium Features</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($car['features'] as $feature)
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl hover:bg-purple-50 transition duration-300">
                        <i class="fas fa-check text-green-500"></i>
                        <span class="font-medium text-gray-700">{{ $feature }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Related Cars -->
    @if(isset($relatedCars) && count($relatedCars) > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">More from {{ $car['brand'] }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedCars as $relatedCar)
                    <x-car-card :car="$relatedCar" />
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection