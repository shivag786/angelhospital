<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Speciality;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SpecialityController extends Controller
{
    public function index()
    {
        return view('admin.specialities.index', [
            'specialities' => Speciality::withCount(['appointments', 'articles'])->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.specialities.form', ['speciality' => new Speciality(['is_active' => true, 'icon' => 'fa-ribbon', 'sort_order' => Speciality::max('sort_order') + 1])]);
    }

    public function store(Request $request)
    {
        Speciality::create($this->validated($request));

        return redirect()->route('admin.specialities.index')->with('success', 'Speciality created.');
    }

    public function edit(Speciality $speciality)
    {
        return view('admin.specialities.form', compact('speciality'));
    }

    public function update(Request $request, Speciality $speciality)
    {
        $speciality->update($this->validated($request, $speciality));

        return redirect()->route('admin.specialities.index')->with('success', 'Speciality updated.');
    }

    public function destroy(Speciality $speciality)
    {
        $speciality->delete();

        return back()->with('success', 'Speciality deleted.');
    }

    private function validated(Request $request, ?Speciality $speciality = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'name_hi' => ['nullable', 'string', 'max:160'],
            'slug' => ['nullable', 'alpha_dash', 'max:150', Rule::unique('specialities', 'slug')->ignore($speciality?->id)],
            'icon' => ['required', 'string', 'max:50', 'regex:/^fa-[a-z0-9-]+$/'],
            'short_description' => ['required', 'string', 'max:300'],
            'description' => ['required', 'string'],
            'treatments' => ['nullable', 'string'],
            'symptoms' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        // Textareas: one item per line.
        $lines = fn (?string $v) => collect(preg_split('/\r?\n/', (string) $v))->map(fn ($l) => trim($l))->filter()->values()->all();

        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $data['treatments'] = $lines($data['treatments'] ?? '');
        $data['symptoms'] = $lines($data['symptoms'] ?? '');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
