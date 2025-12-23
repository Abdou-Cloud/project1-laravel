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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('email');
            $table->date('birthday')->nullable()->after('username');
            $table->text('about_me')->nullable()->after('birthday');
            $table->string('profile_photo_path')->nullable()->after('about_me');
        });

        \DB::table('users')->whereNull('username')->get()->each(function ($user) {
            $baseUsername = strtolower(str_replace(' ', '', $user->name));
            $username = $baseUsername;
            $counter = 1;
            
            while (\DB::table('users')->where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }
            
            \DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'birthday', 'about_me', 'profile_photo_path']);
        });
    }
};
