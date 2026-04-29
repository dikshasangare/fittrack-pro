<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component
{
    // Toggle between 'login' and 'register'
    public string $mode = 'login';

    // Shared fields
    #[Validate]
    public string $email = '';

    #[Validate]
    public string $password = '';

    // Register-only fields
    #[Validate]
    public string $name = '';

    #[Validate]
    public string $password_confirmation = '';

    // UI state
    public bool $showPassword = false;
    public bool $isLoading = false;
    public ?string $successMessage = null;

    public function switchMode(string $mode): void
    {
        $this->mode = $mode;
        $this->reset(['email', 'password', 'name', 'password_confirmation', 'successMessage']);
        $this->resetValidation();
    }

    protected function rules(): array
    {
        if ($this->mode === 'login') {
            return [
                'email'    => 'required|email',
                'password' => 'required|min:6',
            ];
        }

        return [
            'name'                  => 'required|min:2|max:60',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8',
            'password_confirmation' => 'required|same:password',
        ];
    }

    protected function messages(): array
    {
        return [
            'email.required'                  => 'Email address is required.',
            'email.email'                     => 'Please enter a valid email.',
            'email.unique'                    => 'This email is already registered.',
            'password.required'               => 'Password is required.',
            'password.min'                    => 'Password must be at least :min characters.',
            'password_confirmation.required'  => 'Please confirm your password.',
            'password_confirmation.same'      => 'Passwords do not match.',
            'name.required'                   => 'Your name is required.',
            'name.min'                        => 'Name must be at least 2 characters.',
        ];
    }

    public function login(): void
    {
        $this->validate();
        $this->isLoading = true;

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], true)) {
            session()->regenerate();
            $this->redirect(route('home'), navigate: true);
        } else {
            $this->isLoading = false;
            $this->addError('email', 'These credentials do not match our records.');
        }
    }

    public function register(): void
    {
        $this->validate();
        $this->isLoading = true;

        $user = User::create([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => Hash::make($this->password),
        ]);

        Auth::login($user);
        session()->regenerate();
        $this->redirect(route('home'), navigate: true);
    }
};
?>

