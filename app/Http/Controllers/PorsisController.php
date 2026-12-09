<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentRegistration;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PorsisController extends Controller
{
    /**
     * Cek apakah sesi pengguna telah terverifikasi untuk nomor pendaftaran ini
     */
    private function isRegistrationVerified(string $number): bool
    {
        // Admin / staf sekolah yang sedang login selalu diizinkan
        if (auth()->check()) {
            return true;
        }

        $verified = session("verified_registration_{$number}");
        if (!$verified) {
            return false;
        }

        if (is_numeric($verified) && now()->timestamp > $verified) {
            session()->forget("verified_registration_{$number}");
            return false;
        }

        return true;
    }

    /**
     * Tampilkan formulir pengisian data lanjutan PORSIS untuk OTM
     */
    public function form(string $registration_number)
    {
        if (!$this->isRegistrationVerified($registration_number)) {
            return redirect()->route('registration.check', [
                'number' => $registration_number,
                'redirect_to' => 'porsis',
            ])->with('error', 'Akses ke formulir PORSIS dibatasi demi keamanan dan privasi data ananda. Silakan verifikasi dengan memasukkan Tanggal Lahir calon murid.');
        }

        $registration = StudentRegistration::with(['grade', 'academicYear', 'campus', 'category'])
            ->where('registration_number', $registration_number)
            ->firstOrFail();

        if ($registration->status !== 'Diterima') {
            return redirect()->route('registration.result', $registration->registration_number)
                ->with('error', 'Formulir PORSIS hanya dapat diisi oleh calon murid yang telah resmi dinyatakan DITERIMA.');
        }

        // Pastikan record student di PORSIS sudah terbuat / tersinkronisasi
        $student = Student::syncFromRegistration($registration);

        return view('porsis.form', compact('registration', 'student'));
    }

    /**
     * Simpan pembaruan formulir lanjutan PORSIS dari OTM
     */
    public function submit(Request $request, string $registration_number)
    {
        if (!$this->isRegistrationVerified($registration_number)) {
            abort(403, 'Akses ditolak. Sesi verifikasi formulir PORSIS Anda telah berakhir. Silakan verifikasi ulang melalui menu Cek Pendaftaran.');
        }

        $registration = StudentRegistration::where('registration_number', $registration_number)
            ->firstOrFail();

        if ($registration->status !== 'Diterima') {
            abort(403, 'Akses ditolak.');
        }

        $student = Student::syncFromRegistration($registration);

        $validated = $request->validate([
            // Foto Profil (Wajib diisi/diunggah)
            'photo' => [$student->photo ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],

            // Biodata Siswa
            'nik' => ['nullable', 'string', 'max:30'],
            'nisn' => ['nullable', 'string', 'max:30'],
            'nickname' => ['nullable', 'string', 'max:60'],
            'religion' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:191'],
            'address' => ['required', 'string'],
            'child_order' => ['required', 'integer', 'min:1'],
            'kk_number' => ['nullable', 'string', 'max:30'],
            'siblings_count' => ['nullable', 'integer', 'min:0'],
            'grandfather_name' => ['nullable', 'string', 'max:191'],
            'transport_mode' => ['nullable', 'string', 'max:50'],
            'aspiration' => ['nullable', 'string', 'max:100'],
            'citizenship' => ['required', 'string', 'max:30'],
            'rt_rw' => ['nullable', 'string', 'max:30'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:50'],
            'birth_cert_no' => ['nullable', 'string', 'max:120'],
            'previous_school' => ['nullable', 'string', 'max:191'],
            'ijazah_no' => ['nullable', 'string', 'max:100'],
            'kks_no' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'integer', 'min:5', 'max:200'],
            'height' => ['nullable', 'integer', 'min:40', 'max:250'],
            'distance_to_school' => ['nullable', 'integer', 'min:0', 'max:150'],
            'residence_type' => ['nullable', 'string', 'max:60'],

            // Biodata Ayah (Wajib Semua)
            'father_nik' => ['required', 'string', 'max:30'],
            'father_name' => ['required', 'string', 'max:191'],
            'father_birth_date' => ['required', 'date'],
            'father_phone' => ['required', 'string', 'max:50'],
            'father_income' => ['required', 'string', 'max:60'],
            'father_job' => ['required', 'string', 'max:100'],
            'father_education' => ['required', 'string', 'max:40'],

            // Biodata Ibu (Wajib Semua)
            'mother_nik' => ['required', 'string', 'max:30'],
            'mother_name' => ['required', 'string', 'max:191'],
            'mother_birth_date' => ['required', 'date'],
            'mother_phone' => ['required', 'string', 'max:50'],
            'mother_income' => ['required', 'string', 'max:60'],
            'mother_job' => ['required', 'string', 'max:100'],
            'mother_education' => ['required', 'string', 'max:40'],

            // Biodata Wali (Opsional)
            'guardian_relation' => ['nullable', 'string', 'max:50'],
            'guardian_nik' => ['nullable', 'string', 'max:30'],
            'guardian_name' => ['nullable', 'string', 'max:191'],
            'guardian_birth_date' => ['nullable', 'date'],
            'guardian_phone' => ['nullable', 'string', 'max:50'],
            'guardian_income' => ['nullable', 'string', 'max:60'],
            'guardian_job' => ['nullable', 'string', 'max:100'],
            'guardian_education' => ['nullable', 'string', 'max:40'],
        ], [
            'photo.required' => 'Pas foto calon murid wajib diunggah.',
            'photo.image' => 'File pas foto harus berupa gambar.',
            'photo.mimes' => 'Format pas foto harus JPG, JPEG, PNG, atau WebP.',
            'photo.max' => 'Ukuran pas foto maksimal 3MB.',
        ]);

        // Upload foto jika ada (otomatis dikonversi ke format WebP untuk efisiensi penyimpanan)
        if ($request->hasFile('photo')) {
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }
            $validated['photo'] = ImageOptimizer::storeAsWebp($request->file('photo'), 'students/photos', 'public');
        }

        $student->fill($validated);
        $student->checkCompletionStatus();
        $student->save();

        return redirect()->route('porsis.show', $registration->registration_number)
            ->with('success', 'Alhamdulillah! Biodata Portal Siswa (PORSIS) ananda berhasil disimpan.');
    }

    /**
     * Tampilan pratinjau biodata lengkap PORSIS untuk OTM
     */
    public function show(string $registration_number)
    {
        if (!$this->isRegistrationVerified($registration_number)) {
            return redirect()->route('registration.check', [
                'number' => $registration_number,
                'redirect_to' => 'porsis_show',
            ])->with('error', 'Akses pratinjau biodata PORSIS dibatasi demi privasi calon murid. Silakan masukkan Tanggal Lahir untuk memverifikasi.');
        }

        $registration = StudentRegistration::with(['grade', 'academicYear', 'campus'])
            ->where('registration_number', $registration_number)
            ->firstOrFail();

        $student = Student::where('student_registration_id', $registration->id)->first();
        if (!$student) {
            $student = Student::syncFromRegistration($registration);
        }

        return view('porsis.show', compact('registration', 'student'));
    }
}
