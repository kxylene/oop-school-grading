<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table): void {
            $table->string('subject_category')->default('other')->after('name');
        });

        Schema::table('assessments', function (Blueprint $table): void {
            $table->unsignedTinyInteger('quarter')->default(1)->after('teaching_assignment_id');
            $table->string('component')->default('written_work')->after('type');
            $table->index(['quarter', 'component']);
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table): void {
            $table->dropIndex(['quarter', 'component']);
            $table->dropColumn(['quarter', 'component']);
        });
        Schema::table('subjects', function (Blueprint $table): void {
            $table->dropColumn('subject_category');
        });
    }
};
