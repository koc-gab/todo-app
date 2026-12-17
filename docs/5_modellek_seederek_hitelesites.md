# Modellek, seederek és hitelesítés

Fogalmak:
- modell: adatbázis rekordjait és kapcsolatait képviseli a php kódban
- seeder: példaadatokat hoz létre
- auth és sanctum: regisztráció, bejelentkezés és token-hitelestés
- middleware: http kérést ellenőrző mielőtt az eljut a controllerhez
- policy: egy modellhez tartozó jogosultsági szabályokat határoz meg
- controller: ez feldolgozza a kérést és választ ad
- route: az URL és a http metódus a controller-művelethez rendeli

## 1. Modellek
Modell felépítése:
- use-ok
- fillable: azok a mezők amiket az adatfelvétel során módosítani akarunk
- hidden: restApi által készített jsonben nem akarunk visszaadni
- castolások: az adott mezőhöz forduláskor mindig végrehajtandó típus módosítások
- kapcsolatok: 1:N-nél hasMany és belongsTo

<user modell todo modell helye>

## 2. Seederek:
- én állítom elő a mező értékeket nem pedig magától
- factory: nem én állítom elő hanem valami gyár és úgy megy az adatbázisba
- seederelés: 2 opció amikor én töltöm fel és amikor meghívom a factoryt
`php artisan make:seeder UserSeeder`
`php artisan make:seeder TodoSeeder`

UserSeeder elkészítése:
`User::create([]);`
- az asszociatív tömbben a feltöltendő mezőket mint kulcsokat és azok értékeit adjuk meg '=>'-val elválasztva

User::create([
    'name' => 'Admin Attila',
    'email' => 'admin@example.com',
    'password' => 'adminpw',
    'role' => 'admin'
]);
User::create([
    'name' => 'User Ubul',
    'email' => 'user@example.com',
    'password' => 'userpw',
]);

TodoSeeder létrehozása:
```
DB::transaction(function () {

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $user = User::where('email', 'user@example.com')->firstOrFail();

        Todo::firstOrCreate([
            'user_id' => $admin->id,
            'title' => 'Admin Task 1',
        ]);

        Todo::firstOrCreate([
            'user_id' => $user->id,
            'title' => 'User Task 1',
        ]);
    });
```
- DB::transaction az atomizálást jelenti tehát vagy az egész lefut vagy semmi, de működik ez nélkül is
- firstOrFail megkeresi az első illeszkedő rekordot vagy hibát ad
- firstOrCreate megkeresi a kapcsolt rekordot és csak utána hoz létre új elemet

DatabaseSeeder beállítása:
```$this->call([
    UserSeeder::class,
    TodoSeeder::class
]);
```

Seederek meghívása:
`php artisan db:seed`

Seeder ellenőrzése:
- a localhost:8081 és adminerben

!!!Migráció és seedelés újrafuttatása:!!!
`php artisan migrate:fresh --seed`

Migráció ellenőrzés:
`php artisan migrate:status`

## 3. Middleware és policy
Middleware: Útvonalat védi az auth:sanctum-mal hitelesít, hogy az adott felhasználó elérheti-e a végpontot

Policy: Az adott modellen végzett műveletet ellenőrzi, hogy például törölhet-e feladatot

Példák:
- token nélkül valaki feladatot törölne: middleware
- normál user más feladatát törölné: policy
- az admin más feladatát törölné: policy
- normál user az adminfelhasználó listát kérné: middleware

Middleware létrehozása:
`php artisan make:middleware EnsureAdmin`

Middleware tartalma:
```
if (!$request->user() || !$request->user()->isAdmin()) {
        return response()->json(['message' => 'Ehhez a művelethez admin jogosultság szükséges.'], 403);
    }

    return $next($request);
```

Policy létrehozása:
`php artisan make:policy TodoPolicy --model=Todo`

```
public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function view(User $user, Todo $todo): bool
    {
        return $user->id === $todo->user_id;
    }

    public function update(User $user, Todo $todo): bool
    {
        return $user->id === $todo->user_id;
    }

    public function delete(User $user, Todo $todo): bool
    {
        return $user->id === $todo->user_id;
    }
```

Middleware alias és JSON hibák a backend/bootstrap/app.php -ban:
```
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn ($request, $exceptions) =>
                $request->is('api/*') ||
                $request->expectsJson());
    })->create();
```

## 4. Controller létrehozása:
Létrehozás:
`php artisan make:controller Api/TodoController --api`
`php artisan make:controller Api/TodoController --api`
`php artisan make:controller Api/AuthController`

AuthController elkészítése:
```
public function register(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => $data['password'],
    ]);

    return response()->json([
        'user' => $user,
        'token' => $user->createToken('api')->plainTextToken,
    ], 201);
}
```

Ehhez a függvényhez tartozó végpont létrehozása az api.php-ban:
`use App\Http\Controllers\Controller;`
`Route::post('/register', [AuthController::class, 'register']);`

