<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::all();
        
        // Apply filters
        $cars = $this->applyFilters($cars, $request);
        
        $brands = Car::getBrands();
        $types = Car::getTypes();
        $fuels = Car::getFuels();
        $transmissions = Car::getTransmissions();
        
        return view('cars.index', compact('cars', 'brands', 'types', 'fuels', 'transmissions'));
    }
    
    public function show($id)
    {
        $car = Car::find($id);
        
        if (!$car) {
            abort(404);
        }
        
        // Get related cars (same brand)
        $relatedCars = array_filter(Car::all(), function($relatedCar) use ($car) {
            return $relatedCar['brand'] === $car['brand'] && $relatedCar['id'] !== $car['id'];
        });
        
        return view('cars.show', compact('car', 'relatedCars'));
    }
    
    private function applyFilters($cars, $request)
    {
        // Brand filter
        if ($request->has('brand') && $request->brand != 'all') {
            $cars = array_filter($cars, function($car) use ($request) {
                return $car['brand'] == $request->brand;
            });
        }
        
        // Type filter
        if ($request->has('type') && $request->type != 'all') {
            $cars = array_filter($cars, function($car) use ($request) {
                return $car['type'] == $request->type;
            });
        }
        
        // Fuel filter
        if ($request->has('fuel') && $request->fuel != 'all') {
            $cars = array_filter($cars, function($car) use ($request) {
                return $car['fuel'] == $request->fuel;
            });
        }
        
        // Transmission filter
        if ($request->has('transmission') && $request->transmission != 'all') {
            $cars = array_filter($cars, function($car) use ($request) {
                return $car['transmission'] == $request->transmission;
            });
        }
        
        // Max price filter
        if ($request->has('max_price') && $request->max_price) {
            $cars = array_filter($cars, function($car) use ($request) {
                return $car['price'] <= $request->max_price;
            });
        }
        
        // Search filter
        if ($request->has('search') && $request->search) {
            $search = strtolower($request->search);
            $cars = array_filter($cars, function($car) use ($search) {
                return str_contains(strtolower($car['brand']), $search) ||
                       str_contains(strtolower($car['model']), $search) ||
                       str_contains(strtolower($car['description']), $search);
            });
        }
        
        return $cars;
    }
}