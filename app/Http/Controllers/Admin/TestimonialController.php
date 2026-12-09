<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        return view('admin.testimonials', [
            'testimonials' => Testimonial::orderBy('is_approved')->latest()->paginate(15),
        ]);
    }

    public function store(Request $request)
    {
        Testimonial::create($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:60'],
            'treatment' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]) + ['is_approved' => true]);

        return back()->with('success', 'Testimonial added.');
    }

    public function toggle(Testimonial $testimonial)
    {
        $testimonial->update(['is_approved' => ! $testimonial->is_approved]);

        return back()->with('success', $testimonial->is_approved ? 'Testimonial published.' : 'Testimonial hidden.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted.');
    }
}
