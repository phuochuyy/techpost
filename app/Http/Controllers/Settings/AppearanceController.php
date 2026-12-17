<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Middleware\HandleAppearance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppearanceController extends Controller
{
    /**
     * Show the user's appearance settings page.
     */
    public function edit(): View
    {
        return view('settings.appearance');
    }

    /**
     * Remember the chosen appearance in this browser for one year.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'appearance' => ['required', 'string', Rule::in(HandleAppearance::OPTIONS)],
        ]);

        return redirect()
            ->route('appearance.edit')
            ->cookie(cookie('appearance', $validated['appearance'], minutes: 60 * 24 * 365));
    }
}
