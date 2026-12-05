<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Notification;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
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
            'phone_number' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'privacy_agreement' => ['accepted'],
        ]);

        $account = DB::transaction(function () use ($validated) {
            $account = Account::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'], // Automatically hashed by Account casts()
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

        Auth::login($account);
        $request->session()->regenerate();

        return redirect()->route('shop');
    }
}