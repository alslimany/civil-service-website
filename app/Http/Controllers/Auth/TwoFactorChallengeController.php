<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Http\Requests\TwoFactorLoginRequest;

class TwoFactorChallengeController extends Controller
{
    public function create(Request $request, TwoFactorLoginRequest $twoFactorLoginRequest): Response|RedirectResponse
    {
        if (! $twoFactorLoginRequest->hasChallengedUser()) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/TwoFactorChallenge', [
            'status' => $request->session()->get('status'),
        ]);
    }
}
