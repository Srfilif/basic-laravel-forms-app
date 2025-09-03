<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VetSystem Pro - Dashboard</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        // Tailwind config
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s infinite',
                        'bounce-gentle': 'bounce-gentle 2s infinite',
                        'slide-in': 'slide-in 0.3s ease-out',
                        'fade-in': 'fade-in 0.5s ease-out',
                        'gradient': 'gradient 8s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            },
                        },
                        'bounce-gentle': {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-5px)'
                            },
                        },
                        'slide-in': {
                            '0%': {
                                transform: 'translateX(-100%)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'translateX(0)',
                                opacity: '1'
                            },
                        },
                        'fade-in': {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(20px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                        },
                        gradient: {
                            '0%, 100%': {
                                backgroundPosition: '0% 50%'
                            },
                            '50%': {
                                backgroundPosition: '100% 50%'
                            },
                        }
                    },
                    backdropBlur: {
                        'xs': '2px',
                    },
                    colors: {
                        primary: {
                            50: '#f0f4ff',
                            100: '#e0e8ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="font-inter bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <!-- Loading Screen -->
    <div id="loading" class="fixed inset-0 z-50 flex items-center justify-center bg-white dark:bg-gray-900 transition-opacity duration-500">
        <div class="text-center">
            <div class="animate-spin rounded-full h-16 w-16 border-4 border-primary-200 border-t-primary-600 mb-4"></div>
            <p class="text-gray-600 dark:text-gray-400 animate-pulse">Cargando VetSystem Pro...</p>
        </div>
    </div>

    <!-- Background Effects -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-primary-400/20 to-purple-600/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-tr from-blue-400/20 to-cyan-600/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
    </div>

    <nav x-data="{ showNotifications: false, showProfile: false }" class="fixed top-0 left-0 right-0 z-40 backdrop-blur-md bg-white/80 dark:bg-gray-900/80 border-b border-gray-200 dark:border-gray-700 transition-all duration-300">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 relative">
                <!-- Left -->
                <div class="flex items-center space-x-4">
                    <button id="sidebarToggle" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 group">
                        <i class="bi bi-list text-xl text-gray-600 dark:text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors"></i>
                    </button>

                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl shadow-lg">
                            <i class="bi bi-heart-pulse text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent">
                                VetSystem Pro
                            </h1>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Sistema Veterinario</p>
                        </div>
                    </div>
                </div>

                <!-- Right -->
                <div class="flex items-center space-x-4 relative">
                    <!-- Search -->
                    <div class="hidden md:flex items-center bg-gray-100 dark:bg-gray-800 rounded-full px-4 py-2 min-w-64 transition-all duration-200 focus-within:ring-2 focus-within:ring-primary-500">
                        <i class="bi bi-search text-gray-400 mr-3"></i>
                        <input type="text" placeholder="Buscar mascotas, propietarios..." class="bg-transparent outline-none text-sm text-gray-700 dark:text-gray-300 flex-1">
                    </div>

                    <!-- Theme Toggle -->
                    <button id="themeToggle" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 group relative overflow-hidden">
                        <div class="relative z-10">
                            <i class="bi bi-sun text-yellow-500 dark:hidden transition-transform group-hover:rotate-180 duration-300"></i>
                            <i class="bi bi-moon-stars text-blue-400 hidden dark:block transition-transform group-hover:-rotate-12 duration-300"></i>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-r from-yellow-400/20 to-orange-400/20 dark:from-blue-400/20 dark:to-purple-400/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-full"></div>
                    </button>

                    <!-- Notifications Dropdown -->
                    <div class="relative" @click.away="showNotifications = false">
                        <button @click="showNotifications = !showNotifications" class="relative p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 group">
                            <i class="bi bi-bell text-gray-600 dark:text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors"></i>
                            <span class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center animate-bounce-gentle">3</span>
                        </button>
                        <div x-show="showNotifications" x-transition class="absolute right-0 mt-2 w-64 bg-white dark:bg-gray-800 shadow-xl rounded-xl border border-gray-200 dark:border-gray-700 z-50">
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-700 dark:text-white mb-2">Notificaciones</h3>
                                <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                                    <li>🐶 Cita con Rocky mañana a las 10 AM.</li>
                                    <li>💉 Vacunación programada para Luna.</li>
                                    <li>📦 Nuevo pedido de medicamentos recibido.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative" @click.away="showProfile = false">
                        <button @click="showProfile = !showProfile"
                            class="flex items-center space-x-2 p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 group">
                            @if(Auth::user()->profile_image)
                            <img src="{{ asset('uploads/profile/' . Auth::user()->profile_image) }}" alt="Foto de perfil"
                                class="h-8 w-8 rounded-full object-cover">
                            @else
                            <div class="h-8 w-8 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-semibold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </span>
                            </div>
                            @endif
                            <div class="hidden md:block text-left">
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ Auth::user()->getRoleNames()->first() ?? 'Sin rol' }}
                                </p>
                            </div>
                            <i class="bi bi-chevron-down text-gray-400 text-sm transition-transform group-hover:rotate-180 duration-200"></i>
                        </button>

                        <!-- Dropdown -->
                        <div x-show="showProfile" x-transition
                            class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-800 shadow-xl rounded-xl border border-gray-200 dark:border-gray-700 z-50">
                            <ul class="p-2 text-sm text-gray-700 dark:text-gray-300 space-y-1">
                                <li>
                                    <a href="{{ route('logout') }}"
                                        class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                        <i class="bi bi-person mr-2"></i> Perfil
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('logout') }}"
                                        class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                        <i class="bi bi-gear mr-2"></i> Configuración
                                    </a>
                                </li>
                                <li>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                        @csrf
                                    </form>
                                    <a href="#"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                        class="flex items-center px-4 py-2 text-red-600 hover:bg-red-100 dark:hover:bg-red-900 rounded-lg">
                                        <i class="bi bi-box-arrow-right mr-2"></i> Cerrar sesión
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </nav>


    <aside id="sidebar" class="fixed left-0 top-16 h-[calc(100vh-4rem)] w-72 z-30 transform transition-all duration-300 ease-in-out">
        <div class="h-full backdrop-blur-md bg-white/80 dark:bg-gray-900/80 border-r border-gray-200 dark:border-gray-700 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600">
            <!-- User Profile Section -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-4 group cursor-pointer">
                    <div class="relative">
                        <div class="h-12 w-12 bg-gradient-to-br from-primary-500 via-purple-500 to-pink-500 rounded-full flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                            <i class="bi bi-person text-white text-lg"></i>
                        </div>
                        <div class="absolute -bottom-1 -right-1 h-4 w-4 bg-green-400 border-2 border-white dark:border-gray-900 rounded-full"></div>
                    </div>
                    <div class="sidebar-text">
                        <h3 class="font-semibold text-gray-900 dark:text-white">Dr. Administrador</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Veterinario Principal</p>
                        <div class="flex items-center mt-1">
                            <div class="h-1 w-1 bg-green-400 rounded-full mr-2"></div>
                            <span class="text-xs text-green-600 dark:text-green-400">En línea</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="p-4">
                <!-- Principal Section -->
                <div class="mb-2">
                    <button class="accordion-button group flex items-center justify-between w-full px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200">
                        <div class="flex items-center">
                            <div class="flex items-center justify-center w-8 h-8 bg-primary-100 dark:bg-primary-900/50 rounded-lg group-hover:scale-110 transition-transform duration-200">
                                <i class="bi bi-house text-primary-600 dark:text-primary-400"></i>
                            </div>
                            <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-primary-600 dark:group-hover:text-primary-400">Principal</span>
                        </div>
                        <i class="bi bi-chevron-down text-gray-400 text-xs transition-transform duration-200 transform group-[.active]:rotate-180"></i>
                    </button>

                    <div class="accordion-content overflow-hidden transition-all duration-300 ease-in-out max-h-0">
                        <div class="space-y-1 pl-4 mt-2">
                            <a href="/" class="nav-link active group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Dashboard">
                                <div class="flex items-center justify-center w-8 h-8 bg-primary-100 dark:bg-primary-900/50 rounded-lg group-hover:scale-110 transition-transform duration-200">
                                    <i class="bi bi-speedometer2 text-primary-600 dark:text-primary-400"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-primary-600 dark:group-hover:text-primary-400">Dashboard</span>
                                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                                    <i class="bi bi-arrow-right text-primary-500 text-sm"></i>
                                </div>
                            </a>

                            <a href="#" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Estadísticas">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-primary-100 dark:group-hover:bg-primary-900/50">
                                    <i class="bi bi-graph-up-arrow text-gray-600 dark:text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-primary-600 dark:group-hover:text-primary-400">Estadísticas</span>
                                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">3</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Gestión de Animales Section -->
                <div class="mb-2">
                    <button class="accordion-button group flex items-center justify-between w-full px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200">
                        <div class="flex items-center">
                            <div class="flex items-center justify-center w-8 h-8 bg-emerald-100 dark:bg-emerald-900/50 rounded-lg group-hover:scale-110 transition-transform duration-200">
                                <i class="bi bi-heart-pulse text-emerald-600 dark:text-emerald-400"></i>
                            </div>
                            <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400">Gestión de Animales</span>
                        </div>
                        <i class="bi bi-chevron-down text-gray-400 text-xs transition-transform duration-200 transform group-[.active]:rotate-180"></i>
                    </button>

                    <div class="accordion-content overflow-hidden transition-all duration-300 ease-in-out max-h-0">
                        <div class="space-y-1 pl-4 mt-2">
                            <a href="/especies" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Especies">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/50">
                                    <i class="bi bi-collection text-gray-600 dark:text-gray-400 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400">Especies</span>
                            </a>

                            <a href="/razas" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Razas">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-blue-100 dark:group-hover:bg-blue-900/50">
                                    <i class="bi bi-tags text-gray-600 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400">Razas</span>
                            </a>

                            <a href="/mascotas" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Mascotas">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-pink-100 dark:group-hover:bg-pink-900/50">
                                    <i class="bi bi-heart-pulse text-gray-600 dark:text-gray-400 group-hover:text-pink-600 dark:group-hover:text-pink-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-pink-600 dark:group-hover:text-pink-400">Mascotas</span>
                            </a>

                            <a href="/propietarios" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Propietarios">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-purple-100 dark:group-hover:bg-purple-900/50">
                                    <i class="bi bi-people text-gray-600 dark:text-gray-400 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-purple-600 dark:group-hover:text-purple-400">Propietarios</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Salud y Vacunas Section -->
                <div class="mb-2">
                    <button class="accordion-button group flex items-center justify-between w-full px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200">
                        <div class="flex items-center">
                            <div class="flex items-center justify-center w-8 h-8 bg-cyan-100 dark:bg-cyan-900/50 rounded-lg group-hover:scale-110 transition-transform duration-200">
                                <i class="bi bi-shield-plus text-cyan-600 dark:text-cyan-400"></i>
                            </div>
                            <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-cyan-600 dark:group-hover:text-cyan-400">Salud y Vacunas</span>
                        </div>
                        <i class="bi bi-chevron-down text-gray-400 text-xs transition-transform duration-200 transform group-[.active]:rotate-180"></i>
                    </button>

                    <div class="accordion-content overflow-hidden transition-all duration-300 ease-in-out max-h-0">
                        <div class="space-y-1 pl-4 mt-2">
                            <a href="" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Tipos de Vacunas">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-cyan-100 dark:group-hover:bg-cyan-900/50">
                                    <i class="bi bi-shield-plus text-gray-600 dark:text-gray-400 group-hover:text-cyan-600 dark:group-hover:text-cyan-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-cyan-600 dark:group-hover:text-cyan-400">Tipos de Vacunas</span>
                            </a>

                            <a href="#" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Control de Vacunas">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-orange-100 dark:group-hover:bg-orange-900/50">
                                    <i class="bi bi-calendar-check text-gray-600 dark:text-gray-400 group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-orange-600 dark:group-hover:text-orange-400">Control de Vacunas</span>
                                <span class="ml-auto bg-blue-500 text-white text-xs px-2 py-1 rounded-full">12</span>
                            </a>

                            <a href="#" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Historial Médico">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/50">
                                    <i class="bi bi-clipboard-pulse text-gray-600 dark:text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-teal-600 dark:group-hover:text-teal-400">Historial Médico</span>
                            </a>

                            <a href="#" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Citas Médicas">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-indigo-100 dark:group-hover:bg-indigo-900/50">
                                    <i class="bi bi-calendar-event text-gray-600 dark:text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">Citas Médicas</span>
                                <span class="ml-auto bg-green-500 text-white text-xs px-2 py-1 rounded-full">5</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sistema Section -->
                <div class="mb-2">
                    <button class="accordion-button group flex items-center justify-between w-full px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200">
                        <div class="flex items-center">
                            <div class="flex items-center justify-center w-8 h-8 bg-violet-100 dark:bg-violet-900/50 rounded-lg group-hover:scale-110 transition-transform duration-200">
                                <i class="bi bi-gear text-violet-600 dark:text-violet-400"></i>
                            </div>
                            <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-violet-600 dark:group-hover:text-violet-400">Sistema</span>
                        </div>
                        <i class="bi bi-chevron-down text-gray-400 text-xs transition-transform duration-200 transform group-[.active]:rotate-180"></i>
                    </button>

                    <div class="accordion-content overflow-hidden transition-all duration-300 ease-in-out max-h-0">
                        <div class="space-y-1 pl-4 mt-2">
                            <a href="#" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Reportes">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-violet-100 dark:group-hover:bg-violet-900/50">
                                    <i class="bi bi-file-earmark-bar-graph text-gray-600 dark:text-gray-400 group-hover:text-violet-600 dark:group-hover:text-violet-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-violet-600 dark:group-hover:text-violet-400">Reportes</span>
                            </a>

                            <a href="#" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Configuración">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-slate-100 dark:group-hover:bg-slate-900/50">
                                    <i class="bi bi-gear text-gray-600 dark:text-gray-400 group-hover:text-slate-600 dark:group-hover:text-slate-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-slate-600 dark:group-hover:text-slate-400">Configuración</span>
                            </a>
                            <a href="/roles" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Configuración">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-slate-100 dark:group-hover:bg-slate-900/50">
                                    <i class="bi bi-gear text-gray-600 dark:text-gray-400 group-hover:text-slate-600 dark:group-hover:text-slate-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-slate-600 dark:group-hover:text-slate-400">Roles</span>
                            </a>
                            <a href="/permissions" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Configuración">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-slate-100 dark:group-hover:bg-slate-900/50">
                                    <i class="bi bi-gear text-gray-600 dark:text-gray-400 group-hover:text-slate-600 dark:group-hover:text-slate-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-slate-600 dark:group-hover:text-slate-400">Permissions</span>
                            </a>
                               <a href="/users" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Configuración">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-slate-100 dark:group-hover:bg-slate-900/50">
                                    <i class="bi bi-gear text-gray-600 dark:text-gray-400 group-hover:text-slate-600 dark:group-hover:text-slate-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-slate-600 dark:group-hover:text-slate-400">Usuarios</span>
                            </a>
                            
                            <a href="#" class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200" data-tooltip="Respaldo">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:scale-110 transition-all duration-200 group-hover:bg-rose-100 dark:group-hover:bg-rose-900/50">
                                    <i class="bi bi-cloud-arrow-up text-gray-600 dark:text-gray-400 group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors"></i>
                                </div>
                                <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300 group-hover:text-rose-600 dark:group-hover:text-rose-400">Respaldo</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main id="mainContent" class="ml-72 mt-16 transition-all duration-300 min-h-screen">
        <div class="p-6">
            <!-- Breadcrumb -->
            <nav class="mb-6 animate-fade-in">
                <ol class="flex items-center space-x-2 text-sm">
                    <li><a href="#" class="text-primary-600 hover:text-primary-800 dark:text-primary-400 dark:hover:text-primary-300 transition-colors">Inicio</a></li>
                    <li><i class="bi bi-chevron-right text-gray-400 text-xs"></i></li>
                    <li class="text-gray-500 dark:text-gray-400">Dashboard</li>
                </ol>
            </nav>

            <!-- Welcome Card -->
            <div class="mb-8 p-6 bg-gradient-to-r from-primary-500 to-purple-600 rounded-2xl text-white shadow-xl animate-fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold mb-2">¡Bienvenido de vuelta, Dr. Administrador!</h2>
                        <p class="opacity-90">Tu sistema veterinario está funcionando perfectamente. Tienes 3 citas pendientes para hoy.</p>
                    </div>
                    <div class="hidden md:block">
                        <div class="w-24 h-24 bg-white/10 rounded-full flex items-center justify-center animate-pulse-slow">
                            <i class="bi bi-heart-pulse text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>


            @yield('content')

        </div>
    </main>

    <!-- Footer -->
    <footer id="footer" class="ml-72 transition-all duration-300 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        &copy; 2025 Nexyum Studios SAS
                        <span class="text-primary-600 dark:text-primary-400">Desarrollado con ❤️ para el cuidado animal</span>
                    </p>
                </div>
                <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                    <span>Versión 1.0.2</span>
                    <span>|</span>
                    <a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Soporte Técnico</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Tooltip for collapsed sidebar -->
    <div id="tooltip" class="fixed z-50 px-3 py-2 text-sm font-medium text-white bg-gray-900 dark:bg-gray-700 rounded-lg shadow-lg opacity-0 pointer-events-none transition-all duration-200 transform translate-x-2">
    </div>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Scripts -->
    <script>
        // DOM Elements
        const themeToggle = document.getElementById('themeToggle');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const footer = document.getElementById('footer');
        const loading = document.getElementById('loading');
        const tooltip = document.getElementById('tooltip');

        // Theme Management
        function initTheme() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }

        function toggleTheme() {
            const isDark = document.documentElement.classList.contains('dark');

            if (isDark) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }

            // Add a nice transition effect
            document.body.style.transition = 'background-color 0.3s ease, color 0.3s ease';
            setTimeout(() => {
                document.body.style.transition = '';
            }, 300);
        }

        // Sidebar Management
        let sidebarCollapsed = false;

        function toggleSidebar() {
            sidebarCollapsed = !sidebarCollapsed;

            if (sidebarCollapsed) {
                sidebar.classList.add('-translate-x-full', 'lg:translate-x-0', 'lg:w-20');
                sidebar.classList.remove('w-72');
                mainContent.classList.remove('ml-72');
                mainContent.classList.add('ml-0', 'lg:ml-20');
                footer.classList.remove('ml-72');
                footer.classList.add('ml-0', 'lg:ml-20');

                // Hide text elements
                document.querySelectorAll('.sidebar-text').forEach(el => {
                    el.classList.add('lg:opacity-0', 'lg:scale-95');
                });
            } else {
                sidebar.classList.remove('-translate-x-full', 'lg:w-20');
                sidebar.classList.add('w-72', 'lg:translate-x-0');
                mainContent.classList.add('ml-72');
                mainContent.classList.remove('ml-0', 'lg:ml-20');
                footer.classList.add('ml-72');
                footer.classList.remove('ml-0', 'lg:ml-20');

                // Show text elements
                document.querySelectorAll('.sidebar-text').forEach(el => {
                    el.classList.remove('lg:opacity-0', 'lg:scale-95');
                });
            }

            localStorage.setItem('sidebarCollapsed', sidebarCollapsed);
        }

        // Tooltip Management
        function showTooltip(element, text) {
            if (!sidebarCollapsed) return;

            const rect = element.getBoundingClientRect();
            tooltip.textContent = text;
            tooltip.style.left = rect.right + 15 + 'px';
            tooltip.style.top = rect.top + (rect.height / 2) - (tooltip.offsetHeight / 2) + 'px';
            tooltip.classList.remove('opacity-0');
            tooltip.classList.add('opacity-100');
        }

        function hideTooltip() {
            tooltip.classList.remove('opacity-100');
            tooltip.classList.add('opacity-0');
        }

        // Active Link Management
        function setActiveLink() {
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active', 'bg-primary-100', 'dark:bg-primary-900/50', 'text-primary-600', 'dark:text-primary-400');

                if (link.getAttribute('href') === currentPath ||
                    (currentPath === '/' && link.getAttribute('href') === '#')) {
                    link.classList.add('active', 'bg-primary-100', 'dark:bg-primary-900/50', 'text-primary-600', 'dark:text-primary-400');
                }
            });
        }

        // Loading Screen
        function hideLoading() {
            setTimeout(() => {
                loading.style.opacity = '0';
                setTimeout(() => {
                    loading.style.display = 'none';
                }, 500);
            }, 1000);
        }

        // Initialize everything
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize theme
            initTheme();

            // Hide loading screen
            hideLoading();

            // Restore sidebar state
            const savedSidebarState = localStorage.getItem('sidebarCollapsed');
            if (savedSidebarState === 'true') {
                toggleSidebar();
            }

            // Set active link
            setActiveLink();

            // Event listeners
            themeToggle.addEventListener('click', toggleTheme);
            sidebarToggle.addEventListener('click', toggleSidebar);

            // Tooltip event listeners
            document.querySelectorAll('[data-tooltip]').forEach(element => {
                element.addEventListener('mouseenter', () => {
                    showTooltip(element, element.getAttribute('data-tooltip'));
                });
                element.addEventListener('mouseleave', hideTooltip);
            });

            // Handle responsive sidebar
            function handleResize() {
                if (window.innerWidth < 1024) { // lg breakpoint
                    if (!sidebarCollapsed) {
                        sidebar.classList.add('-translate-x-full');
                    }
                } else {
                    sidebar.classList.remove('-translate-x-full');
                }
            }

            window.addEventListener('resize', handleResize);
            handleResize(); // Initial call

            // Close sidebar on mobile when clicking outside
            document.addEventListener('click', (e) => {
                if (window.innerWidth < 1024 && !sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    if (!sidebarCollapsed) {
                        toggleSidebar();
                    }
                }
            });

            // Add smooth transitions to all interactive elements
            document.querySelectorAll('button, a, .nav-link').forEach(element => {
                element.style.transition = 'all 0.2s ease';
            });

            // Add hover effects to cards
            document.querySelectorAll('.group').forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-2px)';
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                });
            });
        });

        // Add some interactive features
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function(e) {
                // Create ripple effect
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');

                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
    </script>

    <style>
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: transparent;
        }

        .scrollbar-thumb-gray-300::-webkit-scrollbar-thumb {
            background-color: #d1d5db;
            border-radius: 3px;
        }

        .dark .scrollbar-thumb-gray-600::-webkit-scrollbar-thumb {
            background-color: #4b5563;
        }

        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>
</body>
<script>
    document.querySelectorAll('.accordion-button').forEach(button => {
        button.addEventListener('click', () => {
            const accordionContent = button.nextElementSibling;

            button.classList.toggle('active');

            if (button.classList.contains('active')) {
                accordionContent.style.maxHeight = accordionContent.scrollHeight + 'px';
            } else {
                accordionContent.style.maxHeight = 0;
            }

            // Cerrar otros acordeones
            document.querySelectorAll('.accordion-button').forEach(otherButton => {
                if (otherButton !== button) {
                    otherButton.classList.remove('active');
                    otherButton.nextElementSibling.style.maxHeight = 0;
                }
            });
        });
    });

    // Opcional: Abrir el primer acordeón por defecto
    document.querySelector('.accordion-button').click();
</script>

</html>