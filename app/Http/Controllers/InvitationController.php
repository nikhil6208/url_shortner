<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InvitationController extends Controller
{
    /**
     * Public landing page for an invitation token.
     */
    public function show(string $token): Renderable|RedirectResponse
    {
        $invitation = Invitation::with('company', 'invitedBy')
            ->where('token', $token)
            ->first();

        if (! $invitation) {
            abort(404);
        }

        if ($invitation->isAccepted()) {
            return redirect()->route('login')
                ->with('status', 'This invitation has already been accepted. Please log in.');
        }

        if ($invitation->isExpired()) {
            return view('invitations.expired', compact('invitation'));
        }

        return view('invitations.show', compact('invitation'));
    }

    /**
     * Accept an invitation and create the user account.
     */
    public function accept(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::where('token', $token)->firstOrFail();

        abort_if($invitation->isAccepted(), 410, 'Invitation already used.');
        abort_if($invitation->isExpired(), 410, 'Invitation has expired.');

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($invitation, $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $invitation->email,
                'password' => Hash::make($data['password']),
                'role' => $invitation->role,
                'company_id' => $invitation->company_id,
                'email_verified_at' => now(),
            ]);

            $invitation->forceFill(['accepted_at' => now()])->save();

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->intended(route('dashboard'))
            ->with('status', "Welcome to {$invitation->company->name}!");
    }
}
