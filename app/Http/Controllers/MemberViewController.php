<?php

namespace App\Http\Controllers;

use App\Models\CommunityForm;
use App\Models\FormAttachment;
use App\Models\PrayerRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class MemberViewController extends Controller
{
    public function start(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdministratorAccount(), 403);
        $request->session()->put('member_view_user_id', $request->user()->getAuthIdentifier());

        return redirect($this->destination($request));
    }

    public function stop(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdministratorAccount(), 403);
        $request->session()->forget('member_view_user_id');

        return redirect($this->destination($request));
    }

    private function destination(Request $request): string
    {
        $fallback = route('dashboard', absolute: false);
        $target = $request->input('return_to');
        if (! is_string($target) || strlen($target) > 4096 || ! str_starts_with($target, '/')
            || str_starts_with(rawurldecode($target), '//')
            || preg_match('/[\x00-\x1F\x7F\\\\]/', rawurldecode($target))) {
            return $fallback;
        }
        $parts = parse_url($target);
        if ($parts === false || isset($parts['host']) || isset($parts['scheme'])) {
            return $fallback;
        }
        $path = $parts['path'] ?? '/';
        if ($path === '/formularios' || str_starts_with($path, '/formularios/')) {
            $path = '/atividades'.substr($path, strlen('/formularios'));
            $target = $path.(isset($parts['query']) ? '?'.$parts['query'] : '').(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
        }
        try {
            $route = app('router')->getRoutes()->match(Request::create($path, 'GET'));
        } catch (NotFoundHttpException|MethodNotAllowedHttpException) {
            return $fallback;
        }
        $name = $route->getName() ?? '';
        $user = $request->user();
        if (in_array($name, ['dashboard', 'profile.edit', 'announcements.index', 'membros.index', 'prayers.index', 'prayers.create', 'files.index', 'files.create', 'files.show', 'forms.index'], true)) {
            return $target;
        }
        if (in_array($name, ['wall.index', 'calendar.index'], true)) {
            return $target;
        }
        if (str_starts_with($name, 'wall.')) {
            if ($user->canManageContent()) {
                return $target;
            }
            $post = \App\Models\Announcement::find($route->parameter('announcement'));
            return $name === 'wall.show' && $post?->published_at && $post->published_at->lte(now()) ? $target : route('wall.index', absolute: false);
        }
        if (str_starts_with($name, 'membros.')) {
            return $user->canManageContent() && $name !== 'membros.photo' ? $target : route('membros.index', absolute: false);
        }
        if (str_starts_with($name, 'announcements.')) {
            return $user->canManageContent() ? $target : route('announcements.index', absolute: false);
        }
        if (str_starts_with($name, 'users.')) {
            return $user->isAdministrator() ? $target : route('profile.edit', absolute: false);
        }
        if (str_starts_with($name, 'prayers.')) {
            if ($name === 'prayers.received' || str_starts_with($name, 'prayers.received.')) {
                if ($user->canManageContent()) {
                    return $name === 'prayers.received' ? $target : route('prayers.received', absolute: false);
                }
                parse_str($parts['query'] ?? '', $filters);
                $status = $filters['status'] ?? 'todos';
                return route('prayers.index', ['status' => in_array($status, ['todos', 'em_oracao', 'respondido'], true) ? $status : 'todos'], absolute: false);
            }
            $prayer = $name === 'prayers.edit' ? PrayerRequest::find($route->parameter('prayer')) : null;
            return $prayer?->canBeEditedBy($user) ? $target : route('prayers.index', absolute: false);
        }
        if (str_starts_with($name, 'files.')) {
            return route('files.show', ['file' => $route->parameter('file')], absolute: false);
        }
        if (str_starts_with($name, 'forms.')) {
            $index = route('forms.index', absolute: false);
            if ($name === 'forms.create') {
                return $user->canManageContent() ? $target : $index;
            }
            if ($route->parameter('attachment')) {
                $attachment = FormAttachment::with('form', 'response')->find($route->parameter('attachment'));
                if ($attachment?->canBeViewedBy($user)) {
                    return $name === 'forms.attachment' ? $target : route('forms.attachment', $attachment, absolute: false);
                }
                return $attachment?->form?->canBeViewedBy($user) ? route('forms.show', $attachment->form, absolute: false) : $index;
            }
            $form = CommunityForm::find($route->parameter('form'));
            if (! $form?->canBeViewedBy($user)) {
                return $index;
            }
            if ($name === 'forms.export') {
                return route($user->canManageContent() ? 'forms.responses' : 'forms.show', $form, absolute: false);
            }
            return $name === 'forms.show' || $user->canManageContent() ? $target : route('forms.show', $form, absolute: false);
        }

        return $fallback;
    }
}
