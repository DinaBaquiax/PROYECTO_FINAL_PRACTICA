<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reparacion', function (Blueprint $t) {
            $t->dateTime('fecha_ingreso')->change();
            $t->dateTime('fecha_entrega')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('reparacion', function (Blueprint $t) {
            $t->date('fecha_ingreso')->change();
            $t->date('fecha_entrega')->nullable()->change();
        });
    }
};