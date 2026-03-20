<!DOCTYPE html>
<html lang="pt-br" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow - Gerenciador de Chamados')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full font-sans antialiased text-gray-900 bg-gray-50">
    <div class="min-h-full flex flex-col">
        <!-- Navigation -->
        <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('chamados.index') }}" class="flex items-center gap-2.5 group">
                                <div class="bg-gradient-to-tr from-blue-600 to-indigo-600 text-white p-1.5 rounded-lg shadow-sm group-hover:shadow-md group-hover:scale-105 transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-xl font-bold text-gray-900 tracking-tight group-hover:text-blue-600 transition-colors">TaskFlow</span>
                            </a>
                        </div>
                        
                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ml-12 sm:flex">
                            <a href="{{ route('chamados.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('chamados.*') ? 'border-blue-500 text-gray-900 font-semibold' : 'border-transparent text-gray-500 hover:text-blue-600 hover:border-blue-200' }} text-sm font-medium leading-5 transition duration-150 ease-in-out">
                                Chamados
                            </a>
                            <a href="{{ route('categorias.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('categorias.*') ? 'border-blue-500 text-gray-900 font-semibold' : 'border-transparent text-gray-500 hover:text-blue-600 hover:border-blue-200' }} text-sm font-medium leading-5 transition duration-150 ease-in-out">
                                Categorias
                            </a>
                            <a href="{{ route('tecnicos.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('tecnicos.*') ? 'border-blue-500 text-gray-900 font-semibold' : 'border-transparent text-gray-500 hover:text-blue-600 hover:border-blue-200' }} text-sm font-medium leading-5 transition duration-150 ease-in-out">
                                Técnicos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-grow">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 mb-4">
                    <div class="rounded-lg bg-green-50 p-4 border border-green-200 shadow-sm">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 mb-4">
                    <div class="rounded-lg bg-red-50 p-4 border border-red-200 shadow-sm">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-t border-gray-200 mt-auto py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} TaskFlow. Todos os direitos reservados.
            </div>
        </footer>
    </div>
</body>
</html>
