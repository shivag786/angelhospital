<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        return view('admin.faqs', ['faqs' => Faq::orderBy('sort_order')->get()]);
    }

    public function store(Request $request)
    {
        Faq::create($this->validated($request) + ['sort_order' => Faq::max('sort_order') + 1]);

        return back()->with('success', 'FAQ added.');
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->validated($request) + $request->validate(['sort_order' => ['required', 'integer', 'min:0']]));

        return back()->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', 'FAQ deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:2000'],
        ]);
    }
}
