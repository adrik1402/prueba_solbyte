<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Movie;
use App\Models\MovieImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoriesAndMovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $url = 'https://devsapihub.com/api-movies';

        $response = Http::get($url);

        if (!$response->ok()) {
            $this->command->error('No se pudo obtener datos de la API externa.');
            return;
        }

        $movies = $response->json();

        $this->command->info('Datos obtenidos de la API externa. Procesando...');

        $uniqueCategories = [];

        foreach ($movies as $movieData) {
            $genre = isset($movieData['genre']) ? Str::title($movieData['genre']) : 'Sin categoría';
            $uniqueCategories[$genre] = $genre;
        }

        foreach ($uniqueCategories as $catName) {
            Category::firstOrCreate(['name' => $catName]);
        }

        $this->command->info('Categorías importadas correctamente.');

        foreach ($movies as $movieData) {
            $genre = isset($movieData['genre']) ? Str::title($movieData['genre']) : 'Sin categoría';
            $category = Category::where('name', $genre)->first();

            $movie = Movie::firstOrCreate(
                ['title' => $movieData['title']],
                [
                    'category_id' => $category->id,
                    'description' => $movieData['description'] ?? null,
                    'year' => $movieData['year'] ?? null,
                ]
            );

            if (!empty($movieData['image_url'])) {
                try {
                    $imageContents = Http::get($movieData['image_url'])->body();

                    $extension = pathinfo($movieData['image_url'], PATHINFO_EXTENSION) ?: 'jpg';
                    $fileName = Str::uuid() . '.' . $extension;

                    $path = 'movies/' . $fileName;
                    Storage::disk('public')->put($path, $imageContents);

                    MovieImage::firstOrCreate([
                        'movie_id' => $movie->id,
                        'path' => $path,
                    ]);

                } catch (\Throwable $e) {
                    info("No se pudo descargar la imagen de {$movieData['image_url']}: {$e->getMessage()}");
                }
            }
        }

        $this->command->info('Películas y sus imágenes importadas correctamente.');
    }
}
