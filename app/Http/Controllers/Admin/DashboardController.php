<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Equipment;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'articleCount' => Article::count(),
            'equipmentCount' => Equipment::count(),
            'projectCount' => Project::count(),
            'profile' => CompanyProfile::first(),
            'latestArticles' => Article::latest('published_at')->take(5)->get(),
        ]);
    }
}
