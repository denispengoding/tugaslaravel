@extends('layouts.app')

@section('title', $project['title'])

@section('content')

<section class="relative h-[60vh] bg-gray-900 overflow-hidden">
    {{-- Semua pake aurora.jpg biar rata --}}
    <img 
        src="{{ asset('img/aurora.jpg') }}" 
        alt="Hero Image" 
        class="absolute inset-0 w-full h-full object-cover opacity-60"
    >

    <div class="relative z-10 h-full flex items-center">
        <div class="max-w-5xl mx-auto px-6 text-white w-full text-center md:text-left">
            <p class="uppercase tracking-widest text-sm mb-3 text-blue-400 font-bold">
                {{ $project['category'] ?? 'Portfolio Project' }}
            </p>
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                {{ $project['title'] }}
            </h1>
        </div>
    </div>
</section>

<section class="max-w-5xl mx-auto px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        
        <div class="md:col-span-2">
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-6 text-gray-800">Tentang Project</h2>
                <p class="text-gray-600 leading-relaxed text-lg text-justify">
                    {{ $project['description'] }}
                </p>
            </div>

            <div>
                <h3 class="text-2xl font-bold mb-6 text-gray-800 border-t pt-10">Galeri Project</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    {{-- Foto 1 --}}
                    <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
                        <img src="{{ asset('img/aurora.jpg') }}" class="w-full h-48 object-cover hover:scale-105 transition duration-300">
                    </div>

                    {{-- Foto 2 --}}
                    <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
                        <img src="{{ asset('img/aurora.jpg') }}" class="w-full h-48 object-cover hover:scale-105 transition duration-300">
                    </div>

                    {{-- Foto 3 --}}
                    <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
                        <img src="{{ asset('img/aurora.jpg') }}" class="w-full h-48 object-cover hover:scale-105 transition duration-300">
                    </div>

                </div>
            </div>
        </div>

        <aside class="space-y-8">
            <div class="bg-white rounded-2xl p-8 shadow-2xl border border-gray-100 sticky top-10">
                <h3 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Informasi Project</h3>
                
                <div class="space-y-6">
                    <div>
                        <span class="text-xs uppercase tracking-widest text-gray-400 font-bold">Client</span>
                        <p class="text-gray-900 font-semibold mt-1">{{ $project['client'] ?? 'Private Client' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-widest text-gray-400 font-bold">Tahun</span>
                        <p class="text-gray-900 font-semibold mt-1">{{ $project['year'] ?? '2024' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-widest text-gray-400 font-bold">Tech Stack</span>
                        <div class="flex flex-wrap gap-2 mt-2">
                            @if(isset($project['tech_stack']))
                                @foreach($project['tech_stack'] as $t)
                                    <span class="bg-blue-600 text-white px-3 py-1 rounded-md text-xs font-bold">
                                        {{ $t }}
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                @if (isset($project['url']) && $project['url'] != '#')
                    <a href="{{ $project['url'] }}" target="_blank" class="mt-10 flex items-center justify-center w-full bg-gray-900 text-white py-4 rounded-xl font-bold hover:bg-black transition shadow-lg">
                        Visit Live Website
                    </a>
                @endif
            </div>
        </aside>

    </div>
</section>

@endsection