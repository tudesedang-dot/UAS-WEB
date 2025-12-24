<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LuxuryDrive - Premium Car Showcase')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Navigation Glass -->
    <nav class="glass-effect sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-car text-2xl text-purple-600"></i>
                    </div>
                    <span class="text-2xl font-bold text-white">LuxuryDrive</span>
                </div>
                
                <!-- Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-white/90 hover:text-white font-medium transition duration-300">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="#showroom" class="text-white/90 hover:text-white font-medium transition duration-300">
                        <i class="fas fa-warehouse mr-2"></i>Showroom
                    </a>
                    <a href="#brands" class="text-white/90 hover:text-white font-medium transition duration-300">
                        <i class="fas fa-tags mr-2"></i>Brands
                    </a>
                </div>

                <!-- CTA Button -->
                <!-- CTA Button / Auth -->
                @auth
                    <div class="flex items-center space-x-4">
                        <span class="text-white/80 text-sm">Hi, {{ Auth::user()->name }}</span>
                        <a href="{{ route('admin.cars.create') }}" class="text-white hover:text-purple-300 transition" title="Add Car">
                            <i class="fas fa-plus-circle text-xl"></i>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500/20 hover:bg-red-500/40 text-red-100 px-4 py-2 rounded-lg transition duration-300 text-sm font-medium">
                                <i class="fas fa-sign-out-alt mr-1"></i> Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="bg-white text-purple-600 px-6 py-2 rounded-xl font-semibold hover:shadow-lg hover:-translate-y-0.5 transition duration-300 text-sm">
                        <i class="fas fa-user-lock mr-2"></i>Admin Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <!-- Flash Messages -->
        @if(session('success'))
            <div id="toast-success" class="fixed top-24 right-5 z-[100] transform transition-all duration-500 translate-x-full">
                <div class="glass-effect bg-green-500/20 border-green-500/50 px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 text-white">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast-success');
                    toast.classList.remove('translate-x-full');
                    setTimeout(() => {
                        toast.classList.add('translate-x-full');
                    }, 3000);
                }, 100);
            </script>
        @endif

        @if(session('error'))
            <div id="toast-error" class="fixed top-24 right-5 z-[100] transform transition-all duration-500 translate-x-full">
                <div class="glass-effect bg-red-500/20 border-red-500/50 px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 text-white">
                    <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast-error');
                    toast.classList.remove('translate-x-full');
                    setTimeout(() => {
                        toast.classList.add('translate-x-full');
                    }, 5000);
                }, 100);
            </script>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-car text-white"></i>
                        </div>
                        <span class="text-2xl font-bold">LuxuryDrive</span>
                    </div>
                    <p class="text-gray-400 mb-6">
                        Your premier destination for luxury and high-performance vehicles. Experience automotive excellence.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-purple-600 transition duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-purple-600 transition duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-purple-600 transition duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Quick Links</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="/" class="hover:text-white transition duration-300">Home</a></li>
                        <li><a href="#showroom" class="hover:text-white transition duration-300">Showroom</a></li>
                        <li><a href="#brands" class="hover:text-white transition duration-300">Brands</a></li>
                        <li><a href="#contact" class="hover:text-white transition duration-300">Contact</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Contact</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-purple-500"></i>
                            <span>Denpasar, Bali</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-phone text-purple-500"></i>
                            <span>+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-purple-500"></i>
                            <span>info@luxurydrive.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 LuxuryDrive. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>