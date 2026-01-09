@php
    $user = auth()->user();
@endphp
@extends('layouts.app')

@section('content')

<form method="GET" class="flex gap-2 mb-4">
    <input name="title" placeholder="Buscar título" class="border p-2" value="{{ request('title') }}">

    <select name="category" class="border p-2">
        <option value="">Todas</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button class="bg-black text-white px-4">Filtrar</button>
</form>

<div class="grid grid-cols-3 gap-4">
@foreach($movies as $movie)
    <div class="bg-white p-4 shadow rounded">
        @if($movie->images->first())
            <img src="{{ asset('storage/' . $movie->images->first()->path) }}"  
                 alt="Imagen de {{ $movie->title }}"  
                 class="mt-2 w-32 h-auto rounded">
        @endif

        <h2 class="font-bold mt-2">{{ $movie->title }}</h2>
        <p class="text-sm text-gray-500">{{ $movie->category->name }}</p>

        <div class="mt-3 flex gap-2">
            <a href="{{ route('movies.show', $movie) }}"
               class="inline-block px-3 py-1.5 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">
                Ver Detalle
            </a>
            @if($user?->isAdmin() ?? false)
                <button onclick="openEdit({{ $movie->id }}, {{ $movie->category_id }})"
                        class="px-3 py-1.5 bg-blue-100 text-blue-600 rounded text-sm hover:bg-blue-200">
                    Editar
                </button>
            @endif
        </div>
    </div>
@endforeach

</div>

{{ $movies->links() }}

@endsection

