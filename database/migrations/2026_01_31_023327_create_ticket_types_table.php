<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ticket_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name'); // VVIP, Regular, dll
            $table->decimal('price', 10, 2); // Harga per tiket
            $table->integer('capacity')->nullable(); // Kapasitas untuk jenis tiket ini
            $table->text('description')->nullable(); // Deskripsi opsional
            $table->integer('available_quantity')->default(0); // Jumlah tersedia
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_types');
    }
};
