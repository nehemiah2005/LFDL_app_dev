<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->isAdmin() && Account::where('role', 'ADMIN')->where('account_status', 'ACTIVE')->count() === 1) {
            return Redirect::route('profile.edit')->withErrors([
                'account' => 'The last active administrator cannot delete their account.',
            ], 'userDeletion');
        }

        if ($user->createdProducts()->exists()) {
            return Redirect::route('profile.edit')->withErrors([
                'account' => 'Transfer or delete products created by this account before deleting it.',
            ], 'userDeletion');
        }

        $addressUsedByAnotherCustomer = DB::table('order')
            ->join('address', 'order.address_id', '=', 'address.address_id')
            ->where('address.account_id', $user->account_id)
            ->where('order.customer_id', '!=', $user->account_id)
            ->exists();

        if ($addressUsedByAnotherCustomer) {
            return Redirect::route('profile.edit')->withErrors([
                'account' => "An address from this account is linked to another customer's order. Contact support before deleting this account.",
            ], 'userDeletion');
        }

        DB::transaction(function () use ($user): void {
            $user->orders()->delete();
            $user->delete();
        });

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
