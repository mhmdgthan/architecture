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
        Schema::create('contact_infos', function (Blueprint $table) {
            $table->id();
            $table->string('section_title')->default('Let\'s Build Something Remarkable');
            $table->text('section_description')->default('Have a project in mind? We\'d love to hear about it. Reach out for collaborations, inquiries, or just to say hello.');
            $table->string('contact_title')->default('Get in Touch');
            $table->string('email')->default('hello@yourstudio.com');
            $table->string('phone')->default('+62 838-9630-0585');
            $table->string('address')->default('Jln. Raya Pagerageung, Tasikmalaya, ST 12345');
            $table->string('response_time')->default('We aim to reply within 24 business hours.');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_infos');
    }
};
