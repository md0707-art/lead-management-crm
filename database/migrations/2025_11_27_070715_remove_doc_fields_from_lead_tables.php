<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove doc_no and doc_code from all lead-related tables
        Schema::table('lead_activities', function (Blueprint $table) {
            if (Schema::hasColumn('lead_activities', 'doc_no')) {
                $table->dropColumn('doc_no');
            }
            if (Schema::hasColumn('lead_activities', 'doc_code')) {
                $table->dropColumn('doc_code');
            }
        });

        Schema::table('lead_assignments', function (Blueprint $table) {
            if (Schema::hasColumn('lead_assignments', 'doc_no')) {
                $table->dropColumn('doc_no');
            }
            if (Schema::hasColumn('lead_assignments', 'doc_code')) {
                $table->dropColumn('doc_code');
            }
        });

        Schema::table('lead_contacts', function (Blueprint $table) {
            if (Schema::hasColumn('lead_contacts', 'doc_no')) {
                $table->dropColumn('doc_no');
            }
            if (Schema::hasColumn('lead_contacts', 'doc_code')) {
                $table->dropColumn('doc_code');
            }
        });

        Schema::table('lead_notes', function (Blueprint $table) {
            if (Schema::hasColumn('lead_notes', 'doc_no')) {
                $table->dropColumn('doc_no');
            }
            if (Schema::hasColumn('lead_notes', 'doc_code')) {
                $table->dropColumn('doc_code');
            }
        });

        Schema::table('lead_sources', function (Blueprint $table) {
            if (Schema::hasColumn('lead_sources', 'doc_no')) {
                $table->dropColumn('doc_no');
            }
            if (Schema::hasColumn('lead_sources', 'doc_code')) {
                $table->dropColumn('doc_code');
            }
        });

        Schema::table('lead_statuses', function (Blueprint $table) {
            if (Schema::hasColumn('lead_statuses', 'doc_no')) {
                $table->dropColumn('doc_no');
            }
            if (Schema::hasColumn('lead_statuses', 'doc_code')) {
                $table->dropColumn('doc_code');
            }
        });
    }

    public function down(): void
    {
        // You can optionally add these back in the down method if needed
    }
};