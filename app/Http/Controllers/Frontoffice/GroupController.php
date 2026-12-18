<?php

namespace App\Http\Controllers\Frontoffice;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\Group;

class GroupController extends Controller
{
    public function show($slug)
    {
        if (in_array($slug, ['gls-online', 'online'], true)) {
            return redirect()->route('front.online-courses');
        }

        $site = Site::where('slug', $slug)->first();

        // Legacy centre URLs without the "gls-" prefix (/fr/sites/rabat) were linked from the
        // footer until 2026-10 and still 404. Send them permanently to the live centre page.
        if (! $site) {
            abort_if(str_starts_with($slug, 'gls-') || ! Site::where('slug', "gls-{$slug}")->exists(), 404);

            return redirect()->to(
                \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl(route('front.sites.show', "gls-{$slug}")),
                301
            );
        }

        $view = str_replace('gls-', '', $slug);

        $groups = Group::with('teacher')
            ->where('site_id', $site->id)
            ->orderBy('status')
            ->orderBy('level')
            ->get()
            ->groupBy('period_label');

        $applyGroups = Group::query()
            ->where('site_id', $site->id)
            ->where('status', 'active')
            ->orderBy('level')
            ->orderBy('period_label')
            ->get();

        $selectedGroupId = request()->query('group');

        if (!view()->exists("frontoffice.sites.$view")) {
            abort(404);
        }

        return view("frontoffice.sites.$view", compact(
            'site',
            'groups',
            'applyGroups',
            'selectedGroupId'
        ));
    }
}
