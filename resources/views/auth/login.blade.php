@extends('layouts.app')

@section('title', 'Entrar · Justiça & Gestão')

@section('content')
<div class="min-h-screen flex">
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-700 text-white p-12 flex-col justify-between">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-lg bg-gold-500 flex items-center justify-center font-bold text-brand-900 text-lg">JG</div>
            <div>
                <p class="font-bold text-lg leading-none">Justiça & Gestão</p>
                <p class="text-sm text-brand-100/70">Escritório de Advocacia</p>
            </div>
        </div>
        <div>
            <h1 class="text-4xl font-extrabold leading-tight mb-4">Gestão jurídica <br> simples e transparente.</h1>
            <p class="text-brand-100/80 max-w-md">Acompanhe processos, comunique com advogados e mantenha-se sempre informado sobre o estado do seu caso.</p>
        </div>
        <p class="text-xs text-brand-100/50">© {{ date('Y') }} Justiça & Gestão. Protótipo interno.</p>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-12 bg-slate-50">
        <div class="w-full max-w-sm">
            <div class="lg:hidden flex items-center gap-2 mb-8">
                <div class="w-9 h-9 rounded-lg bg-brand-900 flex items-center justify-center font-bold text-gold-500">JG</div>
                <span class="font-bold text-brand-900">Justiça & Gestão</span>
            </div>

            <h2 class="text-2xl font-bold text-slate-900 mb-1">Bem-vindo de volta</h2>
            <p class="text-sm text-slate-500 mb-8">Introduza as suas credenciais para aceder ao sistema.</p>

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent"
                        placeholder="voce@escritorio.co.ao">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Palavra-passe</label>
                    <input type="password" name="password" required
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent"
                        placeholder="••••••••">
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600">
                        Lembrar-me
                    </label>
                </div>
                <button type="submit" class="w-full bg-brand-700 hover:bg-brand-800 text-white font-semibold py-2.5 rounded-lg transition">
                    Entrar
                </button>
            </form>

            <div class="mt-8 rounded-lg bg-white border border-slate-200 p-4 text-xs text-slate-500 space-y-1">
                <p class="font-semibold text-slate-600">Contas de demonstração (password: <code>password</code>)</p>
                <p>Admin — admin@escritorio.co.ao</p>
                <p>Advogado — ana.ferreira@escritorio.co.ao</p>
                <p>Cliente — joao.kiala@gmail.com</p>
            </div>
        </div>
    </div>
</div>
@endsection
