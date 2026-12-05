<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 80)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('placement', 10)->index();
            $table->string('eyebrow', 60)->nullable();
            $table->string('title', 120);
            $table->string('text', 200)->nullable();
            $table->string('button_label', 40)->nullable();
            $table->string('link', 255);
            $table->string('image', 255);
            $table->string('tone', 10)->default('sand');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->boolean('is_system')->default(false);
            $table->string('title', 150);
            $table->string('intro', 255)->nullable();
            $table->longText('body')->nullable();
            $table->string('meta_title', 190)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('show_in_footer')->default(false);
            $table->timestamps();
        });

        $now = now();
        $art = '/assets/frontend/images/products/';

        // The banners of the approved design, so they can be edited straight away.
        $banners = [
            ['hero', 'Custom PC studio', "Your PC, built\nyour way.", 'Pick parts, check compatibility as you go, then save or share the whole build.', 'Start building', '/pc-builder', 'case-0-1.svg', 'sand', 1],
            ['hero', 'Laptops', "Power that\ntravels light.", 'Ultrabooks, business and gaming laptops from the brands you trust.', 'Explore laptops', '/category/laptop', 'laptop-1-1.svg', 'brand', 2],
            ['hero', 'Winter Upgrade Week', "Faster starts\nthis season.", 'Campaign prices on storage, memory and graphics.', 'See the campaign', '/campaign/winter', 'gpu-0-1.svg', 'sand', 3],
            ['tile', 'Monitors', 'Sharper work, smoother play', null, 'Shop now', '/category/monitor', 'monitor-0-1.svg', 'white', 1],
            ['tile', 'Office', 'Printers and projectors for teams', null, 'Shop now', '/category/office', 'printer-1-1.svg', 'white', 2],
        ];

        foreach ($banners as [$placement, $eyebrow, $title, $text, $button, $link, $image, $tone, $sort]) {
            DB::table('banners')->insert(compact('placement', 'eyebrow', 'title', 'text', 'link', 'tone', 'sort')
                + ['button_label' => $button, 'image' => $art.$image, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now]);
        }

        // Built-in pages keep the designed text until a body is written in the admin panel.
        $pages = [
            'privacy-policy' => 'Privacy Policy', 'terms-and-conditions' => 'Terms and Conditions',
            'return-policy' => 'Return and Refund Policy', 'warranty-policy' => 'Warranty Policy',
            'delivery-information' => 'Delivery Information', 'faq' => 'Frequently Asked Questions',
        ];

        foreach ($pages as $slug => $title) {
            DB::table('pages')->insert(['slug' => $slug, 'title' => $title, 'is_system' => true, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('settings');
    }
};
