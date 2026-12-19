<?php

namespace App\Http\Controllers\User;

use App\Actions\User\UpdateProfileAction;
use App\Enums\ProfileSection;
use App\Events\Account\PasswordUpdated;
use App\Http\Requests\Profile\SectionRequest;
use App\Jobs\DeleteUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Intl\Countries;

class ProfileController
{
    public function edit(ProfileSection $section = ProfileSection::PROFILE): View
    {
        return view('users.profile.edit', [
            'user' => Auth::user()->load('premium_subscription'),
            'billing_profile_url' => Auth::user()->stripe_id ?
                Auth::user()->billingPortalUrl(ProfileSection::SUBSCRIPTION->editUrl())
                : null,
            'countries' => Countries::getNames(Auth::user()->preferredLocale()),
            'section' => $section,
        ]);
    }

    public function update(
        UpdateProfileAction $updateProfileAction,
        ProfileSection $section = ProfileSection::PROFILE,
    ): RedirectResponse {
        /** @var SectionRequest $request */
        $request = app($section->requestClass());

        $updateProfileAction->execute($request);

        return redirect($section->editUrl())
            ->with([
                'status' => __('Your :section information has been updated successfully', [
                    'section' => Str::lower($section->label()),
                ]),
            ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'new_password' => ['required', 'confirmed', Password::min(6)],
        ]);

        PasswordUpdated::dispatch($request->string('new_password'));

        return redirect()
            ->back()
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
