<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EnrollmentService;
use App\Repositories\StudentRepository;
use App\DTOs\StudentDTO;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(
        private EnrollmentService $enrollmentService,
        private StudentRepository $studentRepo
    ) {}
    // 1. READ
    public function index()
    {
        $students = $this->studentRepo->findActiveStudents();
        return response()->json([
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => $students
        ], 200);
    }

    // 2. CREATE
    public function store(Request $request)
    {
    try {
        $studentDto = new StudentDTO(
        nama: $request->input('nama'),
        nim: $request->input('nim')
    );

    $student = $this->enrollmentService->enroll($studentDto);

    return response()->json([
        'status' => 'success',
        'message' => 'Student enrolled successfully',
        'data' => $student
    ], 201);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()],
        400);
    }
    }
    // 3. UPDATE
    public function update(Request $request, $id)
    {
        try {
            $studentDto = new StudentDTO(
            nama: $request->input('nama'),
            nim: $request->input('nim'),
            status: $request->input('status', 'active')
            );

            $student = $this->enrollmentService->updateStudentData($id, $studentDto);

            return response()->json([
                'status' => 'success',
                'message' => 'Student data updated successfully',
                'data' => $student
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()],
            400);
        }
    }
    // 4. DELETE
    public function destroy($id)
    {
        try {
            $this->enrollmentService->removeStudent($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Student data deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()],
            400);
        }
    }
}
