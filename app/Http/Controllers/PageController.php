<?php

namespace App\Http\Controllers;
use App\Models\Project;
use App\Models\Service;

class PageController extends Controller
{
    public function home()
    {
        $projects = Project::latest()->take(6)->get();
        $services = Service::all();

        return view('pages.home', compact('projects', 'services'));
    }

    public function services()
    {
        $services = Service::all();
        return view('pages.services', compact('services'));
    }

    public function portfolio()
    {
        $projects = Project::latest()->get();
        return view('pages.portfolio', compact('projects'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
