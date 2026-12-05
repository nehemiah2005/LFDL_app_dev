<x-app-layout>
    <x-slot name="header">
        <h2 class="profile-page-title">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="dashboard-content">
        <header class="dashboard-topbar">
            <div>
                <p class="dashboard-kicker">Account</p>
                <h1>Profile settings</h1>
            </div>
            <div class="dashboard-user-chip"><span>{{ auth()->user()->name }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div>
        </header>

        <div class="profile-page">
            <div class="profile-page-header">
                <p class="dashboard-kicker">Your details</p>
                <h1>Keep your account current.</h1>
                <p>Update your LFDL account details and security settings.</p>
            </div>
            <div class="profile-sections">
                <div class="profile-panel">
                    <div class="profile-form-wrap">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="profile-panel">
                    <div class="profile-form-wrap">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="profile-panel profile-danger-panel">
                    <div class="profile-form-wrap">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
