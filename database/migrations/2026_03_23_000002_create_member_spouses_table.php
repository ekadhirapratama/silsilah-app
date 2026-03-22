<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('member_spouses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('spouse_id');
            $table->timestamps();
            $table->unique(['member_id', 'spouse_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_spouses');
    }
};
