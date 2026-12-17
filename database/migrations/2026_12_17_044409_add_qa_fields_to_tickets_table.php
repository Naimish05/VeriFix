<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Tickets', function (Blueprint $table) {
            $table->string('environment', 150)->nullable()->after('Description');
            $table->text('steps_to_reproduce')->nullable()->after('environment');
            $table->text('expected_result')->nullable()->after('steps_to_reproduce');
            $table->text('actual_result')->nullable()->after('expected_result');
        });
    }

    public function down(): void
    {
        Schema::table('Tickets', function (Blueprint $table) {
            $table->dropColumn([
                'environment',
                'steps_to_reproduce',
                'expected_result',
                'actual_result',
            ]);
        });
    }
};
