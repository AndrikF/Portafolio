<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $highlightedProjects = Project::where('is_highlighted', true)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $primarySkills = Skill::where('is_primary', true)
            ->orderBy('category')
            ->orderByDesc('level')
            ->get();

        return view('portfolio.index', [
            'projects' => $highlightedProjects,
            'skills' => $primarySkills,
        ]);
    }

    public function projects()
    {
        $projects = Project::orderBy('sort_order')->get();

        return view('portfolio.projects', compact('projects'));
    }

    public function skills()
    {
        $skills = Skill::orderBy('category')->orderByDesc('level')->get();

        return view('portfolio.skills', compact('skills'));
    }

    public function contact()
    {
        return view('portfolio.contact');
    }
}
