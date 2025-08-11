<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Response;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): Response
    {
        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            $request->fulfill();
        }

        return $this->viewByRole($user);
    }

    protected function viewByRole($user): Response
    {
        return match ($user->role) {
            'admin' => response()->view('dashboard', ['verified' => true]),
            'client' => response()->view('welcome', ['verified' => true]),
            default => response()->view('welcome', ['verified' => true]),
        };
    }
}