Javítások:
- User modelben:
`use Laravel\Sanctum\HasApiTokens;`
`use HasFactory, Notifiable, HasApiTokens;`

- AuthController-ben:
```
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Hash;
```

## Végpont tesztelése Postman-nel


1. Kattints a Postmanben az **Environments** menüpontra.
2. Hozz létre egy `Todo API` nevű environmentet.
3. Adj hozzá egy `base_url` változót:
   - Docker: `http://localhost:8001`
   - Docker nélkül: `http://127.0.0.1:8000`
4. Adj hozzá egy üres `token` változót is.
5. Válaszd ki a létrehozott environmentet a Postman jobb felső sarkában.

A végpontokhoz a URL mezőben a változó így használható:

`{{base_url}}/api/register`

A JSON kérési törzsök esetén válaszd a **Body > raw > JSON** beállítást.

### 1. Regisztráció

- Method: `POST`
- URL: `{{base_url}}/api/register`
- Headers: `Accept: application/json`
- Body:

```
{
    "name": "Teszt Elek",
    "email": "teszt@example.com",
    "password": "jelszo123",
    "password_confirmation": "jelszo123"
}
```

Sikeres kérésre a várt státuszkód `201 Created`. A válasz tartalmazza a létrehozott felhasználót és az API tokent:

```
{
    "user": {
        "id": 1,
        "name": "Teszt Elek",
        "email": "teszt@example.com"
    },
    "token": "1|..."
}
```

Mentsd a válaszban kapott `token` értékét az environment `token` változójába. Postmanben ezt például a Tests fülön, a JSON választól elérhető:

```
const json = pm.response.json();
pm.environment.set("token", json.token);
```

Hasonló e-mail címmel csak egyszer lehet regisztrálni. Ismételt teszteléshez használj új e-mail címet, vagy töröld/állítsd vissza az adatbázist.

### 2. Bejelentkezés

- Method: `POST`
- URL: `{{base_url}}/api/login`
- Headers: `Accept: application/json`
- Body:

```json
{
    "email": "teszt@example.com",
    "password": "jelszo123"
}
```

Sikeres bejelentkezésre `200 OK` és új API token érkezik. A kapott tokenet szintén állítsd be a `token` environment-változóba, például a Tests fülön:

```
const json = pm.response.json();
pm.environment.set("token", json.token);
```

Hibás e-mail vagy jelszó esetén a válasz `401 Unauthorized`, üzenete általában `Invalid credentials`.

### 3. Saját felhasználó lekérdezése

- Method: `GET`
- URL: `{{base_url}}/api/me`
- Authorization: `Bearer Token`
- Token: `{{token}}`

Ha a Postman Authorization fülén a típust `Bearer Token`-ra állítod, a token mezőbe írhatod: `{{token}}`. Ennek megfelelően a Postman küld egy ehhez hasonló fejlécet:

```
Authorization: Bearer <token>
Accept: application/json
```

Érvényes tokennel a válasz `200 OK`, a felhasználói adatokkal érkezik. Token nélkül vagy érvénytelen tokennel `401 Unauthorized` válasz várható.

### 4. Kijelentkezés

- Method: `POST`
- URL: `{{base_url}}/api/logout`
- Authorization: `Bearer Token`
- Token: `{{token}}`

A végpont törli az aktuális API tokent. Sikeres válasz `200 OK`, például:

```json
{
    "message": "Teszt Elek logged out"
}
```

A kijelentkezés után az ugyanazt a token `{{token}}` változóban hagyhatod, de az új `/api/me` vagy más védett kérés már `401 Unauthorized` választ ad. Új bejelentkezéssel új tokenet kell lekérni.

### Gyakori hibák

- `404 Not Found`: ellenőrizd, hogy `/api/...` útvonalat használsz-e, valamint Docker esetén a `8001`, Docker nélkül pedig a `8000` portot.
- `419` vagy tokennel kapcsolatos hitelesítési probléma: API kéréshez mindig állítsd az `Accept: application/json` fejlécet.
- `422 Unprocessable Content`: a validáció sikertelen, például hiányzik a `password_confirmation`, rövid a jelszó vagy foglalt az e-mail cím. A válasz `errors` mezője megmutatja a hibás adatot.
- `401 Unauthorized`: rossz vagy lejárt azonosítóadat vagy token. Login/registration után ellenőrizd a `token` environment-változót.
- `429 Too Many Requests`: túl sok bejelentkezési kísérlet történt rövid idő alatt; várj egy kicsit, mielőtt újrapróbálnád.
- `password_get_info(): Argument #1 ($hash) must be of type string, array given`: a dokumentációban és a Controllerben a `$data` elemeit szögletes zárójel helyett értékként kell átadni, például `'password' => $data['password']`. `$data = ['password']` nem a validate által visszaadott jelszót adja át.