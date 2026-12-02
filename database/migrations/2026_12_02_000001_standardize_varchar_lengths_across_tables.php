<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menyesuaikan panjang tipe data VARCHAR/CHAR sesuai standar kebutuhan data aktual.
     */
    public function up(): void
    {
        // Pastikan tidak ada data nis_nim melebihi 10 karakter (mis. sisa uji coba) sebelum memperkecil kolom
        DB::table('users')
            ->whereRaw('LENGTH(nis_nim) > 10')
            ->update(['nis_nim' => null]);

        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 100)->change();
            $table->string('nis_nim', 10)->nullable()->change();
            $table->string('email', 150)->change();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->string('title', 150)->change();
            $table->string('slug', 160)->change();
            $table->string('category', 100)->default('Pemrograman Dasar')->change();
            $table->string('target_audience', 100)->default('SMP / SMA')->change();
            $table->string('thumbnail', 500)->nullable()->change();
        });

        Schema::table('units', function (Blueprint $table) {
            $table->string('title', 120)->change();
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->string('title', 120)->change();
            $table->string('slug', 130)->change();
        });

        Schema::table('user_badges', function (Blueprint $table) {
            $table->string('badge_code', 30)->change();
            $table->string('badge_name', 60)->change();
            $table->string('badge_description', 150)->nullable()->change();
            $table->string('icon', 30)->nullable()->change();
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->string('cert_code', 40)->change();
            $table->char('cert_hash', 64)->change();
            $table->string('recipient_name', 100)->change();
            $table->string('course_title', 150)->change();
            $table->string('mentor_name', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 255)->change();
            $table->string('nis_nim', 255)->nullable()->change();
            $table->string('email', 255)->change();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->string('title', 255)->change();
            $table->string('slug', 255)->change();
            $table->string('category', 255)->default('Pemrograman Dasar')->change();
            $table->string('target_audience', 255)->default('SMP / SMA')->change();
            $table->string('thumbnail', 255)->nullable()->change();
        });

        Schema::table('units', function (Blueprint $table) {
            $table->string('title', 255)->change();
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->string('title', 255)->change();
            $table->string('slug', 255)->change();
        });

        Schema::table('user_badges', function (Blueprint $table) {
            $table->string('badge_code', 255)->change();
            $table->string('badge_name', 255)->change();
            $table->string('badge_description', 255)->nullable()->change();
            $table->string('icon', 255)->nullable()->change();
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->string('cert_code', 255)->change();
            $table->string('cert_hash', 255)->change();
            $table->string('recipient_name', 255)->change();
            $table->string('course_title', 255)->change();
            $table->string('mentor_name', 255)->nullable()->change();
        });
    }
};
