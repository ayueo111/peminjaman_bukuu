<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('penulis')->nullable()->after('judul');
            $table->string('foto')->nullable()->after('harga');
        });

        // Migrate data from pengarang and penerbit to penulis
        DB::table('books')->update([
            'penulis' => DB::raw("CONCAT(pengarang, ' (', penerbit, ')')")
        ]);

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['pengarang', 'penerbit']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('pengarang')->nullable()->after('judul');
            $table->string('penerbit')->nullable()->after('pengarang');
        });

        // Split penulis back to pengarang (crude way)
        // This is just a reverse approximation
        DB::table('books')->update([
            'pengarang' => DB::raw("penulis")
        ]);

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['penulis', 'foto']);
        });
    }
};
