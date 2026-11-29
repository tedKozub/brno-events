<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Venue;
use App\Models\VenueAlias;
use App\Services\VenueResolverService;
use Illuminate\Console\Command;
use Symfony\Component\Yaml\Yaml;

class SeedVenueAliasesCommand extends Command
{
    protected $signature = 'venues:seed-aliases {--resolve-events : Znovu vyhledá a spáruje místa pro všechny existující akce v DB}';
    protected $description = 'Synchronizuje klíčová brněnská místa, specificity tiery a aliasy z config/venues.yaml a volitelně přepáruje akce.';

    public function handle(VenueResolverService $resolver): int
    {
        $yamlPath = config_path('venues.yaml');
        if (!file_exists($yamlPath)) {
            $this->error("Chybí konfigurační soubor: {$yamlPath}");
            return 1;
        }

        $this->info('Načítám definici brněnských míst z config/venues.yaml...');
        $config = Yaml::parseFile($yamlPath);
        $venuesConfig = $config['venues'] ?? [];

        $venuesUpserted = 0;
        $aliasesUpserted = 0;

        foreach ($venuesConfig as $item) {
            $slug = $item['slug'] ?? null;
            if (!$slug) {
                continue;
            }

            $venue = Venue::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'address' => $item['address'] ?? null,
                    'city' => $item['city'] ?? 'Brno',
                    'latitude' => $item['latitude'] ?? null,
                    'longitude' => $item['longitude'] ?? null,
                    'place_type' => $item['place_type'] ?? 'other',
                    'specificity' => (int) ($item['specificity'] ?? 2),
                ]
            );
            $venuesUpserted++;

            foreach ($item['aliases'] ?? [] as $alias) {
                $norm = VenueAlias::normalize($alias);
                if (empty($norm)) {
                    continue;
                }

                $existing = VenueAlias::where('alias_normalized', $norm)->first();
                if ($existing) {
                    if ($existing->venue_id !== $venue->id) {
                        $existing->update([
                            'venue_id' => $venue->id,
                            'alias' => $alias,
                        ]);
                        $aliasesUpserted++;
                    }
                } else {
                    VenueAlias::create([
                        'venue_id' => $venue->id,
                        'alias' => $alias,
                        'alias_normalized' => $norm,
                    ]);
                    $aliasesUpserted++;
                }
            }
        }

        VenueResolverService::flushDictionary();
        $this->info(" -> Synchronizováno {$venuesUpserted} míst, vloženo/aktualizováno {$aliasesUpserted} aliasů.");

        if ($this->option('resolve-events')) {
            $this->resolveAllEvents($resolver);
        }

        return 0;
    }

    protected function resolveAllEvents(VenueResolverService $resolver): void
    {
        $this->info('Spouštím přepárování a extrakci učeben pro všechny akce v DB...');

        $events = Event::with(['venue', 'organization'])->get();
        $matchedCount = 0;
        $roomsExtracted = 0;
        $skippedManual = 0;

        foreach ($events as $event) {
            if ($event->venue_match_method === 'manual') {
                $skippedManual++;
                continue;
            }

            $rawLoc = $event->location_name;
            $university = $event->organization?->university;

            $result = $resolver->resolveWithMetadata($rawLoc, $university, $event->title . ' ' . $event->description);
            $venue = $result['venue'];
            $method = $result['method'];
            $room = $result['room'];

            $updates = [];

            if ($room && $event->room_detail !== $room) {
                $updates['room_detail'] = $room;
                $roomsExtracted++;
            }

            if ($venue && $event->venue_id !== $venue->id) {
                $updates['venue_id'] = $venue->id;
                $matchedCount++;
            }

            if ($event->venue_match_method !== $method) {
                $updates['venue_match_method'] = $method;
            }

            if (!empty($updates)) {
                $event->update($updates);
            }
        }

        $this->info(" -> Hotovo: {$matchedCount} akcí aktualizovalo místo, {$roomsExtracted} akcí má extrahovanou učebnu/sál (přeskočeno {$skippedManual} ručně upravených).");
    }
}
