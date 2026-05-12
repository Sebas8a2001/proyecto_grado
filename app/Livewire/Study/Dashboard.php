<?php

namespace App\Livewire\Study;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.study')]
#[Title('Panel')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        $stats = [
            'sessions_week' => $user->studySessions()
                ->whereNotNull('ended_at')
                ->where('ended_at', '>=', now()->subDays(7))
                ->count(),
            'cards_due' => $user->flashcards()
                ->where(function ($q) {
                    $q->whereNull('next_review_at')->orWhere('next_review_at', '<=', now());
                })
                ->count(),
            'subjects' => $user->subjects()->count(),
        ];

        $sessions = $user->studySessions()
            ->whereNotNull('ended_at');

        $totalSessions = (clone $sessions)->count();
        $totalFocusMinutes = (int) (clone $sessions)->sum('completed_minutes');

        $startWeek = now()->startOfWeek();
        $minutesThisWeek = (int) (clone $sessions)
            ->where('ended_at', '>=', $startWeek)
            ->sum('completed_minutes');
        $minutesPrevWeek = (int) (clone $sessions)
            ->where('ended_at', '>=', $startWeek->copy()->subWeek())
            ->where('ended_at', '<', $startWeek)
            ->sum('completed_minutes');

        $dailyLast14 = $this->buildDailyBuckets($user, 14);
        $weeklyLast8 = $this->buildWeeklyBuckets($user, 8);
        $streakDays = $this->computeStreakDays($user);

        $recent = $user->studySessions()
            ->with('subject')
            ->whereNotNull('ended_at')
            ->orderByDesc('ended_at')
            ->limit(8)
            ->get();

        $maxDaily = max(1, $dailyLast14->max('minutes') ?? 1);
        $maxWeekly = max(1, $weeklyLast8->max('minutes') ?? 1);

        return view('livewire.study.dashboard', [
            'stats' => $stats,
            'recent' => $recent,
            'totalSessions' => $totalSessions,
            'totalFocusMinutes' => $totalFocusMinutes,
            'minutesThisWeek' => $minutesThisWeek,
            'minutesPrevWeek' => $minutesPrevWeek,
            'dailyLast14' => $dailyLast14,
            'weeklyLast8' => $weeklyLast8,
            'streakDays' => $streakDays,
            'maxDaily' => $maxDaily,
            'maxWeekly' => $maxWeekly,
        ]);
    }

    /**
     * @return Collection<int, array{date:string,label:string,minutes:int,sessions:int}>
     */
    private function buildDailyBuckets($user, int $days): Collection
    {
        $start = now()->subDays($days - 1)->startOfDay();
        $rows = $user->studySessions()
            ->whereNotNull('ended_at')
            ->where('ended_at', '>=', $start)
            ->get(['ended_at', 'completed_minutes']);

        $byDate = [];
        foreach ($rows as $row) {
            $d = $row->ended_at->toDateString();
            if (! isset($byDate[$d])) {
                $byDate[$d] = ['minutes' => 0, 'sessions' => 0];
            }
            $byDate[$d]['minutes'] += (int) $row->completed_minutes;
            $byDate[$d]['sessions']++;
        }

        $out = collect();
        for ($i = $days - 1; $i >= 0; $i--) {
            $day = now()->subDays($i)->startOfDay();
            $key = $day->toDateString();
            $out->push([
                'date' => $key,
                'label' => $day->translatedFormat('D j'),
                'minutes' => (int) ($byDate[$key]['minutes'] ?? 0),
                'sessions' => (int) ($byDate[$key]['sessions'] ?? 0),
            ]);
        }

        return $out;
    }

    /**
     * @return Collection<int, array{week_start:string,label:string,minutes:int,sessions:int}>
     */
    private function buildWeeklyBuckets($user, int $weeks): Collection
    {
        $start = now()->startOfWeek()->subWeeks($weeks - 1);
        $rows = $user->studySessions()
            ->whereNotNull('ended_at')
            ->where('ended_at', '>=', $start)
            ->get(['ended_at', 'completed_minutes']);

        $byWeek = [];
        foreach ($rows as $row) {
            $ws = $row->ended_at->copy()->startOfWeek()->toDateString();
            if (! isset($byWeek[$ws])) {
                $byWeek[$ws] = ['minutes' => 0, 'sessions' => 0];
            }
            $byWeek[$ws]['minutes'] += (int) $row->completed_minutes;
            $byWeek[$ws]['sessions']++;
        }

        $out = collect();
        for ($i = $weeks - 1; $i >= 0; $i--) {
            $weekStart = now()->startOfWeek()->subWeeks($i);
            $key = $weekStart->toDateString();
            $out->push([
                'week_start' => $key,
                'label' => $weekStart->translatedFormat('d M').' — '.$weekStart->copy()->endOfWeek()->translatedFormat('d M'),
                'minutes' => (int) ($byWeek[$key]['minutes'] ?? 0),
                'sessions' => (int) ($byWeek[$key]['sessions'] ?? 0),
            ]);
        }

        return $out;
    }

    private function computeStreakDays($user): int
    {
        $dateSet = $user->studySessions()
            ->whereNotNull('ended_at')
            ->pluck('ended_at')
            ->map(fn (Carbon $c) => $c->toDateString())
            ->unique()
            ->flip();

        if ($dateSet->isEmpty()) {
            return 0;
        }

        $latestRaw = $user->studySessions()->whereNotNull('ended_at')->max('ended_at');
        if ($latestRaw === null) {
            return 0;
        }

        $d = Carbon::parse($latestRaw)->startOfDay();
        $streak = 0;
        while (isset($dateSet[$d->toDateString()])) {
            $streak++;
            $d = $d->copy()->subDay();
        }

        return $streak;
    }
}
