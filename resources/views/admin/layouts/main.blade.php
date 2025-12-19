<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>{{ $title ?? config('app.name', 'Admin') }}</title>

  {{-- Vite / assets --}}
  @if (file_exists(resource_path('js/app.js')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @else
    {{-- fallback: assume app.css included --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @endif

  @livewireStyles
  
  {{-- Global Styles --}}
  <style>
    [x-cloak] { display: none !important; }
    
    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: #f1f5f9;
    }
    
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
    
    /* Smooth transitions for all interactive elements */
    button, a, input, select, textarea {
      transition: all 0.2s ease-in-out;
    }
  </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900">
  <div class="min-h-screen flex">
    @include('admin.layouts.sidebar')
    <div class="flex-1">
      <main class="px-6 lg:px-8 py-8">
        {{ $slot ?? '' }}
        @yield('content')
      </main>
    </div>
  </div>

  @livewireScripts
  @stack('scripts')
</body>
</html>
