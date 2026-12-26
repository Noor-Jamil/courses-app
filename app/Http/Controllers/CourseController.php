<?php

namespace App\Http\Controllers;

class CourseController extends Controller
{
    private function courses()
    {
       
        return [
            ['id' => 1, 'name' => 'أساسيات HTML', 'instructor' => 'أحمد', 'price' => 30],
            ['id' => 2, 'name' => 'تصميم CSS', 'instructor' => 'سارة', 'price' => 45],
            ['id' => 3, 'name' => 'برمجة JavaScript', 'instructor' => 'محمد', 'price' => 70],
            ['id' => 4, 'name' => 'أساسيات PHP', 'instructor' => 'ليلى', 'price' => 60],
            ['id' => 5, 'name' => 'إطار Laravel', 'instructor' => 'خالد', 'price' => 90],
        ];
    }
   

    public function index()
    {
        $courses = $this->courses();

        return view('courses.index', compact('courses'));
    }

    public function show(string $id)
    {
        $course = collect($this->courses())->firstWhere('id', (int) $id);

        if (! $course) {
            abort(404);
        }

        return view('courses.show', compact('course'));
    }
}
