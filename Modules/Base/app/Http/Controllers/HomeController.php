<?php

namespace Modules\Base\Http\Controllers;

use App\Http\Controllers\Controller;
use Cache;
use Inertia\Inertia;
use Modules\Base\Models\Faq;
use Modules\Cms\Models\Blog;
use Modules\Base\Models\Client;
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

        $clients = Cache::rememberForever('clients_home', function () {
            return Client::latest()->take(20)->get(['id', 'image', 'name', 'link', 'created_at']);
        });

        $faqs = Cache::rememberForever('faqs_home', function () {
            return Faq::orderBy('rank')->latest()->take(6)->get(['id', 'question', 'answer', 'rank']);
        });

        return Inertia::render('Base::Index', [
            'posts'    => $posts,
            'services' => $services,
            'slides'   => $slides,
            'clients'  => $clients,
            'faqs'     => $faqs,
        ]);
    }
}
