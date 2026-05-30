<?php

namespace App\Livewire;

use App\Enums\Role;
use App\Mail\InvitationMail;
use App\Models\Company;
use App\Models\Invitation;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

class InvitationsManager extends Component
{
    public string $companyName = '';

    public string $newCompanyEmail = '';

    public string $email = '';

    public string $role = Role::Member->value;

    /**
     * SuperAdmin: spin up a new company and invite its first Admin.
     */
    public function inviteToNewCompany(): void
    {
        Gate::authorize('inviteToNewCompany', Invitation::class);

        $data = $this->validate([
            'companyName' => ['required', 'string', 'min:2', 'max:120'],
            'newCompanyEmail' => $this->emailRules(),
        ]);

        $invitation = DB::transaction(fn () => Invitation::createPending(
            company: Company::create(['name' => trim($data['companyName'])]),
            inviter: Auth::user(),
            email: strtolower($data['newCompanyEmail']),
            role: Role::Admin,
        ));

        $this->dispatchInvitation($invitation);
        $this->reset(['companyName', 'newCompanyEmail']);

        session()->flash('status', "Admin invitation sent to {$invitation->email} for {$invitation->company->name}.");
    }

    /**
     * Admin: invite a teammate into their own company.
     */
    public function invite(): void
    {
        $user = Auth::user();
        $company = $user->company;

        abort_unless($company, 403, 'You must belong to a company to invite users.');

        $data = $this->validate([
            'email' => $this->emailRules(),
            'role' => ['required', Rule::in([Role::Admin->value, Role::Member->value])],
        ]);

        $role = Role::from($data['role']);
        Gate::authorize('inviteToCompany', [Invitation::class, $company, $role]);

        $invitation = Invitation::createPending(
            company: $company,
            inviter: $user,
            email: strtolower($data['email']),
            role: $role,
        );

        $this->dispatchInvitation($invitation);
        $this->reset('email');
        $this->role = Role::Member->value;

        session()->flash('status', "Invitation sent to {$invitation->email} as {$invitation->role->label()}.");
    }

    public function revoke(int $invitationId): void
    {
        $invitation = Invitation::findOrFail($invitationId);

        Gate::authorize('delete', $invitation);

        $invitation->delete();

        session()->flash('status', 'Invitation revoked.');
    }

    #[Computed]
    public function pendingInvitations()
    {
        return Invitation::query()
            ->with(['company', 'invitedBy'])
            ->pending()
            ->visibleTo(Auth::user())
            ->latest()
            ->get();
    }

    public function render(): View
    {
        return view('livewire.invitations-manager', [
            'authUser' => Auth::user(),
            'assignableRoles' => [Role::Admin, Role::Member],
        ]);
    }

    /**
     * Shared validation rules for an invite-by-email field.
     *
     * @return array<int, mixed>
     */
    protected function emailRules(): array
    {
        return [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email'),
            Rule::unique('invitations', 'email')->where(
                fn ($q) => $q->whereNull('accepted_at'),
            ),
        ];
    }

    protected function dispatchInvitation(Invitation $invitation): void
    {
        Mail::to($invitation->email)->send(new InvitationMail($invitation));
    }
}
