<?php
namespace App\Services;
use App\Repositories\StudentRepository;
use App\DTOs\StudentDTO;
use Exception;
class EnrollmentService
{
    public function __construct(private StudentRepository $repo) {}
    public function enroll(StudentDTO $dto)
    {
        $isClassFull = false;
        if ($isClassFull) {
            throw new Exception("Proses gagal: Kuota pendaftaran sudah penuh!");
        }
        return $this->repo->createStudent($dto->toArray());
    }

    public function updateStudentData($id, StudentDTO $dto)
    {
        return $this->repo->updateStudent($id, $dto->toArray());
    }

    public function removeStudent($id)
    {
        $student = $this->repo->findStudentById($id);
        if ($student->status === 'active') {
            throw new Exception("Proses gagal: Mahasiswa dengan status aktif tidak boleh dihapus!");
        }
        return $this->repo->deleteStudent($id);
}
}