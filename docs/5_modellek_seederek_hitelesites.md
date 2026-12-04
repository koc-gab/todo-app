Fogalmak:
- modell: adatbázis rekordjait és kapcsolatait képviseli a php kódban
- seeder: példaadatokat hoz létre
- auth és sanctum: regisztráció, bejelentkezés és token-hitelestés
- middleware: http kérést ellenőrző mielőtt az eljut a controllerhez
- policy: egy modellhez tartozó jogosultsági szabályokat határoz meg
- controller: ez feldolgozza a kérést és választ ad
- route: az URL és a http metódus a controller-művelethez rendeli

Modell felépítése:
- use-ok
- fillable: azok a mezők amiket az adatfelvétel során módosítani akarunk
- hidden: restApi által készített jsonben nem akarunk visszaadni
- castolások: az adott mezőhöz forduláskor mindig végrehajtandó típus módosítások
- kapcsolatok: 1:N-nél hasMany és belongsTo

<user modell todo modell helye>

Seederek:
- én állítom elő a mező értékeket nem pedig magától
- factory: nem én állítom elő hanem valami gyár és úgy megy az adatbázisba
- seederelés: 2 opció amikor én töltöm fel és amikor meghívom a factoryt
`php artisan make:seeder userSeeder`
`php artisan make:seeder todoSeeder`

Controller létrehozása:
- A php artisan make:controller TodoController --api parancs létrehoz egy olyan kontrollert, amelyben már benne vannak a tipikus API metódusok (index, store, show, update, destroy), de kihagyja a HTML űrlapokhoz tartozó create és edit függvényeket.
Form Request (Validáció):
- A bejövő adatok ellenőrzésére külön osztályt használunk (php artisan make:request StoreTodoRequest), így a validációs szabályok nem a kontrollert terhelik.
API Resource:
- Az adatbázisból kinyert adatok JSON formátumra alakítását és szűrését végzi (php artisan make:resource TodoResource), hogy csak a szükséges mezők kerüljenek ki az API-n.
Seeder futtatása:
- A megírt seeder fájlokat a php artisan db:seed paranccsal futtathatod le, a php artisan migrate:fresh --seed pedig törli a táblákat, újraépíti őket, és feltölti példaadatokkal.
Konfiguráció gyorsítótár törlése:
- Ha a .env fájl módosítása nem lép életbe azonnal, a php artisan config:clear paranccsal frissítheted a beállításokat.