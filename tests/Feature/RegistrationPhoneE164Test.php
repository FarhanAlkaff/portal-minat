<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\GradeAgeRule;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Services\PhoneNormalizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationPhoneE164Test extends TestCase
{
    use RefreshDatabase;

    private AcademicYear $year;
    private Grade $grade;
    private Campus $campus;
    private StudentCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->year = AcademicYear::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->grade = Grade::create([
            'code' => 'SD',
            'name' => 'SD Islam Al-Azhar Cairo',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        GradeAgeRule::create([
            'grade_id' => $this->grade->id,
            'min_years' => 5,
            'min_months' => 6,
            'reference_month' => 7,
            'reference_day' => 1,
        ]);

        $this->campus = Campus::create([
            'name' => 'Kampus Sudirman',
            'address' => 'Jl. Jendral Sudirman',
            'is_active' => true,
        ]);

        $this->category = StudentCategory::create([
            'name' => 'Umum',
            'is_active' => true,
        ]);
    }

    private function basePayload(array $overrides = []): array
    {
        return array_merge([
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->grade->id,
            'campus_id' => $this->campus->id,
            'student_category_id' => $this->category->id,
            'full_name' => 'Zayd Al-Fatih',
            'nickname' => 'Zayd',
            'gender' => 'L',
            'birth_place' => 'Palembang',
            'birth_date' => '2019-05-10',
            'family_status' => 'Anak Kandung',
            'child_order' => 1,
            'address' => 'Jl. Angkatan 45 Palembang',
            'phone' => '081234567890',
            'father_name' => 'Hendra Wijaya',
            'mother_name' => 'Rina Sari',
            'grandfather_name' => 'H. Yusuf',
            'father_phone' => '81345678901',
            'mother_phone' => '+62 852-9988-7766',
            'agreement' => '1',
        ], $overrides);
    }

    public function test_phone_normalizer_converts_indonesian_formats_to_zero_stripped_and_e164(): void
    {
        $this->assertSame('81234567890', PhoneNormalizer::toStoredIndonesianSubscriber('081234567890'));
        $this->assertSame('81234567890', PhoneNormalizer::toStoredIndonesianSubscriber('81234567890'));
        $this->assertSame('81234567890', PhoneNormalizer::toStoredIndonesianSubscriber('6281234567890'));
        $this->assertSame('81234567890', PhoneNormalizer::toStoredIndonesianSubscriber('+62 812-3456-7890'));
        $this->assertSame('81234567890', PhoneNormalizer::toStoredIndonesianSubscriber('+62081234567890'));
        $this->assertSame('+6281234567890', PhoneNormalizer::toIndonesianE164('081234567890'));
        $this->assertNull(PhoneNormalizer::toStoredIndonesianSubscriber('   '));
    }

    public function test_public_registration_stores_numbers_without_leading_zero_and_renders_form(): void
    {
        $this->get(route('registration.create'))
            ->assertOk()
            ->assertSee('minlength="8"', false)
            ->assertSee('maxlength="16"', false);

        $response = $this->post(route('registration.store'), $this->basePayload());
        $response->assertRedirect();

        $reg = StudentRegistration::first();
        $this->assertNotNull($reg);
        $this->assertSame('81234567890', $reg->phone);
        $this->assertSame('81345678901', $reg->father_phone);
        $this->assertSame('85299887766', $reg->mother_phone);
    }

    public function test_registration_accepts_min_8_and_max_13_subscriber_digits_up_to_15_e164_digits(): void
    {
        // Min: +62 + 8 digits (10 digits total E.164)
        $this->post(route('registration.store'), $this->basePayload([
            'full_name' => 'Anak Minimal',
            'phone' => '+6281234567',
        ]))->assertRedirect()->assertSessionHasNoErrors();

        // Max: +62 + 13 digits (15 digits total E.164)
        $this->post(route('registration.store'), $this->basePayload([
            'full_name' => 'Anak Maksimal',
            'phone' => '+628123456789012',
        ]))->assertRedirect()->assertSessionHasNoErrors();

        // Too short: +62 + 7 digits
        $this->post(route('registration.store'), $this->basePayload([
            'full_name' => 'Anak Kurang',
            'phone' => '+628123456',
        ]))->assertSessionHasErrors('phone');

        // Too long: +62 + 14 digits (16 digits total, exceeds E.164 15-digit max)
        $this->post(route('registration.store'), $this->basePayload([
            'full_name' => 'Anak Lebih',
            'phone' => '+6281234567890123',
            'father_phone' => '+6281234567890123',
            'mother_phone' => '0812345',
        ]))->assertSessionHasErrors(['phone', 'father_phone', 'mother_phone']);
    }
}
