<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Admin can view students list.
     */
    public function test_admin_can_view_students_list(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('students.index'));

        $response->assertStatus(200);
    }

    /**
     * Admin can view create student form.
     */
    public function test_admin_can_view_create_student_form(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('students.create'));

        $response->assertStatus(200);
    }

    /**
     * Admin can create a student.
     */
    public function test_admin_can_create_student(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $studentData = [
            'student_id' => 'STU001',
            'first_name' => 'Rahul',
            'last_name' => 'Kumar',
            'email' => 'rahul@example.com',
            'phone' => '9876543210',
            'gender' => 'male',
            'date_of_birth' => '2003-05-10',
            'admission_date' => '2026-08-27',
            'course' => 'B.Tech',
            'address' => 'Noida',
            'city' => 'Noida',
            'state' => 'Uttar Pradesh',
            'pincode' => '201301',
            'status' => 'active',
        ];

        $response = $this->actingAs($admin)
            ->post(route('students.store'), $studentData);

        $response->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'student_id' => 'STU001',
            'first_name' => 'Rahul',
            'last_name' => 'Kumar',
            'email' => 'rahul@example.com',
        ]);
    }

    /**
     * Student validation works.
     */
    public function test_student_validation_works(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('students.store'), []);

        $response->assertSessionHasErrors([
            'student_id',
            'first_name',
            'last_name',
            'email',
            'admission_date',
        ]);
    }

    /**
     * Admin can update a student.
     */
    public function test_admin_can_update_student(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $student = Student::factory()->create([
            'student_id' => 'STU001',
            'email' => 'old@example.com',
        ]);

        $updatedData = [
            'student_id' => 'STU001',
            'first_name' => 'Amit',
            'last_name' => 'Sharma',
            'email' => 'amit@example.com',
            'phone' => '9876543211',
            'gender' => 'male',
            'admission_date' => '2026-08-27',
            'course' => 'BCA',
            'status' => 'active',
        ];

        $response = $this->actingAs($admin)
            ->put(route('students.update', $student), $updatedData);

        $response->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'first_name' => 'Amit',
            'last_name' => 'Sharma',
            'email' => 'amit@example.com',
        ]);
    }

    /**
     * Admin can delete a student.
     */
    public function test_admin_can_delete_student(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $student = Student::factory()->create();

        $response = $this->actingAs($admin)
            ->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }

    /**
     * Non-admin users cannot access student management.
     */
    public function test_non_admin_cannot_access_student_management(): void
    {
        $teacher = User::factory()->create([
            'role' => 'teacher',
        ]);

        $response = $this->actingAs($teacher)
            ->get(route('students.index'));

        $response->assertStatus(403);
    }
}