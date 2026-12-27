<?php

namespace App\Http\Controllers;

use App\Models\SitePage;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(SitePage $page): View
    {
        abort_unless($page->is_active, 404);

        $footerLinks = SitePage::footerLinks();

        return view('storefront.page', [
            'page' => $page,
            'footerLinks' => $footerLinks,
        ]);
    }
}
