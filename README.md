# Konferencijų sistema (Laravel 12)

Namų darbas: internetinė sistema konferencijų administravimui ir atvaizdavimui.

## Paleidimas

Reikia: PHP ≥ 8.2 (sqlite, mbstring, xml, curl, zip), Composer, Node.js + npm.

```bash
./setup.sh          # atsisiunčia Laravel 12 karkasą, įdiegia priklausomybes, sukuria DB, sukompiliuoja CSS/JS
php artisan serve   # http://localhost:8000
```

Administratorius: `admin@example.com` / `password`

Testai: `php artisan test`  
Front-end kūrimo režimas: `npm run dev` / `npm run watch`; produkcinis build: `npm run build`.

## Reikalavimų atitikimas

| Nr. | Reikalavimas | Kur realizuota |
|----|--------------|----------------|
| 2 | Tekstai vertimų failuose | `lang/lt/*.php`, `lang/lt.json` |
| 3 | JavaScript biblioteka | Bootstrap JS (`resources/js/app.js`) |
| 4 | CSS biblioteka | Bootstrap (`resources/sass/app.scss`), build: laravel-mix (`webpack.mix.js`) |
| 5 | Modelis, migracija, seeder | `Conference`, `create_conferences_table`, `ConferenceSeeder` |
| 6 | Sąrašas | `ConferenceController@index`, `conferences/index.blade.php`, `/` |
| 7 | Peržiūra | `ConferenceController@show`, `conferences/show.blade.php` |
| 8 | Kūrimas | `create`/`store`, `ConferenceRequest`, `create.blade.php`, `_form.blade.php` |
| 9 | Redagavimas | `edit`/`update`, `edit.blade.php`, `_form.blade.php` |
| 10 | Autentifikacija | `AuthController`, `auth/login.blade.php`, `users` migracija (Laravel karkaso) ir `User` modelis |
| 11 | Autorizacija | `auth` / `guest` middleware `routes/web.php`, `@auth` Blade šakos |

Papildomi punktai: peržiūros mygtukas svečiui, šalinimo patvirtinimo modalas, papildomi laukai
(šalis, dalyvių skaičius), dienos log failai (`LOG_STACK=daily` faile `.env.example`).

## Struktūra

- `app/Http/Controllers/ConferenceController.php`, `AuthController.php`
- `app/Http/Requests/ConferenceRequest.php` – kūrimo ir redagavimo taisyklės
- `resources/views/layouts/app.blade.php` – globalus šablonas
- `resources/views/conferences/` – `index`, `create`, `edit`, `_form` (bendri laukai), `show`
- `database/migrations`, `database/seeders`, `database/factories`
- `tests/Feature` – autentifikacijos ir konferencijų testai

Seed data turi pavyzdines konferencijas iš kitų šalių

## Paleidimas "Locally"

1. composer install
2. copy .env.example .env and run php artisan key:generate
3. create an empty database/database.sqlite file
4. php artisan migrate:fresh --seed
5. npm install and npm run build
6. php artisan serve