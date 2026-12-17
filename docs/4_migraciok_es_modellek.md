Migráció: adatbázis-szerkezet létrehozása és verziókövetése

Új migráció létrehozása (meglévő tábla módosításához):
`php artisan make:migration add_role_to_users_table --table=users`

Migrációs fájl tartalma (`up` a létrehozáshoz, `down` a visszavonáshoz):
```php
public function up(): void
{
    Schema::table('users', function (Blueprint \(table) {\)table->string('role')->default('user')->after('email');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint \(table) {\)table->dropColumn('role');
    });
}
```

Gyakori oszloptípusok:
- `$table->id();` (elsődleges kulcs)
- `$table->string('title');` (rövid szöveg)
- `$table->text('description')->nullable();` (hosszú szöveg, lehet üres)
- `$table->boolean('is_completed')->default(false);` (logikai érték)
- `$table->foreignId('user_id')->constrained()->cascadeOnDelete();` (idegen kulcs)
- `$table->timestamps();` (`created_at` és `updated_at`)

Modell létrehozása (migrációval együtt):
`php artisan make:model Todo -m`

Modell létrehozása API controllerrel együtt:
`php artisan make:model Todo -m --api`

Modell kitölthető mezőinek engedélyezése (`app/Models/Todo.php`):
```php
protected \$fillable = ['title', 'description', 'is_completed', 'user_id'];
```

SQL View létrehozása migrációval:
`php artisan make:migration create_admin_todos_view`

SQL View fájl tartalma:
```php
public function up(): void
{
    DB::statement("CREATE VIEW admin_todos_view AS SELECT todos.id, todos.title, users.name AS user_name FROM todos JOIN users ON todos.user_id = users.id");
}

public function down(): void
{
    DB::statement("DROP VIEW IF EXISTS admin_todos_view");
}
```

Migrációk futtatása:
`php artisan migrate`

Migrációk ellenőrzése:
`php artisan migrate:status`

Utolsó migráció visszavonása:
`php artisan migrate:rollback`

Adatbázis teljes újraindítása (és feltöltése tesztadatokkal):
`php artisan migrate:fresh --seed`
