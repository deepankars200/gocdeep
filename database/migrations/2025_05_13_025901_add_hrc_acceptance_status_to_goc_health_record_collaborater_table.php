<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHrcAcceptanceStatusToGocHealthRecordCollaboraterTable extends Migration
{
    public function up(): void
    {
        Schema::table('goc_health_record_collaborater', function (Blueprint $table) {
            $table->enum('hrc_acceptance_status', ['Pending', 'Approved', 'Rejected'])
                  ->default('Pending')
                  ->after('hrc_is_accepted');
        });
    }

    public function down(): void
    {
        Schema::table('goc_health_record_collaborater', function (Blueprint $table) {
            $table->dropColumn('hrc_acceptance_status');
        });
    }
}
