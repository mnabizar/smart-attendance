
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_absences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('recorded_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('absence_date');

            $table->string('type', 20);

            $table->text('reason')->nullable();

            $table->timestamps();

            $table->unique(
                ['student_id', 'absence_date'],
                'student_absences_student_date_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_absences');
    }
};
