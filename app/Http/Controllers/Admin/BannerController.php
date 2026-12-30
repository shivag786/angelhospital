<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.banners.form', ['banner' => new Banner([
            'is_active' => true,
            'image_position' => 'center',
            'sort_order' => Banner::max('sort_order') + 1,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Banner::create($this->validated($request));

        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $oldImage = $banner->image;
        $banner->update($this->validated($request, $banner));

        if ($banner->image !== $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();
        Storage::disk('public')->delete($banner->image);

        return back()->with('success', 'Banner deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Banner $banner = null): array
    {
        $data = $request->validate([
            'image' => [$banner ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_position' => ['required', Rule::in(Banner::IMAGE_POSITIONS)],
            'title' => ['nullable', 'string', 'max:120'],
            'badge_text' => ['nullable', 'string', 'max:80'],
            'badge_highlight' => ['nullable', 'string', 'max:40'],
            'link_url' => ['nullable', 'string', 'max:255', 'regex:~^(https?://|/(?!/)|tel:)~i'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ], [
            'link_url.regex' => 'The link must start with https://, / or tel:',
        ]);

        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('banners', 'public');
        }
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
