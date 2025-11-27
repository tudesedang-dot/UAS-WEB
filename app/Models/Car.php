<?php

namespace App\Models;

use Illuminate\Support\Str;

class Car
{
    public static function all()
    {
        return [
            // Mobil sport yang sudah ada
            [
                'id' => 1,
                'brand' => 'Porsche',
                'model' => '911 Turbo S',
                'year' => 2024,
                'price' => 3850000000,
                'type' => 'sports',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 640,
                'acceleration' => '2.7s',
                'top_speed' => '330 km/h',
                'description' => 'The pinnacle of Porsche engineering, combining breathtaking performance with everyday usability. The 911 Turbo S delivers supercar performance with legendary Porsche reliability.',
                'features' => ['Sport Chrono Package', 'PASM', 'PDCC', 'Carbon Ceramic Brakes', 'Burmester Sound', 'Night Vision', 'Heated/Ventilated Seats'],
                'images' => [
                    'https://images.cdn.autocar.co.uk/sites/autocar.co.uk/files/styles/gallery_slide/public/poreche-911-turbo-s-review-2025-01_0.jpg?itok=C0BxT52S',
                    'https://images.cdn.autocar.co.uk/sites/autocar.co.uk/files/styles/gallery_slide/public/poreche-911-turbo-s-review-2025-02_0.jpg?itok=HZfiOQ8F'
                ],
                'colors' => [
                    ['name' => 'Guards Red', 'hex' => '#FF0000'],
                    ['name' => 'GT Silver', 'hex' => '#8C8C8C'],
                    ['name' => 'Carmine Red', 'hex' => '#9D0000'],
                    ['name' => 'Black', 'hex' => '#000000']
                ],
                'specifications' => [
                    'Engine' => '3.8L Twin-Turbo Flat-6',
                    '0-100 km/h' => '2.7 seconds',
                    'Top Speed' => '330 km/h',
                    'Power' => '640 HP @ 6750 rpm',
                    'Torque' => '800 Nm @ 2500-4000 rpm',
                    'Transmission' => '8-speed PDK',
                    'Drive' => 'All-Wheel Drive',
                    'Fuel Economy' => '11.4 L/100km'
                ],
                'highlights' => ['Best Performance', 'Luxury Interior', 'Advanced Tech']
            ],
            [
                'id' => 2,
                'brand' => 'Lamborghini',
                'model' => 'Huracán EVO',
                'year' => 2024,
                'price' => 4850000000,
                'type' => 'super',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 640,
                'acceleration' => '2.9s',
                'top_speed' => '325 km/h',
                'description' => 'The Lamborghini Huracán EVO represents the evolution of the most successful V10-powered Lamborghini ever. The perfect combination of technology and design.',
                'features' => ['LDVI System', 'ANIMA Selector', 'Carbon Fiber Body', 'Alcantara Interior', 'Magnetic Suspension', 'Carbon Ceramic Brakes'],
                'images' => [
                    'https://images.cdn.autocar.co.uk/sites/autocar.co.uk/files/styles/gallery_slide/public/9-lamborghini-huracan-evo-rwd-2020-rt-otr-front.jpg?itok=P6zI1GW4',
                    'https://images.cdn.autocar.co.uk/sites/autocar.co.uk/files/styles/gallery_slide/public/9-lamborghini-huracan-evo-rwd-2020-rt-otr-front.jpg?itok=P6zI1GW4'
                ],
                'colors' => [
                    ['name' => 'Arancio Borealis', 'hex' => '#FF6B00'],
                    ['name' => 'Verde Mantis', 'hex' => '#6BC400'],
                    ['name' => 'Blu Cephus', 'hex' => '#0055FF'],
                    ['name' => 'Nero Noctis', 'hex' => '#000000']
                ],
                'specifications' => [
                    'Engine' => '5.2L V10',
                    '0-100 km/h' => '2.9 seconds',
                    'Top Speed' => '325 km/h',
                    'Power' => '640 HP @ 8000 rpm',
                    'Torque' => '600 Nm @ 6500 rpm',
                    'Transmission' => '7-speed LDF',
                    'Drive' => 'All-Wheel Drive',
                    'Fuel Economy' => '13.7 L/100km'
                ],
                'highlights' => ['V10 Engine', 'Exotic Design', 'Track Ready']
            ],

            // 6 MOBIL SPORT BARU YANG KEREN
            [
                'id' => 7,
                'brand' => 'Ferrari',
                'model' => 'SF90 Stradale',
                'year' => 2024,
                'price' => 6250000000,
                'type' => 'super',
                'fuel' => 'hybrid',
                'transmission' => 'automatic',
                'horsepower' => 986,
                'acceleration' => '2.5s',
                'top_speed' => '340 km/h',
                'description' => 'Ferrari\'s first series-production PHEV represents the absolute peak of performance with a twin-turbo V8 combined with three electric motors.',
                'features' => ['E-Diff3', 'F1-Trac', 'eManettino', 'Carbon Fiber Monocoque', 'Full LED Headlights', 'Apple CarPlay'],
                'images' => [
                    'https://images.cdn.autocar.co.uk/sites/autocar.co.uk/files/styles/gallery_slide/public/1-ferrari-sf90-stradale-2021-road-test-review-hero.jpg?itok=liamqPhK',
                    'https://images.cdn.autocar.co.uk/sites/autocar.co.uk/files/styles/gallery_slide/public/1-ferrari-sf90-stradale-2021-road-test-review-hero.jpg?itok=liamqPhK'
                ],
                'colors' => [
                    ['name' => 'Rosso Corsa', 'hex' => '#D40000'],
                    ['name' => 'Giallo Modena', 'hex' => '#FFD700'],
                    ['name' => 'Blu Pozzi', 'hex' => '#0033CC'],
                    ['name' => 'Nero Daytona', 'hex' => '#000000']
                ],
                'specifications' => [
                    'Engine' => '4.0L Twin-Turbo V8 + 3 Electric Motors',
                    '0-100 km/h' => '2.5 seconds',
                    'Top Speed' => '340 km/h',
                    'Power' => '986 HP (Combined)',
                    'Torque' => '900 Nm',
                    'Transmission' => '8-speed DCT',
                    'Drive' => 'All-Wheel Drive',
                    'Electric Range' => '25 km'
                ],
                'highlights' => ['Hybrid Power', 'F1 Technology', 'Extreme Performance']
            ],
            [
                'id' => 8,
                'brand' => 'McLaren',
                'model' => '765LT',
                'year' => 2024,
                'price' => 4450000000,
                'type' => 'super',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 755,
                'acceleration' => '2.7s',
                'top_speed' => '330 km/h',
                'description' => 'The 765LT takes the already incredible 720S and adds more power, less weight, and enhanced aerodynamics for ultimate track performance.',
                'features' => ['Monocage II Carbon', 'Racing Seats', 'Titanium Exhaust', 'Carbon Ceramic Brakes', 'Pirelli P Zero Trofeo R'],
                'images' => [
                    'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTrWHHX9K7-4VI3ypfzeM9HWZSb8NlAm7xHyYZ3dSNF6roaYRKfaF3skbd9fal16uLOnOZKDuGI',
                    'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTrWHHX9K7-4VI3ypfzeM9HWZSb8NlAm7xHyYZ3dSNF6roaYRKfaF3skbd9fal16uLOnOZKDuGI'
                ],
                'colors' => [
                    ['name' => 'Papaya Spark', 'hex' => '#FF6B00'],
                    ['name' => 'Ceramic Grey', 'hex' => '#8C8C8C'],
                    ['name' => 'Sarthe Grey', 'hex' => '#4A4A4A'],
                    ['name' => 'Belize Blue', 'hex' => '#0066CC']
                ],
                'specifications' => [
                    'Engine' => '4.0L Twin-Turbo V8',
                    '0-100 km/h' => '2.7 seconds',
                    'Top Speed' => '330 km/h',
                    'Power' => '755 HP @ 7500 rpm',
                    'Torque' => '800 Nm @ 5500 rpm',
                    'Transmission' => '7-speed SSG',
                    'Drive' => 'Rear-Wheel Drive',
                    'Weight' => '1,229 kg'
                ],
                'highlights' => ['Lightweight', 'Track Focused', 'British Engineering']
            ],
            [
                'id' => 9,
                'brand' => 'Nissan',
                'model' => 'GT-R Nismo',
                'year' => 2024,
                'price' => 2850000000,
                'type' => 'sports',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 600,
                'acceleration' => '2.7s',
                'top_speed' => '315 km/h',
                'description' => 'The Godzilla returns with even more power and Nismo-tuned performance. A legendary supercar killer with proven track credentials.',
                'features' => ['ATTESA E-TS AWD', 'Nismo-tuned Suspension', 'Carbon Fiber Body', 'Recaro Seats', 'Bose Audio', 'Launch Control'],
                'images' => [
                    'https://images.unsplash.com/photo-1583121274602-3e2820c69888?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'colors' => [
                    ['name' => 'Super Silver', 'hex' => '#C0C0C0'],
                    ['name' => 'Pearl White', 'hex' => '#FFFFFF'],
                    ['name' => 'Ultimate Red', 'hex' => '#CC0000'],
                    ['name' => 'Midnight Purple', 'hex' => '#330066']
                ],
                'specifications' => [
                    'Engine' => '3.8L Twin-Turbo V6',
                    '0-100 km/h' => '2.7 seconds',
                    'Top Speed' => '315 km/h',
                    'Power' => '600 HP @ 6800 rpm',
                    'Torque' => '652 Nm @ 3600-5600 rpm',
                    'Transmission' => '6-speed DCT',
                    'Drive' => 'All-Wheel Drive',
                    'Nürburgring Time' => '6:48'
                ],
                'highlights' => ['Godzilla Legacy', 'AWD Performance', 'Track Proven']
            ],
            [
                'id' => 10,
                'brand' => 'Chevrolet',
                'model' => 'Corvette Z06',
                'year' => 2024,
                'price' => 1850000000,
                'type' => 'sports',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 670,
                'acceleration' => '2.6s',
                'top_speed' => '312 km/h',
                'description' => 'The most track-capable Corvette ever with a flat-plane crank V8 that screams to 8,600 RPM. American engineering at its finest.',
                'features' => ['Z07 Performance Package', 'Carbon Fiber Aero', 'Magnetic Ride Control', 'Brembo Carbon Ceramic', 'Performance Data Recorder'],
                'images' => [
                    'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'colors' => [
                    ['name' => 'Accelerate Yellow', 'hex' => '#FFCC00'],
                    ['name' => 'Torch Red', 'hex' => '#FF0000'],
                    ['name' => 'Arctic White', 'hex' => '#FFFFFF'],
                    ['name' => 'Black', 'hex' => '#000000']
                ],
                'specifications' => [
                    'Engine' => '5.5L Flat-Plane V8',
                    '0-100 km/h' => '2.6 seconds',
                    'Top Speed' => '312 km/h',
                    'Power' => '670 HP @ 8400 rpm',
                    'Torque' => '623 Nm @ 6300 rpm',
                    'Transmission' => '8-speed DCT',
                    'Drive' => 'Rear-Wheel Drive',
                    'RPM Limit' => '8,600 RPM'
                ],
                'highlights' => ['Flat-Plane V8', 'High-Revving', 'American Icon']
            ],
            [
                'id' => 11,
                'brand' => 'Aston Martin',
                'model' => 'Vantage F1 Edition',
                'year' => 2024,
                'price' => 3250000000,
                'type' => 'sports',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 528,
                'acceleration' => '3.5s',
                'top_speed' => '314 km/h',
                'description' => 'Inspired by Aston Martin\'s Formula 1 safety car, the Vantage F1 Edition offers enhanced aerodynamics and track-focused performance.',
                'features' => ['F1 Aerodynamics', 'Sport Seats', 'Track Mode', 'Carbon Fiber Trim', 'Bang & Olufsen Sound'],
                'images' => [
                    'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcT6uIRK34I8b_R9UCJ-Et2519SJO21_8OnhbsTuf2dMi8ZeOYcVSvvWCActlPbWvk1MLPi6mroT',
                    'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcT6uIRK34I8b_R9UCJ-Et2519SJO21_8OnhbsTuf2dMi8ZeOYcVSvvWCActlPbWvk1MLPi6mroT'
                ],
                'colors' => [
                    ['name' => 'Aston Martin Racing Green', 'hex' => '#004225'],
                    ['name' => 'Satin Lunar White', 'hex' => '#F5F5F5'],
                    ['name' => 'Hyper Red', 'hex' => '#FF2400'],
                    ['name' => 'Quantum Silver', 'hex' => '#C0C0C0']
                ],
                'specifications' => [
                    'Engine' => '4.0L Twin-Turbo V8',
                    '0-100 km/h' => '3.5 seconds',
                    'Top Speed' => '314 km/h',
                    'Power' => '528 HP @ 6000 rpm',
                    'Torque' => '685 Nm @ 2000-5000 rpm',
                    'Transmission' => '8-speed Automatic',
                    'Drive' => 'Rear-Wheel Drive',
                    'Downforce' => '+200 kg'
                ],
                'highlights' => ['F1 Inspired', 'British Luxury', 'Racing Heritage']
            ],
            [
                'id' => 12,
                'brand' => 'Lexus',
                'model' => 'LC 500',
                'year' => 2024,
                'price' => 1950000000,
                'type' => 'sports',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 471,
                'acceleration' => '4.4s',
                'top_speed' => '270 km/h',
                'description' => 'A grand tourer that combines breathtaking design with a naturally aspirated V8 symphony. Japanese luxury and performance in perfect harmony.',
                'features' => ['Mark Levinson Audio', '24-inch HUD', 'Alcantara Interior', 'Adaptive Variable Suspension', 'Carbon Fiber Roof'],
                'images' => [
                    'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'colors' => [
                    ['name' => 'Structural Blue', 'hex' => '#0066CC'],
                    ['name' => 'Sonic Titanium', 'hex' => '#666666'],
                    ['name' => 'Deep Crimson', 'hex' => '#800000'],
                    ['name' => 'White Nova', 'hex' => '#FFFFFF']
                ],
                'specifications' => [
                    'Engine' => '5.0L Naturally Aspirated V8',
                    '0-100 km/h' => '4.4 seconds',
                    'Top Speed' => '270 km/h',
                    'Power' => '471 HP @ 7100 rpm',
                    'Torque' => '540 Nm @ 4800 rpm',
                    'Transmission' => '10-speed Automatic',
                    'Drive' => 'Rear-Wheel Drive',
                    'Sound System' => 'Mark Levinson 13-speaker'
                ],
                'highlights' => ['Natural V8 Sound', 'Japanese Craftsmanship', 'Luxury GT']
            ],

            // Mobil lainnya yang sudah ada (BMW, Mercedes, Audi, Land Rover)
            [
                'id' => 3,
                'brand' => 'Mercedes-Benz',
                'model' => 'EQS 580',
                'year' => 2024,
                'price' => 1850000000,
                'type' => 'electric',
                'fuel' => 'electric',
                'transmission' => 'automatic',
                'horsepower' => 516,
                'acceleration' => '4.3s',
                'top_speed' => '210 km/h',
                'description' => 'The Mercedes-Benz EQS 580 redefines luxury electric mobility with its revolutionary Hyperscreen, exceptional range, and silent, powerful performance.',
                'features' => ['MBUX Hyperscreen', 'AIR BALANCE', 'Burmester 4D Sound', 'Rear-Axle Steering', 'HEPA Filter', 'Digital Light'],
                'images' => [
                    'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcR75iJvrZKvZgaHVRHzmE_TipV9YXjNwyASwgWWpdpuRAt7FxwETzmrpDANfCDL5kJZnCEcdfeR',
                    'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcR75iJvrZKvZgaHVRHzmE_TipV9YXjNwyASwgWWpdpuRAt7FxwETzmrpDANfCDL5kJZnCEcdfeR'
                ],
                'colors' => [
                    ['name' => 'Obsidian Black', 'hex' => '#000000'],
                    ['name' => 'Polar White', 'hex' => '#FFFFFF'],
                    ['name' => 'Selenite Grey', 'hex' => '#8C8C8C'],
                    ['name' => 'Rubellite Red', 'hex' => '#900000']
                ],
                'specifications' => [
                    'Battery' => '107.8 kWh',
                    'Range' => '770 km',
                    '0-100 km/h' => '4.3 seconds',
                    'Top Speed' => '210 km/h',
                    'Power' => '516 HP',
                    'Torque' => '855 Nm',
                    'Charging' => '200 kW DC Fast',
                    'Drive' => 'All-Wheel Drive'
                ],
                'highlights' => ['Electric Luxury', 'Long Range', 'Hyperscreen']
            ],
            [
                'id' => 4,
                'brand' => 'BMW',
                'model' => 'M8 Competition',
                'year' => 2024,
                'price' => 2850000000,
                'type' => 'coupe',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 625,
                'acceleration' => '3.2s',
                'top_speed' => '305 km/h',
                'description' => 'The BMW M8 Competition Coupe represents the ultimate expression of BMW M performance, combining luxury grand touring with supercar-rivaling performance.',
                'features' => ['M xDrive', 'Carbon Roof', 'Merino Leather', 'Bowers & Wilkins Sound', 'Laser Lights', 'M Sport Exhaust'],
                'images' => [
                    'https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'colors' => [
                    ['name' => 'São Paulo Yellow', 'hex' => '#FFD700'],
                    ['name' => 'Brands Hatch Grey', 'hex' => '#4A4A4A'],
                    ['name' => 'Portimao Blue', 'hex' => '#0055FF'],
                    ['name' => 'Alpine White', 'hex' => '#FFFFFF']
                ],
                'specifications' => [
                    'Engine' => '4.4L Twin-Turbo V8',
                    '0-100 km/h' => '3.2 seconds',
                    'Top Speed' => '305 km/h',
                    'Power' => '625 HP @ 6000 rpm',
                    'Torque' => '750 Nm @ 1800-5600 rpm',
                    'Transmission' => '8-speed M Steptronic',
                    'Drive' => 'All-Wheel Drive',
                    'Fuel Economy' => '12.3 L/100km'
                ],
                'highlights' => ['Luxury Coupe', 'V8 Power', 'M Performance']
            ],
            [
                'id' => 5,
                'brand' => 'Audi',
                'model' => 'RS e-tron GT',
                'year' => 2024,
                'price' => 2450000000,
                'type' => 'electric',
                'fuel' => 'electric',
                'transmission' => 'automatic',
                'horsepower' => 590,
                'acceleration' => '3.3s',
                'top_speed' => '250 km/h',
                'description' => 'The Audi RS e-tron GT combines breathtaking electric performance with stunning design and premium craftsmanship, setting new standards for electric grand touring.',
                'features' => ['Matrix LED', 'Bang & Olufsen 3D', 'Sport Seats', 'Carbon Package', 'Air Suspension', 'Virtual Cockpit'],
                'images' => [
                    'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1621135802920-133df287f89c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'colors' => [
                    ['name' => 'Tactical Green', 'hex' => '#4A7C59'],
                    ['name' => 'Kemora Grey', 'hex' => '#6B7280'],
                    ['name' => 'Ascari Blue', 'hex' => '#0066CC'],
                    ['name' => 'Mythos Black', 'hex' => '#000000']
                ],
                'specifications' => [
                    'Battery' => '93.4 kWh',
                    'Range' => '472 km',
                    '0-100 km/h' => '3.3 seconds',
                    'Top Speed' => '250 km/h',
                    'Power' => '590 HP (Boost)',
                    'Torque' => '830 Nm',
                    'Charging' => '270 kW DC Fast',
                    'Drive' => 'All-Wheel Drive'
                ],
                'highlights' => ['Electric Performance', 'RS Heritage', 'Fast Charging']
            ],
            [
                'id' => 6,
                'brand' => 'Land Rover',
                'model' => 'Range Rover SV',
                'year' => 2024,
                'price' => 3250000000,
                'type' => 'suv',
                'fuel' => 'petrol',
                'transmission' => 'automatic',
                'horsepower' => 523,
                'acceleration' => '4.6s',
                'top_speed' => '261 km/h',
                'description' => 'The ultimate expression of luxury SUV excellence, the Range Rover SV combines peerless refinement with formidable capability and sophisticated technology.',
                'features' => ['Executive Seats', 'SV Premium Suite', 'Meridian 3D Sound', 'All-Terrain Progress', 'Rear Seat Entertainment', 'Climate Comfort'],
                'images' => [
                    'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'colors' => [
                    ['name' => 'Santorini Black', 'hex' => '#000000'],
                    ['name' => 'Carpathian Grey', 'hex' => '#4B5563'],
                    ['name' => 'Biarritz Blue', 'hex' => '#1E40AF'],
                    ['name' => 'Lantau Bronze', 'hex' => '#92400E']
                ],
                'specifications' => [
                    'Engine' => '4.4L Twin-Turbo V8',
                    '0-100 km/h' => '4.6 seconds',
                    'Top Speed' => '261 km/h',
                    'Power' => '523 HP @ 5500-6500 rpm',
                    'Torque' => '750 Nm @ 1800-4600 rpm',
                    'Transmission' => '8-speed Automatic',
                    'Drive' => 'All-Wheel Drive',
                    'Fuel Economy' => '13.1 L/100km'
                ],
                'highlights' => ['Ultimate Luxury', 'SV Bespoke', 'All-Terrain']
            ]
        ];
    }

    public static function find($id)
    {
        $cars = self::all();
        foreach ($cars as $car) {
            if ($car['id'] == $id) {
                return $car;
            }
        }
        return null;
    }

    public static function getBrands()
    {
        $cars = self::all();
        $brands = array_unique(array_column($cars, 'brand'));
        sort($brands);
        return $brands;
    }

    public static function getTypes()
    {
        return ['sports', 'super', 'coupe', 'suv', 'electric', 'hybrid'];
    }

    public static function getFuels()
    {
        return ['petrol', 'diesel', 'electric', 'hybrid'];
    }

    public static function getTransmissions()
    {
        return ['manual', 'automatic'];
    }
}