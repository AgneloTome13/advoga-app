@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Painel de Administração</h1>
        <p class="text-slate-500 text-sm mt-1">Visão geral do sistema</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500 mb-1">Total de Utilizadores</p>
            <p class="text-3xl font-bold text-brand-800">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500 mb-1">Advogados</p>
            <p class="text-3xl font-bold text-brand-800">{{ $stats['total_lawyers'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500 mb-1">Clientes</p>
            <p class="text-3xl font-bold text-brand-800">{{ $stats['total_clients'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500 mb-1">Total de Processos</p>
            <p class="text-3xl font-bold text-brand-800">{{ $stats['total_cases'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500 mb-1">Processos Ativos</p>
            <p class="text-3xl font-bold text-emerald-600">{{ $stats['active_cases'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500 mb-1">Processos Encerrados</p>
            <p class="text-3xl font-bold text-slate-400">{{ $stats['closed_cases'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Processos Recentes</h2>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-brand-600 hover:text-brand-800">Gerir utilizadores →</a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-5 py-3">Nº Processo</th>
                    <th class="text-left px-5 py-3">Título</th>
                    <th class="text-left px-5 py-3">Cliente</th>
                    <th class="text-left px-5 py-3">Advogado</th>
                    <th class="text-left px-5 py-3">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentCases as $case)
                <tr>
                    <td class="px-5 py-3 font-medium text-slate-700">{{ $case->case_number }}</td>
                    <td class="px-5 py-3">{{ $case->title }}</td>
                    <td class="px-5 py-3 text-slate-500">{{ $case->client->user->name }}</td>
                    <td class="px-5 py-3 text-slate-500">{{ $case->lawyer->user->name }}</td>
                    <td class="px-5 py-3">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-brand-50 text-brand-700">
                            {{ $case->statusLabel() }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-6 text-center text-slate-400">Sem processos registados ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
