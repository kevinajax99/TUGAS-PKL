
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->string('maintenance_type', 100);
            $table->text('description');

            $table->string('technician', 150)->nullable();
            $table->string('vendor', 150)->nullable();

            $table->date('maintenance_date');
            $table->date('completion_date')->nullable();

            $table->decimal('cost', 15, 2)->default(0);

            $table->enum('status', [
                'Menunggu',
                'Proses',
                'Selesai'
            ])->default('Menunggu');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
