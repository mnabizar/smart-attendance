
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            'ALTER TABLE attendances MODIFY check_in_time TIME NULL'
        );
    }

    public function down(): void
    {
        // Kolom tetap menggunakan TIME agar data jam tidak berubah.
    }
};

