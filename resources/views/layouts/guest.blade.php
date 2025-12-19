<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GoatFarm Management') }} - Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Gradient animation for left card */
        @keyframes gradient-flow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .animated-bg {
            background: linear-gradient(135deg, #064e3b 0%, #065f46 25%, #047857 50%, #059669 75%, #10b981 100%);
            background-size: 400% 400%;
            animation: gradient-flow 15s ease infinite;
        }

        /* Floating elements animation */
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-15px) scale(1.05); }
        }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(5deg); }
        }

        .float-element {
            animation: float 6s ease-in-out infinite;
        }

        .float-element-slow {
            animation: float-slow 8s ease-in-out infinite;
        }

        .float-delay-1 { animation-delay: -2s; }
        .float-delay-2 { animation-delay: -4s; }
        .float-delay-3 { animation-delay: -6s; }

        /* Glow effect */
        @keyframes glow {
            0%, 100% { opacity: 0.4; filter: blur(40px); }
            50% { opacity: 0.7; filter: blur(50px); }
        }

        .glow-element {
            animation: glow 4s ease-in-out infinite;
        }
    </style>
</head>
<body class="antialiased bg-gradient-to-br from-slate-100 via-white to-emerald-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <div class="w-full max-w-6xl flex flex-col lg:flex-row gap-6 lg:gap-0">
            
            <!-- Left Panel - Visual Card (Hidden on mobile) -->
            <div class="hidden lg:block lg:w-1/2 xl:w-[55%] p-4">
                <div class="relative h-full min-h-[600px] rounded-3xl overflow-hidden shadow-2xl shadow-emerald-900/20">
                    <!-- Animated gradient background -->
                    <div class="absolute inset-0 animated-bg"></div>
                    
                    <!-- Overlay pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <pattern id="grid-pattern" width="60" height="60" patternUnits="userSpaceOnUse">
                                    <circle cx="30" cy="30" r="1" fill="white"/>
                                </pattern>
                            </defs>
                            <rect width="100%" height="100%" fill="url(#grid-pattern)" />
                        </svg>
                    </div>

                    <!-- Floating decorative elements -->
                    <div class="absolute inset-0 overflow-hidden">
                        <!-- Large glow orb -->
                        <div class="glow-element absolute top-1/4 left-1/4 w-64 h-64 bg-emerald-300/50 rounded-full"></div>
                        <div class="glow-element float-delay-2 absolute bottom-1/3 right-1/4 w-48 h-48 bg-teal-400/40 rounded-full"></div>
                        
                        <!-- Floating shapes -->
                        <div class="float-element absolute top-20 right-16 w-20 h-20 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/20"></div>
                        <div class="float-element float-delay-1 absolute top-1/3 left-12 w-16 h-16 bg-white/15 rounded-xl backdrop-blur-sm border border-white/20"></div>
                        <div class="float-element-slow float-delay-2 absolute bottom-32 right-20 w-24 h-24 bg-emerald-200/20 rounded-3xl backdrop-blur-sm border border-white/10"></div>
                        <div class="float-element float-delay-3 absolute bottom-48 left-20 w-12 h-12 bg-white/20 rounded-lg backdrop-blur-sm"></div>

                        <!-- Abstract mountain shapes -->
                        <svg class="absolute bottom-0 left-0 right-0 h-64 opacity-20" viewBox="0 0 400 200" preserveAspectRatio="none">
                            <polygon fill="white" points="0,200 50,120 100,160 150,80 200,140 250,60 300,120 350,90 400,150 400,200"/>
                            <polygon fill="white" opacity="0.5" points="0,200 80,150 160,180 240,130 320,170 400,140 400,200"/>
                        </svg>
                    </div>

                    <!-- Content -->
                    <div class="relative z-10 h-full flex flex-col justify-between p-8">
                        <!-- Top section -->
                        <div class="flex items-center justify-between">
                            <h3 class="text-white/90 text-lg font-medium">Sistem Manajemen</h3>
                        </div>

                        <!-- Center content -->
                        <div class="flex-1 flex flex-col items-center justify-center text-center px-8">
                            <!-- Logo container -->
                            <div class="mb-8 p-6 bg-white/10 backdrop-blur-md rounded-3xl border border-white/20 shadow-xl">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                            </div>
                            
                            <h1 class="text-4xl xl:text-5xl font-bold text-white mb-4 drop-shadow-lg">
                                GoatFarm
                            </h1>
                            <p class="text-xl text-white/80 font-medium">
                                Management System
                            </p>
                            
                            <p class="mt-6 text-white/60 max-w-sm">
                                Platform modern untuk mengelola penjualan dan manajemen peternakan kambing
                            </p>
                        </div>

                        <!-- Bottom section -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-white font-medium text-sm">Admin Portal</p>
                                    <p class="text-white/60 text-xs">Secure Access</p>
                                </div>
                            </div>
                            
                            <!-- Navigation dots -->
                            <div class="flex items-center gap-2">
                                <button class="w-10 h-10 bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border border-white/20 transition-colors">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <button class="w-10 h-10 bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border border-white/20 transition-colors">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel - Login Form -->
            <div class="w-full lg:w-1/2 xl:w-[45%] flex items-center justify-center p-4 lg:p-8">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
