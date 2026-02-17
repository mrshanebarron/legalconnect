<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $stats = ['advocates' => '12,400+', 'cases_resolved' => '48,000+', 'cities' => '180+', 'success_rate' => '94%'];
        $practiceAreas = ['Criminal Law','Civil Law','Family Law','Corporate Law','Tax Law','Property Law','Labour Law','Consumer Law','Intellectual Property','Constitutional Law','Banking Law','Cyber Law'];
        $cities = ['Mumbai','Delhi','Bangalore','Chennai','Hyderabad','Kolkata','Pune','Ahmedabad','Jaipur','Lucknow','Chandigarh','Kochi'];
        return view('pages.home', compact('stats', 'practiceAreas', 'cities'));
    }

    public function howItWorks() { return view('pages.how-it-works'); }
    public function pricing() { return view('pages.pricing'); }
    public function about() { return view('pages.about'); }
}
