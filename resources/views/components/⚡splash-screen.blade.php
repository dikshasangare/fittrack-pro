<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component
{
    public function getStarted(): void
    {
        $this->redirect(route('auth'), navigate: true);
    }
};
?>

<div class="flex flex-col h-full pt-safe pb-safe px-6">

    {{-- Logo + Branding — vertically centered --}}
    <div class="flex-1 flex flex-col items-center justify-center gap-6">

        {{-- Animated logo mark --}}
        <div class="animate-splash-logo relative">
            {{-- Pulse ring behind logo --}}
            <div class="animate-pulse-ring absolute inset-0 rounded-3xl"
                style="background: var(--accent-glow);"></div>

            {{-- Logo container --}}
            <div class="animate-float relative w-28 h-28 rounded-3xl flex items-center justify-center"
                style="background: linear-gradient(135deg, var(--accent) 0%, #8b5cf6 50%, var(--accent-2) 100%); box-shadow: 0 8px 48px var(--accent-glow), 0 0 0 1px rgba(255,255,255,0.15) inset;">
                {{-- App icon: "FT" lettermark --}}
                <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">

                    <!-- F -->
                    <path d="M8 14V42" stroke="white" stroke-width="4.5" stroke-linecap="round" />
                    <path d="M8 14H24" stroke="white" stroke-width="4.5" stroke-linecap="round" />
                    <path d="M8 28H20" stroke="white" stroke-width="4.5" stroke-linecap="round" />

                    <!-- T (moved right for spacing) -->
                    <path d="M34 14H50" stroke="white" stroke-width="4.5" stroke-linecap="round" />
                    <path d="M42 14V42" stroke="white" stroke-width="4.5" stroke-linecap="round" />

                </svg>
            </div>
        </div>

        {{-- App name --}}
        <div class="text-center space-y-2">
            <h1 class="animate-splash-text font-display text-5xl font-800 tracking-tight"
                style="color: var(--text-hi); letter-spacing: -0.03em;">
                FitTrack-Pro
            </h1>
            <p class="animate-splash-sub text-base font-light"
                style="color: var(--text-mid); letter-spacing: 0.02em;">
                Your life, beautifully organized.
            </p>
        </div>

        {{-- Decorative dots --}}
        <div class="animate-splash-sub flex gap-2 mt-2">
            <span class="w-1.5 h-1.5 rounded-full" style="background: var(--accent);"></span>
            <span class="w-1.5 h-1.5 rounded-full opacity-50" style="background: var(--accent);"></span>
            <span class="w-1.5 h-1.5 rounded-full opacity-25" style="background: var(--accent);"></span>
        </div>

    </div>

    {{-- Bottom CTA section --}}
    <div class="animate-splash-btn space-y-4 mb-2">

        {{-- Feature pills --}}
        <div class="flex justify-center gap-2 mb-6">
            @foreach(['✦ Private', '✦ Fast', '✦ Elegant'] as $tag)
            <span class="px-3 py-1 rounded-full text-xs font-medium"
                style="background: var(--bg-glass); border: 1px solid var(--border); color: var(--text-mid);">
                {{ $tag }}
            </span>
            @endforeach
        </div>

        {{-- Get Started button --}}
        <button
            wire:click="getStarted"
            class="btn-primary w-full py-4 rounded-2xl font-display font-semibold text-lg text-white
                   flex items-center justify-center gap-3 select-none">
            <span>Get Started</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </button>

        {{-- Already have account --}}
        <p class="text-center text-sm" style="color: var(--text-lo);">
            Already have an account?
            <button wire:click="getStarted" class="font-medium" style="color: var(--accent);">
                Sign in
            </button>
        </p>

    </div>
</div>