### Analisis de prueba

- 2 CRUD
    - Categorías
    - Elementos (películas)
- Relación 1 categoría → muchos elementos

Filtros:
    - Por categoría
    - Por título

- Crear Api interna

- Login usuario
    - Admin
    - lector

- Exportar csv
- Img principal y galeria

- Base de datos Sqlite

Version de Laravel: Laravel 12

## API
Para rellenar nuestra base de datos hemos utilizado la API de : https://devsapihub.com/api-movies
la hemos rellenado a traves del seeder: php artisan db:seed --class=CategoriesAndMovieSeeder

para crear los usuarios hemos utilizado el seeder: php artisan db:seed --class=UserSeeder

# Funcion de la aplicacion
Si no estas registrado o estas registrado como lector, puedes ver las peliculas de la web, si eres administrador puedes crear nuevos usuarios administradores, crear, editar o elimnar categorias completas, peliculas.
