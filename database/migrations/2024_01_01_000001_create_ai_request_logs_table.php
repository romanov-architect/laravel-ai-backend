<?php

use Illuminate\Database\Schema\Blueprint;

class CreateAiRequestLogsTable
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $capsule = \Illuminate\Database\Capsule\Manager::connection();
        $schema = $capsule->getSchemaBuilder();
        
        if (!$schema->hasTable('ai_request_logs')) {
            $schema->create('ai_request_logs', function (Blueprint $table) {
                $table->id();
                $table->string('user_id')->index();
                $table->text('prompt');
                $table->string('type')->default('general')->index();
                $table->enum('status', ['processing', 'completed', 'failed'])->default('processing')->index();
                $table->text('response')->nullable();
                $table->text('error_message')->nullable();
                $table->integer('tokens_used')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();

                // Indexes for better query performance
                $table->index(['user_id', 'created_at']);
                $table->index(['status', 'created_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $capsule = \Illuminate\Database\Capsule\Manager::connection();
        $capsule->getSchemaBuilder()->dropIfExists('ai_request_logs');
    }
}

