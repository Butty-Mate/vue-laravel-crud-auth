# Todo alkalmazás (Laravel + Vue)

Egyszerű todo lista autentikációval. Az alábbiakban a teljes telepítési és futtatási folyamat található a Laravel telepítésétől a frontend buildig.

## Követelmények
- PHP 8.1+ (OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo)
- Composer 2.x
- Node.js 18+ és npm (vagy yarn)
- MySQL/MariaDB (ajánlott) vagy SQLite (gyors próbához)

## Telepítés
```bash
# Forrás lekérése
git clone <repo_url> laravel_login_auth_todo
cd laravel_login_auth_todo/todo

# PHP csomagok
composer install

# Környezeti fájl
cp .env.example .env

# App key generálás
php artisan key:generate
```

## Adatbázis beállítás
MySQL/MariaDB esetén hozz létre egy üres adatbázist (pl. `todo_app`), majd az `.env`-ben állítsd:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_app
DB_USERNAME=<felhasznalo>
DB_PASSWORD=<jelszo>
```

SQLite gyors próbához:
```bash
touch database/database.sqlite
```
és az `.env`-ben:
```
DB_CONNECTION=sqlite
DB_DATABASE=/abszolut/el/eresi/ut/database/database.sqlite
```

## Migrációk és seederek
```bash
php artisan migrate --seed
# Ha újra szeretnéd húzni:
# php artisan migrate:fresh --seed
```

## Frontend build (Vue + Vite)
```bash
npm install
# Fejlesztői mód (hot reload):
npm run dev
# Production build:
# npm run build
```

## Futatás
```bash
php artisan serve
# alapértelmezett: http://127.0.0.1:8000
```
Ha `npm run dev`-et használsz, fusson külön terminálban.

## Funkciók
- Regisztráció / bejelentkezés
- Todo-k listázása, létrehozása, szerkesztése, törlése
- Állapot (kész/nincs kész) jelölése
- Vue komponensek a todo-kezeléshez

## Hasznos parancsok
```bash
# Gyors cache tisztítás
php artisan config:clear && php artisan cache:clear && php artisan route:clear

# Tesztek (ha vannak)
php artisan test
```

## Hibakeresés
- 500-as hibánál nézd meg: `storage/logs/laravel.log`
- Ha asset-ek nem töltődnek: `npm run dev` vagy `npm run build`
- Adatbázis gondnál ellenőrizd az `.env`-et, majd: `php artisan migrate --seed`
