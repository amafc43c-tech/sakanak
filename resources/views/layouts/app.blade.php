<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Sakanak')</title>
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/sakanak.css') }}" />
</head>
<body class="min-h-screen bg-sky-50 text-slate-900">

    <header class="bg-sky-500 text-white shadow-sm border-b border-sky-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-5 text-sm font-semibold overflow-x-auto">
                @auth
                    @if (auth()->user()->isStudent())
                        <a href="{{ route('student.index') }}" class="hover:text-sky-100 whitespace-nowrap {{ request()->routeIs('student.*') ? 'underline' : '' }}">Student Panel</a>
                    @elseif (auth()->user()->isOwner())
                        <a href="{{ route('owner.index') }}" class="hover:text-sky-100 whitespace-nowrap {{ request()->routeIs('owner.*') ? 'underline' : '' }}">Owner Dashboard</a>
                    @else
                        <a href="{{ route('admin.index') }}" class="hover:text-sky-100 whitespace-nowrap {{ request()->routeIs('admin.*') ? 'underline' : '' }}">Admin Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-sky-100 whitespace-nowrap cursor-pointer">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-sky-100 whitespace-nowrap {{ request()->routeIs('login') ? 'underline' : '' }}">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-sky-100 whitespace-nowrap {{ request()->routeIs('register') ? 'underline' : '' }}">Create Account</a>
                @endauth
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <span class="hidden sm:inline-block text-xs font-bold bg-sky-100 text-sky-900 px-3 py-1 rounded-full">
                    @auth
                        @if (auth()->user()->isAdmin())
                            Admin: {{ auth()->user()->name }}
                        @else
                            Role: {{ auth()->user()->roleLabel() }}
                        @endif
                    @else
                        Guest
                    @endauth
                </span>
                <a href="{{ auth()->check() ? route(auth()->user()->homeRoute()) : route('login') }}" class="text-xl font-extrabold tracking-tight">Sakanak</a>
            </div>
        </div>
    </header>

    <main class="pb-12">
        @if (session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-semibold">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm font-semibold space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
