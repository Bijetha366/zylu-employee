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
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id')->unique()->after('id');
            $table->string('phone_number')->unique()->after('email');
            $table->text('address')->nullable()->after('phone_number');
            $table->string('company_name')->nullable()->after('address');
            $table->date('joining_date')->nullable()->after('company_name');
            $table->boolean('is_active')->default(true)->after('joining_date');
            $table->integer('rating')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'employee_id',
                'phone_number',
                'address',
                'company_name',
                'joining_date',
                'is_active',
                'rating',
            ]);
        });
    }
};
