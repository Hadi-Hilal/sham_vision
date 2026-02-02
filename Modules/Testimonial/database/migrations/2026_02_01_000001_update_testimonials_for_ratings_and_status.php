<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            if (! Schema::hasColumn('testimonials', 'rating')) {
                $table->unsignedTinyInteger('rating')->default(5)->after('quote');
            }
            if (! Schema::hasColumn('testimonials', 'email')) {
                $table->string('email')->nullable()->after('url');
            }
        });

        DB::statement("ALTER TABLE testimonials MODIFY status VARCHAR(20) NOT NULL DEFAULT 'Pending'");
        DB::table('testimonials')->where('status', 'Published')->update(['status' => 'Approved']);
        DB::table('testimonials')->where('status', 'Archived')->update(['status' => 'Canceled']);
    }

    public function down(): void
    {
        DB::table('testimonials')->where('status', 'Approved')->update(['status' => 'Published']);
        DB::table('testimonials')->where('status', 'Canceled')->update(['status' => 'Archived']);
        DB::table('testimonials')->where('status', 'Pending')->update(['status' => 'Archived']);
        DB::statement("ALTER TABLE testimonials MODIFY status ENUM('Published', 'Archived') NOT NULL DEFAULT 'Published'");

        Schema::table('testimonials', function (Blueprint $table) {
            if (Schema::hasColumn('testimonials', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('testimonials', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};
