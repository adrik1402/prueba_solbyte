@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Categorías</h2>
        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md">
            Crear Categoría
        </a>
    </div>

    {{-- Buscador --}}
    <form method="GET" action="{{ route('categories.index') }}" class="mb-4">
        <input type="text" name="search" placeholder="Buscar categoría"
               value="{{ request('search') }}"
               class="border rounded-md px-3 py-1 w-64 focus:ring-indigo-500 focus:border-indigo-500">
        <button type="submit"
                class="px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
            Buscar
        </button>
    </form>

    {{-- Tabla de categorías --}}
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $category->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $category->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 space-x-2">
                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-sm">
                               Editar
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 space-x-2">
                           <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-3 py-1.5 bg-red-100 text-red-600 rounded text-sm hover:bg-red-200">
                        Eliminar
                    </button>
                </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">No hay categorías</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación --}}
    <div class="mt-4">
        {{ $categories->links() }}
    </div>

</div>
@endsection
