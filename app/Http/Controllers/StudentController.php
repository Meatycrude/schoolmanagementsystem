<?php

use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    public function index()
    {
        return inertia('students/index');
    }
}