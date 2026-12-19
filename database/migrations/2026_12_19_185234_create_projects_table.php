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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('idea_id')->nullable()->unique()->constrained();
            $table->text('goal');
            $table->text('done_criteria');
            $table->string('client_name')->nullable();
            $table->unsignedTinyInteger('priority')->default(2);
            $table->date('target_date')->nullable();
            $table->string('status')->index();
            $table->string('pause_reason')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->text('learning')->nullable();
            $table->timestamps();
        });

        Schema::table('ideas', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->unique()->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ideas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('project_id');
        });

        Schema::dropIfExists('projects');
    }
};
