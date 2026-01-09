<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Category;
use App\Models\MovieImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        try {
            $categories = Category::orderBy('name')->get();

            $movies = Movie::with('category')
                ->when($request->category, fn ($q) =>
                    $q->where('category_id', $request->category)
                )
                ->when($request->title, fn ($q) =>
                    $q->where('title', 'like', '%' . $request->title . '%')
                )
                ->paginate(10)
                ->withQueryString();

            return view('movies.index', compact('movies', 'categories'));

        } catch (\Throwable $e) {
            return back()->with('error', 'Error al cargar las películas');
        }
    }

    public function create()
    {
        try {
            $categories = Category::orderBy('name')->get();
            return view('movies.create', compact('categories'));

        } catch (\Throwable $e) {
            return back()->with('error', 'Error al cargar el formulario');
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'title'       => 'required|string|max:255',
                'description' => 'nullable|string',
                'year'        => 'nullable|integer|min:1900|max:' . date('Y'),
                'images.*'    => 'nullable|image|max:2048',
            ]);

            $movie = Movie::create($validated);
            if ($request->hasFile('image')) {
    $image = $request->file('image');

    $path = $image->store('movies', 'public');

    MovieImage::create([
        'movie_id' => $movie->id,
        'path'     => $path,
    ]);
}

            DB::commit();

            return redirect()
                ->route('movies.index')
                ->with('success', 'Película creada correctamente');

        } catch (\Throwable $e) {
            dd($e->getMessage());
            DB::rollBack();
            return back()->withInput()->with('error', 'No se pudo crear la película');
        }
    }

    public function show(Movie $movie)
    {
        try {
            $movie->load('category', 'images');
            return view('movies.show', compact('movie'));

        } catch (\Throwable $e) {
            return back()->with('error', 'Error al mostrar la película');
        }
    }

    public function edit(Movie $movie)
    {
        try {
            $categories = Category::orderBy('name')->get();
            $movie->load('images');

            return view('movies.edit', compact('movie', 'categories'));

        } catch (\Throwable $e) {
            return back()->with('error', 'Error al cargar la edición');
        }
    }

    public function update(Request $request, Movie $movie)
    {
       
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'title'       => 'required|string|max:255',
                'description' => 'nullable|string',
                'year'        => 'nullable|integer|min:1900|max:' . date('Y'),
                'images.*'    => 'nullable|image|max:2048',
            ]);

            $movie->update($validated);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('movies', 'public');

                    MovieImage::create([
                        'movie_id' => $movie->id,
                        'path'     => $path,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                    'success' => true,
                    'movie' => $movie
            ]);
            
        } catch (\Throwable $e) {
            dd($e->getMessage());
            DB::rollBack();

             return response()->json([
                    'success' => false,
                    'error' => $e->getMessage()
            ]);
        }
    }

    public function destroy(Movie $movie)
    {
        DB::beginTransaction();

        try {
            foreach ($movie->images as $image) {
                Storage::disk('public')->delete($image->path);
            }

            $movie->delete();

            DB::commit();

            return redirect()
                ->route('movies.index')
                ->with('success', 'Película eliminada correctamente');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'No se pudo eliminar la película');
        }
    }
}
