<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();

        return view('home', compact('projects'));
    }

    public function dashboard()
    {
        $projects = Project::all();

        return view('dashboard', compact('projects'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'goal' => $request->goal,
            'progress' => rand(100, 3000)
        ]);

        return redirect('/dashboard');
    }
}