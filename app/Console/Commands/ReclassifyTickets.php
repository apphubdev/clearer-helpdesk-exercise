<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Services\Tickets\TopicClassifier;
use Illuminate\Console\Command;

class ReclassifyTickets extends Command
{
    protected $signature = 'tickets:reclassify {--store= : Only tickets for this store id}';

    protected $description = 'Re-run AI topic classification on every ticket (e.g. after improving the prompt)';

    public function handle(TopicClassifier $classifier): int
    {
        $query = Ticket::with(['customer', 'order'])
            ->when($this->option('store'), fn ($q, $store) => $q->where('store_id', $store));

        $bar = $this->output->createProgressBar($query->count());
        $changed = 0;

        $query->chunkById(100, function ($tickets) use ($classifier, $bar, &$changed) {
            foreach ($tickets as $ticket) {
                $topic = $classifier->classify($ticket);

                if ($topic !== $ticket->topic) {
                    $ticket->update(['topic' => $topic]);
                    $changed++;
                }

                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info("Done. {$changed} tickets changed topic.");

        return self::SUCCESS;
    }
}
