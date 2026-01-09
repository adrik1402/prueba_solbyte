@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Detalles de Categoría</h2>

        <div class="mb-4">
            <span class="font-medium text-gray-700">Nombre:</span>
            <span class="text-gray-900">{{ $category->name }}</span>
        </div>

        <div>
            <a href="{{ route('categories.edit', $category->id) }}"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-yellow-500 hover:bg-yellow-600">
                Editar
            </a>
            <a href="{{ route('categories.index') }}"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-500 hover:bg-gray-600">
                Volver
            </a>
        </div>
    </div>
</div>
@endsection
