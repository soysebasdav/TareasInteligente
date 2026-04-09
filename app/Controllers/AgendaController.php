<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;

final class AgendaController extends Controller
{
    public function index(Request $request): void
    {
        $selectedYear = $request->intQuery('year', (int) date('Y'));
        $selectedMonth = $request->intQuery('month', (int) date('n'));

        if ($selectedYear < 2000 || $selectedYear > 2100) {
            $selectedYear = (int) date('Y');
        }

        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = (int) date('n');
        }

        $currentMonthDate = new \DateTimeImmutable(sprintf('%04d-%02d-01', $selectedYear, $selectedMonth));
        $prevMonthDate = $currentMonthDate->modify('-1 month');
        $nextMonthDate = $currentMonthDate->modify('+1 month');

        $this->render('agenda.index', [
            'calendarTitle' => month_name_es((int) $currentMonthDate->format('n')) . ' ' . $currentMonthDate->format('Y'),
            'calendarPrevYear' => (int) $prevMonthDate->format('Y'),
            'calendarPrevMonth' => (int) $prevMonthDate->format('n'),
            'calendarNextYear' => (int) $nextMonthDate->format('Y'),
            'calendarNextMonth' => (int) $nextMonthDate->format('n'),
            'calendarWeeks' => build_calendar_matrix($selectedYear, $selectedMonth),
            'calendarTasks' => $this->app->taskRepository()->calendarTasks($this->app->auth()->user(), $selectedYear, $selectedMonth),
            'calendarToday' => date('Y-m-d'),
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
        ]);
    }
}
