@props(['brands', 'types', 'fuels', 'transmissions'])

<div class="bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-lg font-semibold mb-4">Filters</h3>
    
    <form method="GET" action="{{ route('cars.index') }}">
        <!-- Search -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Search cars..." 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Brand -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
            <select name="brand" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="all">All Brands</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                        {{ $brand }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Type -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
            <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="all">All Types</option>
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Fuel -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Fuel Type</label>
            <select name="fuel" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="all">All Fuel Types</option>
                @foreach($fuels as $fuel)
                    <option value="{{ $fuel }}" {{ request('fuel') == $fuel ? 'selected' : '' }}>
                        {{ ucfirst($fuel) }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Transmission -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Transmission</label>
            <select name="transmission" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="all">All Transmissions</option>
                @foreach($transmissions as $transmission)
                    <option value="{{ $transmission }}" {{ request('transmission') == $transmission ? 'selected' : '' }}>
                        {{ ucfirst($transmission) }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Max Price -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Max Price: <span id="priceValue">Rp {{ request('max_price') ? number_format(request('max_price'), 0, ',', '.') : '3.000.000.000' }}</span>
            </label>
            <input type="range" name="max_price" id="maxPrice" 
                   min="0" max="3000000000" step="100000000" 
                   value="{{ request('max_price') ? request('max_price') : 3000000000 }}"
                   class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
        </div>

        <!-- Buttons -->
        <div class="flex space-x-2">
            <button type="submit" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-300">
                Apply Filters
            </button>
            <a href="{{ route('cars.index') }}" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-md text-center hover:bg-gray-400 transition duration-300">
                Reset
            </a>
        </div>
    </form>

    <script>
        document.getElementById('maxPrice').addEventListener('input', function() {
            const value = parseInt(this.value).toLocaleString('id-ID');
            document.getElementById('priceValue').textContent = 'Rp ' + value;
        });
    </script>
</div>