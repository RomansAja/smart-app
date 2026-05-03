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
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->integer('risk_id');
            $table->integer('inherent_likelihood_id');
            $table->integer('inherent_impact_id');
            $table->integer('inherent_score');
            $table->integer('residual_likelihood_id');
            $table->integer('residual_impact_id');
            $table->integer('residual_score');
            $table->integer('risk_control_id');
            $table->boolean('risk_control_is_adequate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_assessments');
    }
};
