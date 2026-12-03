<div>
    {{-- KOMPAKTNÍ MOBILNÍ NAVBAR --}}
    <header class="border-b border-base-300 bg-base-100/90 backdrop-blur-md sticky top-0 z-30 transition-colors shadow-xs">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-2.5 flex items-center gap-2 sm:gap-3">
            {{-- Logo --}}
            <a href="/" wire:navigate class="flex items-center gap-1.5 sm:gap-2.5 group shrink-0">
                {!! \App\Helpers\BrandHelper::logoHtml() !!}
                <span class="hidden xs:inline-block px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider text-primary bg-primary/10 border border-primary/20">
                    {{ \App\Helpers\BrandHelper::badgeText() }}
                </span>
            </a>

            {{-- Středová navigace: Akce vs Místa --}}
            <div class="flex items-center gap-0">
                {{-- Svislý oddělovač od loga --}}
                <div class="hidden xs:block w-px h-5 bg-base-content/20 mr-3 sm:mr-4"></div>
                <nav class="flex items-center gap-0.5 sm:gap-1">
                    <a
                        href="/"
                        wire:navigate
                        class="px-3.5 sm:px-4 py-1.5 rounded-sm font-bold text-xs sm:text-sm inline-flex items-center transition-all border border-primary text-primary"
                    >
                        <span>Akce</span>
                    </a>
                    <a
                        href="/mista"
                        wire:navigate
                        class="px-3 sm:px-3.5 py-1.5 rounded-sm font-bold text-xs sm:text-sm inline-flex items-center transition-all text-slate-600 dark:text-slate-400 hover:text-base-content hover:bg-base-200"
                    >
                        <span class="hidden sm:inline">Studentská místa</span>
                        <span class="sm:hidden">Místa</span>
                    </a>
                </nav>
            </div>

            {{-- Pravá část: 1-tlačítkový rotující přepínač témat (BEZ TEXTU, Systém -> Tmavý -> Světlý) --}}
            <div class="ml-auto"
                x-data="{
                    preference: localStorage.getItem('brno_events_theme') || 'system',
                    cycleTheme() {
                        if (this.preference === 'system') {
                            this.setTheme('dark');
                        } else if (this.preference === 'dark' || this.preference === 'events-dark') {
                            this.setTheme('light');
                        } else {
                            this.setTheme('system');
                        }
                    },
                    setTheme(val) {
                        this.preference = val;
                        localStorage.setItem('brno_events_theme', val);
                        if (window.applyAppTheme) {
                            window.applyAppTheme();
                        }
                        window.dispatchEvent(new CustomEvent('theme-changed', { detail: val }));
                    }
                }"
                @theme-changed.window="preference = $event.detail"
                class="shrink-0"
            >
                <button
                    type="button"
                    @click="cycleTheme()"
                    class="btn btn-sm btn-ghost border border-base-300 bg-base-100 hover:bg-base-200 rounded-xl w-9 h-9 min-h-[36px] p-0 flex items-center justify-center transition-colors shadow-2xs"
                    :title="preference === 'system' ? 'Režim: Systém (kliknutím přepnout na Tmavý)' : ((preference === 'dark' || preference === 'events-dark') ? 'Režim: Tmavý (kliknutím přepnout na Světlý)' : 'Režim: Světlý (kliknutím přepnout na Systém)')"
                    aria-label="Přepnout motiv vzhledu"
                >
                    {{-- 1. Stav: Systém (Auto) - kontrastní půlkruh (standard pro Auto/Systém) --}}
                    <svg x-show="preference === 'system'" class="w-4 h-4 text-base-content/80 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="2" />
                        <path fill="currentColor" d="M12 3a9 9 0 0 1 0 18V3z" />
                    </svg>

                    {{-- 2. Stav: Tmavý - měsíc --}}
                    <svg x-show="preference === 'dark' || preference === 'events-dark'" class="w-4 h-4 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>

                    {{-- 3. Stav: Světlý - slunce --}}
                    <svg x-show="preference === 'light' || preference === 'events-light'" class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="4" stroke-width="2"></circle>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41m14.14-14.14l-1.41 1.41"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    {{-- HLAVNÍ OBSAHOVÁ OBLAST --}}
    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-8 space-y-5">

        {{-- FILTROVACÍ PANEL --}}
        <section class="card bg-base-100 shadow-sm border border-base-300 overflow-hidden">
            <div class="card-body p-3 sm:p-5 space-y-3 sm:space-y-4">
                {{-- 1. Vyhledávání a přepínač zobrazení --}}
                <div class="flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-center justify-between">
                    {{-- Search Input (kompaktní na mobilu, s decentním paddingem) --}}
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 sm:pl-4 flex items-center pointer-events-none text-base-content/40">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Hledat akci, kvíz, párty..."
                            class="input h-11 sm:h-13 input-bordered w-full pl-10 sm:pl-12 pr-10 bg-base-200/60 hover:bg-base-200 text-sm sm:text-base font-semibold focus:border-primary focus:bg-base-100 focus:outline-none rounded-xl sm:rounded-2xl shadow-xs transition-all"
                        />
                        @if(!empty($search))
                            <button
                                wire:click="$set('search', '')"
                                class="absolute inset-y-0 right-0 pr-3 sm:pr-3.5 flex items-center text-base-content/40 hover:text-base-content"
                                title="Vymazat hledání"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        @endif
                    </div>

                    {{-- Přepínač pohledů: Přehled vs Kalendář vs Mapa --}}
                    <div class="join bg-base-200 p-0.5 sm:p-1 rounded-xl border border-base-300 w-full sm:w-auto shrink-0">
                        <button
                            wire:click="setViewMode('cards')"
                            class="btn btn-xs sm:btn-sm join-item flex-1 sm:flex-initial gap-1.5 font-bold text-xs {{ $viewMode === 'cards' ? 'btn-primary' : 'btn-ghost text-base-content/70' }}"
                        >
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            <span>Přehled</span>
                        </button>
                        <button
                            wire:click="setViewMode('calendar')"
                            class="btn btn-xs sm:btn-sm join-item flex-1 sm:flex-initial gap-1.5 font-bold text-xs {{ $viewMode === 'calendar' ? 'btn-primary' : 'btn-ghost text-base-content/70' }}"
                        >
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>Kalendář</span>
                        </button>
                        <button
                            wire:click="setViewMode('map')"
                            class="btn btn-xs sm:btn-sm join-item flex-1 sm:flex-initial gap-1.5 font-bold text-xs {{ $viewMode === 'map' ? 'btn-primary' : 'btn-ghost text-base-content/70' }}"
                        >
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                            <span>Mapa Brna</span>
                        </button>
                    </div>
                </div>

                {{-- 2. Časové filtry (v režimu Kalendář skryto – den se vybírá přímo v kalendáři) --}}
                @if($viewMode !== 'calendar')
                <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto pb-1 scrollbar-none">
                    <span class="text-[11px] font-black uppercase tracking-wider text-slate-600 dark:text-slate-400 pr-1 shrink-0">Kdy:</span>
                    @php
                        $dateOptions = [
                            'all' => 'Všechny dny',
                            'today' => 'Dnes',
                            'tomorrow' => 'Zítra',
                            'this_week' => 'Tento týden',
                            'next_week' => 'Příští týden',
                        ];
                    @endphp
                    @foreach($dateOptions as $key => $label)
                        <button
                            wire:click="setDateFilter('{{ $key }}')"
                            class="px-3.5 py-1.5 sm:py-2 rounded-xl text-xs font-bold shrink-0 transition-all cursor-pointer whitespace-nowrap {{ $dateFilter === $key ? 'bg-primary text-primary-content shadow-sm' : 'bg-base-200 text-base-content/80 hover:bg-base-300 border border-base-300' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
                @endif

                {{-- 3. Univerzity a Vstupné --}}
                <div class="flex flex-wrap items-center justify-between gap-2.5 pt-2 border-t border-base-200">
                    {{-- Univerzity --}}
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none">
                        <span class="text-[11px] font-black uppercase tracking-wider text-slate-600 dark:text-slate-400 pr-1 shrink-0">Škola:</span>
                        @foreach(['' => 'Všechny', 'MUNI' => 'MUNI', 'VUT' => 'VUT', 'MENDELU' => 'MENDELU', 'UNOB' => 'UNOB', 'VETUNI' => 'VETUNI'] as $code => $uLabel)
                            <button
                                wire:click="setUniversity('{{ $code }}')"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold shrink-0 transition-all cursor-pointer whitespace-nowrap {{ $selectedUniversity === $code ? 'bg-primary text-primary-content border border-primary shadow-sm font-extrabold' : 'bg-base-200 text-base-content/75 hover:bg-base-300 hover:text-base-content border border-base-300' }}"
                            >
                                {{ $uLabel }}
                            </button>
                        @endforeach
                    </div>

                    {{-- Vstupné zdarma toggle --}}
                    <div class="flex items-center gap-2">
                        <label for="filter-only-free" class="cursor-pointer flex items-center gap-2 py-0 px-1">
                            <span class="text-xs font-bold text-base-content/80 select-none">Pouze zdarma</span>
                            <input
                                id="filter-only-free"
                                type="checkbox"
                                wire:model.live="onlyFree"
                                class="toggle toggle-primary toggle-sm cursor-pointer"
                            />
                        </label>
                    </div>
                </div>

                {{-- 4. Kategorie chips s přesnými dynamickými počty --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none pt-1">
                    <button
                        wire:click="setCategory('')"
                        class="px-4 py-2 rounded-full text-xs font-bold shrink-0 transition-all cursor-pointer whitespace-nowrap border flex items-center gap-1.5 {{ empty($selectedCategory) ? 'bg-primary text-primary-content border-primary shadow-sm' : 'bg-base-200 text-base-content/80 border-base-300 hover:bg-base-300' }}"
                    >
                        <span>Všechny kategorie</span>
                        <span class="{{ empty($selectedCategory) ? 'text-white/95' : 'text-slate-600 dark:text-slate-400' }} text-[11px] font-semibold">({{ $allCategoriesCount }})</span>
                    </button>
                    @foreach($categories as $cat)
                        <button
                            wire:click="setCategory('{{ $cat->slug }}')"
                            class="px-4 py-2 rounded-full text-xs font-bold shrink-0 transition-all cursor-pointer whitespace-nowrap border flex items-center gap-1.5 {{ $selectedCategory === $cat->slug ? 'bg-primary text-primary-content border-primary shadow-sm' : ($cat->events_count > 0 ? 'bg-base-200 text-base-content/80 border-base-300 hover:bg-base-300' : 'bg-base-200/50 text-base-content/40 border-base-200 hover:bg-base-200') }}"
                        >
                            <span>{{ $cat->name }}</span>
                            <span class="{{ $selectedCategory === $cat->slug ? 'text-white/95' : ($cat->events_count > 0 ? 'text-slate-600 dark:text-slate-400' : 'text-slate-400 dark:text-slate-500') }} text-[11px] font-semibold">({{ $cat->events_count }})</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- STATUSOVÁ LIŠTA S POČTEM VÝSLEDKŮ --}}
        <div class="flex items-center justify-between px-1 text-xs text-base-content/70">
            <div class="flex items-center gap-2 flex-wrap">
                @if(empty($search) && empty($selectedCategory) && empty($selectedUniversity) && $dateFilter === 'all' && !$onlyFree)
                    <span>Celkem <strong class="text-base-content font-black">{{ $totalUpcomingCount }}</strong> studentských akcí</span>
                @else
                    <span>Nalezeno <strong class="text-base-content font-black">{{ $totalEventsCount }}</strong> z {{ $totalUpcomingCount }} studentských akcí</span>
                    @if(!empty($search))
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary/10 text-primary border border-primary/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            sémantické hledání
                        </span>
                    @else
                        <span class="text-primary font-bold">(filtrováno)</span>
                    @endif
                @endif
            </div>

            @if(!empty($search) || !empty($selectedCategory) || !empty($selectedUniversity) || $dateFilter !== 'all' || $onlyFree)
                <button
                    wire:click="resetFilters"
                    class="text-error hover:underline font-bold text-xs flex items-center gap-1"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Zrušit filtry
                </button>
            @endif
        </div>

        {{-- ZOBRAZENÍ: KALENDÁŘ --}}
        @if($viewMode === 'calendar')
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 items-start">
                {{-- Levý sloupec: Měsíční mřížka --}}
                <div class="lg:col-span-7 xl:col-span-8 card bg-base-100 shadow-sm border border-base-300 overflow-hidden">
                    <div class="card-body p-3.5 sm:p-5 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="text-base sm:text-lg font-black tracking-tight text-base-content">
                                {{ $calendarMonthLabel }}
                            </h2>
                            <div class="join bg-base-200 p-0.5 rounded-xl border border-base-300">
                                <button
                                    type="button"
                                    wire:click="previousCalendarMonth"
                                    class="btn btn-xs sm:btn-sm btn-ghost join-item font-bold"
                                    aria-label="Předchozí měsíc"
                                >
                                    &larr;
                                </button>
                                <button
                                    type="button"
                                    wire:click="goToTodayCalendar"
                                    class="btn btn-xs sm:btn-sm btn-ghost join-item font-bold text-xs px-3"
                                >
                                    Dnes
                                </button>
                                <button
                                    type="button"
                                    wire:click="nextCalendarMonth"
                                    class="btn btn-xs sm:btn-sm btn-ghost join-item font-bold"
                                    aria-label="Další měsíc"
                                >
                                    &rarr;
                                </button>
                            </div>
                        </div>

                        {{-- Hlavička dnů v týdnu --}}
                        <div class="grid grid-cols-7 gap-1 sm:gap-1.5 text-center">
                            @foreach(['Po', 'Út', 'St', 'Čt', 'Pá', 'So', 'Ne'] as $dayName)
                                <div class="text-[11px] font-black uppercase tracking-wider text-base-content/50 py-1">
                                    {{ $dayName }}
                                </div>
                            @endforeach
                        </div>

                        {{-- Buňky dnů --}}
                        <div class="grid grid-cols-7 gap-1 sm:gap-1.5">
                            @foreach($calendarDays as $cell)
                                <button
                                    type="button"
                                    wire:click="selectCalendarDate('{{ $cell['date'] }}')"
                                    class="group relative flex flex-col items-start justify-between p-1.5 sm:p-2 min-h-[58px] sm:min-h-[82px] rounded-xl border text-left transition-all cursor-pointer {{ $cell['isSelected'] ? 'bg-primary text-primary-content border-primary shadow-sm' : ($cell['isCurrentMonth'] ? 'bg-base-100 hover:bg-base-200 border-base-300 text-base-content' : 'bg-base-200/40 hover:bg-base-200 border-base-300/60 text-base-content/40') }} {{ $cell['isToday'] && !$cell['isSelected'] ? 'ring-2 ring-primary/70' : '' }}"
                                >
                                    <div class="w-full flex items-center justify-between gap-1">
                                        <span class="text-xs sm:text-sm font-black leading-none">
                                            {{ $cell['day'] }}
                                        </span>
                                        @if($cell['count'] >= 2)
                                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-black leading-none {{ $cell['isSelected'] ? 'bg-primary-content/20 text-primary-content' : 'bg-primary/15 text-primary' }}">
                                                {{ $cell['count'] }}
                                            </span>
                                        @elseif($cell['count'] === 1)
                                            <span class="w-1.5 h-1.5 rounded-full {{ $cell['isSelected'] ? 'bg-primary-content' : 'bg-primary' }}"></span>
                                        @endif
                                    </div>

                                    @if(!empty($cell['previewTitles']))
                                        <div class="hidden sm:flex flex-col gap-0.5 w-full mt-1 overflow-hidden">
                                            @foreach($cell['previewTitles'] as $previewTitle)
                                                <span class="text-[10px] leading-tight font-semibold truncate w-full {{ $cell['isSelected'] ? 'text-primary-content/90' : 'text-base-content/75' }}">
                                                    {{ $previewTitle }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Pravý sloupec: Akce vybraného dne --}}
                <div class="lg:col-span-5 xl:col-span-4 card bg-base-100 shadow-sm border border-base-300 overflow-hidden">
                    <div class="card-body p-4 sm:p-5 space-y-4">
                        <div class="flex items-start justify-between gap-2 pb-3 border-b border-base-200">
                            <div>
                                <div class="text-[11px] font-black uppercase tracking-wider text-primary">
                                    Vybraný den
                                </div>
                                <h3 class="text-base sm:text-lg font-black text-base-content capitalize">
                                    {{ $selectedDayLabel }}
                                </h3>
                            </div>
                            <span class="text-xs font-bold text-base-content/60 shrink-0 pt-1">
                                {{ $selectedDayEvents->count() }} {{ $selectedDayEvents->count() === 1 ? 'akce' : ($selectedDayEvents->count() >= 2 && $selectedDayEvents->count() <= 4 ? 'akce' : 'akcí') }}
                            </span>
                        </div>

                        @if($selectedDayEvents->isEmpty())
                            <div class="py-8 text-center space-y-2">
                                <p class="text-sm font-bold text-base-content/70">
                                    Na tento den nejsou žádné akce odpovídající filtrům.
                                </p>
                                <p class="text-xs text-base-content/50">
                                    Vyberte jiný den označený v kalendáři nebo upravte filtry výše.
                                </p>
                                @if(!empty($search) || !empty($selectedCategory) || !empty($selectedUniversity) || $onlyFree)
                                    <button
                                        type="button"
                                        wire:click="resetFilters"
                                        class="btn btn-xs btn-outline mt-2 font-bold"
                                    >
                                        Zrušit filtry
                                    </button>
                                @endif
                            </div>
                        @else
                            <div class="space-y-3 max-h-[540px] overflow-y-auto pr-0.5">
                                @foreach($selectedDayEvents as $calEvent)
                                    <article class="p-3 rounded-xl bg-base-200/60 hover:bg-base-200 border border-base-300 transition-colors space-y-1.5">
                                        <div class="flex items-center justify-between gap-2 text-[11px] font-bold">
                                            <span class="text-primary">
                                                {{ $calEvent->is_all_day ? 'Celý den' : $calEvent->starts_at->format('H:i') }}@if(!$calEvent->is_all_day && $calEvent->ends_at && $calEvent->ends_at->isSameDay($calEvent->starts_at)) – {{ $calEvent->ends_at->format('H:i') }}@endif
                                            </span>
                                            <span class="text-base-content/60 truncate">
                                                {{ $calEvent->category?->name ?? 'Akce' }} • {{ $calEvent->formatted_price }}
                                            </span>
                                        </div>

                                        <a
                                            href="{{ route('event.detail', $calEvent->slug) }}"
                                            class="block text-sm font-black text-base-content hover:text-primary transition-colors leading-snug"
                                        >
                                            {{ $calEvent->title }}
                                        </a>

                                        <div class="flex items-center justify-between gap-2 pt-1 text-xs text-base-content/70">
                                            <span class="truncate">
                                                {{ $calEvent->location_display ?: 'Brno' }}
                                            </span>
                                            <a
                                                href="{{ route('event.detail', $calEvent->slug) }}"
                                                class="text-primary font-bold hover:underline shrink-0"
                                            >
                                                Detail &rarr;
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- ZOBRAZENÍ: MAPA BRNA --}}
        @if($viewMode === 'map')
            <section class="card bg-base-100 shadow-sm border border-base-300 overflow-hidden">
                <div class="card-body p-3.5 sm:p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm sm:text-base font-bold text-base-content">
                            Místa akcí a kluby v Brně
                        </h2>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-base-200 text-base-content/80 border border-base-300">
                            {{ count($mapMarkers) }} míst s akcí
                        </span>
                    </div>

                    <div
                        x-data="brnoEventsMap(@js($mapMarkers))"
                        @markers-updated.window="updateMarkers($event.detail.markers)"
                        class="w-full h-[420px] sm:h-[500px] rounded-xl bg-base-200 border border-base-300 z-10 overflow-hidden relative"
                    >
                        <div x-ref="mapContainer" wire:ignore class="w-full h-full"></div>
                    </div>
                </div>
            </section>
        @endif

        {{-- ZOBRAZENÍ: SEZNAM KARET --}}
        @if($viewMode === 'cards')
            @if($events->isEmpty())
                <div class="card bg-base-100 border border-base-300 p-8 sm:p-12 text-center">
                    <div class="max-w-md mx-auto space-y-3">
                        <div class="w-12 h-12 rounded-full bg-base-200 mx-auto flex items-center justify-center text-base-content/40">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold">Žádná akce neodpovídá zvoleným filtrům</h3>
                        <p class="text-xs text-base-content/70">Zkuste rozšířit časové rozmezí nebo vyčistit hledaný výraz.</p>
                        <button wire:click="resetFilters" class="btn btn-primary btn-sm font-bold">
                            Zobrazit všechny nadcházející akce
                        </button>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                    @foreach($events as $event)
                        <div wire:key="event-card-{{ $event->id }}" class="card bg-base-100 shadow-xs hover:shadow-lg border border-base-300 transition-all duration-200 flex flex-col justify-between overflow-hidden group rounded-2xl">
                            {{-- Horní část: Obrázek & Odznaky s velkorysým paddingem --}}
                            <a href="/akce/{{ $event->slug }}" wire:navigate.hover class="relative aspect-[16/9] w-full bg-base-300 overflow-hidden block">
                                <img
                                    src="{{ $event->cover_image_url }}"
                                    alt="{{ $event->title }}"
                                    class="w-full h-full object-cover object-[center_35%] group-hover:scale-105 transition-transform duration-300"
                                    @if($loop->first)
                                        fetchpriority="high"
                                    @else
                                        loading="lazy"
                                    @endif
                                    decoding="async"
                                    onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=800&q=75';"
                                />

                                {{-- Odznaky přes obrázek --}}
                                <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                    @if($event->category)
                                        <span class="px-3 py-1 rounded-lg text-xs font-bold backdrop-blur-md bg-neutral/85 text-neutral-content shadow-sm whitespace-nowrap">
                                            {{ $event->category->name }}
                                        </span>
                                    @endif

                                    @if($event->is_featured)
                                        <span class="px-3 py-1 rounded-lg text-xs font-bold bg-accent text-accent-content shadow-sm whitespace-nowrap">
                                            Tip
                                        </span>
                                    @endif
                                </div>

                                <div class="absolute top-3 right-3">
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold shadow-sm whitespace-nowrap {{ $event->price_type === 'free' ? 'bg-success text-success-content' : 'bg-primary text-primary-content' }}">
                                        {{ $event->formatted_price }}
                                    </span>
                                </div>

                                {{-- Datum v levém dolním rohu bez ikony hodin --}}
                                <div class="absolute bottom-2.5 left-2.5 bg-base-100/95 backdrop-blur-md px-3 py-1 rounded-lg text-xs font-bold text-base-content border border-base-300 shadow-sm flex items-center gap-1.5 whitespace-nowrap">
                                    @if($event->is_ongoing && $event->ends_at)
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
                                        <span class="text-amber-600 dark:text-amber-400 font-extrabold">Probíhá • do {{ $event->ends_at->format('j. n.') }}</span>
                                    @elseif($event->is_multi_day && $event->ends_at)
                                        <span>{{ $event->formatted_date_range }}</span>
                                    @else
                                        <span>{{ $event->formatted_date_range }}</span>
                                    @endif
                                </div>
                            </a>

                            {{-- Tělo karty --}}
                            <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3">
                                <div class="space-y-2">
                                    {{-- Spolek / Pořadatel s jasně čitelným odznakem --}}
                                    <div class="flex items-center gap-2 text-xs">
                                        @if($event->organization)
                                            @php
                                                $uBadge = match($event->organization->university) {
                                                    'MUNI' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800',
                                                    'VUT' => 'bg-red-50 text-red-700 dark:bg-red-950/60 dark:text-red-300 border border-red-200 dark:border-red-800',
                                                    'MENDELU' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800',
                                                    'UNOB' => 'bg-amber-50 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800',
                                                    'VETUNI' => 'bg-purple-50 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300 border border-purple-200 dark:border-purple-800',
                                                    default => 'bg-base-200 text-slate-700 dark:text-slate-300 border border-base-300',
                                                };
                                            @endphp
                                            <span class="px-2 py-0.5 rounded text-[11px] font-black uppercase tracking-wider {{ $uBadge }}">
                                                {{ $event->organization->university }}
                                            </span>
                                            <span class="font-semibold text-base-content/80 truncate">
                                                {{ $event->organization->name }}
                                            </span>
                                        @else
                                            <span class="font-semibold text-base-content/60">Studentská akce</span>
                                        @endif
                                    </div>

                                    {{-- Titulek s odkazem --}}
                                    <a
                                        href="/akce/{{ $event->slug }}"
                                        wire:navigate.hover
                                        class="font-black text-base sm:text-lg leading-snug tracking-tight text-base-content group-hover:text-primary transition-colors cursor-pointer line-clamp-2 block"
                                    >
                                        {{ $event->title }}
                                    </a>

                                    {{-- Místo konání bez ikony --}}
                                    <div class="text-xs text-base-content/70 truncate">
                                        {{ $event->location_display }}
                                    </div>

                                    {{-- Krátký popis --}}
                                    <p class="text-xs text-base-content/70 line-clamp-2 pt-1 leading-relaxed">
                                        {{ $event->short_description ?: strip_tags($event->description) }}
                                    </p>
                                </div>

                                {{-- Tlačítka akcí --}}
                                <div class="pt-3 border-t border-base-200">
                                    <a
                                        href="/akce/{{ $event->slug }}"
                                        wire:navigate.hover
                                        class="btn btn-ghost border border-base-300 hover:btn-primary font-bold text-xs w-full rounded-xl gap-1.5 inline-flex items-center justify-center"
                                    >
                                        <span>Detail akce</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- DYNAMICKÉ NAČÍTÁNÍ / INFINITE SCROLL S TLAČÍTKEM A INTERSECTION OBSERVEREM --}}
                @if($hasMore)
                    <div
                        x-data="{
                            observe() {
                                const observer = new IntersectionObserver((entries) => {
                                    if (entries[0].isIntersecting) {
                                        $wire.loadMore();
                                    }
                                }, { rootMargin: '350px' });
                                observer.observe(this.$el);
                            }
                        }"
                        x-init="observe()"
                        class="pt-10 pb-6 flex flex-col items-center justify-center gap-3"
                    >
                        <button
                            wire:click="loadMore"
                            wire:loading.attr="disabled"
                            type="button"
                            class="btn btn-outline border-base-300 hover:border-primary hover:bg-base-200 text-xs font-bold rounded-2xl px-6 gap-2 shadow-xs transition-all"
                        >
                            <span wire:loading.remove wire:target="loadMore">
                                Načíst další akce (zobrazeno {{ count($events) }} z {{ $totalEventsCount }})
                            </span>
                            <span wire:loading wire:target="loadMore" class="loading loading-spinner loading-xs text-primary"></span>
                            <span wire:loading wire:target="loadMore">Načítám další akce...</span>
                        </button>
                    </div>
                @endif
            @endif

            {{-- PROBÍHAJÍCÍ VÍCEDENNÍ AKCE (ODDĚLENÝ TOK VE SBALITELNÉ SEKCI) --}}
            @if(isset($ongoingEvents) && $ongoingEvents->isNotEmpty())
                <section
                    x-data="{ open: true }"
                    class="mt-12 pt-8 border-t border-base-300"
                >
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <button
                            @click="open = !open"
                            type="button"
                            class="flex items-center gap-2.5 text-left group cursor-pointer focus:outline-hidden"
                        >
                            <div class="w-8 h-8 rounded-xl bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center font-black">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-black text-base sm:text-lg text-base-content tracking-tight">
                                        Právě probíhající vícedenní akce
                                    </h3>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/25">
                                        {{ $ongoingEvents->count() }}
                                    </span>
                                </div>
                                <p class="text-xs text-base-content/60">
                                    Festivaly, výstavy a dlouhodobé akce, které již odstartovaly a můžete je navštívit
                                </p>
                            </div>
                        </button>

                        <button
                            @click="open = !open"
                            type="button"
                            class="btn btn-sm btn-ghost border border-base-300 rounded-xl text-xs font-bold gap-1.5 text-base-content/80 hover:text-base-content"
                        >
                            <span x-text="open ? 'Sbalit' : 'Zobrazit (' + {{ $ongoingEvents->count() }} + ')'"></span>
                            <svg
                                class="w-4 h-4 transition-transform duration-200"
                                :class="open ? 'rotate-180' : ''"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>

                    <div x-show="open" x-transition.opacity.duration.200ms class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                        @foreach($ongoingEvents as $event)
                            <div wire:key="ongoing-card-{{ $event->id }}" class="card bg-base-100 shadow-xs hover:shadow-lg border border-base-300 transition-all duration-200 flex flex-col justify-between overflow-hidden group rounded-2xl">
                                {{-- Horní část: Obrázek & Odznaky --}}
                                <a href="/akce/{{ $event->slug }}" wire:navigate.hover class="relative aspect-[16/9] w-full bg-base-300 overflow-hidden block">
                                    <img
                                        src="{{ $event->cover_image_url }}"
                                        alt="{{ $event->title }}"
                                        class="w-full h-full object-cover object-[center_35%] group-hover:scale-105 transition-transform duration-300"
                                        loading="lazy"
                                        decoding="async"
                                        onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=800&q=75';"
                                    />

                                    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                        @if($event->category)
                                            <span class="px-3 py-1 rounded-lg text-xs font-bold backdrop-blur-md bg-neutral/85 text-neutral-content shadow-sm whitespace-nowrap">
                                                {{ $event->category->name }}
                                            </span>
                                        @endif

                                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-black tracking-wide backdrop-blur-md bg-amber-500/90 text-white shadow-sm whitespace-nowrap inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                            <span>Probíhá</span>
                                        </span>
                                    </div>

                                    <div class="absolute top-3 right-3">
                                        <span class="px-3 py-1 rounded-lg text-xs font-bold shadow-sm whitespace-nowrap {{ $event->price_type === 'free' ? 'bg-success text-success-content' : 'bg-primary text-primary-content' }}">
                                            {{ $event->formatted_price }}
                                        </span>
                                    </div>

                                    {{-- Datum --}}
                                    <div class="absolute bottom-2.5 left-2.5 bg-base-100/95 backdrop-blur-md px-3 py-1 rounded-lg text-xs font-bold text-base-content border border-base-300 shadow-sm flex items-center gap-1.5 whitespace-nowrap">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
                                        <span class="text-amber-600 dark:text-amber-400 font-extrabold">Probíhá • do {{ $event->ends_at->format('j. n.') }}</span>
                                    </div>
                                </a>

                                {{-- Tělo karty --}}
                                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3">
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2 text-xs">
                                            @if($event->organization)
                                                @php
                                                    $uBadge = match($event->organization->university) {
                                                        'MUNI' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800',
                                                        'VUT' => 'bg-red-50 text-red-700 dark:bg-red-950/60 dark:text-red-300 border border-red-200 dark:border-red-800',
                                                        'MENDELU' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800',
                                                        'UNOB' => 'bg-amber-50 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800',
                                                        'VETUNI' => 'bg-purple-50 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300 border border-purple-200 dark:border-purple-800',
                                                        default => 'bg-base-200 text-slate-700 dark:text-slate-300 border border-base-300',
                                                    };
                                                @endphp
                                                <span class="px-2 py-0.5 rounded text-[11px] font-black uppercase tracking-wider {{ $uBadge }}">
                                                    {{ $event->organization->university }}
                                                </span>
                                                <span class="font-semibold text-base-content/80 truncate">
                                                    {{ $event->organization->name }}
                                                </span>
                                            @else
                                                <span class="font-semibold text-base-content/60">Studentská akce</span>
                                            @endif
                                        </div>

                                        <a
                                            href="/akce/{{ $event->slug }}"
                                            wire:navigate.hover
                                            class="font-black text-base sm:text-lg leading-snug tracking-tight text-base-content group-hover:text-primary transition-colors cursor-pointer line-clamp-2 block"
                                        >
                                            {{ $event->title }}
                                        </a>

                                        {{-- Místo konání bez ikony --}}
                                        <div class="text-xs text-base-content/70 truncate">
                                            {{ $event->location_display }}
                                        </div>

                                        <p class="text-xs text-base-content/70 line-clamp-2 pt-1 leading-relaxed">
                                            {{ $event->short_description ?: strip_tags($event->description) }}
                                        </p>
                                    </div>

                                    <div class="pt-3 border-t border-base-200">
                                        <a
                                            href="/akce/{{ $event->slug }}"
                                            wire:navigate.hover
                                            class="btn btn-ghost border border-base-300 hover:btn-primary font-bold text-xs w-full rounded-xl gap-1.5 inline-flex items-center justify-center"
                                        >
                                            <span>Detail akce</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @endif
    </main>

    {{-- FOOTER SE VSTUPEM PRO SPOLKY A PWA INSTALACÍ --}}
    <x-footer />
