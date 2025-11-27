<?php

namespace Modules\Cms\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Modules\Base\Support\Meta;
use Modules\Cms\Models\Page;

class PageController extends Controller {

    public function view($slug) {
        $page = Page::published()->where('slug', $slug)->firstOrFail();
        if (!session()->has('page') || session('page') !== $page->id) {
            $page->visits++;
            $page->save();
            session()->put('page', $page->id);
        }

        $meta = (new Meta())
            ->title($page->title)
            ->description($page->description)
            ->ogImage($page->image_link)
            ->twitterImage($page->image_link)
            ->toArray();

        return $this->inertia('Cms::PageShow', [
            'custom_page' => $page,
            'banner' => $page->image_link,
        ], $meta);
    }

    public function about_us() {

        return $this->inertia('Cms::AboutUs');
    }
}
