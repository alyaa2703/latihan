<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Project;
use App\Models\Kontak;

class AdminController extends Controller
{
    public function dashboard()
    {
        $skillsCount = Skill::count();
        $projectsCount = Project::count();
        $kontaksCount = Kontak::count();
        
        $recentProjects = Project::latest()->take(5)->get();
        $recentSkills = Skill::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'skillsCount',
            'projectsCount',
            'kontaksCount',
            'recentProjects',
            'recentSkills'
        ));
    }
}
