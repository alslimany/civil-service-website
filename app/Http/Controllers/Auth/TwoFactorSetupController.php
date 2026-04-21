<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorSetupController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        if ($request->user()?->hasEnabledTwoFactorAuthentication()) {
            return redirect()->route('dashboard');
        }

        return Inertia::render('Auth/TwoFactorSetup', [
            'status' => $request->session()->get('status'),
            'error' => $request->session()->get('error'),
        ]);
    }
}
