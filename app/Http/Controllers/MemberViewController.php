<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MemberViewController extends Controller
{
    public function start(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdministratorAccount(), 403);
        $request->session()->put('member_view_user_id', $request->user()->getAuthIdentifier());

        return redirect()->route('dashboard');
    }

    public function stop(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdministratorAccount(), 403);
        $request->session()->forget('member_view_user_id');

        return redirect()->route('dashboard');
    }
}
