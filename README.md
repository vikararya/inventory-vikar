# My Inventory - Laravel 11 (Breeze + Sanctum)

Project ini dibuat sebagai tes seleksi technical. Spesifikasi:
- Laravel 11
- Breeze (API)
- Sanctum (Bearer token)
- Models: User, Product, Location, ProductLocation (pivot), Mutation
- Semua endpoint API return JSON dan dilindungi dengan Bearer Token (Sanctum)
- Dockerfile + docker-compose disertakan

## Instalasi (local)
1. clone repo
2. copy `.env.example` -> `.env` dan set DB configs
3. composer install
4. php artisan key:generate
5. php artisan migrate
6. buat user: `php artisan tinker` -> `\App\Models\User::factory()->create(['email'=>'user@local.test','password'=>bcrypt('password')]);`
7. jalankan server `php artisan serve`

## Dengan Docker
`docker-compose up -d --build`
`docker exec -it my-inventory-app php artisan migrate --seed`

## API (Postman)
- Import postman_collection.json (disertakan)
- Endpoint penting:
  - POST /api/login
  - protected routes: /api/products, /api/locations, /api/product-locations, /api/mutations

##  link Postman (publish)
https://www.postman.com/cryosat-pilot-49510057/inventory/collection/rfdus8z/laravel-inventory-api?action=share&creator=37718176
