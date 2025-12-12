<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    private $course = [
        ['title' => 'Intellectual Property Course Bundle', 'price' => 3000000, 'level' => 'Intermediate', 'lessons' => 10, 'students' => 55],
        ['title' => 'Copyright Registration Course', 'price' => 2000000, 'level' => 'Beginner', 'lessons' => 4, 'students' => 32],
        ['title' => 'Export Licence Registration Course', 'price' => 1000000, 'level' => 'Beginner', 'lessons' => 3, 'students' => 18],
        ['title' => 'Business Name Post-Incorporation Services', 'price' => 2000000, 'level' => 'Intermediate', 'lessons' => 5, 'students' => 28],
        ['title' => 'Group of Company Course', 'price' => 500000, 'level' => 'Advanced', 'lessons' => 6, 'students' => 15],
        ['title' => 'Company Limited by Guarantee Course', 'price' => 500000, 'level' => 'Intermediate', 'lessons' => 4, 'students' => 12],
        ['title' => 'Business Name Substitution Course', 'price' => 150000, 'level' => 'Beginner', 'lessons' => 2, 'students' => 8],
        ['title' => 'Letter of Good Standing Course', 'price' => 245000, 'level' => 'Beginner', 'lessons' => 2, 'students' => 10],
        ['title' => 'Complete Post-Incorporation Course', 'price' => 3000000, 'level' => 'Advanced', 'lessons' => 12, 'students' => 60],
        ['title' => 'Complete Pre-Incorporation Course', 'price' => 2000000, 'level' => 'Intermediate', 'lessons' => 8, 'students' => 40],
        ['title' => 'NGO Post-Incorporation Course', 'price' => 2000000, 'level' => 'Intermediate', 'lessons' => 7, 'students' => 25],
        ['title' => 'Company Post-Incorporation Course', 'price' => 2000000, 'level' => 'Intermediate', 'lessons' => 6, 'students' => 30],
        ['title' => 'How to File Business-Name Annual Returns', 'price' => 250000, 'level' => 'Beginner', 'lessons' => 3, 'students' => 14],
        ['title' => 'Company Annual Returns Filing', 'price' => 525000, 'level' => 'Intermediate', 'lessons' => 4, 'students' => 20],
        ['title' => 'NGO Annual Returns Filing', 'price' => 750000, 'level' => 'Intermediate', 'lessons' => 4, 'students' => 16],
        ['title' => 'Trademark Registration Course', 'price' => 1000000, 'level' => 'Intermediate', 'lessons' => 5, 'students' => 22],
        ['title' => 'Complete CAC Course', 'price' => 2000000, 'level' => 'Advanced', 'lessons' => 9, 'students' => 48],
        ['title' => 'Business Name Registration Course', 'price' => 500000, 'level' => 'Beginner', 'lessons' => 3, 'students' => 35],
        ['title' => 'Business Upgrade to Company Course', 'price' => 1500000, 'level' => 'Intermediate', 'lessons' => 4, 'students' => 19],
        ['title' => 'Limited Liability Company Course', 'price' => 1500000, 'level' => 'Intermediate', 'lessons' => 5, 'students' => 27],
        ['title' => 'NGO Name Registration Course', 'price' => 1500000, 'level' => 'Intermediate', 'lessons' => 5, 'students' => 21],
    ];
    public function index()
    {
        $courses = collect($this->course)->random(6);
        return view('pages.index', compact('courses'));
    }
    public function about()
    {
        return view('pages.about');
    }
    public function contact()
    {
        return view('pages.contact');
    }
    public function courses()
    {
        $courses = $this->course;
        return view('pages.courses', compact('courses'));
    }
}
