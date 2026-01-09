@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">

    <h1 class="text-3xl font-bold mb-6">Panel de Administración</h1>
<a href=" {{ route('movies.create') }} "class="inline-block dark:bg-[#eeeeec] dark:border-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:hover:border-white hover:bg-black hover:border-black px-5 py-1.5 bg-[#1b1b18] rounded-sm border border-black text-white text-sm leading-normal">
                                Crear pelicula
                            </a>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Total Categorías -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-semibold mb-2">Categorías</h2>
            <p class="text-3xl font-bold">{{ \App\Models\Category::count() }}</p>
            <a href="{{ route('categories.index') }}" class="text-blue-600 hover:underline mt-2 inline-block">Ver todas</a>
        </div>

        <!-- Total Películas -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-semibold mb-2">Películas</h2>
            <p class="text-3xl font-bold">{{ \App\Models\Movie::count() }}</p>
            <a href="{{ route('movies.index') }}" class="text-blue-600 hover:underline mt-2 inline-block">Ver todas</a>
        </div>

        <!-- Total Usuarios Admin -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-semibold mb-2">Usuarios Admin</h2>
            <p class="text-3xl font-bold">{{ \App\Models\User::where('role', 'admin')->count() }}</p>
            <a href="{{ route('admin.users.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">Crear nuevo</a>
        </div>

    </div>

    <!-- Lista rápida de últimas películas -->
    <div class="mt-10">
        <h2 class="text-2xl font-bold mb-4">Últimas películas</h2>
        <div class="bg-white shadow rounded p-4 overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Título</th>
                        <th class="px-4 py-2 text-left">Categoría</th>
                        <th class="px-4 py-2 text-left">Año</th>
                        <th class="px-4 py-2 text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\Movie::latest()->take(10)->get() as $movie)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $movie->title }}</td>
                            <td class="px-4 py-2">{{ $movie->category->name ?? 'Sin categoría' }}</td>
                            <td class="px-4 py-2">{{ $movie->year ?? '-' }}</td>
                            <td class="px-4 py-2">
                                <a href="{{ route('movies.edit', $movie) }}" class="text-blue-600 hover:underline">Editar</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
