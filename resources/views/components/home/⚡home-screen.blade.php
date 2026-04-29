<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.app')] class extends Component
{
    public string $activeTab = 'home';

    public array $tasks = [
        ['id' => 1, 'title' => 'Review design mockups',    'done' => false, 'tag' => 'Work',     'color' => '#6c63ff'],
        ['id' => 2, 'title' => 'Morning run — 5km',        'done' => true,  'tag' => 'Health',   'color' => '#22d3ee'],
        ['id' => 3, 'title' => 'Read 30 pages',            'done' => false, 'tag' => 'Personal', 'color' => '#f59e0b'],
        ['id' => 4, 'title' => 'Call with the team',       'done' => false, 'tag' => 'Work',     'color' => '#6c63ff'],
        ['id' => 5, 'title' => 'Grocery shopping',         'done' => true,  'tag' => 'Personal', 'color' => '#f59e0b'],
    ];

    public array $stats = [
        ['label' => 'Tasks Done',  'value' => '12', 'icon' => '✅'],
        ['label' => 'Streak',      'value' => '7d',  'icon' => '🔥'],
        ['label' => 'Focus hrs',   'value' => '3.5', 'icon' => '⏱'],
    ];

    // Data based on the image provided
    public array $metrics = [
        ['label' => 'Calories', 'value' => '1,840', 'unit' => 'kcal', 'progress' => 70, 'color' => '#6366f1', 'icon' => '🔥'],
        ['label' => 'Workout',  'value' => '45',    'unit' => 'min',  'progress' => 80, 'color' => '#22c55e', 'icon' => '⏱️'],
        ['label' => 'Water',    'value' => '2,100', 'unit' => 'ml',   'progress' => 60, 'color' => '#8b5cf6', 'icon' => '💧'],
    ];

    public array $recentWorkouts = [
        ['type' => 'High Intensity Interval Training', 'session' => 'Morning Session', 'time' => '35 min', 'kcal' => 420],
        ['type' => 'Upper Body Strength', 'session' => 'Gym', 'time' => '50 min', 'kcal' => 310],
        ['type' => 'Evening Yoga Flow', 'session' => 'Home', 'time' => '20 min', 'kcal' => 115],
    ];

    #[Computed]
    public function userName()
    {
        return auth()->user()->name ?? 'Explorer';
    }

    #[Computed]
    public function greeting()
    {
        $hour = now()->format('G'); // Returns 0-23
        return match (true) {
            $hour < 12 => 'Good morning ☀️',
            $hour < 17 => 'Good afternoon ☕',
            default    => 'Good evening 🌙',
        };
    }

    #[Computed]
    public function taskStats()
    {
        $total = count($this->tasks);
        $done = collect($this->tasks)->where('done', true)->count();
        return [
            'total' => $total,
            'done' => $done,
            'percentage' => $total > 0 ? round(($done / $total) * 100) : 0,
        ];
    }

    public function toggleTask(int $id): void
    {
        foreach ($this->tasks as &$task) {
            if ($task['id'] === $id) {
                $task['done'] = ! $task['done'];
                break;
            }
        }
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirect(route('splash'), navigate: true);
    }
};
?>

