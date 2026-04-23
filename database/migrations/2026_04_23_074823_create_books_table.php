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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->id('category_id');
            $table->string('title');
            $table->string('author');
            $table->date('publish_year');
            $table->string('stock');
            $table->date('created_at');
            $table->date('updated_at');
            $table->foreignId('books.category_id')->constrained(
                table: 'categories',
                column: 'id',
                indexName: 'categories.id'
            )->onUpdate('cascade')->onDelete('restrict');
            $table->timestamps();
        });
    }
};
