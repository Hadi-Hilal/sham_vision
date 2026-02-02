<?php

namespace Modules\Base\Http\Controllers;

use App\Http\Controllers\Controller;
use Cache;
use Inertia\Inertia;
use Modules\Base\Models\Faq;
use Modules\Cms\Models\Blog;
use Modules\Base\Models\Client;
use Modules\Project\Models\Project;
use Modules\Services\Models\Service;
use Modules\Slides\Models\Slide;
use Modules\Testimonial\Models\Testimonial;
use Modules\Testimonial\Enums\TestimonialStatus;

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

            $testimonials = Testimonial::where('status', TestimonialStatus::APPROVED)
                    ->latest()
                    ->take(6)
                    ->get(['id', 'name', 'position', 'url', 'avatar', 'quote', 'status', 'rating', 'created_at']);



        if (class_exists(\Modules\Project\Models\Project::class)) {
            $projects = Project::where('status', 'Published')
                ->latest()
                ->take(6)
                ->get()
                ->map(function ($project) {
                    return [
                        'id' => $project->id,
                        'title' => $project->title,
                        'slug' => $project->slug,
                        'image_link' => $project->image_link,
                    ];
                });
        } else {
            $projects = collect();
        }

        return Inertia::render('Base::Index', [
            'posts'    => $posts,
            'services' => $services,
            'slides'   => $slides,
            'clients'  => $clients,
            'faqs'     => $faqs,
            'testimonials' => $testimonials,
            'projects' => $projects,
        ]);
    }
}
