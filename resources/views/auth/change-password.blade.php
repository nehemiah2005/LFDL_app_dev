<x-app-layout>
    <div class="dashboard-content">
        <header class="dashboard-topbar">
            <div>
                <p class="dashboard-kicker">Account security</p>
                <h1>Change password</h1>
            </div>
            <div class="dashboard-user-chip">
                <span>{{ auth()->user()->name }}</span>
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
        </header>

        <main class="dashboard-main password-page">
            <div class="dashboard-intro">
                <div>
                    <h2>Keep your account secure.</h2>
                    <p>Choose a strong password you do not use on another site.</p>
                </div>
            </div>

            @if (session('status') === 'password-updated')
                <div class="password-success" role="status">Password changed successfully.</div>
            @endif

            <section class="dashboard-panel password-panel">
                <div class="panel-heading">
                    <div>
                        <h3>Update password</h3>
                        <p>Enter your current password, then choose a new one.</p>
                    </div>
                </div>

                <form class="password-form" method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="password-form-field">
                        <label for="current_password">Current password</label>
                        <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
                        @error('current_password', 'updatePassword')
                            <p class="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="password-form-field">
                        <label for="password">New password</label>
                        <input id="password" type="password" name="password" autocomplete="new-password" required>
                        @error('password', 'updatePassword')
                            <p class="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="password-form-field">
                        <label for="password_confirmation">Confirm new password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                        @error('password_confirmation', 'updatePassword')
                            <p class="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="password-form-actions">
                        <a class="dashboard-button" href="{{ route('dashboard') }}">Cancel</a>
                        <button class="dashboard-button primary" type="submit">Update password</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</x-app-layout>