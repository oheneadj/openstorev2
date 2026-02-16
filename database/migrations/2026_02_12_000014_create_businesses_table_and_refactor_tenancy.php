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
        // 1. Create businesses table
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->text('address')->nullable();
            $table->string('location')->nullable();
            $table->string('phone_number')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->text('description')->nullable();
            $table->string('document_path')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->string('verification_code')->nullable();
            $table->timestamp('verification_code_expires_at')->nullable();
            $table->timestamps();
        });

        // 2. Create business_user pivot table
        Schema::create('business_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('role')->default('member'); // owner, admin, member
            $table->timestamps();
        });

        // 3. Add current_business_id to users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('current_business_id')->nullable()->constrained('businesses')->nullOnDelete();
        });

        // 4. Add business_id to resource tables
        $tables = [
            'products', 'customers', 'sales', 'expenses', 
            'payments', 'stock_movements', 'categories', 'sale_items'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('business_id')->nullable()->after('id')->constrained()->onDelete('cascade');
                });
            }
        }

        // 5. DATA MIGRATION: Convert Users to Business Owners
        // We use DB facade to avoid Model caching issues during migration
        $users = \Illuminate\Support\Facades\DB::table('users')->get();

        foreach ($users as $user) {
            // Create a default business for the user
            // Use tenant_id as slug if available, otherwise slugify name
            $slug = $user->tenant_id ?? \Illuminate\Support\Str::slug($user->name . '-' . $user->id);
            
            // Ensure slug is unique
            $originalSlug = $slug;
            $count = 1;
            while (\Illuminate\Support\Facades\DB::table('businesses')->where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }

            $businessId = \Illuminate\Support\Facades\DB::table('businesses')->insertGetId([
                'name' => $user->name . "'s Business",
                'slug' => $slug,
                'owner_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Attach user to business
            \Illuminate\Support\Facades\DB::table('business_user')->insert([
                'business_id' => $businessId,
                'user_id' => $user->id,
                'role' => 'owner',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Set current business
            \Illuminate\Support\Facades\DB::table('users')
                ->where('id', $user->id)
                ->update(['current_business_id' => $businessId]);

            // Move User's resources to this Business
            foreach ($tables as $tableName) {
                if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'user_id')) {
                    \Illuminate\Support\Facades\DB::table($tableName)
                        ->where('user_id', $user->id)
                        ->update(['business_id' => $businessId]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'products', 'customers', 'sales', 'expenses', 
            'payments', 'stock_movements', 'categories', 'sale_items'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'business_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['business_id']);
                    $table->dropColumn('business_id');
                });
            }
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['current_business_id']);
            $table->dropColumn('current_business_id');
        });

        Schema::dropIfExists('business_user');
        Schema::dropIfExists('businesses');
    }
};
