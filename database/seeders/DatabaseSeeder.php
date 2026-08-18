<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Branch;
use App\Models\Specialization;
use App\Models\Treatment;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\AvailabilitySlot;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Lead;
use App\Models\PageContent;
use App\Models\CrmSyncLog;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::firstOrCreate(
            ['email' => 'admin@arzuclinic.com'],
            [
                'name' => 'Dr. Arzu Clinic Administrator',
                'password' => Hash::make('admin123456'),
            ]
        );

        // 2. Branches
        $branchDubai = Branch::firstOrCreate(
            ['crm_branch_id' => 'CRM-BR-01'],
            [
                'name_en' => 'Dubai Healthcare City Branch',
                'name_ar' => 'فرع مدينة دبي الطبية',
                'slug' => 'dubai-healthcare-city',
                'address_en' => 'Building 64, Al Razi Medical Complex, DHCC, Dubai, UAE',
                'address_ar' => 'مبنى 64، مجمع الرازي الطبي، مدينة دبي الطبية، دبي، الإمارات',
                'city' => 'Dubai',
                'phone' => '+971 4 800 2798',
                'email' => 'dhcc@arzuclinic.com',
                'opening_hours_en' => 'Mon - Sun: 08:00 AM - 10:00 PM',
                'opening_hours_ar' => 'من الإثنين إلى الأحد: 08:00 صباحاً - 10:00 مساءً',
                'is_active' => true,
            ]
        );

        $branchMarina = Branch::firstOrCreate(
            ['crm_branch_id' => 'CRM-BR-02'],
            [
                'name_en' => 'Dubai Marina Promenade Branch',
                'name_ar' => 'فرع ممشى دبي مارينا',
                'slug' => 'dubai-marina',
                'address_en' => 'Marina Walk, Marina Gate Tower 2, Dubai, UAE',
                'address_ar' => 'ممشى المارينا، برج مارينا جيت 2، دبي، الإمارات',
                'city' => 'Dubai',
                'phone' => '+971 4 800 2799',
                'email' => 'marina@arzuclinic.com',
                'opening_hours_en' => 'Mon - Sat: 09:00 AM - 09:00 PM',
                'opening_hours_ar' => 'من الإثنين إلى السبت: 09:00 صباحاً - 09:00 مساءً',
                'is_active' => true,
            ]
        );

        $branchAbuDhabi = Branch::firstOrCreate(
            ['crm_branch_id' => 'CRM-BR-03'],
            [
                'name_en' => 'Abu Dhabi Al Maryah Island Branch',
                'name_ar' => 'فرع جزيرة المارية - أبوظبي',
                'slug' => 'abu-dhabi-al-maryah',
                'address_en' => 'Galleria Level 2, Al Maryah Island, Abu Dhabi, UAE',
                'address_ar' => 'الغاليريا المستوى 2، جزيرة المارية، أبوظبي، الإمارات',
                'city' => 'Abu Dhabi',
                'phone' => '+971 2 800 2798',
                'email' => 'abudhabi@arzuclinic.com',
                'opening_hours_en' => 'Mon - Sun: 09:00 AM - 10:00 PM',
                'opening_hours_ar' => 'من الإثنين إلى الأحد: 09:00 صباحاً - 10:00 مساءً',
                'is_active' => true,
            ]
        );

        // 3. Specializations
        $specDerm = Specialization::firstOrCreate(
            ['slug' => 'dermatology'],
            [
                'name_en' => 'Dermatology & Skin Health',
                'name_ar' => 'طب الجلدية وصحة البشرة',
                'description_en' => 'Comprehensive diagnosis and treatment for clinical skin disorders, acne, eczema, and skin longevity.',
                'description_ar' => 'تشخيص وعلاج شامل للأمراض الجلدية، حب الشباب، الأكزيما، وتعزيز نضارة البشرة.',
                'icon' => 'fa-stethoscope',
                'is_active' => true,
            ]
        );

        $specAesthetic = Specialization::firstOrCreate(
            ['slug' => 'aesthetic-medicine'],
            [
                'name_en' => 'Aesthetic Medicine & Laser',
                'name_ar' => 'الطب التجميلي والليزر',
                'description_en' => 'Non-surgical facial contouring, FDA-approved Botox, dermal fillers, and laser skin resurfacing.',
                'description_ar' => 'نحت وتجميل الوجه بدون جراحة، البوتوكس المعتمد، الفيلر، وتجديد البشرة بأحدث أجهزة الليزر.',
                'icon' => 'fa-wand-magic-sparkles',
                'is_active' => true,
            ]
        );

        $specPlastic = Specialization::firstOrCreate(
            ['slug' => 'plastic-surgery'],
            [
                'name_en' => 'Plastic & Reconstructive Surgery',
                'name_ar' => 'جراحة التجميل والترميم',
                'description_en' => 'Advanced surgical aesthetics, rhinoplasty, liposuction, and refined body sculpting.',
                'description_ar' => 'جراحات التجميل المتقدمة، تجميل الأنف، شفط الدهون، ونحت القوام الاحترافي.',
                'icon' => 'fa-hand-holding-medical',
                'is_active' => true,
            ]
        );

        $specLongevity = Specialization::firstOrCreate(
            ['slug' => 'anti-aging-wellness'],
            [
                'name_en' => 'Anti-Aging & IV Therapy',
                'name_ar' => 'مكافحة الشيخوخة والعلاج بالوريد',
                'description_en' => 'Cellular rejuvenation, NAD+ infusions, vitamin drips, and hormone optimization therapies.',
                'description_ar' => 'تجديد الخلايا، محاليل NAD+ الوريدية، فيتامينات معززة للمناعة، وبرامج الحيوية الشاملة.',
                'icon' => 'fa-heart-pulse',
                'is_active' => true,
            ]
        );

        // 4. Treatments
        $treatmentsData = [
            [
                'specialization_id' => $specAesthetic->id,
                'name_en' => 'Botox Anti-Wrinkle Injection',
                'name_ar' => 'حقن البوتوكس لإزالة التجاعيد',
                'slug' => 'botox-anti-wrinkle',
                'category' => 'Injectables',
                'description_en' => 'FDA-approved Allergan Botox injection for forehead lines, crow feet, and glabellar relaxation with natural movement.',
                'description_ar' => 'حقن بوتوكس أليرجان المعتمد لإزالة خطوط الجبهة والتجاعيد حول العينين مع الحفاظ على المظهر الطبيعي.',
                'price' => 799.00,
                'duration_minutes' => 30,
            ],
            [
                'specialization_id' => $specAesthetic->id,
                'name_en' => 'Dermal Lip & Cheek Contouring Filler',
                'name_ar' => 'فيلر نحت وتحديد الشفاه والوجنتين',
                'slug' => 'dermal-fillers',
                'category' => 'Injectables',
                'description_en' => 'Premium hyaluronic acid filler (Juvederm/Restylane) for volume restoration, cheekbone definition, and lip enhancement.',
                'description_ar' => 'فيلر حمض الهيالورونيك السويسري لاستعادة حجم الوجنتين وتحديد الشفاه بأناقة وتناسق.',
                'price' => 1250.00,
                'duration_minutes' => 45,
            ],
            [
                'specialization_id' => $specDerm->id,
                'name_en' => 'Hydrafacial Elite Deluxe Care',
                'name_ar' => 'جلسة هيدرافيشل ديلوكس الملكية',
                'slug' => 'hydrafacial-elite',
                'category' => 'Skin Therapy',
                'description_en' => 'Multi-step vortex suction cleansing, painless gentle extractions, and antioxidant peptide saturation.',
                'description_ar' => 'تنظيف عميق بالشفط الدوامي، إزالة الشوائب بدون ألم، وتغذية البشرة بالببتيدات ومضادات الأكسدة.',
                'price' => 599.00,
                'duration_minutes' => 45,
            ],
            [
                'specialization_id' => $specDerm->id,
                'name_en' => 'Pico-Genesis Laser Pigmentation Removal',
                'name_ar' => 'ليزر بيكو جينيسيس لعلاج التصبغات',
                'slug' => 'pico-laser',
                'category' => 'Laser',
                'description_en' => 'Picosecond acoustic pulses shattering stubborn melasma, sun spots, and acne scars with zero downtime.',
                'description_ar' => 'نبضات بيكو ثانية المتطورة لتفتيت الكلف، البقع الشمسية، وآثار حب الشباب دون الحاجة لفترة نقاهة.',
                'price' => 899.00,
                'duration_minutes' => 40,
            ],
            [
                'specialization_id' => $specPlastic->id,
                'name_en' => 'Non-Surgical Cryolipolysis Fat Freeze',
                'name_ar' => 'تجميد وتفتيت الدهون بدون جراحة (كرايو)',
                'slug' => 'cryolipolysis-fat-freeze',
                'category' => 'Body Contouring',
                'description_en' => 'Targeted cooling applicator destroying stubborn subcutaneous fat cells permanently in abdomen, flanks, or chin.',
                'description_ar' => 'تقنية التبريد المستهدف للقضاء على الخلايا الدهنية العنيدة في البطن والأجناب والذقن المزدوج.',
                'price' => 1499.00,
                'duration_minutes' => 60,
            ],
            [
                'specialization_id' => $specLongevity->id,
                'name_en' => 'NAD+ Cellular Rejuvenation Drip',
                'name_ar' => 'محلول NAD+ الوريدي لتجديد الخلايا ومقاومة التقدم بالعمر',
                'slug' => 'nad-iv-drip',
                'category' => 'Wellness',
                'description_en' => 'High-potency cellular coenzyme infusion enhancing mitochondrial energy, DNA repair, and cognitive clarity.',
                'description_ar' => 'تسريب وريدي عالي الفعالية لتنشيط الميتوكوندريا، إصلاح الخلايا، وتعزيز الطاقة والتركيز الذهني.',
                'price' => 1100.00,
                'duration_minutes' => 90,
            ],
        ];

        foreach ($treatmentsData as $t) {
            Treatment::firstOrCreate(['slug' => $t['slug']], $t);
        }

        // 5. Specialist Doctors
        $doctorsData = [
            [
                'crm_doctor_id' => 'CRM-DOC-101',
                'name_en' => 'Dr. Layla Al-Mansoor',
                'name_ar' => 'د. ليلى المنصور',
                'slug' => 'dr-layla-al-mansoor',
                'title_en' => 'Consultant Dermatologist & Aesthetic Specialist',
                'title_ar' => 'استشارية الأمراض الجلدية والطب التجميلي',
                'branch_id' => $branchDubai->id,
                'experience_years' => 14,
                'consultation_fee' => 350.00,
                'bio_en' => 'Dr. Layla Al-Mansoor is a renowned consultant dermatologist certified by the American Board of Aesthetic Medicine. She specializes in natural facial harmonisation and complex skin treatments.',
                'bio_ar' => 'الدكتورة ليلى المنصور استشارية جلدية وتجميل معتمدة من البورد الأمريكي للطب التجميلي، متخصصة في مواءمة ملامح الوجه الطبيعية وعلاج الحالات الجلدية المعقدة.',
                'qualifications_en' => 'MBBS, MD Dermatology (King’s College London), Board Certified AAAM',
                'qualifications_ar' => 'بكالوريوس طب وجراحة، ماجستير جلدية (كينجز كوليدج لندن)، بورد الطب التجميلي الأمريكي',
                'certifications_en' => 'DHA Consultant License, International Society of Dermatology Member',
                'certifications_ar' => 'ترخيص استشاري هيئة الصحة بدبي، عضو الجمعية الدولية لطب الجلدية',
                'rating' => 4.9,
                'reviews_count' => 128,
                'is_featured' => true,
                'is_available' => true,
                'specializations' => [$specDerm->id, $specAesthetic->id],
            ],
            [
                'crm_doctor_id' => 'CRM-DOC-102',
                'name_en' => 'Dr. Kareem Zaid',
                'name_ar' => 'د. كريم زيد',
                'slug' => 'dr-kareem-zaid',
                'title_en' => 'Specialist Aesthetic Physician & Laser Surgeon',
                'title_ar' => 'أخصائي الطب التجميلي وجراحة الليزر',
                'branch_id' => $branchMarina->id,
                'experience_years' => 10,
                'consultation_fee' => 280.00,
                'bio_en' => 'Specializing in non-surgical rhinoplasty, cannula liquid facelifts, and state-of-the-art laser protocols with over 10 years of clinical distinction.',
                'bio_ar' => 'متخصص في تجميل الأنف غير الجراحي، شد الوجه بالفيلر، وبروتوكولات الليزر الحديثة مع خبرة سريرية تتجاوز 10 سنوات.',
                'qualifications_en' => 'MBBS, Master of Aesthetic Plastic Practice, Royal College of Surgeons',
                'qualifications_ar' => 'بكالوريوس طب وجراحة، ماجستير ممارسة التجميل، الكلية الملكية للجراحين',
                'certifications_en' => 'DHA Specialist License, European College of Aesthetic Medicine',
                'certifications_ar' => 'ترخيص أخصائي هيئة الصحة بدبي، الكلية الأوروبية للطب التجميلي',
                'rating' => 4.8,
                'reviews_count' => 94,
                'is_featured' => true,
                'is_available' => true,
                'specializations' => [$specAesthetic->id],
            ],
            [
                'crm_doctor_id' => 'CRM-DOC-103',
                'name_en' => 'Dr. Sarah Mitchell',
                'name_ar' => 'د. سارة ميتشيل',
                'slug' => 'dr-sarah-mitchell',
                'title_en' => 'Consultant Plastic & Reconstructive Surgeon',
                'title_ar' => 'استشارية جراحة التجميل والترميم',
                'branch_id' => $branchAbuDhabi->id,
                'experience_years' => 16,
                'consultation_fee' => 450.00,
                'bio_en' => 'Internationally trained plastic surgeon with expertise in facial contouring, high-definition liposculpture, and minimal incision procedures.',
                'bio_ar' => 'جراحة تجميل دولية متخصصة في نحت القوام عالي الدقة وتجميل الوجه بأقل تدخل جراحي ممكن.',
                'qualifications_en' => 'MBChB, FRCS (Plast), EBOPRAS Board Fellow',
                'qualifications_ar' => 'بكالوريوس طب وجراحة، زمالة كلية الجراحين الملكية، بورد جراحة التجميل الأوروبي',
                'certifications_en' => 'DoH Abu Dhabi Consultant License, ISAPS Active Member',
                'certifications_ar' => 'ترخيص استشاري دائرة الصحة أبوظبي، عضو الجمعية الدولية لجراحة التجميل',
                'rating' => 5.0,
                'reviews_count' => 86,
                'is_featured' => true,
                'is_available' => true,
                'specializations' => [$specPlastic->id],
            ],
            [
                'crm_doctor_id' => 'CRM-DOC-104',
                'name_en' => 'Dr. Omar Al-Hashimi',
                'name_ar' => 'د. عمر الهاشمي',
                'slug' => 'dr-omar-al-hashimi',
                'title_en' => 'Longevity & Regenerative Medicine Specialist',
                'title_ar' => 'أخصائي الطب التجديدي ومكافحة الشيخوخة',
                'branch_id' => $branchDubai->id,
                'experience_years' => 12,
                'consultation_fee' => 300.00,
                'bio_en' => 'Pioneering functional medicine, cellular health optimization, and IV micronutrient therapies for sustained vitality.',
                'bio_ar' => 'رائد في الطب الوظيفي وتحسين صحة الخلايا والعلاجات الوريدية بالمغذيات الدقيقة لتعزيز الحيوية والنشاط.',
                'qualifications_en' => 'MD, Fellowship in Anti-Aging & Metabolic Medicine (FAAMM)',
                'qualifications_ar' => 'دكتور في الطب، زمالة طب مكافحة الشيخوخة والتمثيل الغذائي',
                'certifications_en' => 'A4M Fellow, DHA Specialist Practitioner',
                'certifications_ar' => 'عضو الأكاديمية الأمريكية لطب مكافحة الشيخوخة، ممارس مرخص بدبي',
                'rating' => 4.9,
                'reviews_count' => 67,
                'is_featured' => false,
                'is_available' => true,
                'specializations' => [$specLongevity->id],
            ],
        ];

        $doctors = [];
        foreach ($doctorsData as $docData) {
            $specs = $docData['specializations'];
            unset($docData['specializations']);

            $doc = Doctor::updateOrCreate(['crm_doctor_id' => $docData['crm_doctor_id']], $docData);
            $doc->specializations()->sync($specs);
            $doctors[] = $doc;

            // Generate weekly schedule templates
            $daysOfWeek = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
            foreach ($daysOfWeek as $index => $dayName) {
                DoctorSchedule::firstOrCreate(
                    [
                        'doctor_id' => $doc->id,
                        'branch_id' => $doc->branch_id,
                        'day_of_week' => $dayName,
                    ],
                    [
                        'start_time' => '09:00:00',
                        'end_time' => '18:00:00',
                        'slot_duration_minutes' => 30,
                        'is_active' => ($dayName !== 'friday'), // Friday modified
                    ]
                );
            }

            // Generate real availability slots for today and next 14 days
            for ($d = 0; $d <= 14; $d++) {
                $slotDate = Carbon::today()->addDays($d)->format('Y-m-d');
                $times = ['09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00', '14:00:00', '14:30:00', '15:00:00', '15:30:00', '16:00:00', '16:30:00', '17:00:00'];

                foreach ($times as $startTime) {
                    $endTime = Carbon::parse($startTime)->addMinutes(30)->format('H:i:s');
                    $isBooked = ($d === 0 && in_array($startTime, ['09:00:00', '10:00:00']));

                    AvailabilitySlot::firstOrCreate(
                        [
                            'doctor_id' => $doc->id,
                            'branch_id' => $doc->branch_id,
                            'slot_date' => $slotDate,
                            'start_time' => $startTime,
                        ],
                        [
                            'end_time' => $endTime,
                            'is_booked' => $isBooked,
                            'is_emergency' => ($startTime === '17:00:00'),
                            'status' => $isBooked ? 'booked' : 'available',
                            'crm_slot_id' => 'CRM-SLOT-' . $doc->id . '-' . str_replace('-', '', $slotDate) . '-' . str_replace(':', '', $startTime),
                        ]
                    );
                }
            }
        }

        // 6. Patients
        $patientAteeq = Patient::firstOrCreate(
            ['phone' => '+971501234567'],
            [
                'crm_patient_id' => 'CRM-PAT-9001',
                'name' => 'Ateeq Al-Ketbi',
                'email' => 'ateeq@example.com',
                'national_id' => '784-1988-1234567-1',
                'date_of_birth' => '1988-04-12',
                'gender' => 'male',
                'blood_group' => 'O+',
                'address' => 'Villa 42, Jumeirah 1, Dubai, UAE',
                'preferred_language' => 'en',
                'is_phone_verified' => true,
            ]
        );

        $patientFatima = Patient::firstOrCreate(
            ['phone' => '+971509876543'],
            [
                'crm_patient_id' => 'CRM-PAT-9002',
                'name' => 'Fatima Al-Zahra',
                'email' => 'fatima@example.com',
                'national_id' => '784-1993-9876543-2',
                'date_of_birth' => '1993-09-24',
                'gender' => 'female',
                'blood_group' => 'A+',
                'address' => 'Apartment 1204, Downtown Boulevard, Dubai, UAE',
                'preferred_language' => 'ar',
                'is_phone_verified' => true,
            ]
        );

        // 7. Appointments
        $apt1 = Appointment::firstOrCreate(
            ['appointment_number' => 'APT-2026-8001'],
            [
                'crm_appointment_id' => 'CRM-APT-7001',
                'patient_id' => $patientAteeq->id,
                'doctor_id' => $doctors[0]->id,
                'branch_id' => $branchDubai->id,
                'appointment_datetime' => Carbon::today()->addDays(2)->setTime(10, 30),
                'status' => 'confirmed',
                'consultation_fee' => 350.00,
                'patient_notes' => 'Follow up on skin rejuvenation routine and sunscreen prescription.',
                'payment_status' => 'paid',
                'payment_method' => 'card_online',
                'synced_at' => now(),
            ]
        );

        $apt2 = Appointment::firstOrCreate(
            ['appointment_number' => 'APT-2026-8002'],
            [
                'crm_appointment_id' => 'CRM-APT-7002',
                'patient_id' => $patientAteeq->id,
                'doctor_id' => $doctors[1]->id,
                'branch_id' => $branchMarina->id,
                'appointment_datetime' => Carbon::today()->subDays(10)->setTime(14, 0),
                'status' => 'completed',
                'consultation_fee' => 280.00,
                'doctor_notes' => 'Patient completed Hydrafacial deluxe session. Recommended SPF 50 daily.',
                'payment_status' => 'paid',
                'payment_method' => 'clinic_counter',
                'synced_at' => now(),
            ]
        );

        $apt3 = Appointment::firstOrCreate(
            ['appointment_number' => 'APT-2026-8003'],
            [
                'crm_appointment_id' => 'CRM-APT-7003',
                'patient_id' => $patientFatima->id,
                'doctor_id' => $doctors[0]->id,
                'branch_id' => $branchDubai->id,
                'appointment_datetime' => Carbon::today()->addDays(4)->setTime(11, 0),
                'status' => 'confirmed',
                'consultation_fee' => 350.00,
                'patient_notes' => 'Botox consultation for forehead and crow feet.',
                'payment_status' => 'unpaid',
                'synced_at' => now(),
            ]
        );

        // 8. Medical Records & Lab Reports
        MedicalRecord::firstOrCreate(
            ['crm_record_id' => 'CRM-MED-5001'],
            [
                'patient_id' => $patientAteeq->id,
                'doctor_id' => $doctors[0]->id,
                'appointment_id' => $apt2->id,
                'record_type' => 'prescription',
                'title' => 'Dermatological Treatment & Topical Regimen',
                'diagnosis' => 'Mild solar erythema and epidermal dehydration.',
                'prescription_details' => "1. Tretinoin Cream 0.05% - Apply pea-sized amount at bedtime\n2. Hyaluronic Acid B5 Hydrating Serum - Twice daily\n3. Mineral Broad Spectrum Sunscreen SPF 50+ - Every morning",
                'doctor_notes' => 'Follow up in 4 weeks. Avoid direct sun exposure for 72 hours after laser treatments.',
                'record_date' => Carbon::today()->subDays(10),
                'synced_at' => now(),
            ]
        );

        MedicalRecord::firstOrCreate(
            ['crm_record_id' => 'CRM-MED-5002'],
            [
                'patient_id' => $patientAteeq->id,
                'doctor_id' => $doctors[3]->id,
                'appointment_id' => null,
                'record_type' => 'lab_report',
                'title' => 'Comprehensive Anti-Aging & Biomarker Panel',
                'diagnosis' => 'Normal metabolic range, optimal Vitamin D and cellular energy markers.',
                'lab_results' => "Serum Vitamin D3: 58 ng/mL (Optimal: 40-70)\nSerum Ferritin: 145 ug/L (Normal: 30-400)\nHbA1c: 5.1% (Normal < 5.7%)\nNAD+ Cellular Coenzyme Level: High Physiological Range",
                'doctor_notes' => 'Patient eligible for NAD+ maintenance therapy every quarter.',
                'record_date' => Carbon::today()->subDays(30),
                'synced_at' => now(),
            ]
        );

        // 9. Invoices & Payments
        $inv1 = Invoice::firstOrCreate(
            ['invoice_number' => 'INV-2026-00101'],
            [
                'crm_invoice_id' => 'CRM-INV-3001',
                'patient_id' => $patientAteeq->id,
                'appointment_id' => $apt2->id,
                'invoice_date' => Carbon::today()->subDays(10),
                'subtotal' => 599.00,
                'tax' => 29.95,
                'discount' => 0.00,
                'total_amount' => 628.95,
                'status' => 'paid',
                'payment_method' => 'card',
                'paid_at' => Carbon::today()->subDays(10),
                'items_summary' => 'Hydrafacial Elite Deluxe Care + Dermatologist Consultation',
                'synced_at' => now(),
            ]
        );

        Payment::firstOrCreate(
            ['payment_reference' => 'TXN-CARD-991823'],
            [
                'invoice_id' => $inv1->id,
                'patient_id' => $patientAteeq->id,
                'amount' => 628.95,
                'payment_gateway' => 'online_mock',
                'payment_method' => 'card',
                'status' => 'success',
            ]
        );

        $inv2 = Invoice::firstOrCreate(
            ['invoice_number' => 'INV-2026-00102'],
            [
                'crm_invoice_id' => 'CRM-INV-3002',
                'patient_id' => $patientAteeq->id,
                'appointment_id' => $apt1->id,
                'invoice_date' => Carbon::today()->addDays(2),
                'subtotal' => 350.00,
                'tax' => 17.50,
                'discount' => 0.00,
                'total_amount' => 367.50,
                'status' => 'paid',
                'payment_method' => 'card',
                'paid_at' => Carbon::today(),
                'items_summary' => 'Specialist Consultation with Dr. Layla Al-Mansoor',
                'synced_at' => now(),
            ]
        );

        // 10. Marketing Leads
        Lead::firstOrCreate(
            ['phone' => '+971523344556'],
            [
                'crm_lead_id' => 'CRM-LEAD-201',
                'name' => 'Maryam Sultan',
                'email' => 'maryam.s@example.com',
                'branch_id' => $branchDubai->id,
                'campaign_source' => 'campaign_botox',
                'service_interested' => 'Botox Anti-Wrinkle Treatment',
                'status' => 'new',
                'message' => 'Inquiring about 3-area promotional package availability on Saturday.',
                'synced_at' => now(),
            ]
        );

        Lead::firstOrCreate(
            ['phone' => '+971556677889'],
            [
                'crm_lead_id' => 'CRM-LEAD-202',
                'name' => 'Rashid Al-Nuaimi',
                'email' => 'rashid.n@example.com',
                'branch_id' => $branchMarina->id,
                'campaign_source' => 'campaign_skin_rejuvenation',
                'service_interested' => 'Pico Laser Pigmentation Removal',
                'status' => 'contacted',
                'message' => 'Looking for consultation regarding acne scar removal.',
                'synced_at' => now(),
            ]
        );

        // 11. CMS Page Content
        $contents = [
            [
                'key' => 'home_hero_headline',
                'content_en' => 'Advanced Medical & Aesthetic Excellence Connected to Single Source of Truth CRM',
                'content_ar' => 'التميز الطبي والتجميلي المتقدم المتصل بنظام إدارة العيادات الشامل',
            ],
            [
                'key' => 'home_hero_subtitle',
                'content_en' => 'Experience world-class dermatology, non-surgical aesthetics, and wellness with real-time doctor availability and patient portal.',
                'content_ar' => 'استمتع بأرقى خدمات الجلدية، التجميل غير الجراحي، وبرامج الصحة مع مزامنة فورية لمواعيد الأطباء وبوابة المرضى.',
            ],
            [
                'key' => 'clinic_announcement',
                'content_en' => 'Now Open: Our state-of-the-art Dubai Marina branch offering weekend appointments.',
                'content_ar' => 'افتتح حديثاً: فرع ممشى دبي مارينا مع توفير مواعيد خلال عطلة نهاية الأسبوع.',
            ],
        ];

        foreach ($contents as $c) {
            PageContent::firstOrCreate(['key' => $c['key']], $c);
        }

        // 12. CRM Sync Audit Logs
        CrmSyncLog::create([
            'direction' => 'outbound',
            'entity_type' => 'Appointment',
            'entity_id' => $apt1->id,
            'action' => 'appointment.created',
            'status' => 'success',
            'request_payload' => json_encode(['appointment_number' => $apt1->appointment_number, 'patient_id' => $apt1->patient_id]),
            'response_payload' => json_encode(['status' => 'OK', 'crm_appointment_id' => 'CRM-APT-7001']),
        ]);

        CrmSyncLog::create([
            'direction' => 'inbound',
            'entity_type' => 'DoctorSchedule',
            'entity_id' => $doctors[0]->id,
            'action' => 'doctor.schedule_updated',
            'status' => 'success',
            'request_payload' => json_encode(['crm_doctor_id' => 'CRM-DOC-101', 'slots_count' => 14]),
            'response_payload' => json_encode(['status' => 'ACKNOWLEDGED']),
        ]);
    }
}
