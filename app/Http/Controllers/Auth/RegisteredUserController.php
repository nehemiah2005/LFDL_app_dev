<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Address;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    private const OTP_EXPIRY_MINUTES = 10;

    public function create(): View
    {
        return view('auth.register');
    }

    public function showVerification(Request $request): View|RedirectResponse
    {
        $pendingRegistration = $request->session()->get('pending_registration');

        if (! is_array($pendingRegistration)) {
            return redirect()->route('register');
        }

        return view('auth.verify-registration', [
            'email' => $pendingRegistration['details']['email'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'region' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'barangay' => ['required', 'string', 'max:100'],
            'street' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:150', 'unique:account,email'],
            'phone_number' => ['required', 'string', 'regex:/^(?:\+63[0-9]{10}|09[0-9]{9})$/'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:16',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9\s]/',
                'confirmed',
            ],
            'privacy_agreement' => ['accepted'],
        ], [
            'phone_number.regex' => 'Use +63 followed by 10 digits or 09 followed by 9 digits.',
            'password.min' => 'The password must be between 8 and 16 characters.',
            'password.max' => 'The password must be between 8 and 16 characters.',
            'password.regex' => 'Include at least one uppercase letter, lowercase letter, number, and special character.',
        ]);

        $otp = (string) random_int(100000, 999999);

        Mail::raw(
            "Your LIVE FAST, DIE LAST. registration verification code is {$otp}. It expires in ".self::OTP_EXPIRY_MINUTES.' minutes.',
            function ($message) use ($validated): void {
                $message->to($validated['email'])
                    ->subject('Your registration verification code');
            }
        );

        $validated['password'] = Hash::make($validated['password']);
        $request->session()->put('pending_registration', [
            'details' => $validated,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES)->timestamp,
        ]);

        return redirect()->route('register.verify');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $pendingRegistration = $request->session()->get('pending_registration');

        if (! is_array($pendingRegistration)) {
            return redirect()->route('register')
                ->withErrors(['otp' => 'Start registration again to receive a verification code.']);
        }

        if ($pendingRegistration['expires_at'] < now()->timestamp) {
            $request->session()->forget('pending_registration');

            return redirect()->route('register')
                ->withErrors(['email' => 'Your verification code expired. Please register again.']);
        }

        if (! Hash::check($request->string('otp')->toString(), $pendingRegistration['otp_hash'])) {
            return back()->withErrors(['otp' => 'The verification code is incorrect.']);
        }

        $emailValidator = Validator::make(
            ['email' => $pendingRegistration['details']['email']],
            ['email' => ['unique:account,email']]
        );

        if ($emailValidator->fails()) {
            $request->session()->forget('pending_registration');

            return redirect()->route('register')
                ->withErrors(['email' => 'An account with this email address already exists.']);
        }

        $account = $this->createAccount($pendingRegistration['details']);
        $request->session()->forget('pending_registration');

        Auth::login($account);
        $request->session()->regenerate();

        return redirect()->route('shop');
    }

    public function resendVerificationCode(Request $request): RedirectResponse
    {
        $pendingRegistration = $request->session()->get('pending_registration');

        if (! is_array($pendingRegistration)) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Start registration again to receive a verification code.']);
        }

        $otp = (string) random_int(100000, 999999);
        $email = $pendingRegistration['details']['email'];

        Mail::raw(
            "Your LIVE FAST, DIE LAST. registration verification code is {$otp}. It expires in ".self::OTP_EXPIRY_MINUTES.' minutes.',
            function ($message) use ($email): void {
                $message->to($email)
                    ->subject('Your registration verification code');
            }
        );

        $pendingRegistration['otp_hash'] = Hash::make($otp);
        $pendingRegistration['expires_at'] = now()->addMinutes(self::OTP_EXPIRY_MINUTES)->timestamp;
        $request->session()->put('pending_registration', $pendingRegistration);

        return back()->with('status', 'A new verification code has been sent to your email.');
    }

    private function createAccount(array $validated): Account
    {
        return DB::transaction(function () use ($validated): Account {
            $account = Account::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'USER',
                'phone_number' => $validated['phone_number'],
                'account_status' => 'ACTIVE',
            ]);

            Address::create([
                'account_id' => $account->account_id,
                'recipient_name' => $validated['name'],
                'phone_number' => $validated['phone_number'],
                'street' => $validated['street'],
                'city' => $validated['city'],
                'region' => $validated['region'],
                'barangay' => $validated['barangay'],
                'province' => $validated['region'],
                'postal_code' => '',
                'is_default' => true,
            ]);

            foreach (Account::where('role', 'ADMIN')->get() as $admin) {
                Notification::create([
                    'sender_account_id' => $account->account_id,
                    'receiver_account_id' => $admin->account_id,
                    'message' => $account->name.' created a customer account.',
                    'notification_type' => 'Customer',
                    'status' => 'UNREAD',
                ]);
            }

            return $account;
        });
    }
}
