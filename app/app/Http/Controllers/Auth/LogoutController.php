<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Handle the logout actions.
     *
     * Request $request The request data.
     */
    public function __invoke(Request $request): JsonResponse|RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $redirectRoute = 'auth.login';

        return $request->expectsJson()
            ? $this->redirect($redirectRoute)
            : redirect()->route($redirectRoute);
    }
}
