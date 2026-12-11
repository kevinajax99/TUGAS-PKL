
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('asset_categories')
                ->restrictOnDelete();

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->string('asset_code', 30)->unique();
            $table->string('name', 150);

            // Spesifikasi perangkat
            $table->string('brand', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('cpu', 150)->nullable();
            $table->string('ram', 50)->nullable();
            $table->string('storage', 100)->nullable();
            $table->string('serial_number', 150)->nullable()->unique();

            // Informasi pembelian
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();

            // Informasi pengguna
            $table->string('assigned_to', 150)->nullable();

            // Status aset
            $table->enum('status', [
                'Aktif',
                'Rusak',
                'Diperbaiki',
                'Dihapuskan'
            ])->default('Aktif');

            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
