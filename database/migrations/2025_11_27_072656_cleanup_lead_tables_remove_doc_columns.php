<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // List of tables that might have doc_no or doc_code columns
        $tables = [
            'lead_activities',
            'lead_assignments', 
            'lead_contacts',
            'lead_notes',
            'lead_sources',
            'lead_statuses'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasColumn($tableName, 'doc_no')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropColumn('doc_no');
                });
            }
            
            if (Schema::hasColumn($tableName, 'doc_code')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropColumn('doc_code');
                });
            }
        }
    }

    public function down(): void
    {
        // We don't want to add these columns back
    }
};