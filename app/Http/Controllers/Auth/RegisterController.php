<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Supported Cambodian universities for student registration.
     *
     * @var list<string>
     */
    public const array UNIVERSITIES = [
        'Royal University of Phnom Penh (RUPP)',
        'Institute of Technology of Cambodia (ITC)',
        'National University of Management (NUM)',
        'American University of Phnom Penh (AUPP)',
        'Cambodia Academy of Digital Technology (CADT)',
        'Norton University',
        'Paragon International University',
        'SETEC Institute',
        'Other University',
    ];

    /**
     * Display the student registration view.
     */
    public function create(): View
    {
        return view('auth.register', [
            'universities' => self::UNIVERSITIES,
        ]);
    }

    /**
     * Handle an incoming student registration request.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => trim($validated['first_name'].' '.$validated['last_name']),
            'university' => $validated['university'],
            'email' => $validated['email'],
            'major' => $validated['major'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('status', 'Your PsaNisit student account is ready!');
    }
}
