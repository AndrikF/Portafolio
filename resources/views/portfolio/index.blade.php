@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<section class="mb-10 flex flex-col md:flex-row items-center gap-8">
    <div class="w-36 h-36 md:w-40 md:h-40 rounded-full overflow-hidden border border-slate-700 shadow-lg flex-shrink-0">
        <img src="/images/andrik-foto.jpg" alt="Foto profesional" class="w-full h-full object-cover">
    </div>
    <div>
        <p class="text-sm text-brand-400 mb-2">Ingeniero en desarrollo y gestión de software</p>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight mb-4 text-slate-50">Perfil profesional</h1>
        <p class="text-slate-300 max-w-xl mb-3">
            Ingeniero en Desarrollo y Gestión de Software con conocimientos en programación, bases de datos y 
            gestión de proyectos tecnológicos. Enfocado en el desarrollo de aplicaciones web, de escritorio y móviles
            utilizando tecnologías modernas.
        </p>
        <p class="text-slate-300 max-w-xl mb-4">
            Me caracterizo por ser responsable, adaptable y orientado a resultados, con interés en seguir aprendiendo
            y aportar soluciones innovadoras a las necesidades del negocio.
        </p>
        <div class="flex gap-3 text-sm">
            <a href="{{ route('projects') }}" class="bg-brand-500 hover:bg-brand-400 text-slate-950 font-medium px-4 py-2 rounded transition">Ver proyectos</a>
            <a href="{{ route('contact') }}" class="border border-brand-500/60 text-brand-400 hover:border-brand-400 hover:text-brand-300 px-4 py-2 rounded transition">Contacto</a>
        </div>
    </div>
</section>

@if($projects->count())
<section class="mb-10">
    <h2 class="text-xl font-semibold mb-4">Proyectos destacados</h2>
    <div class="grid md:grid-cols-2 gap-5">
        @foreach($projects as $project)
            <article class="border border-slate-800 rounded-lg p-4 bg-slate-900/40">
                <h3 class="font-semibold mb-1">{{ $project->title }}</h3>
                <p class="text-xs text-slate-400 mb-1">{{ $project->role }}</p>
                <p class="text-sm text-slate-300 mb-2">{{ $project->short_description }}</p>
                @if($project->tech_stack)
                    <p class="text-xs text-slate-400 mb-2">Tecnologías: {{ $project->tech_stack }}</p>
                @endif
                <a href="{{ route('projects') }}" class="text-brand-400 text-xs hover:underline">Ver más detalles</a>
            </article>
        @endforeach
    </div>
</section>
@endif

@if($skills->count())
<section>
    <h2 class="text-xl font-semibold mb-4">Habilidades principales</h2>
    <div class="flex flex-wrap gap-3">
        @foreach($skills as $skill)
            <div class="border border-slate-800 rounded-full px-4 py-1 text-xs bg-slate-900/60">
                <span class="font-medium">{{ $skill->name }}</span>
                @if($skill->category)
                    <span class="text-slate-400">&middot; {{ $skill->category }}</span>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
