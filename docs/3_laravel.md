Laravel projekt létrehozása:
`composer create-project --prefer-dist laravel/laravel . "^12.0"`

Laravel verzióellenőrzés:
`php artisan --version`

Alkalmazáskulcs generálása (ha a `.env` fájlt kézzel hoztad létre):
`php artisan key:generate`

Mappajogosultságok beállítása (Linux / Docker környezetben):
`chmod -R 775 storage bootstrap/cache`

Adatbázis-kapcsolat szerkesztése (`backend/.env` fájl):
```env
APP_URL=http://localhost:8001

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=todo_db
DB_USERNAME=todo
DB_PASSWORD=todo_secret
```

Konfigurációs gyorsítótár ürítése (`.env` módosítás után):
`php artisan optimize:clear`

API-támogatás (és Sanctum) telepítése:
`php artisan install:api`

CORS konfiguráció publikálása (különálló frontendhez):
`php artisan config:publish cors`

API-útvonalak listázása:
`php artisan route:list --path=api`

Migráció futtatása (adatbázis-szerkezet kialakítása):
`php artisan migrate`

Migráció ellenőrzése:
`php artisan migrate:status`

Példaadatok (Seeder) betöltése:
`php artisan db:seed`

Adatbázis teljes újraindítása és feltöltése tesztadatokkal:
`php artisan migrate:fresh --seed`

Fejlesztői szerver indítása:
`php artisan serve --host=0.0.0.0 --port=8000`

Interaktív konzol (lekérdezések teszteléséhez):
`php artisan tinker`

Élő hibanaplók követése:
`tail -f storage/logs/laravel.log`
