<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class AdminCarController extends Controller
{
    public function create()
    {
        return view('admin.cars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer',
            'price' => 'required|numeric',
            'type' => 'required|string',
            'fuel' => 'required|string',
            'transmission' => 'required|string',
            'horsepower' => 'required|integer',
            'acceleration' => 'required|string',
            'top_speed' => 'required|string',
            'description' => 'required|string',
            'features_list' => 'nullable|string',
            'images_list' => 'nullable|string',
            'highlights_list' => 'nullable|string',
            'specifications_list' => 'nullable|string',
        ]);

        // Process textarea inputs into arrays
        $features = array_filter(explode("\n", str_replace("\r", "", $request->features_list)));
        $images = array_filter(explode("\n", str_replace("\r", "", $request->images_list)));
        $highlights = array_filter(explode("\n", str_replace("\r", "", $request->highlights_list)));
        
        // Process specifications (Key: Value)
        $specifications = [];
        $specLines = array_filter(explode("\n", str_replace("\r", "", $request->specifications_list)));
        foreach ($specLines as $line) {
            $parts = explode(':', $line, 2);
            if (count($parts) === 2) {
                $specifications[trim($parts[0])] = trim($parts[1]);
            }
        }

        // Create Car
        $car = Car::create([
            'brand' => $request->brand,
            'model' => $request->model,
            'year' => $request->year,
            'price' => $request->price,
            'type' => $request->type,
            'fuel' => $request->fuel,
            'transmission' => $request->transmission,
            'horsepower' => $request->horsepower,
            'acceleration' => $request->acceleration,
            'top_speed' => $request->top_speed,
            'description' => $request->description,
            'features' => array_values($features),
            'images' => array_values($images),
            'highlights' => array_values($highlights),
            'colors' => [], // Default empty for now
            'specifications' => $specifications,
        ]);

        return redirect()->route('cars.index')->with('success', 'Car added successfully!');
    }
}
