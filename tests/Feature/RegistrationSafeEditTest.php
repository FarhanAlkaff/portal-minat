<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationSafeEditTest extends TestCase
{
    use RefreshDatabase;

    private AcademicYear $year;
    private Grade $grade;
    private Grade $otherGrade;
    private Campus $campus;
    private StudentCategory $category;
    private User $superAdmin;
    private User $gradeAdmin;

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
        ]);

        $this->otherGrade = Grade::create([
            'code' => 'SMP',
            'name' => 'SMP Islam Al-Azhar Cairo',
            'sort_order' => 2,
        ]);

        $this->campus = Campus::create([
            'name' => 'Kampus Sudirman',
            'address' => 'Jl. Jendral Sudirman',
        ]);

        $this->category = StudentCategory::create([
            'name' => 'Umum',
        ]);

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@alazhar.test',
            'username' => 'superadmin',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        $this->gradeAdmin = User::create([
            'name' => 'Admin SD',
            'email' => 'adminsd@alazhar.test',
            'username' => 'adminsd',
            'password' => bcrypt('password'),
            'role' => 'admin_grade',
        ]);
        $this->gradeAdmin->grades()->attach($this->grade->id);
    }

    private function createRegistration(array $overrides = []): StudentRegistration
    {
        static $counter = 1;
        $num = str_pad((string) $counter++, 4, '0', STR_PAD_LEFT);

        return StudentRegistration::create(array_merge([
            'registration_number' => 'SD26-1-' . $num,
            'academic_year_id' => $this->year->id,
            'grade_id' => $this->grade->id,
            'campus_id' => $this->campus->id,
            'student_category_id' => $this->category->id,
            'full_name' => 'Ahmad Fauzan',
            'normalized_name' => 'ahmad fauzan',
            'nickname' => 'Fauzan',
            'gender' => 'L',
            'nisn' => '0123456789',
            'birth_place' => 'Palembang',
            'birth_date' => '2018-05-10',
            'family_status' => 'Anak Kandung',
            'child_order' => 1,
            'address' => 'Jl. Merdeka No. 10',
            'phone' => '081234567890',
            'previous_school' => 'TK Al-Azhar',
            'father_name' => 'Budi Santoso',
            'mother_name' => 'Siti Aminah',
            'grandfather_name' => 'H. Ahmad',
            'father_job' => 'Wiraswasta',
            'mother_job' => 'Guru',
            'father_phone' => '081200000001',
            'mother_phone' => '081200000002',
            'status' => 'Terdaftar',
            'age_reference_date' => '2026-07-01',
            'age_years' => 8,
            'age_months' => 1,
            'age_days' => 21,
            'verification_token' => 'token-safe-edit-' . $num,
        ], $overrides));
    }

    public function test_admins_can_view_registration_table_with_edit_button_and_modal(): void
    {
        $reg = $this->createRegistration();

        $this->actingAs($this->superAdmin)
            ->get(route('admin.registrations.index'))
            ->assertOk()
            ->assertSee('row-edit-' . $reg->id)
            ->assertSee('editRegistrationModal');

        $this->actingAs($this->gradeAdmin)
            ->get(route('admin.registrations.index'))
            ->assertOk()
            ->assertSee('row-edit-' . $reg->id)
            ->assertSee('editRegistrationModal');
    }

    public function test_safe_edit_updates_allowed_fields_syncs_student_and_protects_locked_fields(): void
    {
        $reg = $this->createRegistration(['status' => 'Diterima']);
        $student = Student::where('student_registration_id', $reg->id)->first();
        $this->assertNotNull($student);

        $response = $this->actingAs($this->gradeAdmin)
            ->put(route('admin.registrations.update', $reg), [
                'full_name' => 'Ahmad Fauzan Pratama',
                'nickname' => 'Ozan',
                'gender' => 'L',
                'nisn' => '9876543210',
                'birth_place' => 'Jakarta',
                'family_status' => 'Anak Kandung',
                'child_order' => 2,
                'previous_school' => 'TK Islam Cendekia',
                'address' => 'Jl. Sudirman KM 5 Palembang',
                'phone' => '085299998888',
                'father_name' => 'Budi Santoso, S.T.',
                'father_job' => 'Arsitek',
                'father_phone' => '081211112222',
                'mother_name' => 'Siti Aminah, S.Pd.',
                'mother_job' => 'Dosen',
                'mother_phone' => '081233334444',
                'grandfather_name' => 'H. Ahmad Bakri',
                // Attempt to tamper with locked system fields
                'registration_number' => 'HACKED-999',
                'status' => 'Ditolak',
                'birth_date' => '2020-01-01',
                'grade_id' => $this->otherGrade->id,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $reg->refresh();
        $student->refresh();

        $this->assertSame('Ahmad Fauzan Pratama', $reg->full_name);
        $this->assertSame('ahmad fauzan pratama', $reg->normalized_name);
        $this->assertSame('Ozan', $reg->nickname);
        $this->assertSame('085299998888', $reg->phone);
        $this->assertSame('Jl. Sudirman KM 5 Palembang', $reg->address);
        $this->assertSame('Budi Santoso, S.T.', $reg->father_name);
        $this->assertSame('Siti Aminah, S.Pd.', $reg->mother_name);

        // Locked fields must remain untouched
        $this->assertNotSame('HACKED-999', $reg->registration_number);
        $this->assertSame('Diterima', $reg->status);
        $this->assertSame('2018-05-10', $reg->birth_date->format('Y-m-d'));
        $this->assertSame($this->grade->id, $reg->grade_id);

        // Linked PORSIS student should be synced
        $this->assertSame('Ahmad Fauzan Pratama', $student->full_name);
        $this->assertSame('Ozan', $student->nickname);
        $this->assertSame('085299998888', $student->phone);
        $this->assertSame('Jl. Sudirman KM 5 Palembang', $student->address);
    }

    public function test_safe_edit_rejects_duplicate_child_collision_and_unauthorized_grade(): void
    {
        $existing = $this->createRegistration([
            'full_name' => 'Siti Aisyah',
            'normalized_name' => 'siti aisyah',
            'birth_date' => '2018-05-10',
        ]);

        $target = $this->createRegistration([
            'full_name' => 'Siti Fatimah',
            'normalized_name' => 'siti fatimah',
            'birth_date' => '2018-05-10',
        ]);

        $collisionResponse = $this->actingAs($this->superAdmin)
            ->from(route('admin.registrations.index'))
            ->put(route('admin.registrations.update', $target), [
                'full_name' => 'Siti   Aisyah',
                'gender' => 'P',
                'birth_place' => 'Palembang',
                'family_status' => 'Anak Kandung',
                'child_order' => 1,
                'address' => 'Jl. Merdeka No. 10',
                'phone' => '081234567890',
                'father_name' => 'Budi',
                'mother_name' => 'Siti',
                'grandfather_name' => 'Ahmad',
            ]);

        $collisionResponse->assertRedirect(route('admin.registrations.index'));
        $collisionResponse->assertSessionHas('error');
        $this->assertSame('Siti Fatimah', $target->fresh()->full_name);

        // Unauthorized grade admin cannot edit other grade
        $otherReg = $this->createRegistration([
            'registration_number' => 'SMP26-1-0001',
            'grade_id' => $this->otherGrade->id,
            'full_name' => 'Rizky Ramadhan',
            'normalized_name' => 'rizky ramadhan',
        ]);

        $this->actingAs($this->gradeAdmin)
            ->put(route('admin.registrations.update', $otherReg), [
                'full_name' => 'Rizky Edited',
                'gender' => 'L',
                'birth_place' => 'Palembang',
                'family_status' => 'Anak Kandung',
                'child_order' => 1,
                'address' => 'Jl. Merdeka',
                'phone' => '081234567890',
                'father_name' => 'Ayah',
                'mother_name' => 'Ibu',
                'grandfather_name' => 'Kakek',
            ])
            ->assertForbidden();
    }
}
