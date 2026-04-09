<section class="page-header">
    <div>
        <h1>Agenda</h1>
        <p class="text-muted">Vista calendario mensual con tareas coloreadas por estado. Si la fecha límite ya pasó y no está completada, se muestra como retraso en rojo.</p>
    </div>
</section>

<section class="panel">
    <div class="calendar-toolbar">
        <a class="btn btn-secondary" href="<?= route_url('agenda', ['year' => $calendarPrevYear, 'month' => $calendarPrevMonth]) ?>">← Mes anterior</a>
        <h2><?= e($calendarTitle) ?></h2>
        <a class="btn btn-secondary" href="<?= route_url('agenda', ['year' => $calendarNextYear, 'month' => $calendarNextMonth]) ?>">Mes siguiente →</a>
    </div>

    <div class="legend">
        <span class="legend-item"><span class="badge badge-pending">Pendiente</span></span>
        <span class="legend-item"><span class="badge badge-progress">En progreso</span></span>
        <span class="legend-item"><span class="badge badge-done">Completada</span></span>
        <span class="legend-item"><span class="badge badge-overdue">Retraso</span></span>
    </div>

    <div class="calendar-grid">
        <?php foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $dayName): ?>
            <div class="calendar-weekday"><?= e($dayName) ?></div>
        <?php endforeach; ?>

        <?php foreach ($calendarWeeks as $week): ?>
            <?php foreach ($week as $day): ?>
                <?php
                $dateKey = $day ? sprintf('%04d-%02d-%02d', $selectedYear, $selectedMonth, $day) : null;
                $tasksForDay = $dateKey ? ($calendarTasks[$dateKey] ?? []) : [];
                $isToday = $dateKey === $calendarToday;
                ?>
                <div class="calendar-cell <?= $isToday ? 'today' : '' ?> <?= $day === null ? 'is-empty' : '' ?>">
                    <?php if ($day !== null): ?>
                        <div class="calendar-day"><?= (int) $day ?></div>
                        <?php foreach ($tasksForDay as $task): ?>
                            <?php $effectiveStatus = effective_task_status($task, $calendarToday); ?>
                            <a class="calendar-task <?= e(status_badge_class($effectiveStatus)) ?>" href="<?= route_url('tasks/show', ['id' => (int) $task['id']]) ?>" title="<?= e($task['owner_name'] ?? '') ?>">
                                <?= e($task['title']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
</section>
