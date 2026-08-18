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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->index();
            $table->string('email')->nullable();
            $table->string('service_interested')->nullable();
            $table->string('campaign_source')->default('website_general')->index(); // botox, fillers, skin_rejuvenation, body_contouring, promotions, contact_us
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete();
            $table->text('message')->nullable();
            $table->enum('status', ['new', 'contacted', 'qualified', 'converted', 'lost'])->default('new')->index();
            $table->string('crm_lead_id')->nullable()->index();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // e.g. 'home.hero', 'about.intro', 'theme.primary_color'
            $table->string('locale', 5)->default('en');
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->text('content_en')->nullable();
            $table->text('content_ar')->nullable();
            $table->string('image')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('crm_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type')->index(); // appointment, doctor, schedule, patient, lead, invoice, medical_record
            $table->string('entity_id')->nullable()->index();
            $table->string('action'); // create, update, delete, fetch, webhook
            $table->enum('direction', ['inbound', 'outbound'])->default('outbound')->index();
            $table->enum('status', ['success', 'failed', 'pending'])->default('success')->index();
            $table->text('request_payload')->nullable();
            $table->text('response_payload')->nullable();
            $table->text('error_message')->nullable();
            $table->integer('http_status')->nullable();
            $table->timestamps();
        });

        Schema::create('call_logs', function (Blueprint $table) {
            $table->id();
            $table->string('phone_dialed');
            $table->string('source_page')->nullable();
            $table->string('user_ip')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('called_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('call_logs');
        Schema::dropIfExists('crm_sync_logs');
        Schema::dropIfExists('page_contents');
        Schema::dropIfExists('leads');
    }
};
