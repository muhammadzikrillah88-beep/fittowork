<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fit_to_work_checks', function (Blueprint $table) {
            $table->string('transaction_no')->nullable()->after('id');
            $table->string('supervisor')->nullable()->after('examiner_name');
        });
    }

    public function down(): void
    {
        Schema::table('fit_to_work_checks', function (Blueprint $table) {
            $table->dropColumn(['transaction_no', 'supervisor']);
        });
    }
};
