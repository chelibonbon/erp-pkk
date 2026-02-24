<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if columns exist before dropping
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id')->unique()->nullable()->after('id');
            $table->string('phone')->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->date('birth_date')->nullable()->after('address');
            $table->decimal('salary', 15, 2)->default(0)->after('birth_date');
            $table->date('join_date')->nullable()->after('salary');
            $table->enum('role', ['superadmin', 'manager', 'employee', 'finance', 'supplier'])->default('employee')->after('join_date');
            $table->boolean('is_active')->default(true)->after('role');
            $table->text('permissions')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['employee_id', 'phone', 'address', 'birth_date', 'salary', 'join_date', 'role', 'is_active', 'permissions']);
        });
    }
};
