<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    /**
     * Display a listing of the parents.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $classId = $request->input('class_id');

        $query = Student::with('classRoom')
            ->where(function($q) {
                $q->whereNotNull('parent_name')->orWhereNotNull('parent_phone');
            });

        // If search is provided
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('parent_name', 'like', "%{$search}%")
                  ->orWhere('parent_phone', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }

        // If class filter is provided
        if ($classId) {
            $query->where('class_id', $classId);
        }

        $students = $query->orderBy('parent_name')->get();
        $classes = \App\Models\ClassRoom::orderBy('grade')->orderBy('name')->get();

        if ($request->ajax()) {
            return view('parents.partials.list', compact('students'))->render();
        }

        return view('parents.index', compact('students', 'classes', 'search', 'classId'));
    }
}
