<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $createView = DB::getDriverName() === 'sqlite'
            ? 'CREATE VIEW'
            : 'CREATE OR REPLACE VIEW';

        DB::statement("
            {$createView} admin_todos_view AS
                SELECT u.name, u.email, t.title, t.description, t.completed
                FROM users u
                INNER JOIN todos t ON u.id = t.user_id;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('
            DROP VIEW IF EXISTS admin_todos_view;
        ');
    }
};
