<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Older databases may still have the legacy foreign key. Check before
        // dropping it: PostgreSQL aborts the whole migration transaction on a
        // missing-constraint error, so a try/catch is not enough. SQLite has no
        // information_schema, so the lookup is skipped there.
        $legacyForeignKey = DB::getDriverName() !== 'sqlite' && DB::selectOne(
            "select constraint_name
               from information_schema.table_constraints
              where table_name = ?
                and constraint_type = 'FOREIGN KEY'
                and constraint_name = ?",
            ['songs', 'songs_playlist_id_foreign']
        );

        if ($legacyForeignKey) {
            Schema::table('songs', function (Blueprint $table) {
                $table->dropForeign(['playlist_id']);
            });
        }

        $legacyColumns = array_values(array_filter(
            ['album_name', 'artist_name', 'playlist_id'],
            fn (string $column) => Schema::hasColumn('songs', $column)
        ));

        if ($legacyColumns !== []) {
            Schema::table('songs', function (Blueprint $table) use ($legacyColumns) {
                $table->dropColumn($legacyColumns);
            });
        }

        if (! Schema::hasColumn('songs', 'album_id')) {
            Schema::table('songs', function (Blueprint $table) {
                $table->foreignId('album_id')->after('title')->constrained()->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            // Albüm ile ilgili kolon kaldırılır
            if (Schema::hasColumn('songs', 'album_id')) {
                $table->dropForeign(['album_id']);
                $table->dropColumn('album_id');
            }

            // Eski kolonlar geri eklenir
            $table->string('album_name')->nullable();
            $table->string('artist_name')->nullable();

            // Playlist foreign key alanı geri eklenir
            $table->foreignId('playlist_id')->nullable()->constrained()->onDelete('cascade');
        });
    }
};
