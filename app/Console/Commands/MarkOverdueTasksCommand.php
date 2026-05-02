<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class MarkOverdueTasksCommand extends Command
{
    protected $signature = 'tasks:mark-overdue';

    protected $description = 'Mark tasks as overdue when the due date has passed and they are not complete';

    public function handle(): int
    {
        $today = now()->toDateString();

        $updated = Task::query()
            ->whereDate('due_date', '<', $today)
            ->whereNotIn('status', ['complete', 'overdue'])
            ->update(['status' => 'overdue']);

        $this->info("Marked {$updated} task(s) as overdue.");

        return self::SUCCESS;
    }
}
