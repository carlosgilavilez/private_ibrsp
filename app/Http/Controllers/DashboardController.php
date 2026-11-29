<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Arquivo;
use App\Models\PrayerRequest;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if (! $request->user()->isAdministrator()) {
            return redirect()->route('wall.index');
        }

        return view('dashboard', [
            'announcements' => Announcement::visibleTo($request->user())->with('user')->orderByDesc('pinned')->latest('published_at')->limit(3)->get(),
            'materials' => Arquivo::latest()->limit(3)->get(),
            'memberCount' => Member::directory()->count(),
            'prayerCount' => PrayerRequest::visibleTo($request->user())->where('status', 'em_oracao')->count(),
        ]);
    }
}
