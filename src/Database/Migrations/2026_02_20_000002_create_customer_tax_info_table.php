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
        Schema::create('customer_tax_info', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id')->unsigned()->unique();
            $table->string('tax_id', 13);
            $table->string('legal_name', 255);
            $table->string('tax_system', 3);
            $table->string('cfdi_use', 10)->default('G01');
            $table->string('zip', 5);
            $table->string('facturapi_customer_id')->nullable();
            $table->boolean('is_validated')->default(false);
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();

            $table->index('tax_id');

            $table->foreign('customer_id')
                ->references('id')
                ->on('customers')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_tax_info');
    }
};
