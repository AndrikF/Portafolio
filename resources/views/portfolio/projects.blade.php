@extends('layouts.app')

@section('title', 'Proyectos')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Proyectos</h1>
<p class="text-sm text-slate-300 mb-6 max-w-2xl">
    Aquí se muestran los proyectos más relevantes en los que has trabajado. Puedes editar esta lista en la base de datos o en el seeder para adaptarla a tu experiencia real.
</p>

<div class="space-y-4">
    @forelse($projects as $project)
        <article class="border border-slate-800 rounded-lg p-4 bg-slate-900/40">
            <h2 class="font-semibold text-lg mb-1">{{ $project->title }}</h2>
            <p class="text-xs text-slate-400 mb-1">{{ $project->role }}</p>
            <p class="text-sm text-slate-300 mb-2">{{ $project->short_description }}</p>

            @if($project->tech_stack)
                <p class="text-xs text-slate-400 mb-2">Tecnologías: {{ $project->tech_stack }}</p>
            @endif

            <div class="flex flex-wrap gap-3 text-xs mt-2">
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" class="text-brand-400 hover:underline">Código fuente</a>
                @endif
                @if($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" class="text-brand-400 hover:underline">Ver en producción</a>
                @endif
            </div>
        </article>
    @empty
        <p class="text-sm text-slate-300">Aún no hay proyectos cargados.</p>
    @endforelse
</div>
@endsection
