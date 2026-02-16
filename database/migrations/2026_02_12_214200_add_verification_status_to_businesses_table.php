<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->string('verification_status')->default('unverified')->after('is_approved'); 
            // unverified (draft), pending (submitted), verified (approved), rejected, suspended
        });
        
        // Populate existing data
        \App\Models\Business::query()->update([
            'verification_status' => \Illuminate\Support\Facades\DB::raw("CASE 
                WHEN is_suspended = 1 THEN 'suspended' 
                WHEN is_approved = 1 THEN 'verified' 
                ELSE 'unverified' 
            END")
        ]);
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropColumn('verification_status');
        });
    }
};
