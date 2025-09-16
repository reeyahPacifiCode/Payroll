<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('employee_schedules', function (Blueprint $table) {
            $table->unsignedBigInteger('schedule_file_id')->nullable()->after('cutoff_schedule_id');
            $table->foreign('schedule_file_id')->references('id')->on('schedule_files')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('employee_schedules', function (Blueprint $table) {
            $table->dropForeign(['schedule_file_id']);
            $table->dropColumn('schedule_file_id');
        });
    }

};
