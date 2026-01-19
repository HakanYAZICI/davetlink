<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    /**
     * Admin switches into a user account.
     */
    public function start(Request $request, User $user)
    {
        $admin = $request->user();

        if (!$admin || !$admin->hasRole('admin')) {
            abort(403);
        }

        if ($user->hasRole('admin')) {
            return back()->with('error', 'Admin kullanıcılar taklit edilemez.');
        }

        if ($admin->id === $user->id) {
            return back()->with('error', 'Kendi hesabınıza geçemezsiniz.');
        }

        $request->session()->put('impersonator_id', $admin->id);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', "{$user->name} hesabına geçildi.");
    }

    /**
     * Exit impersonation and return to admin.
     */
    public function stop(Request $request)
    {
        $impersonatorId = $request->session()->pull('impersonator_id');

        if (!$impersonatorId) {
            return redirect()->route('dashboard');
        }

        $impersonator = User::find($impersonatorId);

        if (!$impersonator) {
            Auth::logout();

            return redirect()->route('login');
        }

        Auth::login($impersonator);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Admin hesabınıza geri dönüldü.');
    }
}
