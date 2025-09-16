<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Add missing fields if they don't exist
            if (!Schema::hasColumn('employees', 'rate_type')) {
                $table->enum('rate_type', ['daily', 'weekly', 'monthly'])->default('daily')->after('basic_rate');
            }

            if (!Schema::hasColumn('employees', 'photo')) {
                $table->string('photo')->nullable()->after('other_pay');
            }

            // Update existing columns to have better constraints
            $table->decimal('allowance', 10, 2)->default(0)->change();
            $table->decimal('other_pay', 10, 2)->default(0)->change();
            $table->string('nationality')->default('Filipino')->change();
        });

        // Add indexes for better performance
        Schema::table('employees', function (Blueprint $table) {
            $table->index('employee_number');
            $table->index(['last_name', 'first_name']);
            $table->index('department');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex(['employee_number']);
            $table->dropIndex(['last_name', 'first_name']);
            $table->dropIndex(['department']);

            if (Schema::hasColumn('employees', 'rate_type')) {
                $table->dropColumn('rate_type');
            }

            if (Schema::hasColumn('employees', 'photo')) {
                $table->dropColumn('photo');
            }
        });
    }
};
