<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\StudentCategory;
use Illuminate\Http\UploadedFile;

class BatchRegistrationImporter
{
    public function __construct(
        private RegistrationService $service,
        private RegistrationNumberService $numberService,
        private AgeValidationService $ageService
    ) {}

    public function csvHeaderTemplate(): array
    {
        return [
            'academic_year_name', 'grade_code', 'campus_name', 'kategori_murid',
            'full_name', 'nickname', 'gender', 'nisn', 'class',
            'birth_place', 'birth_date', 'family_status', 'child_order', 'address', 'phone', 'previous_school',
            'father_name', 'mother_name', 'grandfather_name', 'father_job', 'mother_job', 'father_phone', 'mother_phone',
            'date_creat',
        ];
    }

    public function import(UploadedFile $file, ?int $adminId = null, ?array $allowedGradeIds = null): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) return ['success' => 0, 'failed' => 0, 'errors' => ['Tidak bisa membuka file']];

        $header = fgetcsv($handle);
        if (!$header) return ['success' => 0, 'failed' => 0, 'errors' => ['File kosong / header tidak valid']];
        $header = array_map(fn($h) => trim(strtolower($h)), $header);

        $yearMap = AcademicYear::pluck('id', 'name')->toArray();
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeStartYear = $activeYear?->start_year ?? 2026;
        $gradeMap = Grade::pluck('id', 'code')->toArray();
        $catMap = StudentCategory::pluck('id', 'name')->toArray();

        // Pemetaan kampus yang fleksibel (KM 3 / Sudirman vs KM 7 / Sukarela)
        $campuses = Campus::all();
        $km3Campus = $campuses->first(function ($c) {
            $text = strtolower($c->name . ' ' . ($c->address ?? ''));
            return str_contains($text, '3') || str_contains($text, 'sudirman');
        });
        $km7Campus = $campuses->first(function ($c) {
            $text = strtolower($c->name . ' ' . ($c->address ?? ''));
            return str_contains($text, '7') || str_contains($text, 'sukarela');
        });
        $firstCampusId = $km3Campus?->id ?? Campus::orderBy('id')->value('id') ?? 1;
        $km7CampusId = $km7Campus?->id ?? Campus::where('id', '!=', $firstCampusId)->value('id') ?? 2;

        $siswaBaruId = StudentCategory::where('name', 'like', '%baru%')->value('id')
            ?? StudentCategory::where('name', 'Siswa Baru')->value('id')
            ?? 1;
        $pindahanId = StudentCategory::where('name', 'like', '%pindah%')->value('id')
            ?? StudentCategory::where('name', 'Pindahan')->value('id')
            ?? 2;

        $success = 0; $failed = 0; $errors = []; $created = [];
        $row = 1;
        $headerCount = count($header);
        while (($cells = fgetcsv($handle)) !== false) {
            $row++;
            if (!array_filter($cells, fn($c) => trim((string)$c) !== '')) continue;
            
            // Pad or slice cells to exactly match header length safely
            if (count($cells) < $headerCount) {
                $cells = array_pad($cells, $headerCount, null);
            } elseif (count($cells) > $headerCount) {
                $cells = array_slice($cells, 0, $headerCount);
            }
            $data = array_combine($header, $cells);
            try {
                $rawYear = trim((string)($data['academic_year_name'] ?? ''));

                // Deteksi jika tahun ajaran lampau (sebelum tahun ajaran aktif) -> lewati, tidak perlu masuk!
                if (!empty($rawYear) && preg_match('/^(\d{4})/', $rawYear, $ym)) {
                    if ((int)$ym[1] < $activeStartYear) {
                        $errors[] = "Baris {$row}: Dilewati — Tahun ajaran lampau '{$rawYear}' tidak dimasukkan.";
                        continue;
                    }
                }

                $yearId = $yearMap[$rawYear] ?? null;
                $gradeId = $gradeMap[trim($data['grade_code'] ?? '')] ?? null;
                if (!$yearId) throw new \RuntimeException("Tahun ajaran '{$rawYear}' tidak ditemukan");
                if (!$gradeId) throw new \RuntimeException("Kode grade '" . ($data['grade_code'] ?? '') . "' tidak ditemukan");
                if ($allowedGradeIds !== null && !in_array($gradeId, $allowedGradeIds)) {
                    throw new \RuntimeException("Anda tidak memiliki hak akses untuk import jenjang '" . ($data['grade_code'] ?? '') . "'");
                }

                // Baca kampus dari berbagai kemungkinan nama kolom CSV
                $rawCampus = strtolower(trim((string)(
                    $data['campus_name'] 
                    ?? $data['campus'] 
                    ?? $data['kampus'] 
                    ?? $data['nama_kampus'] 
                    ?? $data['lokasi'] 
                    ?? $data['lokasi_kampus'] 
                    ?? $data['cabang'] 
                    ?? $data['pilihan_kampus'] 
                    ?? $data['kampus_id'] 
                    ?? $data['campus_id'] 
                    ?? ''
                )));

                if ($rawCampus === '') {
                    $campusId = $firstCampusId;
                } elseif ($rawCampus === '7' || $rawCampus === (string)$km7CampusId || str_contains($rawCampus, '7') || str_contains($rawCampus, 'sukarela')) {
                    $campusId = $km7CampusId;
                } elseif ($rawCampus === '3' || $rawCampus === (string)$firstCampusId || str_contains($rawCampus, '3') || str_contains($rawCampus, 'sudirman') || str_contains($rawCampus, 'utama')) {
                    $campusId = $firstCampusId;
                } else {
                    $matchedCampus = $campuses->first(function ($c) use ($rawCampus) {
                        $cName = strtolower(trim($c->name));
                        $cAddr = strtolower(trim($c->address ?? ''));
                        return $cName === $rawCampus 
                            || $cAddr === $rawCampus 
                            || str_contains($cName, $rawCampus) 
                            || str_contains($rawCampus, $cName);
                    });
                    $campusId = $matchedCampus?->id ?? $firstCampusId;
                }

                // Baca kategori murid dari berbagai kemungkinan alias kolom
                $rawCat = strtolower(trim((string)(
                    $data['kategori_murid'] 
                    ?? $data['category_name'] 
                    ?? $data['kategori'] 
                    ?? $data['kategori_siswa'] 
                    ?? $data['category'] 
                    ?? $data['student_category'] 
                    ?? ''
                )));

                if ($rawCat === '') {
                    $catId = $siswaBaruId;
                } elseif (str_contains($rawCat, 'pindah') || $rawCat === '2') {
                    $catId = $pindahanId;
                } elseif (str_contains($rawCat, 'baru') || $rawCat === '1') {
                    $catId = $siswaBaruId;
                } else {
                    $matchedId = null;
                    foreach ($catMap as $catName => $id) {
                        if (strtolower(trim($catName)) === $rawCat) {
                            $matchedId = $id;
                            break;
                        }
                    }
                    $catId = $matchedId ?? $siswaBaruId;
                }

                $rawRegisteredAt = trim((string)($data['date_creat'] ?? ($data['created_at'] ?? '')));
                $registeredAt = $this->resolveRegisteredAt($rawRegisteredAt);

                $payload = [
                    'academic_year_id' => $yearId,
                    'grade_id' => $gradeId,
                    'campus_id' => $campusId,
                    'student_category_id' => $catId,
                    'full_name' => trim($data['full_name'] ?? ''),
                    'nickname' => trim($data['nickname'] ?? '') ?: trim($data['full_name'] ?? ''),
                    'gender' => strtoupper(substr(trim($data['gender'] ?? 'L'), 0, 1)),
                    'nisn' => $data['nisn'] ?? null,
                    'class' => $data['class'] ?? null,
                    'birth_place' => trim($data['birth_place'] ?? ''),
                    'birth_date' => $this->resolveBirthDate($data['birth_date'] ?? ''),
                    'family_status' => trim($data['family_status'] ?? 'Anak Kandung'),
                    'child_order' => (int)($data['child_order'] ?? 1),
                    'address' => trim($data['address'] ?? '-'),
                    'phone' => trim($data['phone'] ?? '-'),
                    'previous_school' => $data['previous_school'] ?? null,
                    'father_name' => trim($data['father_name'] ?? ''),
                    'mother_name' => trim($data['mother_name'] ?? ''),
                    'grandfather_name' => trim($data['grandfather_name'] ?? ''),
                    'father_job' => $data['father_job'] ?? null,
                    'mother_job' => $data['mother_job'] ?? null,
                    'father_phone' => $data['father_phone'] ?? null,
                    'mother_phone' => $data['mother_phone'] ?? null,
                    'registered_at' => $registeredAt,
                ];

                foreach (['full_name', 'birth_place', 'birth_date', 'father_name', 'mother_name', 'grandfather_name'] as $req) {
                    if (empty($payload[$req])) throw new \RuntimeException("Kolom wajib '{$req}' kosong");
                }
                if (!in_array($payload['gender'], ['L', 'P'])) $payload['gender'] = 'L';

                // Izinkan data pendaftar lama masuk meskipun belum cukup umur (diberi status & notice "Belum Cukup Umur")
                $result = $this->service->register($payload, $adminId, allowUnderage: true);
                if ($result['status'] === 'duplicate') {
                    $reg = $result['registration'];
                    $oldNumber = $reg->registration_number;

                    // Ganti dan perbarui seluruh data calon murid dengan data baris terakhir (terbaru)
                    $reg->full_name = $payload['full_name'];
                    $reg->nickname = $payload['nickname'];
                    $reg->gender = $payload['gender'];
                    $reg->nisn = $payload['nisn'] ?? $reg->nisn;
                    $reg->class = $payload['class'] ?? $reg->class;
                    $reg->birth_place = $payload['birth_place'];
                    $reg->birth_date = !empty($payload['birth_date']) ? \Illuminate\Support\Carbon::parse($payload['birth_date']) : null;
                    $reg->family_status = $payload['family_status'];
                    $reg->child_order = $payload['child_order'];
                    $reg->address = $payload['address'];
                    $reg->phone = $payload['phone'];
                    $reg->previous_school = $payload['previous_school'] ?? $reg->previous_school;
                    $reg->father_name = $payload['father_name'];
                    $reg->mother_name = $payload['mother_name'];
                    $reg->grandfather_name = $payload['grandfather_name'];
                    $reg->father_job = $payload['father_job'] ?? $reg->father_job;
                    $reg->mother_job = $payload['mother_job'] ?? $reg->mother_job;
                    $reg->father_phone = $payload['father_phone'] ?? $reg->father_phone;
                    $reg->mother_phone = $payload['mother_phone'] ?? $reg->mother_phone;
                    $reg->student_category_id = $catId;

                    if (!empty($payload['registered_at'])) {
                        $reg->registered_at = \Illuminate\Support\Carbon::parse($payload['registered_at']);
                    }

                    // Hitung ulang validasi usia berdasarkan data baris terakhir
                    $yearObj = AcademicYear::find($yearId);
                    $gradeObj = Grade::with('ageRule')->find($gradeId);
                    if ($yearObj && $gradeObj) {
                        $ageResult = $this->ageService->evaluate($payload['birth_date'], $yearObj, $gradeObj);
                        $reg->age_years = $ageResult['age_years'];
                        $reg->age_months = $ageResult['age_months'];
                        $reg->age_days = $ageResult['age_days'];
                        $reg->age_reference_date = !empty($ageResult['reference_date']) ? \Illuminate\Support\Carbon::parse($ageResult['reference_date']) : null;
                        $reg->age_validation_status = $ageResult['is_eligible'] ? 'Memenuhi' : 'Belum Cukup Umur';
                    }

                    // Jika kampus di baris terakhir berbeda, sesuaikan kampus dan nomor pendaftarannya
                    if ($reg->campus_id !== $campusId) {
                        $reg->campus_id = $campusId;
                        $newRegNumber = $this->numberService->next($yearId, $gradeId, $campusId);
                        $reg->registration_number = $newRegNumber;
                        $targetCampusName = $campuses->find($campusId)?->name ?? "ID {$campusId}";
                        $info = "Diperbarui ke baris terakhir & kampus dipindah ke {$targetCampusName} (Nomor baru: {$newRegNumber})";
                    } else {
                        $info = "Diperbarui dengan data baris terakhir";
                    }

                    $reg->save();
                    $success++;
                    $created[] = "{$reg->registration_number} ({$info}: {$reg->full_name})";
                } else {
                    $reg = $result['registration'];
                    $success++;
                    $created[] = $reg->registration_number;
                    if ($reg->age_validation_status === 'Belum Cukup Umur') {
                        $errors[] = "Baris {$row} [PERHATIAN]: {$reg->registration_number} ({$reg->full_name}) berhasil disimpan, namun tercatat Belum Cukup Umur.";
                    }
                }
            } catch (\Throwable $e) {
                $errors[] = "Baris {$row}: " . $e->getMessage();
                $failed++;
            }
        }
        fclose($handle);
        return ['success' => $success, 'failed' => $failed, 'errors' => $errors, 'created' => $created];
    }

    private function resolveRegisteredAt(?string $raw): string
    {
        $raw = trim((string)$raw);
        $isZeroOrInvalid = empty($raw) 
            || str_starts_with($raw, '0000') 
            || $raw === '0' 
            || str_contains($raw, '0000-00-00')
            || str_starts_with($raw, '-');

        if (!$isZeroOrInvalid) {
            try {
                $parsed = \Carbon\Carbon::parse($raw);
                if ($parsed->year >= 2015 && $parsed->year <= 2035) {
                    return $parsed->toDateTimeString();
                }
            } catch (\Throwable) {
                // falls through
            }
        }

        // Tanggal default untuk pendaftar lama awal sistem: 2021-09-28 dengan jam acak
        $h = sprintf('%02d', rand(4, 17));
        $m = sprintf('%02d', rand(0, 59));
        $s = sprintf('%02d', rand(0, 59));
        return "2021-09-28 {$h}:{$m}:{$s}";
    }

    private function resolveBirthDate(?string $raw): string
    {
        $raw = trim((string)$raw);
        if (empty($raw) || str_starts_with($raw, '0000') || str_starts_with($raw, '-')) {
            return '';
        }
        try {
            $parsed = \Carbon\Carbon::parse($raw);
            if ($parsed->year >= 1990 && $parsed->year <= 2030) {
                return $parsed->format('Y-m-d');
            }
        } catch (\Throwable) {
            // falls through
        }
        return $raw;
    }
}
