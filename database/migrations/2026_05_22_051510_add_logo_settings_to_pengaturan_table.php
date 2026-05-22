<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan kolom jika belum ada
        if (!Schema::hasTable('pengaturan')) {
            Schema::create('pengaturan', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('tipe')->default('text');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // Insert setting logo dan icon
        $settings = [
            ['key' => 'logo_app', 'value' => '', 'tipe' => 'image', 'description' => 'Logo Aplikasi (Main)'],
            ['key' => 'logo_small', 'value' => '', 'tipe' => 'image', 'description' => 'Logo Kecil/Favicon'],
            ['key' => 'logo_dashboard', 'value' => '', 'tipe' => 'image', 'description' => 'Logo di Dashboard Guru'],
            ['key' => 'icon_app', 'value' => 'heroicon-o-camera', 'tipe' => 'icon', 'description' => 'Icon Aplikasi (Heroicon)'],
            ['key' => 'favicon', 'value' => '', 'tipe' => 'image', 'description' => 'Favicon Browser'],
            ['key' => 'app_name', 'value' => 'Sistem Absensi Selfie', 'tipe' => 'text', 'description' => 'Nama Aplikasi'],
            ['key' => 'app_short_name', 'value' => 'Absensi Selfie', 'tipe' => 'text', 'description' => 'Nama Singkat Aplikasi'],
            ['key' => 'primary_color', 'value' => '#6366f1', 'tipe' => 'color', 'description' => 'Warna Utama Aplikasi'],
            ['key' => 'secondary_color', 'value' => '#10b981', 'tipe' => 'color', 'description' => 'Warna Sekunder Aplikasi'],
        ];

        foreach ($settings as $setting) {
            if (!DB::table('pengaturan')->where('key', $setting['key'])->exists()) {
                DB::table('pengaturan')->insert($setting);
            }
        }
    }

    public function down(): void
    {
        DB::table('pengaturan')->whereIn('key', [
            'logo_app',
            'logo_small',
            'logo_dashboard',
            'icon_app',
            'favicon',
            'app_name',
            'app_short_name',
            'primary_color',
            'secondary_color'
        ])->delete();
    }
};
