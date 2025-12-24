@extends('layouts.app')

@section('title', 'Add New Vehicle - Admin Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Add New Vehicle</h1>
                <p class="text-white/60">Expand your luxury collection</p>
            </div>
            <a href="{{ route('cars.index') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition duration-300 backdrop-blur-sm">
                <i class="fas fa-arrow-left mr-2"></i>Back to Showroom
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-xl backdrop-blur-md">
                <ul class="list-disc list-inside text-red-100">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="glass-effect rounded-2xl p-8 shadow-2xl">
            <form action="{{ route('admin.cars.store') }}" method="POST">
                @csrf
                
                <!-- Section: Basic Info -->
                <div class="mb-8 border-b border-white/10 pb-6">
                    <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <i class="fas fa-info-circle mr-3 text-purple-400"></i>Basic Information
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Brand</label>
                            <input type="text" name="brand" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required value="{{ old('brand') }}" placeholder="e.g. Porsche">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Model</label>
                            <input type="text" name="model" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required value="{{ old('model') }}" placeholder="e.g. 911 Turbo S">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Year</label>
                            <input type="number" name="year" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required value="{{ old('year', date('Y')) }}">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Price (IDR)</label>
                            <input type="number" name="price" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required value="{{ old('price') }}" placeholder="e.g. 5000000000">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Type</label>
                            <select name="type" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition [&>option]:text-black" required>
                                @foreach(['sports', 'super', 'coupe', 'suv', 'electric', 'hybrid'] as $type)
                                    <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section: Performance -->
                <div class="mb-8 border-b border-white/10 pb-6">
                    <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <i class="fas fa-tachometer-alt mr-3 text-purple-400"></i>Performance
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Fuel Type</label>
                            <select name="fuel" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition [&>option]:text-black" required>
                                @foreach(['petrol', 'diesel', 'electric', 'hybrid'] as $fuel)
                                    <option value="{{ $fuel }}" {{ old('fuel') == $fuel ? 'selected' : '' }}>{{ ucfirst($fuel) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Transmission</label>
                            <select name="transmission" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition [&>option]:text-black" required>
                                <option value="automatic">Automatic</option>
                                <option value="manual">Manual</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Horsepower</label>
                            <div class="relative">
                                <input type="number" name="horsepower" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required value="{{ old('horsepower') }}">
                                <span class="absolute right-4 top-3 text-white/40 text-sm">hp</span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Acceleration (0-100)</label>
                            <input type="text" name="acceleration" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required value="{{ old('acceleration') }}" placeholder="e.g. 2.7s">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Top Speed</label>
                            <input type="text" name="top_speed" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required value="{{ old('top_speed') }}" placeholder="e.g. 330 km/h">
                        </div>
                    </div>
                </div>

                <!-- Section: Details -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <i class="fas fa-list-alt mr-3 text-purple-400"></i>Details & Images
                    </h2>
                    
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-white/80">Description</label>
                            <textarea name="description" rows="3" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required placeholder="Describe the vehicle's key characteristics...">{{ old('description') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-white/80">Features</label>
                                <p class="text-xs text-white/40 mb-1">One item per line</p>
                                <textarea name="features_list" rows="5" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition font-mono text-sm" placeholder="Sport Chrono Package&#10;Carbon Ceramic Brakes&#10;Panorama Roof">{{ old('features_list') }}</textarea>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-white/80">Image URLs</label>
                                <p class="text-xs text-white/40 mb-1">One URL per line</p>
                                <textarea name="images_list" rows="5" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition font-mono text-sm" placeholder="https://example.com/front.jpg&#10;https://example.com/interior.jpg">{{ old('images_list') }}</textarea>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-white/80">Highlights</label>
                                <p class="text-xs text-white/40 mb-1">One item per line</p>
                                <textarea name="highlights_list" rows="5" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition font-mono text-sm" placeholder="Best in Class&#10;Award Winning Design">{{ old('highlights_list') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-white/10">
                    <a href="{{ route('cars.index') }}" class="px-6 py-3 rounded-xl text-white hover:text-white/80 font-semibold transition">Cancel</a>
                    <button type="submit" class="px-8 py-3 bg-white text-purple-600 rounded-xl font-bold hover:bg-gray-100 hover:shadow-lg transform hover:-translate-y-1 transition-all duration-200">
                        <i class="fas fa-save mr-2"></i>Save Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
