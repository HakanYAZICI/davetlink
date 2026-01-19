<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoPage;
use Illuminate\Http\Request;

class SeoPageController extends Controller
{
    /**
     * List SEO managed pages.
     */
    public function index()
    {
        $pages = SeoPage::orderBy('key')->get();

        return inertia('Admin/Seo/Pages', [
            'pages' => $pages,
        ]);
    }

    /**
     * Update slug and meta data for a page.
     */
    public function update(Request $request, SeoPage $seoPage)
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:190', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:seo_pages,slug,' . $seoPage->id],
            'seo_title' => ['required', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        $seoPage->update($data);
        SeoPage::clearCache();

        return back()->with('success', 'SEO ayarları güncellendi.');
    }
}
