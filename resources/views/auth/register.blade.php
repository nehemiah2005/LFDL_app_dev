@extends('layouts.auth')

@section('title', 'CREATE ACCOUNT — LIVE FAST, DIE LAST.')

@section('content')
    <a href="{{ route('home') }}" class="inline-block font-display text-2xl sm:text-3xl leading-[0.88] tracking-tighter uppercase text-lfdl-white mb-8 hover:opacity-80 transition">
        LIVE FAST,<br>
        DIE LAST.
    </a>

    @if ($errors->any())
        <div class="mb-5 border border-red-500/70 bg-red-950/40 px-3.5 py-2 font-mono text-[11px] text-red-200">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-3.5 font-mono">
        @csrf

        <div>
            <label for="name" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                FULL NAME
            </label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   class="w-full h-8 px-3 bg-lfdl-white text-lfdl-black text-xs focus:outline-none">
        </div>

        <div>
            <label for="birthday-selected" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                DATE OF BIRTH
            </label>
            <input id="birthday-picker" type="hidden" name="dob" value="{{ old('dob') }}">
            <div class="birthday-picker">
                <button id="birthday-selected" type="button"
                        class="w-full h-8 px-3 border border-lfdl-border bg-lfdl-surface text-left font-mono text-xs text-lfdl-white hover:border-lfdl-white focus:outline-none focus:border-lfdl-white">
                    Select your birth date
                </button>
                <div id="birthday-picker-panel" class="mt-2 border border-lfdl-border bg-lfdl-surface p-3" hidden>
                    <div class="mb-3 flex items-center justify-between gap-2 font-mono text-xs">
                        <button id="year-previous" type="button" aria-label="Older years"
                                class="px-2 py-1 border border-lfdl-border hover:border-lfdl-white">&lt;</button>
                        <strong id="birthday-step-title" class="text-center"></strong>
                        <button id="year-next" type="button" aria-label="Newer years"
                                class="px-2 py-1 border border-lfdl-border hover:border-lfdl-white">&gt;</button>
                        <button id="birthday-back" type="button"
                                class="px-2 py-1 border border-lfdl-border hover:border-lfdl-white">Back</button>
                    </div>
                    <div id="birthday-tiles" class="birthday-tiles" hidden></div>
                </div>
            </div>
        </div>

        <div x-data="registrationAddressForm()" x-init="loadInitialLocations()"
             data-old-region="{{ old('region') }}"
             data-old-city="{{ old('city') }}"
             data-old-barangay="{{ old('barangay') }}"
             class="space-y-3.5">
            <div>
                <label for="region" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                    REGION
                </label>
                <input type="hidden" name="region" :value="selectedRegionName">
                <select id="region" x-model="regionCode" @change="loadCities()" required
                        class="w-full h-8 px-3 bg-lfdl-white text-lfdl-black text-xs focus:outline-none">
                    <option value="" disabled x-text="loadingRegions ? 'Loading regions...' : 'Select region'"></option>
                    <template x-for="region in regions" :key="region.code">
                        <option :value="region.code" x-text="region.name"></option>
                    </template>
                </select>
            </div>

            <div>
                <label for="city" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                    CITY / MUNICIPALITY
                </label>
                <input type="hidden" name="city" :value="selectedCityName">
                <select id="city" x-model="cityCode" @change="loadBarangays()" required
                        :disabled="!regionCode || loadingCities"
                        class="w-full h-8 px-3 bg-lfdl-white text-lfdl-black text-xs focus:outline-none disabled:opacity-60">
                    <option value="" disabled x-text="loadingCities ? 'Loading cities/municipalities...' : 'Select city/municipality'"></option>
                    <template x-for="city in cities" :key="city.code">
                        <option :value="city.code" x-text="city.name"></option>
                    </template>
                </select>
            </div>

            <div>
                <label for="barangay" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                    BARANGAY
                </label>
                <input type="hidden" name="barangay" :value="selectedBarangayName">
                <select id="barangay" x-model="barangayCode" required
                        :disabled="!cityCode || loadingBarangays"
                        class="w-full h-8 px-3 bg-lfdl-white text-lfdl-black text-xs focus:outline-none disabled:opacity-60">
                    <option value="" disabled x-text="loadingBarangays ? 'Loading barangays...' : 'Select barangay'"></option>
                    <template x-for="barangay in barangays" :key="barangay.code">
                        <option :value="barangay.code" x-text="barangay.name"></option>
                    </template>
                </select>
            </div>

            <div>
                <label for="street" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                    HOUSE NUMBER &amp; STREET
                </label>
                <input id="street" type="text" name="street" value="{{ old('street') }}"
                       placeholder="House number and street"
                       required maxlength="255"
                       class="w-full h-8 px-3 bg-lfdl-white text-lfdl-black text-xs focus:outline-none">
            </div>

            <div x-cloak x-show="locationError" role="alert" class="text-[10px] text-red-300">
                <p x-text="locationError"></p>
                <button type="button" @click="retryLocations()" class="mt-1 underline">Retry</button>
            </div>
        </div>

        <div>
            <label for="email" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                EMAIL
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   class="w-full h-8 px-3 bg-lfdl-white text-lfdl-black text-xs focus:outline-none">
        </div>

        <div>
            <label for="phone_number" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                MOBILE NUMBER
            </label>
            <input id="phone_number"
                   type="tel"
                   name="phone_number"
                   value="{{ old('phone_number') }}"
                   inputmode="tel"
                   maxlength="13"
                   pattern="(?:[+]63[0-9]{10}|09[0-9]{8})"
                   title="Use +63 followed by 10 digits (13 characters total), or 09 followed by 8 digits (10 digits total)."
                   placeholder="+639XXXXXXXXX or 09XXXXXXXX"
                   required
                   class="w-full h-8 px-3 bg-lfdl-white text-lfdl-black text-xs focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                PASSWORD
            </label>
            <div class="relative">
                <input id="password"
                       type="password"
                       name="password"
                       minlength="8"
                       maxlength="16"
                       autocomplete="new-password"
                       pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9\s]).{8,16}"
                       required
                       aria-describedby="password-strength password-requirements"
                       class="w-full h-8 pl-3 pr-11 bg-lfdl-white text-lfdl-black text-xs focus:outline-none">
                <button type="button" class="toggle-password absolute inset-y-0 right-0 flex w-10 items-center justify-center text-lfdl-black"
                        aria-label="Show password" aria-controls="password" aria-pressed="false">
                    <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg data-eye-closed aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" hidden>
                        <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14 14 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>
                </button>
            </div>
            <div class="mt-2">
                <div id="password-strength" data-strength="weak"
                     class="password-strength flex items-center justify-between font-mono text-[9px] uppercase tracking-wide"
                     role="status" aria-live="polite">
                    <span>Password strength</span>
                    <span data-strength-label>Weak</span>
                </div>
                <div class="password-strength-meter mt-1" aria-hidden="true">
                    <span class="password-strength-fill"></span>
                </div>
            </div>
            <ul id="password-requirements" class="password-requirements mt-2 space-y-1 font-mono text-[9px] text-lfdl-muted">
                <li class="flex items-center gap-1.5" data-rule="length">
                    <span class="status-icon" aria-hidden="true">✕</span>
                    <span>8–16 characters</span>
                </li>
                <li class="flex items-center gap-1.5" data-rule="uppercase">
                    <span class="status-icon" aria-hidden="true">✕</span>
                    <span>One uppercase letter</span>
                </li>
                <li class="flex items-center gap-1.5" data-rule="lowercase">
                    <span class="status-icon" aria-hidden="true">✕</span>
                    <span>One lowercase letter</span>
                </li>
                <li class="flex items-center gap-1.5" data-rule="number">
                    <span class="status-icon" aria-hidden="true">✕</span>
                    <span>One number</span>
                </li>
                <li class="flex items-center gap-1.5" data-rule="special">
                    <span class="status-icon" aria-hidden="true">✕</span>
                    <span>One special character</span>
                </li>
            </ul>
        </div>

        <div>
            <label for="password_confirmation" class="block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-1.5">
                CONFIRM PASSWORD
            </label>
            <div class="relative">
                <input id="password_confirmation"
                       type="password"
                       name="password_confirmation"
                       maxlength="16"
                       autocomplete="new-password"
                       required
                       class="w-full h-8 pl-3 pr-11 bg-lfdl-white text-lfdl-black text-xs focus:outline-none">
                <button type="button" class="toggle-password absolute inset-y-0 right-0 flex w-10 items-center justify-center text-lfdl-black"
                        aria-label="Show confirm password" aria-controls="password_confirmation" aria-pressed="false">
                    <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg data-eye-closed aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" hidden>
                        <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14 14 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="border border-lfdl-border p-3 text-[10px] text-lfdl-white">
            <p class="mb-2 text-[10px] text-lfdl-muted">
                Open and read the agreement before checking your consent.
            </p>
            <details id="privacy-agreement-details">
                <summary class="cursor-pointer font-bold uppercase tracking-wide">
                    Open the Data Privacy Agreement
                </summary>
                <div id="privacy-policy-content" tabindex="0" role="region"
                     aria-label="Data Privacy Agreement"
                     class="mt-3 max-h-40 space-y-2 overflow-y-auto pr-2 font-sans text-xs leading-relaxed text-lfdl-muted">
                    <p>We collect your name, address, email address, mobile number, and password to create and manage your account.</p>
                    <p>Your information is used for account registration, authentication, communication, and account security.</p>
                    <p>Reasonable technical and organizational measures are used to protect your personal information from unauthorized access, disclosure, alteration, or destruction.</p>
                    <p>Your information is retained only as long as necessary to provide the service and comply with applicable legal requirements.</p>
                    <p>You may request access to, correction of, or deletion of your personal information, subject to applicable laws and verification requirements.</p>
                </div>
                <label for="privacy_agreement" class="mt-3 flex items-start gap-2 cursor-pointer">
                    <input id="privacy_agreement" type="checkbox" name="privacy_agreement" value="1"
                           @checked(old('privacy_agreement'))
                           required disabled class="privacy-checkbox-input">
                    <span class="privacy-checkbox-box mt-0.5" aria-hidden="true"></span>
                    <span>I have read and agree to the Data Privacy Agreement.</span>
                </label>
            </details>
        </div>

        <div class="pt-3">
            <button type="submit"
                    class="w-full py-2.5 border border-lfdl-white/80 text-[10px] font-bold tracking-[0.18em] uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition">
                CREATE ACCOUNT
            </button>
        </div>
    </form>

    <div class="my-4 text-center font-mono text-[10px] tracking-[0.18em] lowercase text-lfdl-muted">
        or
    </div>

    <a href="{{ route('login') }}"
       class="block w-full py-2.5 bg-lfdl-white text-center font-mono text-[10px] font-bold tracking-[0.18em] uppercase text-lfdl-black hover:bg-lfdl-muted transition">
        SIGN IN INSTEAD
    </a>
@endsection