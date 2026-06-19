<?php
namespace App\Repositories;
use App\Models\Student;

class StudentRepository
{
    public function findActiveStudents()
    {
        return Student::where('status', 'active')->get();
    }

    public function findStudentById($id)
    {
        return Student::findOrFail($id);
    }
    
    public function createStudent(array $data)
    {
        return Student::create($data);
    }

    public function updateStudent($id, array $data)
    {
        $student = $this->findStudentById($id);
        $student->update($data);
        return $student;
    }
    public function deleteStudent($id)
    {
        $student = $this->findStudentById($id);
        return $student->delete();
    }
}