@props(['car'])

<div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover border border-gray-100">
    <!-- Image with overlay -->
    <div class="relative overflow-hidden">
        <img src="{{ $car['images'][0] }}" 
             alt="{{ $car['brand'] }} {{ $car['model'] }}" 
             class="w-full h-56 object-cover transition duration-500 hover:scale-110">
        <div class="absolute top-4 right-4 flex flex-col space-y-2">
            <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-lg">
                {{ $car['year'] }}
            </span>
            <span class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-lg">
                {{ $car['type'] }}
            </span>
        </div>
        <div class="absolute bottom-4 left-4">
            <span class="bg-black/70 text-white px-3 py-1 rounded-lg text-sm font-semibold">
                {{ $car['horsepower'] }} HP
            </span>
        </div>
    </div>
    
    <!-- Content -->
    <div class="p-6">
        <!-- Header -->
        <div class="flex justify-between items-start mb-3">
            <div>
                <h3 class="text-xl font-bold text-gray-900 group-hover:text-purple-600 transition duration-300">
                    {{ $car['brand'] }} {{ $car['model'] }}
                </h3>
                <p class="text-gray-500 text-sm mt-1">{{ $car['fuel'] }} • {{ $car['transmission'] }}</p>
            </div>
            <span class="text-2xl font-bold text-purple-600">
                Rp {{ number_format($car['price'] / 1000000, 1) }}Jt
            </span>
        </div>
        
        <!-- Description -->
        <p class="text-gray-600 mb-6 line-clamp-2 leading-relaxed text-sm">
            {{ Str::limit($car['description'], 100) }}
        </p>
        
        <!-- Features -->
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach(array_slice($car['features'], 0, 3) as $feature)
                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-lg text-xs">
                    {{ $feature }}
                </span>
            @endforeach
        </div>
        
        <!-- Action Button -->
        <a href="{{ route('cars.show', $car['id']) }}" 
           class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white py-3 rounded-xl font-semibold hover:shadow-xl transition duration-300 flex items-center justify-center space-x-2 group">
            <span>View Details</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition duration-300"></i>
        </a>
    </div>
</div>