<div class="flex flex-col h-full pt-safe pb-safe screen-enter bg-main ">

    {{-- HEADER --}}
    <div class="flex items-center justify-between px-6 py-5">
        <div>
            <p class="text-xs font-medium tracking-widest uppercase opacity-60" style="color: var(--text-lo);">
                {{ $this->greeting }},
            </p>
            <h1 class="font-display text-2xl font-bold leading-tight" style="color: var(--text-hi);">
                {{ explode(' ', $this->userName)[0] }} 👋
            </h1>
        </div>

        <button wire:click="logout"
            class="w-11 h-11 rounded-2xl flex items-center justify-center text-lg font-bold text-white shadow-lg"
            style="background: linear-gradient(135deg, var(--accent), #8b5cf6);">
            {{ strtoupper(substr($this->userName, 0, 1)) }}
        </button>
    </div>

    <div class="flex-1  px-6 space-y-6 pb-6">

        {{-- PROGRESS CARD --}}
        <div class="rounded-3xl p-5 text-white shadow-2xl shadow-indigo-500/20"
            style="background: linear-gradient(135deg, var(--accent) 0%, #8b5cf6 60%, var(--accent-2) 100%);">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-white/70 text-xs font-medium uppercase tracking-wider">Today's Progress</p>
                    <p class="font-display text-3xl font-bold mt-0.5">
                        {{ $this->taskStats['done'] }}<span class="text-white/50 text-xl font-normal">/{{ $this->taskStats['total'] }}</span>
                    </p>
                </div>

                <div class="relative w-16 h-16">
                    @php
                    $radius = 22;
                    $circum = 2 * M_PI * $radius;
                    $offset = $circum - ($this->taskStats['percentage'] / 100) * $circum;
                    @endphp
                    <svg class="w-16 h-16 -rotate-90" viewBox="0 0 56 56">
                        <circle cx="28" cy="28" r="{{ $radius }}" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="5" />
                        <circle cx="28" cy="28" r="{{ $radius }}" fill="none" stroke="white" stroke-width="5"
                            stroke-linecap="round" stroke-dasharray="{{ $circum }}"
                            style="stroke-dashoffset: {{ $offset }}; transition: stroke-dashoffset 0.6s cubic-bezier(0.4, 0, 0.2, 1);" />
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center font-bold text-sm">
                        {{ $this->taskStats['percentage'] }}%
                    </span>
                </div>
            </div>
            <div class="w-full h-1.5 rounded-full bg-white/20 overflow-hidden">
                <div class="h-full bg-white transition-all duration-700" style="width: {{ $this->taskStats['percentage'] }}%"></div>
            </div>
        </div>

        {{-- STATS ROW --}}
        <div class="grid grid-cols-3 gap-3">
            @foreach($stats as $stat)
            <div class="glass rounded-2xl p-3.5 text-center border border-white/10">
                <p class="text-2xl mb-1">{{ $stat['icon'] }}</p>
                <p class="font-display font-bold text-lg" style="color: var(--text-hi);">{{ $stat['value'] }}</p>
                <p class="text-[10px] uppercase tracking-tighter opacity-60" style="color: var(--text-lo);">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- TASKS SECTION --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-display font-bold text-lg" style="color: var(--text-hi);">Today's Tasks</h2>
                <button class="text-xs font-semibold" style="color: var(--accent);">See all</button>
            </div>

            <div class="space-y-2.5">
                @foreach($tasks as $task)
                <button wire:click="toggleTask({{ $task['id'] }})"
                    class="glass w-full rounded-2xl px-4 py-3.5 flex items-center gap-3.5 transition-all active:scale-95 text-left border border-white/5"
                    style="{{ $task['done'] ? 'opacity: 0.5;' : '' }}">

                    <div class="w-6 h-6 rounded-full flex-shrink-0 flex items-center justify-center transition-all"
                        style="{{ $task['done'] ? 'background:' . $task['color'] : 'border: 2px solid rgba(255,255,255,0.2)' }}">
                        @if($task['done'])
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate {{ $task['done'] ? 'line-through opacity-50' : '' }}" style="color: var(--text-hi);">
                            {{ $task['title'] }}
                        </p>
                    </div>

                    <span class="text-[10px] px-2 py-0.5 rounded-lg font-bold uppercase tracking-wider"
                        style="background: {{ $task['color'] }}20; color: {{ $task['color'] }}; border: 1px solid {{ $task['color'] }}30;">
                        {{ $task['tag'] }}
                    </span>
                </button>
                @endforeach
            </div>
        </div>

        {{-- QUICK ACTIONS restord --}}
        <div class="space-y-3">
            <h2 class="font-display font-bold text-lg" style="color: var(--text-hi);">Quick Actions</h2>
            <div class="grid grid-cols-2 gap-3">
                @foreach([
                ['icon' => '📝', 'label' => 'New Task', 'sub' => 'Add to list'],
                ['icon' => '📊', 'label' => 'Analytics', 'sub' => 'View stats'],
                ['icon' => '🎯', 'label' => 'Goals', 'sub' => 'Track targets'],
                ['icon' => '⚙️', 'label' => 'Settings', 'sub' => 'Preferences'],
                ] as $action)
                <button class="glass rounded-2xl p-4 flex flex-col items-start gap-1 active:scale-95 transition-transform border border-white/5">
                    <span class="text-2xl mb-1">{{ $action['icon'] }}</span>
                    <p class="font-bold text-sm" style="color: var(--text-hi);">{{ $action['label'] }}</p>
                    <p class="text-[10px] opacity-60" style="color: var(--text-lo);">{{ $action['sub'] }}</p>
                </button>
                @endforeach
            </div>
        </div>
    </div>
</div>