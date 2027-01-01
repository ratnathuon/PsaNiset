<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSellerProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SellerProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', ['user' => request()->user()]);
    }

    public function update(UpdateSellerProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $username = $validated['telegram_username'] ?? null;
        $username = $username === null ? null : ltrim($username, '@');

        $request->user()->update([
            'telegram_username' => $username,
            'telegram_public' => $username !== null && ($validated['telegram_public'] ?? false),
        ]);

        return redirect()
            ->route('my.profile.edit')
            ->with('status', 'Your Telegram contact settings were updated.');
    }
}
