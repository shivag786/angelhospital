<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Article;
use App\Models\Banner;
use App\Models\Experience;
use App\Models\Faq;
use App\Models\Speciality;
use App\Models\Testimonial;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'banners' => Banner::active()->get(),
            'specialities' => Speciality::active()->get(),
            'testimonials' => Testimonial::approved()->take(9)->get(),
            'faqs' => Faq::orderBy('sort_order')->take(5)->get(),
            'timeline' => Experience::where('type', 'work')->orderBy('sort_order')->get(),
            'articles' => Article::published()->take(3)->get(),
        ]);
    }

    public function aboutHospital()
    {
        return view('pages.about-hospital');
    }

    public function about()
    {
        $experiences = Experience::orderBy('sort_order')->get()->groupBy('type');

        return view('pages.about', [
            'work' => $experiences->get('work', collect()),
            'education' => $experiences->get('education', collect()),
            'training' => $experiences->get('training', collect()),
            'specialities' => Speciality::active()->get(),
        ]);
    }

    public function specialities()
    {
        return view('pages.specialities', ['specialities' => Speciality::active()->get()]);
    }

    public function speciality(Speciality $speciality)
    {
        abort_unless($speciality->is_active, 404);

        $all = Speciality::active()->get();

        return view('pages.speciality', [
            'speciality' => $speciality,
            'specialities' => $all,
            'others' => $all->where('id', '!=', $speciality->id)->take(6),
            'articles' => $speciality->articles()->published()->take(3)->get(),
        ]);
    }

    public function appointment()
    {
        return view('pages.appointment', [
            'specialities' => Speciality::active()->get(),
            'slots' => Appointment::TIME_SLOTS,
        ]);
    }

    public function testimonials()
    {
        return view('pages.testimonials', ['testimonials' => Testimonial::approved()->paginate(9)]);
    }

    public function patientGuide()
    {
        return view('pages.patient-guide', ['articles' => Article::published()->where('category', 'Patient Care')->take(3)->get()]);
    }

    public function contact()
    {
        return view('pages.contact', ['faqs' => Faq::orderBy('sort_order')->get()]);
    }
}
