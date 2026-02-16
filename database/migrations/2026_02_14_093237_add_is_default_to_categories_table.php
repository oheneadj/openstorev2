<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add is_default column if it doesn't exist
        if (!Schema::hasColumn('categories', 'is_default')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->boolean('is_default')->default(false)->after('description');
            });
        }

        // 2. Fix Unique Constraints for Multi-Tenancy (SQLite requires careful handling)
        // We need to drop the global unique constraints on name and slug
        // and ideally add composite ones. 
        // NOTE: Standard Laravel dropUnique might fail on some SQLite setups if the table was created without named indexes.
        
        try {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropUnique(['name']);
                $table->dropUnique(['slug']);
            });
        } catch (\Exception $e) {
            // If dropping fails (e.g. index doesn't exist or SQLite limitation), we log and continue
            // In a real production scenario, we'd be more rigorous.
            \Illuminate\Support\Facades\Log::warning("Could not drop unique indexes on categories: " . $e->getMessage());
        }

        Schema::table('categories', function (Blueprint $table) {
             // Add composite unique indexes SCOPED by business_id
             $table->unique(['business_id', 'name']);
             $table->unique(['business_id', 'slug']);
        });

        // 3. Seed default categories for existing businesses
        $businesses = DB::table('businesses')->get();

        foreach ($businesses as $business) {
            $exists = DB::table('categories')
                ->where('business_id', $business->id)
                ->where('is_default', true)
                ->exists();

            if (!$exists) {
                DB::table('categories')->insert([
                    'name' => 'Uncategorized',
                    'slug' => 'uncategorized-' . $business->id, // Ensure unique slug if global constraint persists
                    'description' => 'Default category for products.',
                    'business_id' => $business->id,
                    'user_id' => $business->owner_id,
                    'is_default' => true,
                    'ulid' => (string) Str::ulid(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['business_id', 'name']);
            $table->dropUnique(['business_id', 'slug']);
            $table->dropColumn('is_default');
            
            // Note: We don't restore the global unique here because it depends on data state
        });
    }
};
