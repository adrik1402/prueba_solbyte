<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        try {
            $categories = Category::orderBy('name')->paginate(10);
            return view('categories.index', compact('categories'));

        } catch (\Throwable $e) {
            return back()->with('error', 'Error al cargar las categorías');
        }
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
            ]);

            Category::create($validated);

            return redirect()
                ->route('categories.index')
                ->with('success', 'Categoría creada correctamente');

        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'No se pudo crear la categoría');
        }
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            ]);

            $category->update($validated);

            return redirect()
                ->route('categories.index')
                ->with('success', 'Categoría actualizada correctamente');

        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'No se pudo actualizar la categoría');
        }
    }

    public function destroy(Category $category)
    {
        try {
            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', 'Categoría eliminada correctamente');

        } catch (\Throwable $e) {
            return back()->with('error', 'No se pudo eliminar la categoría');
        }
    }
}
