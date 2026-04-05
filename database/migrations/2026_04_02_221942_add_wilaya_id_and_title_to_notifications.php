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
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('title')->nullable()->after('type');
            $table->foreignId('wilaya_id')->nullable()->constrained('wilayas')->onDelete('cascade');
            
            $table->index(['wilaya_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['wilaya_id']);
            $table->dropColumn(['title', 'wilaya_id']);
        });
    }
};
