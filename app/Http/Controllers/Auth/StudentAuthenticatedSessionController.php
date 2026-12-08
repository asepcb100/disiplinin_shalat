<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StudentLoginRequest;
use App\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentAuthenticatedSessionController extends Controller
{
    /**
     * Display the student login view.
     */
    public function create(): View
    {
        return view('auth.login-student', [
            'activePeriod' => AcademicPeriod::current(),
        ]);
    }

    /**
     * Handle an incoming student authentication request.
     */
    public function store(StudentLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
