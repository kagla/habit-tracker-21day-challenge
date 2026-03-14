<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $habits = Habit::with(['logs' => function ($query) {
            $query->orderByDesc('checked_date');
        }])->latest()->get();

        $habits->each(function ($habit) {
            $habit->checked_today = $habit->isCheckedToday();
            $habit->streak = $habit->getCurrentStreak();
            $habit->progress = $habit->getProgressPercentage();
            $habit->total_checks = $habit->logs->count();
            $habit->recent_dates = $habit->getRecentCheckDates();
        });

        return view('habits.index', compact('habits', 'today'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:7',
        ]);

        Habit::create($validated);

        return redirect()->route('habits.index');
    }

    public function toggleCheck(Habit $habit)
    {
        $today = Carbon::today();
        $log = $habit->logs()->where('checked_date', $today)->first();

        if ($log) {
            $log->delete();
            $checked = false;
        } else {
            $habit->logs()->create(['checked_date' => $today]);
            $checked = true;
        }

        // 변경 후 최신 통계 계산
        $habit->refresh();

        return response()->json([
            'checked' => $checked,
            'streak' => $habit->getCurrentStreak(),
            'progress' => $habit->getProgressPercentage(),
            'total_checks' => $habit->logs()->count(),
            'recent_dates' => $habit->getRecentCheckDates(),
        ]);
    }

    public function destroy(Habit $habit)
    {
        $habit->delete();

        return redirect()->route('habits.index');
    }
}
