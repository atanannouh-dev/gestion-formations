<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('produits', 'price')) {
            if (Schema::hasColumn('produits', 'prix')) {
                Schema::table('produits', function (Blueprint $table) {
                    $table->renameColumn('prix', 'price');
                });
            } else {
                Schema::table('produits', function (Blueprint $table) {
                    $table->decimal('price', 10, 2)->default(0);
                });
            }
        }

        if (! Schema::hasColumn('produits', 'quantity')) {
            Schema::table('produits', function (Blueprint $table) {
                $table->unsignedInteger('quantity')->default(0);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('produits', 'price')) {
            Schema::table('produits', function (Blueprint $table) {
                $table->renameColumn('price', 'prix');
            });
        }
    }
};
