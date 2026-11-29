<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class ChurchCalendar
{
    public function entries(User $user, CarbonImmutable $from, CarbonImmutable $until): Collection
    {
        $timezone = config('community.timezone');
        $entries = Announcement::visibleTo($user)->whereNotNull('starts_at')
            ->where('starts_at', '<=', $until->setTimezone(config('app.timezone')))
            ->whereRaw('COALESCE(ends_at, starts_at) >= ?', [$from->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s')])
            ->orderBy('starts_at')->get()->map(fn ($post) => [
                'key' => 'post-'.$post->id, 'title' => $post->title, 'kind' => $post->kind,
                'starts_at' => CarbonImmutable::instance($post->starts_at)->setTimezone($timezone),
                'ends_at' => $post->ends_at ? CarbonImmutable::instance($post->ends_at)->setTimezone($timezone) : null,
                'url' => route('wall.show', $post), 'location' => $post->location,
                'usual' => false, 'confirmation' => null, 'published' => (bool) $post->published_at && $post->published_at->isPast(),
            ]);
        for ($day = $from->startOfDay(); $day->lte($until); $day = $day->addDay()) {
            foreach (config('community.weekly_gatherings', []) as $gathering) {
                if ($day->dayOfWeek === $gathering['weekday']) {
                    $start = $day->setTimeFromTimeString($gathering['time']);
                    if ($entries->contains(fn ($entry) => ! $entry['usual'] && $entry['published'] && $entry['kind'] === $gathering['kind'] && $entry['starts_at']->equalTo($start))) {
                        continue;
                    }
                    $entries->push([
                        'key' => $gathering['key'].'-'.$day->toDateString(), 'title' => $gathering['title'], 'kind' => $gathering['kind'],
                        'starts_at' => $start, 'ends_at' => null,
                        'url' => config('community.schedule_source'), 'location' => null, 'usual' => true,
                        'confirmation' => $gathering['confirmation'], 'published' => true,
                    ]);
                }
            }
        }

        return $entries->sortBy(fn ($entry) => $entry['starts_at']->timestamp)->values();
    }
}
