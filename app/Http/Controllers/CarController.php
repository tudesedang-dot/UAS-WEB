<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::query();
        
        // Brand filter
        if ($request->has('brand') && $request->brand != 'all') {
            $query->where('brand', $request->brand);
        }
        
        // Type filter
        if ($request->has('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }
        
        // Fuel filter
        if ($request->has('fuel') && $request->fuel != 'all') {
            $query->where('fuel', $request->fuel);
        }
        
        // Transmission filter
        if ($request->has('transmission') && $request->transmission != 'all') {
            $query->where('transmission', $request->transmission);
        }
        
        // Max price filter
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $cars = $query->get();
        
        // Get filter options from DB
        $brands = Car::distinct()->orderBy('brand')->pluck('brand');
        $types = ['sports', 'super', 'coupe', 'suv', 'electric', 'hybrid'];
        $fuels = ['petrol', 'diesel', 'electric', 'hybrid'];
        $transmissions = ['manual', 'automatic'];
        
        return view('cars.index', compact('cars', 'brands', 'types', 'fuels', 'transmissions'));
    }
    
    public function show($id)
    {
        $car = Car::findOrFail($id);
        
        // Get related cars (same brand)
        $relatedCars = Car::where('brand', $car->brand)
            ->where('id', '!=', $car->id)
            ->limit(3)
            ->get();
        
        return view('cars.show', compact('car', 'relatedCars'));
    }

    // Removed applyFilters as it is integrated into index
}