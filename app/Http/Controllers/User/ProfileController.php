<?php

namespace App\Http\Controllers\User;

use App\Events\Account\EmailUpdated;
use App\Events\Account\PasswordUpdated;
use App\Helpers\File;
use App\Http\Requests\UpdateUserRequest;
use App\Jobs\DeleteUser;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Intl\Countries;

class ProfileController
{
    public function edit(): View
    {
        return view('users.profile.edit', [
            'user' => Auth::user()->load('premium_subscription'),
            'billing_profile_url' => Auth::user()->stripe_id ? Auth::user()->billingPortalUrl(route('user.edit')) : null,
            'countries' => Countries::getNames(Auth::user()->preferredLocale()),
        ]);
    }

    public function update(UpdateUserRequest $request): RedirectResponse
    {

        $user = auth()->user();

        $validated = collect($request->safe()->except(['email']))->merge([
            'avatar' => File::storeAndDelete($request->file('avatar'), User::AVATAR_FOLDER, $user->avatar),
            'banner' => File::storeAndDelete($request->file('banner'), User::BANNER_FOLDER, $user->banner),
        ])->toArray();

        $user->update($validated);

        if ($request->string('email')->isNotEmpty() && ! $request->string('email')->is($user->email) && ! $user->getTemporaryEmailForVerification()) {
            EmailUpdated::dispatch($request->string('email'));
        }

        if ($user->wasChanged('phone')) {
            $request->user()->sendPhoneVerificationNotification();
        }

        return redirect()
            ->route('user.edit')
            ->with([
                'status' => __('Your profile information has been updated successfully !'),
            ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {

        $request->validate([
            'new_password' => ['required', 'confirmed', Password::min(6)],
        ]);

        PasswordUpdated::dispatch($request->string('new_password'));

        return redirect()
            ->route('user.edit')
            ->with([
                'status' => __('Your password has been updated successfully !'),
            ]);
    }

    public function delete(): RedirectResponse
    {

        DeleteUser::dispatch(Auth::user());

        Auth::logout();

        return redirect()->route('pages.home');
    }
}
