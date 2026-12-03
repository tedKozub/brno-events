<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class EventBoard extends Component
{
    public string $search = '';
    public string $dateFilter = 'all'; // all, today, tomorrow, this_week, next_week
    public string $selectedCategory = '';
    public string $selectedUniversity = '';
    public bool $onlyFree = false;
    public string $viewMode = 'cards'; // cards, calendar, map
    public string $calendarMonth = ''; // YYYY-MM
    public string $selectedDate = '';  // YYYY-MM-DD
    public ?int $selectedEventId = null;
    public array $mapMarkers = [];
    public int $perPage = 12;

    protected $queryString = [
        'search' => ['except' => ''],
        'dateFilter' => ['except' => 'all'],
        'selectedCategory' => ['except' => ''],
        'selectedUniversity' => ['except' => ''],
        'onlyFree' => ['except' => false],
        'viewMode' => ['except' => 'cards'],
        'calendarMonth' => ['except' => ''],
        'selectedDate' => ['except' => ''],
    ];

    public function mount(): void
    {
        if (empty($this->calendarMonth) || !preg_match('/^\d{4}-\d{2}$/', $this->calendarMonth)) {
            $this->calendarMonth = Carbon::today()->format('Y-m');
        }
        if (empty($this->selectedDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->selectedDate)) {
            $this->selectedDate = Carbon::today()->format('Y-m-d');
        }
        app(\App\Services\AnalyticsService::class)->trackPageView('/');
    }

    public function updatedSearch(): void
    {
        $this->perPage = 12;
        if (mb_strlen(trim($this->search)) >= 3) {
            app(\App\Services\AnalyticsService::class)->trackSearch($this->search);
        }
    }

    public function setDateFilter(string $filter): void
    {
        $this->dateFilter = $filter;
        $this->perPage = 12;
    }

    public function setCategory(string $categorySlug): void
    {
        $this->selectedCategory = $this->selectedCategory === $categorySlug ? '' : $categorySlug;
        $this->perPage = 12;
    }

    public function setUniversity(string $university): void
    {
        $this->selectedUniversity = $this->selectedUniversity === $university ? '' : $university;
        $this->perPage = 12;
    }

    public function toggleFree(): void
    {
        $this->onlyFree = !$this->onlyFree;
        $this->perPage = 12;
    }

    public function loadMore(): void
    {
        $this->perPage += 12;
    }

    public function setViewMode(string $mode): void
    {
        if (!in_array($mode, ['cards', 'calendar', 'map'], true)) {
            $mode = 'cards';
        }
        $this->viewMode = $mode;
        if ($mode === 'map') {
            $this->dispatch('initMap');
        }
        if ($mode === 'calendar') {
            if (empty($this->calendarMonth)) {
                $this->calendarMonth = Carbon::today()->format('Y-m');
            }
            if (empty($this->selectedDate)) {
                $this->selectedDate = Carbon::today()->format('Y-m-d');
            }
        }
    }

    public function previousCalendarMonth(): void
    {
        $current = Carbon::createFromFormat('Y-m-d', $this->calendarMonth . '-01')->subMonth();
        $this->calendarMonth = $current->format('Y-m');
        $this->selectedDate = $current->isSameMonth(Carbon::today())
            ? Carbon::today()->format('Y-m-d')
            : $current->startOfMonth()->format('Y-m-d');
    }

    public function nextCalendarMonth(): void
    {
        $current = Carbon::createFromFormat('Y-m-d', $this->calendarMonth . '-01')->addMonth();
        $this->calendarMonth = $current->format('Y-m');
        $this->selectedDate = $current->isSameMonth(Carbon::today())
            ? Carbon::today()->format('Y-m-d')
            : $current->startOfMonth()->format('Y-m-d');
    }

    public function goToTodayCalendar(): void
    {
        $today = Carbon::today();
        $this->calendarMonth = $today->format('Y-m');
        $this->selectedDate = $today->format('Y-m-d');
    }

    public function selectCalendarDate(string $date): void
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return;
        }
        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $date);
            $this->selectedDate = $parsed->format('Y-m-d');
            $this->calendarMonth = $parsed->format('Y-m');
        } catch (\Throwable $e) {
            return;
        }
    }

    public function openEventModal(int $id): void
    {
        $this->selectedEventId = $id;
        $event = Event::find($id);
        if ($event) {
            $event->increment('views_count');
        }
    }

    public function closeEventModal(): void
    {
        $this->selectedEventId = null;
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->dateFilter = 'all';
        $this->selectedCategory = '';
        $this->selectedUniversity = '';
        $this->onlyFree = false;
        $this->perPage = 12;
    }

    public function downloadIcal(int $id)
    {
        $event = Event::with('venue', 'organization')->published()->findOrFail($id);

        $start = $event->starts_at->format('Ymd\THis');
        $end = ($event->ends_at ?: $event->starts_at->copy()->addHours(3))->format('Ymd\THis');

        // Escape text per RFC 5545 (escape backslashes, semicolons, commas, and serialize newlines as \n)
        $escapeIcs = function (?string $text): string {
            if (!$text) return '';
            $text = str_replace(["\r\n", "\r", "\n"], "\\n", $text);
            return addcslashes($text, ",;\\");
        };

        $title = $escapeIcs($event->title);
        $desc = $escapeIcs($event->short_description ?: $event->description ?: '');
        $loc = $escapeIcs($event->location_display);

        $ics = "BEGIN:VCALENDAR\r\n";
        $ics .= "VERSION:2.0\r\n";
        $ics .= "PRODID:-//Studentske Akce Brno//CZ\r\n";
        $ics .= "CALSCALE:GREGORIAN\r\n";
        $ics .= "METHOD:PUBLISH\r\n";
        $ics .= "BEGIN:VEVENT\r\n";
        $ics .= "UID:event-{$event->id}@brnoakce.cz\r\n";
        $ics .= "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n";
        $ics .= "DTSTART:{$start}\r\n";
        $ics .= "DTEND:{$end}\r\n";
        if ($event->is_multi_day) {
            $ics .= "TRANSP:TRANSPARENT\r\n";
            $ics .= "X-MICROSOFT-CDO-BUSYSTATUS:FREE\r\n";
        }
        $ics .= "SUMMARY:{$title}\r\n";
        $ics .= "DESCRIPTION:{$desc}\r\n";
        $ics .= "LOCATION:{$loc}\r\n";
        $ics .= "END:VEVENT\r\n";
        $ics .= "END:VCALENDAR\r\n";

        return response()->streamDownload(function () use ($ics) {
            echo $ics;
        }, $event->slug . '.ics', [
            'Content-Type' => 'text/calendar; charset=utf-8',
        ]);
    }

    public function render()
    {
        $now = Carbon::now();

        // Základní dotaz pro události dle filtrů (datum, univerzita, cena zdarma)
        $baseQuery = Event::with(['organization', 'venue', 'category'])
            ->published()
            ->upcoming();

        // Časové filtry pro studenty (bez víkendů)
        match ($this->dateFilter) {
            'today' => $baseQuery->whereDate('starts_at', Carbon::today()),
            'tomorrow' => $baseQuery->whereDate('starts_at', Carbon::tomorrow()),
            'this_week' => $baseQuery->whereBetween('starts_at', [
                Carbon::today()->startOfDay(),
                $now->copy()->endOfWeek(Carbon::FRIDAY)->setTime(23, 59, 59)
            ]),
            'next_week' => $baseQuery->whereBetween('starts_at', [
                $now->copy()->addWeek()->startOfWeek(Carbon::MONDAY)->startOfDay(),
                $now->copy()->addWeek()->endOfWeek(Carbon::FRIDAY)->setTime(23, 59, 59)
            ]),
            default => $baseQuery->where('starts_at', '>=', Carbon::today()),
        };

        // Filtr univerzity přes rychlý indexovaný IN dotaz namísto pomalého correlated whereHas
        if (!empty($this->selectedUniversity)) {
            $orgIds = Organization::where('university', $this->selectedUniversity)->pluck('id');
            $baseQuery->whereIn('organization_id', $orgIds);
        }

        // Filtr zdarma
        if ($this->onlyFree) {
            $baseQuery->where('price_type', 'free');
        }

        // Vyhledávání: Hybridní (vektorový sémantický embedding + fulltext keyword match)
        if (!empty($this->search)) {
            $searchTerm = mb_substr(trim($this->search), 0, 100);
            $normSearch = mb_strtolower($searchTerm);
            $keywords = array_filter(explode(' ', $normSearch), fn ($w) => mb_strlen($w) >= 2);

            $queryVector = null;
            if (mb_strlen($searchTerm) >= 3) {
                $embeddingService = app(\App\Services\EmbeddingService::class);
                $queryVector = $embeddingService->getEmbedding($searchTerm);
            }

            if ($queryVector) {
                // Načteme kandidáty dle ostatních filtrů bez kategorie
                $candidates = (clone $baseQuery)->get();
                $scored = [];

                foreach ($candidates as $event) {
                    $semanticSim = 0.0;
                    if (!empty($event->embedding) && is_array($event->embedding)) {
                        $semanticSim = \App\Services\EmbeddingService::cosineSimilarity($queryVector, $event->embedding);
                    }

                    // Klíčová slova – textové shody
                    $titleNorm = mb_strtolower($event->title ?? '');
                    $descNorm = mb_strtolower(($event->short_description ?? '') . ' ' . ($event->description ?? ''));
                    $locNorm = mb_strtolower(($event->location_name ?? '') . ' ' . ($event->venue?->name ?? '') . ' ' . ($event->organization?->name ?? ''));

                    $hasExactTitleMatch = str_contains($titleNorm, $normSearch);
                    $hasWordTitleMatch = false;
                    $hasWordBodyMatch = false;

                    foreach ($keywords as $kw) {
                        if (str_contains($titleNorm, $kw)) {
                            $hasWordTitleMatch = true;
                        }
                        if (str_contains($descNorm, $kw) || str_contains($locNorm, $kw)) {
                            $hasWordBodyMatch = true;
                        }
                    }

                    $keywordBonus = 0.0;
                    if ($hasExactTitleMatch) {
                        $keywordBonus += 0.8;
                    } elseif ($hasWordTitleMatch) {
                        $keywordBonus += 0.4;
                    }
                    if ($hasWordBodyMatch) {
                        $keywordBonus += 0.2;
                    }

                    $totalScore = $semanticSim + $keywordBonus;

                    // Zařazení: buď shoda klíčových slov nebo relevantní sémantická podobnost (>= 0.30)
                    if ($keywordBonus > 0 || $semanticSim >= 0.30) {
                        $scored[] = [
                            'event' => $event,
                            'score' => $totalScore,
                            'starts_at' => $event->starts_at?->timestamp ?? 0,
                        ];
                    }
                }

                // Seřazení podle relevance skóre sestupně, při těsné shodě dle času začátku
                usort($scored, function ($a, $b) {
                    if (abs($a['score'] - $b['score']) > 0.08) {
                        return $b['score'] <=> $a['score'];
                    }
                    return $a['starts_at'] <=> $b['starts_at'];
                });

                $eventsBeforeCategory = collect(array_column($scored, 'event'));
            } else {
                // Fallback na klasické SQL vyhledávání
                $term = '%' . $searchTerm . '%';
                $searchQuery = clone $baseQuery;
                $searchQuery->where(function (Builder $q) use ($term) {
                    $q->where('title', 'like', $term)
                      ->orWhere('short_description', 'like', $term)
                      ->orWhere('description', 'like', $term)
                      ->orWhere('location_name', 'like', $term)
                      ->orWhereHas('venue', fn ($vq) => $vq->where('name', 'like', $term)->orWhere('address', 'like', $term))
                      ->orWhereHas('organization', fn ($oq) => $oq->where('name', 'like', $term));
                });
                $eventsBeforeCategory = $searchQuery->orderBy('starts_at', 'asc')->get();
            }

            // Spočítat reálné počty kategorií z nalezených položek
            $categoryCounts = $eventsBeforeCategory
                ->whereNotNull('category_id')
                ->groupBy('category_id')
                ->map(fn ($group) => $group->count())
                ->toArray();
            $allCategoriesCount = $eventsBeforeCategory->count();

            // Aplikovat filtr vybrané kategorie
            if (!empty($this->selectedCategory)) {
                $events = $eventsBeforeCategory->filter(fn ($e) => $e->category?->slug === $this->selectedCategory)->values();
            } else {
                $events = $eventsBeforeCategory->values();
            }
        } else {
            // Bez vyhledávání: spočítat přesné počty položek pro každou kategorii odpovídající aktivním filtrům
            $categoryCounts = (clone $baseQuery)
                ->whereNotNull('category_id')
                ->groupBy('category_id')
                ->selectRaw('category_id, count(*) as count')
                ->pluck('count', 'category_id')
                ->toArray();
            $allCategoriesCount = (clone $baseQuery)->count();

            // Aplikovat filtr kategorie na výsledky (přímý indexovaný category_id namísto whereHas)
            $query = clone $baseQuery;
            if (!empty($this->selectedCategory)) {
                $catId = Category::where('slug', $this->selectedCategory)->value('id');
                if ($catId) {
                    $query->where('category_id', $catId);
                }
            }
            $events = $query->orderBy('starts_at', 'asc')->get();
        }

        // Probíhající vícedenní akce (které začaly dříve, ale stále probíhají)
        $ongoingQuery = Event::with(['organization', 'venue', 'category'])
            ->published()
            ->where('starts_at', '<', Carbon::today())
            ->where('ends_at', '>=', $now);

        if (!empty($this->selectedUniversity)) {
            $orgIds = Organization::where('university', $this->selectedUniversity)->pluck('id');
            $ongoingQuery->whereIn('organization_id', $orgIds);
        }
        if ($this->onlyFree) {
            $ongoingQuery->where('price_type', 'free');
        }
        if (!empty($this->selectedCategory)) {
            $catId = Category::where('slug', $this->selectedCategory)->value('id');
            if ($catId) {
                $ongoingQuery->where('category_id', $catId);
            }
        }
        if (!empty($this->search)) {
            $term = '%' . trim($this->search) . '%';
            $ongoingQuery->where(function (Builder $q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhere('short_description', 'like', $term)
                  ->orWhere('description', 'like', $term)
                  ->orWhere('location_name', 'like', $term);
            });
        }
        $ongoingEvents = $ongoingQuery->orderBy('ends_at', 'asc')->get();

        // Optimalizace: Markery pro mapu počítáme POUZE v režimu mapy (ušetří 30-50ms CPU a 15KB JSON payloadu na každý klik)
        if ($this->viewMode === 'map') {
            $allMapEvents = $events->concat($ongoingEvents);
            $this->mapMarkers = $allMapEvents->map(function ($e) {
                $coords = $e->map_coordinates;
                if (!$coords) {
                    return null;
                }
                $venueDisplay = ($e->location_display && mb_strtolower($e->location_display) !== 'brno')
                    ? $e->location_display
                    : ($coords['title'] ?: 'Brno');

                return [
                    'id' => $e->id,
                    'venue_id' => $e->venue_id,
                    'slug' => $e->slug,
                    'title' => $e->title,
                    'lat' => (float) $coords['lat'],
                    'lng' => (float) $coords['lng'],
                    'venue' => $venueDisplay,
                    'time' => $e->formatted_date_range,
                    'price' => $e->formatted_price,
                    'category' => $e->category?->name,
                ];
            })->filter()->values()->toArray();

            // Informovat front-end (Alpine / Leaflet) o aktualizovaných markerech
            $this->dispatch('markers-updated', markers: $this->mapMarkers);
        } else {
            $this->mapMarkers = [];
        }

        // Kategorie s přesným počtem reflektujícím aktivní filtry
        $categories = Category::orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($cat) use ($categoryCounts) {
                $cat->events_count = $categoryCounts[$cat->id] ?? 0;
                return $cat;
            });

        $selectedEvent = $this->selectedEventId ? Event::with(['organization', 'venue', 'category'])->find($this->selectedEventId) : null;

        $totalFilteredCount = $events->count();
        $paginatedEvents = $events->take($this->perPage);
        $hasMore = $totalFilteredCount > $this->perPage;

        // Data pro kalendářní pohled (počítáme POUZE v režimu kalendáře)
        $calendarDays = [];
        $calendarMonthLabel = '';
        $selectedDayLabel = '';
        $selectedDayEvents = collect();

        if ($this->viewMode === 'calendar') {
            $monthStart = Carbon::createFromFormat('Y-m-d', ($this->calendarMonth ?: Carbon::today()->format('Y-m')) . '-01')->startOfDay();
            $monthEnd = $monthStart->copy()->endOfMonth()->endOfDay();
            $gridStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
            $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();

            $calendarMonthLabel = mb_convert_case($monthStart->translatedFormat('F Y'), MB_CASE_TITLE, 'UTF-8');

            $selectedCarbon = Carbon::createFromFormat('Y-m-d', $this->selectedDate ?: Carbon::today()->format('Y-m-d'));
            $selectedDayLabel = $selectedCarbon->translatedFormat('l j. F Y');

            $calQuery = Event::with(['organization', 'venue', 'category'])
                ->published()
                ->where(function (Builder $q) use ($gridStart, $gridEnd) {
                    $q->whereBetween('starts_at', [$gridStart, $gridEnd])
                      ->orWhere(function (Builder $q2) use ($gridStart, $gridEnd) {
                          $q2->where('starts_at', '<=', $gridEnd)
                             ->whereNotNull('ends_at')
                             ->where('ends_at', '>=', $gridStart);
                      });
                });

            if (!empty($this->selectedUniversity)) {
                $orgIds = Organization::where('university', $this->selectedUniversity)->pluck('id');
                $calQuery->whereIn('organization_id', $orgIds);
            }
            if ($this->onlyFree) {
                $calQuery->where('price_type', 'free');
            }
            if (!empty($this->selectedCategory)) {
                $catId = Category::where('slug', $this->selectedCategory)->value('id');
                if ($catId) {
                    $calQuery->where('category_id', $catId);
                }
            }
            if (!empty($this->search)) {
                $term = '%' . trim($this->search) . '%';
                $calQuery->where(function (Builder $q) use ($term) {
                    $q->where('title', 'like', $term)
                      ->orWhere('short_description', 'like', $term)
                      ->orWhere('description', 'like', $term)
                      ->orWhere('location_name', 'like', $term);
                });
            }

            $calEvents = $calQuery->orderBy('starts_at', 'asc')->get();

            $eventsByDay = [];
            foreach ($calEvents as $ev) {
                $evStartDay = $ev->starts_at->copy()->startOfDay();
                $evEndDay = ($ev->ends_at && $ev->ends_at->gte($ev->starts_at))
                    ? $ev->ends_at->copy()->startOfDay()
                    : $evStartDay->copy();

                $cursor = $evStartDay->lt($gridStart) ? $gridStart->copy() : $evStartDay->copy();
                $limitDay = $evEndDay->gt($gridEnd) ? $gridEnd->copy()->startOfDay() : $evEndDay;

                while ($cursor->lte($limitDay)) {
                    $key = $cursor->format('Y-m-d');
                    $eventsByDay[$key][] = $ev;
                    $cursor->addDay();
                }
            }

            $todayStr = Carbon::today()->format('Y-m-d');
            $dayCursor = $gridStart->copy();
            while ($dayCursor->lte($gridEnd)) {
                $key = $dayCursor->format('Y-m-d');
                $dayList = $eventsByDay[$key] ?? [];
                $calendarDays[] = [
                    'date' => $key,
                    'day' => $dayCursor->day,
                    'isCurrentMonth' => $dayCursor->month === $monthStart->month,
                    'isToday' => $key === $todayStr,
                    'isSelected' => $key === $this->selectedDate,
                    'count' => count($dayList),
                    'previewTitles' => array_map(fn ($item) => $item->title, array_slice($dayList, 0, 2)),
                ];
                $dayCursor->addDay();
            }

            $selectedDayEvents = collect($eventsByDay[$this->selectedDate] ?? []);
        }

        return view('livewire.event-board', [
            'events' => $paginatedEvents,
            'ongoingEvents' => $ongoingEvents,
            'totalEventsCount' => $totalFilteredCount,
            'hasMore' => $hasMore,
            'categories' => $categories,
            'allCategoriesCount' => $allCategoriesCount,
            'mapMarkers' => $this->mapMarkers,
            'selectedEvent' => $selectedEvent,
            'totalUpcomingCount' => Event::published()->upcoming()->count(),
            'calendarDays' => $calendarDays,
            'calendarMonthLabel' => $calendarMonthLabel,
            'selectedDayLabel' => $selectedDayLabel,
            'selectedDayEvents' => $selectedDayEvents,
        ])->layout('components.layouts.app', [
            'title' => \App\Helpers\BrandHelper::metaTitle(),
            'description' => \App\Helpers\BrandHelper::metaDescription(),
            'ogImage' => asset('images/og-unihubbrno.jpg'),
            'ogType' => 'website',
            'ogUrl' => url('/'),
        ]);
    }
}
