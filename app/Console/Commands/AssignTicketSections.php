<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class AssignTicketSections extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tickets:assign-sections {--event_id=}';

    /**
     * The console command description.
     */
    protected $description = 'Assign stadium map sections to tickets based on description';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $query = Ticket::query()
            ->whereNotNull('description')
            ->where('description', '!=', '')
            ->whereNull('stadium_map_section_id');

        if ($eventId = $this->option('event_id')) {
            $query->where('event_id', $eventId);
        }

        $tickets = $query->with('event.stadium.map.sections')->get();

        $updated = 0;

        foreach ($tickets as $ticket) {
            $description = trim($ticket->description);

            $map = optional(optional($ticket->event)->stadium)->map;

            if (!$map) {
                continue;
            }

            $sections = $map->sections;

            $match = $sections->first(function ($section) use ($description) {
                return Str::lower($section->name) === Str::lower($description);
            });

            if (!$match) {
                $match = $map->sections()->create(['name' => $description]);
                $sections->push($match);
            }

            $ticket->stadium_map_section_id = $match->id;
            $ticket->save();
            $updated++;
        }

        $this->info("Assigned sections for {$updated} tickets.");

        return Command::SUCCESS;
    }
}
