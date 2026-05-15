<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        // 1. Tambahin kolom user_id dulu (taruh setelah ID biar rapi)
        // Kita pake unsignedBigInteger biar sama tipenya kayak ID di tabel users
        $table->unsignedBigInteger('user_id')->after('id')->nullable(); 

        // 2. Baru deh narik garis relasinya
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        // Hapus garisnya dulu
        $table->dropForeign(['user_id']);
        // Baru hapus kolomnya
        $table->dropColumn('user_id');
    });
}
};
