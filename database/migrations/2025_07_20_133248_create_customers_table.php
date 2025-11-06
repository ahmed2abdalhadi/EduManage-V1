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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name',225);
            $table->string('email',225);
            $table->string('phones',225);
            $table->string('address',225)->nullable()->comment('عنوان العميل نصي ');
            $table->text('notes');
            $table->tinyInteger('active')->default(1)->comment('هل العميل مفعل ام معطل ');
            $table->string('country',225)->nullable()->comment('نص الدولة ');
            $table->foreignId('AddedByUserId')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

               $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};