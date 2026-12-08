<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('materials', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('category',80); $table->string('level',50)->default('Kelas XI'); $table->string('summary',500); $table->longText('content'); $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps(); });
        Schema::create('quizzes', function (Blueprint $table) { $table->id(); $table->string('title'); $table->text('description')->nullable(); $table->unsignedSmallInteger('duration')->default(15); $table->boolean('is_published')->default(false); $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps(); });
        Schema::create('questions', function (Blueprint $table) { $table->id(); $table->foreignId('quiz_id')->constrained()->cascadeOnDelete(); $table->text('question'); $table->string('option_a',500); $table->string('option_b',500); $table->string('option_c',500); $table->string('option_d',500); $table->char('correct_answer',1); });
        Schema::create('quiz_results', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('quiz_id')->constrained()->cascadeOnDelete(); $table->unsignedTinyInteger('score'); $table->unsignedSmallInteger('correct_count'); $table->unsignedSmallInteger('total_questions'); $table->timestamp('completed_at'); $table->timestamps(); $table->unique(['user_id','quiz_id']); });
        Schema::create('activities', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('action',120); $table->string('page',255)->nullable(); $table->timestamp('created_at')->useCurrent(); $table->index(['user_id','created_at']); });
        Schema::create('feedback', function (Blueprint $table) { $table->id(); $table->foreignId('student_id')->constrained('users')->cascadeOnDelete(); $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete(); $table->text('message'); $table->timestamps(); });
        Schema::create('announcements', function (Blueprint $table) { $table->id(); $table->string('title'); $table->longText('body'); $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps(); });
    }
    public function down(): void { foreach (['announcements','feedback','activities','quiz_results','questions','quizzes','materials'] as $table) Schema::dropIfExists($table); }
};
