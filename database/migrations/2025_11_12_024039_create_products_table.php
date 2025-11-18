<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // internal id
            $table->string('product_id')->unique(); // visible product id (auto-generated)
            $table->string('name');
            $table->string('cat');
            $table->integer('qty')->default(0);
            $table->decimal('price', 10, 2)->default(0.00);
            $table->string('picture_id')->nullable(); // path under storage/app/public/product_image/...
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
