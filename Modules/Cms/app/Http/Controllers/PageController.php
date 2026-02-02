<?php

namespace Modules\Cms\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Modules\Base\Support\Meta;
use Modules\Base\Models\Client;
use Modules\Base\Models\ClientCategory;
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

    public function our_clients() {
        $clients = Client::orderBy('created_at', 'desc')
            ->get(['id', 'image', 'name', 'link', 'client_category_id']);

        $clientCategories = ClientCategory::orderBy('name->'.app()->getLocale())
            ->get(['id', 'name']);

        $meta = (new Meta())
            ->title('Our Clients')
            ->description('A selection of partners and brands who trust Sham Vision with their advertising and printing needs.')
            ->toArray();

        return $this->inertia('Cms::OurClients', [
            'clients' => $clients,
            'client_categories' => $clientCategories,
        ], $meta);
    }
}
