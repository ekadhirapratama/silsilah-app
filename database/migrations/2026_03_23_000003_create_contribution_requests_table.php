<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contribution_requests', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'add' or 'edit'
            $table->unsignedBigInteger('member_id')->nullable();
            $table->json('data');
            $table->string('status')->default('pending');
            $table->string('contributor_name')->nullable();
            $table->text('note')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contribution_requests');
    }
};
