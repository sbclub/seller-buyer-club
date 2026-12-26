<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomePageSectionRequest;
use App\Services\HomePageContentService;
use App\Support\HomePageSections;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomePageController extends Controller
{
    public function __construct(private readonly HomePageContentService $content) {}

    public function index(): View
    {
        return view('admin.home-page.index', [
            'sections' => HomePageSections::all(),
            'saved' => $this->content->saved(),
        ]);
    }

    public function edit(string $section): View
    {
        $row = $this->content->find($section);

        return view('admin.home-page.edit', [
            'section' => $section,
            'definition' => HomePageSections::all()[$section],
            'row' => $row,
            'content' => $this->content->content($section, $row),
            'imageUrl' => $this->content->imageUrl($section, $row),
        ]);
    }

    public function update(HomePageSectionRequest $request, string $section): RedirectResponse
    {
        $row = $this->content->update($section, $request->validated());
        $label = HomePageSections::all()[$section]['label'];

        return redirect()->route('admin.home-page.edit', $section)->with('status', $row->is_visible
            ? "“{$label}” saved. The change is live on the home page."
            : "“{$label}” saved. This section is hidden from the home page.");
    }

    public function reset(string $section): RedirectResponse
    {
        $this->content->reset($section);

        return redirect()->route('admin.home-page.edit', $section)
            ->with('status', '“'.HomePageSections::all()[$section]['label'].'” is back to the original text and picture.');
    }
}
