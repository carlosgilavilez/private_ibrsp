<?php

namespace App\Http\Controllers;

use App\Support\ChurchCalendar;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function __invoke(Request $request, ChurchCalendar $calendar)
    {
        $data = $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $month = isset($data['month']) ? CarbonImmutable::createFromFormat('!Y-m', $data['month'], config('community.timezone')) : CarbonImmutable::now(config('community.timezone'))->startOfMonth();
        $first = $month->startOfWeek(1);
        $last = $month->endOfMonth()->endOfWeek(0);
        $entries = $calendar->entries($request->user(), $first, $last);
        $days = collect();
        for ($day = $first; $day->lte($last); $day = $day->addDay()) {
            $days->push(['date' => $day, 'entries' => $entries->filter(fn ($entry) => $entry['starts_at']->startOfDay()->lte($day) && ($entry['ends_at'] ?? $entry['starts_at'])->endOfDay()->gte($day))->values()]);
        }
        $agenda = $days->filter(fn ($day) => $day['date']->month === $month->month && $day['entries']->isNotEmpty());

        return view('calendar.index', compact('month', 'days', 'agenda'));
    }
}
