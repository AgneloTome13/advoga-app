<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestão de Advocacia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef4ff', 100: '#dbe6fe', 500: '#3b5bdb', 600: '#2f4bc4',
                            700: '#26399c', 800: '#1c2c73', 900: '#0f1a45'
                        },
                        gold: { 500: '#c9a227', 600: '#b3901f' }
                    },
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">
    @auth
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-brand-900 text-white flex-shrink-0 hidden md:flex md:flex-col">
            <div class="px-6 py-5 border-b border-brand-800">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-gold-500 flex items-center justify-center font-bold text-brand-900">JG</div>
                    <div>
                        <p class="font-bold leading-none">Justiça & Gestão</p>
                        <p class="text-xs text-brand-100/70 mt-0.5">Escritório de Advocacia</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 px-3 py-5 space-y-1 text-sm">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-brand-700 text-white' : 'text-brand-100 hover:bg-brand-800' }}">
                        <span>📊</span> Dashboard
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-brand-700 text-white' : 'text-brand-100 hover:bg-brand-800' }}">
                        <span>👥</span> Utilizadores
                    </a>
                @elseif(auth()->user()->isLawyer())
                    <a href="{{ route('lawyer.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('lawyer.dashboard') ? 'bg-brand-700 text-white' : 'text-brand-100 hover:bg-brand-800' }}">
                        <span>📊</span> Dashboard
                    </a>
                    <a href="{{ route('lawyer.cases.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('lawyer.cases.*') ? 'bg-brand-700 text-white' : 'text-brand-100 hover:bg-brand-800' }}">
                        <span>📁</span> Processos
                    </a>
                @elseif(auth()->user()->isClient())
                    <a href="{{ route('client.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('client.dashboard') ? 'bg-brand-700 text-white' : 'text-brand-100 hover:bg-brand-800' }}">
                        <span>📊</span> Dashboard
                    </a>
                    <a href="{{ route('client.cases.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('client.cases.*') ? 'bg-brand-700 text-white' : 'text-brand-100 hover:bg-brand-800' }}">
                        <span>📁</span> Meus Processos
                    </a>
                @endif
            </nav>
            <div class="px-4 py-4 border-t border-brand-800">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-brand-700 flex items-center justify-center text-xs font-semibold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-brand-100/60 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left text-sm text-brand-100 hover:text-white px-3 py-2 rounded-lg hover:bg-brand-800 transition">
                        ⏻ Terminar Sessão
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar mobile -->
            <header class="md:hidden bg-brand-900 text-white px-4 py-3 flex items-center justify-between">
                <span class="font-bold">Justiça & Gestão</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm">Sair</button>
                </form>
            </header>

            <main class="flex-1 p-4 md:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @else
        @yield('content')
    @endauth
</body>
</html>
