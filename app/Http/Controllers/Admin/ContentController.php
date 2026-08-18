<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    /**
     * CMS Content & Page Editor
     */
    public function index(): View
    {
        $contents = PageContent::all();
        return view('admin.content.index', compact('contents'));
    }

    /**
     * Update CMS Content Item
     */
    public function update(Request $request, int $id)
    {
        $content = PageContent::findOrFail($id);

        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'content_en' => 'nullable|string',
            'content_ar' => 'nullable|string',
        ]);

        $content->update($validated);

        return redirect()->back()->with('success', "Content for [{$content->key}] updated.");
    }
}
