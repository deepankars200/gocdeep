<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateFailedJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id(); // `bigint(20) UNSIGNED`
            $table->string('uuid', 255); // `varchar(255)`
            $table->text('connection'); // `text`
            $table->text('queue'); // `text`
            $table->longText('payload'); // `longtext`
            $table->longText('exception'); // `longtext`
            $table->timestamp('failed_at')->default(DB::raw('current_timestamp()')); // `timestamp` with default current_timestamp()

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('failed_jobs');
    }
}
