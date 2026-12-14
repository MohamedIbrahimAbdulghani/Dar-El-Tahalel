<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Seeds sample laboratory test services for development only.
 */
class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // SAMPLE DATA ONLY (for development only, with sample prices).
        $sampleServices = [
            // Hematology
            [
                'code' => 'HEM-001',
                'category' => 'Hematology',
                'name_ar' => 'صورة دم كاملة (CBC)',
                'name_en' => 'Complete Blood Count (CBC)',
                'price' => 150.00,
                'is_active' => true,
            ],
            [
                'code' => 'HEM-002',
                'category' => 'Hematology',
                'name_ar' => 'سرعة الترسيب (ESR)',
                'name_en' => 'Erythrocyte Sedimentation Rate (ESR)',
                'price' => 80.00,
                'is_active' => true,
            ],

            // Biochemistry
            [
                'code' => 'BIO-001',
                'category' => 'Biochemistry',
                'name_ar' => 'سكر صائم في الدم',
                'name_en' => 'Fasting Blood Sugar (FBS)',
                'price' => 70.00,
                'is_active' => true,
            ],
            [
                'code' => 'BIO-002',
                'category' => 'Biochemistry',
                'name_ar' => 'السكر التراكمي (HbA1c)',
                'name_en' => 'Hemoglobin A1c (HbA1c)',
                'price' => 220.00,
                'is_active' => true,
            ],
            [
                'code' => 'BIO-003',
                'category' => 'Biochemistry',
                'name_ar' => 'وظائف الكبد الكاملة',
                'name_en' => 'Liver Function Panel (ALT, AST, Bilirubin)',
                'price' => 280.00,
                'is_active' => true,
            ],
            [
                'code' => 'BIO-004',
                'category' => 'Biochemistry',
                'name_ar' => 'وظائف الكلى (يوريا وكرياتينين)',
                'name_en' => 'Kidney Function Panel (Urea & Creatinine)',
                'price' => 180.00,
                'is_active' => true,
            ],
            [
                'code' => 'BIO-005',
                'category' => 'Biochemistry',
                'name_ar' => 'دهون الدم الكاملة (Lipid Profile)',
                'name_en' => 'Lipid Profile (Cholesterol & Triglycerides)',
                'price' => 260.00,
                'is_active' => true,
            ],

            // Hormones
            [
                'code' => 'HOR-001',
                'category' => 'Hormones',
                'name_ar' => 'هرمون الغدة الدرقية (TSH)',
                'name_en' => 'Thyroid Stimulating Hormone (TSH)',
                'price' => 240.00,
                'is_active' => true,
            ],
            [
                'code' => 'HOR-002',
                'category' => 'Hormones',
                'name_ar' => 'تحليل هرمونات الغدة الدرقية الحرة (FT3 & FT4)',
                'name_en' => 'Free Thyroid Panel (Free T3 & Free T4)',
                'price' => 360.00,
                'is_active' => true,
            ],

            // Vitamins & Minerals
            [
                'code' => 'VIT-001',
                'category' => 'Vitamins & Minerals',
                'name_ar' => 'تحليل فيتامين د (Vitamin D)',
                'name_en' => 'Vitamin D (25-Hydroxy)',
                'price' => 450.00,
                'is_active' => true,
            ],
            [
                'code' => 'VIT-002',
                'category' => 'Vitamins & Minerals',
                'name_ar' => 'مخزون الحديد في الجسم (Ferritin)',
                'name_en' => 'Serum Ferritin',
                'price' => 290.00,
                'is_active' => true,
            ],

            // Clinical Pathology
            [
                'code' => 'PAT-001',
                'category' => 'Clinical Pathology',
                'name_ar' => 'تحليل بول كامل',
                'name_en' => 'Complete Urinalysis',
                'price' => 75.00,
                'is_active' => true,
            ],
        ];

        foreach ($sampleServices as $service) {
            Service::query()->updateOrCreate(
                ['code' => $service['code']],
                $service
            );
        }
    }
}
