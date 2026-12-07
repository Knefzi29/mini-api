<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preference_trajet', function (Blueprint $table) {
            $table->foreignId('preference_id')->constrained('preferences')->cascadeOnDelete();
            $table->foreignId('trajet_id')->constrained('trajets')->cascadeOnDelete();
            $table->primary(['preference_id', 'trajet_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preference_trajet');
    }
};
