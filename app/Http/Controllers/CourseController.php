<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('active', 1)->orderBy('title')->get();

        return view('courses', ['courses' => $courses]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:3',
            'description' => 'required',
        ]);

        $validated['active'] = $request->boolean('active');

        Course::create($validated);

        return redirect('/')->with('success', 'Cursus succesvol toegevoegd!');
    }
}
