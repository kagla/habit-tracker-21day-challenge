<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habit extends Model
{
    protected $fillable = ['name', 'color'];

    public function logs(): HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    /**
     * 오늘부터 역순으로 연속 체크한 일수를 계산한다.
     *
     * - 오늘이 체크되어 있으면 오늘부터 카운트 시작
     * - 오늘이 체크되어 있지 않으면 0 반환
     * - 하루라도 빠지면 중단
     */
    public function getCurrentStreak(): int
    {
        $dates = $this->logs()
            ->where('checked_date', '<=', Carbon::today())
            ->orderByDesc('checked_date')
            ->pluck('checked_date')
            ->map(fn ($d) => Carbon::parse($d)->startOfDay());

        if ($dates->isEmpty()) {
            return 0;
        }

        $today = Carbon::today();

        // 오늘 체크 안 했으면 0
        if (!$dates->first()->isSameDay($today)) {
            return 0;
        }

        $streak = 1;
        for ($i = 1; $i < $dates->count(); $i++) {
            $expected = $today->copy()->subDays($i);
            if ($dates[$i]->isSameDay($expected)) {
                $streak++;
            } else {
                break;
            }
        }

        return $streak;
    }

    /**
     * 전체 체크 일수 기준 21일 챌린지 진행률을 반환한다.
     * 소수점 첫째자리까지 표시.
     */
    public function getProgressPercentage(): float
    {
        $totalChecks = $this->logs()->count();

        return min(100, round(($totalChecks / 21) * 100, 1));
    }

    /**
     * 최근 21일 체크 기록을 날짜 배열로 반환한다. (달력 표시용)
     * 반환 형태: ['2026-03-14' => true, '2026-03-13' => false, ...]
     */
    public function getRecentCheckDates(): array
    {
        $today = Carbon::today();
        $startDate = $today->copy()->subDays(20); // 오늘 포함 21일

        $checkedDates = $this->logs()
            ->whereBetween('checked_date', [$startDate, $today])
            ->pluck('checked_date')
            ->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))
            ->flip()
            ->toArray();

        $result = [];
        for ($i = 20; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i)->format('Y-m-d');
            $result[$date] = isset($checkedDates[$date]);
        }

        return $result;
    }

    /**
     * 오늘 체크 여부를 반환한다.
     */
    public function isCheckedToday(): bool
    {
        return $this->logs()
            ->where('checked_date', Carbon::today())
            ->exists();
    }
}
