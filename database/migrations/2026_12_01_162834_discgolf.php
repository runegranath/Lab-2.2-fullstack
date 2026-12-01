<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Skapar tabellen 'discgolf' i databasen med fält för discarnas egenskaper.
     */
    public function up(): void
    {
        Schema::create('discgolf', function (Blueprint $table) {
            $table->id();                               // Primärnyckel 
            $table->string('name');                     // Textsträng: discens namn
            $table->integer('speed');                   // Heltal: discens fartvärde (15 är max)
            $table->boolean('in_bag')->default(true);   // Boolean: om jag äger discen
            $table->timestamps();                       // Skapar automatiskt kolumnerna created_at och updated_at
        });
    }

    /**
     * Rullar tillbaka migreringen genom att ta bort tabellen om den finns.
     */
    public function down(): void
    {
        Schema::dropIfExists('discgolf');
    }
};
