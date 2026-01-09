@php
    $user = auth()->user();
@endphp
@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">{{ $movie->title }}</h2>

        <div class="mb-4">
            <span class="font-medium text-gray-700">Categoría:</span>
            <span class="text-gray-900">{{ $movie->category->name }}</span>
        </div>

        <div class="mb-4">
            <span class="font-medium text-gray-700">Descripción:</span>
            <span class="text-gray-900">{{ $movie->description }}</span>
        </div>

        <div class="mb-4">
            <span class="font-medium text-gray-700">Año:</span>
            <span class="text-gray-900">{{ $movie->year }}</span>
        </div>

        <div class="mb-4">
            @if($movie->images->first())
                <span class="font-medium text-gray-700">Imagen principal:</span>
                <img src="{{ asset('storage/' . $movie->images->first()->path) }}"  alt="Imagen actual"  class="mt-2 w-32 h-auto rounded">

            @endif
        </div>

        <div>
            @if($user?->isAdmin() ?? false)
                            <a href="{{ route('movies.edit', $movie->id) }}"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-yellow-500 hover:bg-yellow-600">
                Editar
            </a>

            <form method="POST" action="{{ route('movies.destroy', $movie) }}" onsubmit="return confirm('¿Seguro que deseas eliminar esta película?');" class="py-5">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-3 py-1.5 bg-red-100 text-red-600 rounded text-sm hover:bg-red-200">
                        Eliminar
                    </button>
                </form>
            @endif
            <a href="{{ route('movies.index') }}"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-500 hover:bg-gray-600">
                Volver
            </a>
        </div>
    </div>
</div>
@endsection
