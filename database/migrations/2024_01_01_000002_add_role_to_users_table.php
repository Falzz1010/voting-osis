<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->after('id')->default(3)->constrained()->onDelete('cascade');
            $table->string('nis')->after('name')->unique()->nullable();
            $table->string('kelas')->after('nis')->nullable();
            $table->boolean('has_voted')->default(false);
            $table->string('voting_token')->unique()->nullable();
            $table->timestamp('voted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id', 'nis', 'kelas', 'has_voted', 'voting_token', 'voted_at']);
        });
    }
};
