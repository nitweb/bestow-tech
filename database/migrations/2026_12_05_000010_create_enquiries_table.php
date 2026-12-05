<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 12)->index();
            $table->string('name', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 190)->nullable()->index();
            $table->string('subject', 150)->nullable();
            $table->string('order_ref', 60)->nullable();
            $table->string('product', 150)->nullable();
            $table->text('message')->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
        });

        $now = now();

        foreach (['about-us' => 'About Us', 'emi-information' => 'EMI Information'] as $slug => $title) {
            DB::table('pages')->insertOrIgnore(['slug' => $slug, 'title' => $title, 'is_system' => true, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        DB::table('pages')->where('is_system', true)->whereIn('slug', ['about-us', 'emi-information'])->delete();
        Schema::dropIfExists('enquiries');
    }
};
