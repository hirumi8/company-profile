<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\CompanyProfile;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('id')->paginate(6);
        $profile = CompanyProfile::first();

        return view('projects.index', compact('projects', 'profile'));
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);

        return view('projects.show', compact('project'));
    }
}
