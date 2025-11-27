<?php

namespace Modules\Base\Http\Controllers;

use App\Http\Controllers\Controller;
use Cache;
use Inertia\Inertia;
use Modules\Cms\Models\Blog;
use Modules\Services\Models\Service;
use Modules\Slides\Models\Slide;

class HomeController extends Controller {

    public function index() {
        $posts = Cache::rememberForever('blogs', function () {
            return Blog::featured()->with('category')->latest()->get();
        });

        $services = Cache::rememberForever('services', function () {
            return Service::featured()->get();
        });

        $slides = Cache::rememberForever('slides_home', function () {
            return Slide::where('status', 'Published')
                ->orderBy('rank')
                ->latest()
                ->get();
        });
        return Inertia::render('Base::Index', [
            'posts' => $posts,
            'services' => $services,
            'slides' => $slides,
        ]);
    }
}