<div class="flex flex-col h-full pt-safe pb-safe screen-enter">

    {{-- Header with back button --}}
    <div class="flex items-center px-6 py-4">
        <a href="{{ route('splash') }}" wire:navigate
            class="w-10 h-10 rounded-xl flex items-center justify-center"
            style="background: var(--bg-glass); border: 1px solid var(--border);">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5"
                viewBox="0 0 24 24" style="color: var(--text-mid);">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
        </a>
    </div>

    {{-- Scrollable content --}}
    <div class="flex-1 overflow-y-auto px-6 pb-4">

        {{-- Title block --}}
        <div class="mb-8 mt-2">
            <h2 class="font-display text-4xl font-bold mb-2" style="color: var(--text-hi); letter-spacing:-0.03em;">
                @if($mode === 'login') Welcome<br>back. @else Create<br>account. @endif
            </h2>
            <p class="text-sm" style="color: var(--text-mid);">
                @if($mode === 'login')
                Sign in to continue to FitTrack-Pro.
                @else
                Join thousands organizing beautifully.
                @endif
            </p>
        </div>

        {{-- Mode switcher tabs --}}
        <div class="flex mb-8 p-1 rounded-2xl gap-1"
            style="background: var(--bg-card); border: 1px solid var(--border);">
            @foreach(['login' => 'Sign In', 'register' => 'Register'] as $m => $label)
            <button
                wire:click="switchMode('{{ $m }}')"
                class="flex-1 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 select-none"
                style="{{ $mode === $m
                    ? 'background: linear-gradient(135deg, var(--accent), #8b5cf6); color: white; box-shadow: 0 4px 12px var(--accent-glow);'
                    : 'color: var(--text-lo);' }}">
                {{ $label }}
            </button>
            @endforeach
        </div>

        {{-- ─── FORM ─── --}}
        <div class="space-y-4">

            {{-- Name field (register only) --}}
            @if($mode === 'register')
            <div class="space-y-1.5" wire:key="name-field">
                <label class="text-xs font-medium tracking-wide uppercase" style="color: var(--text-mid);">
                    Full Name
                </label>
                <input
                    wire:model="name"
                    type="text"
                    placeholder="Alex Johnson"
                    autocomplete="name"
                    class="mobile-input w-full px-4 py-3.5 rounded-2xl text-base @error('name') field-error @enderror" />
                @error('name')
                <p class="text-xs flex items-center gap-1.5" style="color: var(--accent-2);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>
            @endif

            {{-- Email field --}}
            <div class="space-y-1.5" wire:key="email-field">
                <label class="text-xs font-medium tracking-wide uppercase" style="color: var(--text-mid);">
                    Email Address
                </label>
                <input
                    wire:model="email"
                    type="email"
                    placeholder="you@example.com"
                    autocomplete="email"
                    class="mobile-input w-full px-4 py-3.5 rounded-2xl text-base @error('email') field-error @enderror" />
                @error('email')
                <p class="text-xs flex items-center gap-1.5" style="color: var(--accent-2);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>

            {{-- Password field --}}
            <div class="space-y-1.5" wire:key="password-field">
                <label class="text-xs font-medium tracking-wide uppercase" style="color: var(--text-mid);">
                    Password
                </label>
                <div class="relative">
                    <input
                        wire:model="password"
                        type="{{ $showPassword ? 'text' : 'password' }}"
                        placeholder="{{ $mode === 'register' ? 'Min 8 characters' : '••••••••' }}"
                        autocomplete="{{ $mode === 'register' ? 'new-password' : 'current-password' }}"
                        class="mobile-input w-full px-4 py-3.5 pr-12 rounded-2xl text-base @error('password') field-error @enderror" />
                    <button
                        wire:click="$toggle('showPassword')"
                        type="button"
                        class="absolute right-4 top-1/2 -translate-y-1/2"
                        style="color: var(--text-lo);">
                        @if($showPassword)
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                        @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        @endif
                    </button>
                </div>
                @error('password')
                <p class="text-xs flex items-center gap-1.5" style="color: var(--accent-2);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>

            {{-- Confirm password (register only) --}}
            @if($mode === 'register')
            <div class="space-y-1.5" wire:key="confirm-field">
                <label class="text-xs font-medium tracking-wide uppercase" style="color: var(--text-mid);">
                    Confirm Password
                </label>
                <input
                    wire:model="password_confirmation"
                    type="{{ $showPassword ? 'text' : 'password' }}"
                    placeholder="Repeat password"
                    autocomplete="new-password"
                    class="mobile-input w-full px-4 py-3.5 rounded-2xl text-base @error('password_confirmation') field-error @enderror" />
                @error('password_confirmation')
                <p class="text-xs flex items-center gap-1.5" style="color: var(--accent-2);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>
            @endif

        </div>

        {{-- Forgot password (login only) --}}
        @if($mode === 'login')
        <div class="mt-3 text-right">
            <button type="button" class="text-sm" style="color: var(--accent);">
                Forgot password?
            </button>
        </div>
        @endif

        {{-- Submit button --}}
        <button
            wire:click="{{ $mode === 'login' ? 'login' : 'register' }}"
            wire:loading.attr.add="disabled" wire:target="login"
            class="btn-primary w-full py-4 rounded-2xl font-display font-semibold text-lg text-white
                   flex items-center justify-center gap-3 mt-8 select-none"
            style="{{ $isLoading ? 'opacity:0.7;' : '' }}">
            {{-- Loading spinner --}}
            <svg wire:loading class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>

            <span wire:loading.remove>
                {{ $mode === 'login' ? 'Sign In' : 'Create Account' }}
            </span>
            <span wire:loading>
                {{ $mode === 'login' ? 'Signing in…' : 'Creating account…' }}
            </span>

            <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </button>

        {{-- Terms notice (register only) --}}
        @if($mode === 'register')
        <p class="text-center text-xs mt-4" style="color: var(--text-lo);">
            By registering you agree to our
            <span style="color: var(--accent);">Terms</span> &amp;
            <span style="color: var(--accent);">Privacy Policy</span>.
        </p>
        @endif

    </div>
</div>