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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug')->unique();
            $table->string('city');
            $table->text('address_en');
            $table->text('address_ar');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('opening_hours_en')->default('8:00 AM - 10:00 PM');
            $table->string('opening_hours_ar')->default('8:00 صباحاً - 10:00 مساءً');
            $table->boolean('is_active')->default(true);
            $table->string('crm_branch_id')->nullable()->index();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('specializations', function (Blueprint $table) {
            $table->id();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug')->unique();
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('icon')->nullable();
            $table->string('crm_specialization_id')->nullable()->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('specialization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug')->unique();
            $table->string('category')->default('Aesthetics'); // Aesthetics, Dermatology, Dental, General
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('duration_minutes')->default(30);
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('crm_treatment_id')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug')->unique();
            $table->string('title_en')->default('Specialist Doctor');
            $table->string('title_ar')->default('طبيب أخصائي');
            $table->string('photo')->nullable();
            $table->text('bio_en')->nullable();
            $table->text('bio_ar')->nullable();
            $table->string('qualifications_en')->nullable();
            $table->string('qualifications_ar')->nullable();
            $table->string('certifications_en')->nullable();
            $table->string('certifications_ar')->nullable();
            $table->integer('experience_years')->default(5);
            $table->decimal('consultation_fee', 10, 2)->default(100.00);
            $table->decimal('rating', 3, 2)->default(4.90);
            $table->integer('reviews_count')->default(25);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->string('crm_doctor_id')->nullable()->index();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('doctor_specializations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specialization_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->enum('day_of_week', ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday']);
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('slot_duration_minutes')->default(30);
            $table->boolean('is_active')->default(true);
            $table->string('crm_schedule_id')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('availability_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->date('slot_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_booked')->default(false)->index();
            $table->boolean('is_emergency')->default(false);
            $table->string('status')->default('available'); // available, booked, blocked, leave
            $table->string('crm_slot_id')->nullable()->index();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('availability_slots');
        Schema::dropIfExists('doctor_schedules');
        Schema::dropIfExists('doctor_specializations');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('treatments');
        Schema::dropIfExists('specializations');
        Schema::dropIfExists('branches');
    }
};
