<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The albums table already declares `title` as a non-nullable string in
     * 2025_05_13_055536_create_albums_table, so this migration has nothing to
     * change. The original `->change()` call required Doctrine DBAL, which is
     * not installed, and broke SQLite test runs. It is intentionally a no-op.
     */
    public function up(): void
    {
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
