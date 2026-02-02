<?php

namespace Modules\Project\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Modules\Base\Models\Client;
use Modules\Base\Models\Seo;
use Modules\Base\Models\Settings;
use Modules\Project\Models\Project;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::where('status', 'Published')
            ->with('service')
            ->latest()
            ->paginate(12)
            ->through(function (Project $project) {
                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'slug' => $project->slug,
                    'image_link' => $project->image_link,
                    'description' => $project->description,
                    'created_at' => $project->created_at->format('d M Y'),
                    'service' => $project->service ? [
                        'id' => $project->service->id,
                        'title' => $project->service->title,
                    ] : null,
                ];
            });

        $clients = Client::latest()->get()->map(function ($client) {
            return [
                'id' => $client->id,
                'name' => $client->name,
                'image_link' => $client->image ? asset('storage/'.$client->image) : null,
                'link' => $client->link,
            ];
        });

        return Inertia::render('Project::ProjectIndex', [
            'projects' => $projects,
            'clients' => $clients,
        ]);
    }

    public function show(string $slug)
    {
        $project = Project::where('status', 'Published')
            ->where('slug', $slug)
            ->with(['service', 'client'])
            ->firstOrFail();

        if (!session()->has('project_'.$project->id)) {
            $project->increment('visits');
            session()->put('project_'.$project->id, true);
        }

        $baseTitle = Seo::where('key', 'website_name')->value('value');
        $settings = Settings::pluck('value', 'key');

        $rawDescription = $project->description ?? $project->content;
        $plainDescription = Str::limit(trim(strip_tags((string) $rawDescription)), 160, '...');

        $metaImage = $project->image_link ?: $settings->get('meta_img');

        $meta = [
            'title' => $project->title.($baseTitle ? " | {$baseTitle}" : ''),
            'description' => $plainDescription,
            'robots' => 'index, follow',
            'canonical' => url()->current(),
            'og' => [
                'title' => $project->title.($baseTitle ? " | {$baseTitle}" : ''),
                'description' => $plainDescription,
                'image' => $metaImage,
            ],
            'twitter' => [
                'title' => $project->title.($baseTitle ? " | {$baseTitle}" : ''),
                'description' => $plainDescription,
                'image' => $metaImage,
            ],
        ];

        $relatedProjects = Project::where('status', 'Published')
            ->where('id', '!=', $project->id)
            ->when($project->service_id, function ($query) use ($project) {
                $query->where('service_id', $project->service_id);
            })
            ->with('client')
            ->latest()
            ->limit(3)
            ->get()
            ->map(function (Project $related) {
                return [
                    'id' => $related->id,
                    'title' => $related->title,
                    'slug' => $related->slug,
                    'image_link' => $related->image_link,
                    'description' => $related->description,
                    'delivery_date' => $related->delivery_date?->format('d M Y'),
                    'location' => $related->location,
                    'client' => $related->client ? [
                        'id' => $related->client->id,
                        'name' => $related->client->name,
                        'image_link' => $related->client->image ? asset('storage/'.$related->client->image) : null,
                        'link' => $related->client->link,
                    ] : null,
                ];
            });

        return Inertia::render('Project::ProjectShow', [
            'project' => [
                'id' => $project->id,
                'title' => $project->title,
                'slug' => $project->slug,
                'image_link' => $project->image_link,
                'slides_links' => $project->slides_links,
                'description' => $project->description,
                'content' => $project->content,
                'keywords' => $project->keywords,
                'delivery_date' => $project->delivery_date?->format('d M Y'),
                'delivery_date_raw' => $project->delivery_date?->toDateString(),
                'location' => $project->location,
                'created_at' => $project->created_at->format('d M Y'),
                'created_at_formatted' => $project->created_at->format('d M Y'),
                'service' => $project->service ? [
                    'id' => $project->service->id,
                    'title' => $project->service->title,
                    'slug' => $project->service->slug,
                ] : null,
                'client' => $project->client ? [
                    'id' => $project->client->id,
                    'name' => $project->client->name,
                    'image_link' => $project->client->image ? asset('storage/'.$project->client->image) : null,
                    'link' => $project->client->link,
                ] : null,
            ],
            'relatedProjects' => $relatedProjects,
            'meta' => $meta,
        ]);
    }
}