</div>

@script
<script>
    window.brnoEventsMap = function(initialMarkers) {
        return {
            markers: initialMarkers || [],
            map: null,
            markersLayer: null,
            pinIcon: null,

            init() {
                this.$nextTick(() => {
                    if (typeof L !== 'undefined') {
                        this.initLeaflet();
                    } else {
                        const checkLeaflet = setInterval(() => {
                            if (typeof L !== 'undefined') {
                                clearInterval(checkLeaflet);
                                this.initLeaflet();
                            }
                        }, 50);
                    }
                });
            },

            initLeaflet() {
                if (typeof L === 'undefined' || !this.$refs.mapContainer) return;

                if (this.map) {
                    try {
                        this.map.remove();
                    } catch (e) {}
                    this.map = null;
                }

                if (this.$refs.mapContainer && this.$refs.mapContainer._leaflet_id) {
                    delete this.$refs.mapContainer._leaflet_id;
                }

                this.map = L.map(this.$refs.mapContainer, {
                    scrollWheelZoom: true,
                    touchZoom: true,
                    dragging: true,
                    tap: true
                }).setView([49.1951, 16.6068], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(this.map);

                this.markersLayer = L.layerGroup().addTo(this.map);

                this.renderMarkers(this.markers);

                setTimeout(() => {
                    if (this.map) this.map.invalidateSize();
                }, 200);
            },

            createPinIcon(count = 1) {
                // Čísílko se zobrazí POUZE pokud je na daném místě 2 a více akcí (nikdy ne 1)
                const badgeHtml = count > 1 ? `
                    <div style="position: absolute; top: -6px; right: -6px; background: #0f172a; color: #ffffff; border: 2px solid #ffffff; min-width: 20px; height: 20px; padding: 0 4px; border-radius: 10px; font-size: 11px; font-weight: 900; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.4); z-index: 10;">
                        ${count}
                    </div>
                ` : '';

                return L.divIcon({
                    className: 'custom-map-pin',
                    html: `
                        <div style="position: relative; width: 34px; height: 34px; transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1);">
                            <div style="background-color: #3a7592; color: white; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2.5px solid #ffffff; box-shadow: 0 4px 10px rgba(0,0,0,0.35); cursor: pointer;">
                                <svg style="width: 17px; height: 17px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            ${badgeHtml}
                        </div>
                    `,
                    iconSize: [34, 34],
                    iconAnchor: [17, 34],
                    popupAnchor: [0, -34]
                });
            },

            escapeHtml(text) {
                if (text === null || text === undefined) return '';
                return String(text)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            },

            createPopupHtml(items) {
                if (!items) return '';
                const list = Array.isArray(items) ? items : [items];
                if (list.length === 0) return '';

                if (list.length === 1) {
                    const item = list[0];
                    const cat = this.escapeHtml(item.category || 'Akce');
                    const title = this.escapeHtml(item.title);
                    const venue = this.escapeHtml(item.venue);
                    const time = this.escapeHtml(item.time);
                    const price = this.escapeHtml(item.price);
                    const link = encodeURI('/akce/' + (item.slug || item.id));

                    return `
                        <div style="font-family: inherit; font-size: 13px; min-width: 220px; max-width: 270px; padding: 2px;">
                            <div style="font-size: 10px; font-weight: 800; color: #3a7592; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px;">
                                ${cat}
                            </div>
                            <strong style="display: block; font-size: 14px; font-weight: 900; line-height: 1.25; margin-bottom: 4px; color: #0f172a;">
                                ${title}
                            </strong>
                            <div style="color: #64748b; font-size: 11px; margin-bottom: 4px;">
                                ${venue}
                            </div>
                            <div style="font-weight: 800; font-size: 12px; color: #3a7592; margin-bottom: 8px;">
                                ${time} • ${price}
                            </div>
                            <a href="${link}" style="display: block; text-align: center; text-decoration: none; background: #3a7592; color: #ffffff; padding: 7px 12px; border-radius: 8px; font-weight: 800; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; cursor: pointer; box-shadow: 0 2px 4px rgba(58, 117, 146, 0.3);">
                                Zobrazit detail akce &rarr;
                            </a>
                        </div>
                    `;
                }

                // 2 a více akcí na stejném místě: seznam v přehledném popoveru
                const venueName = this.escapeHtml(list[0].venue || 'Brno');
                const eventCards = list.map(ev => {
                    const evCat = this.escapeHtml(ev.category || 'Akce');
                    const evTitle = this.escapeHtml(ev.title);
                    const evTime = this.escapeHtml(ev.time);
                    const evPrice = this.escapeHtml(ev.price);
                    const evLink = encodeURI('/akce/' + (ev.slug || ev.id));
                    return `
                    <a href="${evLink}" style="display: block; text-decoration: none; padding: 7px 9px; border-radius: 8px; background: #f8fafc; border: 1px solid #e2e8f0; margin-bottom: 5px; color: #0f172a; transition: background 0.15s, border-color 0.15s;" onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='#cbd5e1'" onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0'">
                        <div style="font-size: 9px; font-weight: 800; color: #3a7592; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1px;">
                            ${evCat}
                        </div>
                        <div style="font-size: 12px; font-weight: 800; line-height: 1.25; color: #0f172a; margin-bottom: 2px;">
                            ${evTitle}
                        </div>
                        <div style="font-size: 11px; font-weight: 700; color: #64748b;">
                            ${evTime} • <span style="color: #3a7592;">${evPrice}</span>
                        </div>
                    </a>
                `;
                }).join('');

                return `
                    <div style="font-family: inherit; font-size: 13px; min-width: 240px; max-width: 290px; padding: 2px;">
                        <div style="font-size: 10px; font-weight: 900; color: #3a7592; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px;">
                            ${venueName}
                        </div>
                        <div style="font-size: 13px; font-weight: 900; color: #0f172a; margin-bottom: 8px;">
                            ${list.length} akce na tomto místě
                        </div>
                        <div style="max-height: 220px; overflow-y: auto; padding-right: 2px;">
                            ${eventCards}
                        </div>
                    </div>
                `;
            },

            updateMarkers(newMarkers) {
                this.markers = newMarkers || [];
                if (!this.map) {
                    this.initLeaflet();
                    return;
                }
                this.renderMarkers(this.markers);
            },

            renderMarkers(markersList) {
                if (!this.map || !this.markersLayer) return;

                this.markersLayer.clearLayers();
                const bounds = [];

                // 1. Seskupení markerů podle shodných souřadnic
                const groups = {};
                (markersList || []).forEach(item => {
                    if (!item.lat || !item.lng) return;
                    const key = `${item.lat.toFixed(4)}_${item.lng.toFixed(4)}`;
                    if (!groups[key]) {
                        groups[key] = {
                            centerLat: item.lat,
                            centerLng: item.lng,
                            items: []
                        };
                    }
                    groups[key].items.push(item);
                });

                // 2. Vykreslení: přesně 1 špendlík na bod. Pokud je akcí 2+, nese badge s číslem (2, 3...)
                Object.values(groups).forEach(group => {
                    const total = group.items.length;
                    const center = [group.centerLat, group.centerLng];
                    bounds.push(center);

                    const pinIcon = this.createPinIcon(total);
                    const marker = L.marker(center, {
                        icon: pinIcon,
                        zIndexOffset: total > 1 ? 50 : 0
                    }).addTo(this.markersLayer);

                    marker.bindPopup(this.createPopupHtml(group.items));
                });

                if (bounds.length > 0) {
                    this.map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
                } else {
                    this.map.setView([49.1951, 16.6068], 13);
                }

                setTimeout(() => {
                    if (this.map) this.map.invalidateSize();
                }, 100);
            }
        };
    };
</script>
@endscript
