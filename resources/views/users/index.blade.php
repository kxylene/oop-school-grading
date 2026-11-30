@extends('layouts.app')
@section('title', 'Users and Profile')
@section('heading', 'Users and Profile')
@section('content')
<div class="page-tabs" aria-label="Users and profile sections">
    <a href="{{ route('profile.edit') }}" @class(['selected' => $activePage === 'profile'])>My profile</a>
    @can('manage-school')
        <a href="{{ route('users.index') }}" @class(['selected' => $activePage === 'users'])>User accounts</a>
    @endcan
</div>

@if ($activePage === 'profile')
    @php($tab = request('tab', 'details'))
    <div class="profile-layout">
        <aside class="panel profile-card">
            <div class="profile-cover"></div>
            <div class="profile-identity">
                <div class="profile-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <h2>{{ $user->name }}</h2>
                <p>{{ ucfirst($user->role) }}</p>
            </div>
            <div class="profile-contact">
                <h3>Contact information</h3>
                <p><span aria-hidden="true">✉</span>{{ $user->email }}</p>
                <p><span aria-hidden="true">☎</span>{{ $user->phone ?: 'No phone added' }}</p>
                <p><span aria-hidden="true">⌂</span>{{ $user->address ?: 'No address added' }}</p>
            </div>
        </aside>

        <section class="panel profile-details">
            <nav class="profile-tabs" aria-label="Profile settings">
                <a href="{{ route('profile.edit', ['tab' => 'details']) }}" @class(['selected' => $tab === 'details'])>Details</a>
                <a href="{{ route('profile.edit', ['tab' => 'edit']) }}" @class(['selected' => $tab === 'edit'])>Edit profile</a>
                <a href="{{ route('profile.edit', ['tab' => 'password']) }}" @class(['selected' => $tab === 'password'])>Password</a>
            </nav>

            @if ($tab === 'edit')
                <form class="profile-form" method="post" action="{{ route('profile.update', ['tab' => 'edit']) }}">
                    @csrf
                    @method('patch')
                    <div class="profile-form-grid">
                        <label>Full name<input name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required></label>
                        <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required></label>
                        <label>Phone<input name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel"></label>
                        <label>Birth date<input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"></label>
                        <label class="profile-field-wide">Address<textarea name="address" rows="2" autocomplete="street-address">{{ old('address', $user->address) }}</textarea></label>
                        <label class="profile-field-wide">Emergency contact<input name="emergency_contact" value="{{ old('emergency_contact', $user->emergency_contact) }}" placeholder="Name and phone number"></label>
                    </div>
                    <div class="profile-form-actions"><button class="button primary" type="submit">Save profile</button></div>
                </form>
            @elseif ($tab === 'password')
                <form class="profile-form password-form" method="post" action="{{ route('profile.password') }}">
                    @csrf
                    @method('put')
                    <p class="muted">Choose a strong password with at least eight characters.</p>
                    <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
                    <label>New password<input type="password" name="password" autocomplete="new-password" required></label>
                    <label>Confirm new password<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
                    <div class="profile-form-actions"><button class="button primary" type="submit">Update password</button></div>
                </form>
            @else
                <dl class="profile-facts">
                    <div><dt>Full name</dt><dd>{{ $user->name }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                    <div><dt>Role</dt><dd>{{ ucfirst($user->role) }}</dd></div>
                    <div><dt>Phone</dt><dd>{{ $user->phone ?: '—' }}</dd></div>
                    <div><dt>Address</dt><dd>{{ $user->address ?: '—' }}</dd></div>
                    <div><dt>Birth date</dt><dd>{{ $user->birth_date?->format('F j, Y') ?? '—' }}</dd></div>
                    <div><dt>Emergency contact</dt><dd>{{ $user->emergency_contact ?: '—' }}</dd></div>
                </dl>
            @endif
        </section>
    </div>
@else
    <div class="welcome-row"><p class="muted">Create staff accounts, assign roles, and manage account access.</p></div>
    <div class="two-column">
        <form class="panel form-panel" method="post" action="{{ route('users.store') }}">
            @csrf
            <h2>Add account</h2>
            <label>Full name<input name="name" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>Temporary password<input type="password" name="password" minlength="8" required></label>
            <label>Role<select name="role"><option value="teacher">Teacher</option><option value="admin">Administrator</option></select></label>
            <button class="button primary" type="submit">Create account</button>
        </form>
        <div class="panel">
            <div class="panel-head"><div><h2>School accounts</h2><p class="muted">{{ $users->total() }} account{{ $users->total() === 1 ? '' : 's' }}</p></div></div>
            <div class="table-wrap"><table><thead><tr><th>Name / email</th><th>Role</th><th>Access</th><th>Actions</th></tr></thead><tbody>
            @forelse ($users as $account)
                <tr>
                    <td><strong>{{ $account->name }}</strong><small class="subline">{{ $account->email }}</small></td>
                    <td>{{ ucfirst($account->role) }}</td>
                    <td><span class="pill {{ $account->is_active ? 'active' : 'inactive' }}">{{ $account->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="actions">
                        <details><summary class="text-link">Edit</summary><form method="post" action="{{ route('users.update', $account) }}" class="account-edit-form">@csrf @method('put')<input name="name" value="{{ $account->name }}" aria-label="Name" required><input type="email" name="email" value="{{ $account->email }}" aria-label="Email" required><select name="role" aria-label="Role"><option value="teacher" @selected($account->role === 'teacher')>Teacher</option><option value="admin" @selected($account->role === 'admin')>Administrator</option></select><button class="button secondary" type="submit">Save</button></form></details>
                        @if (! $account->is(auth()->user()))<form method="post" action="{{ route('users.active', $account) }}">@csrf @method('patch')<button class="link-danger" type="submit">{{ $account->is_active ? 'Deactivate' : 'Activate' }}</button></form>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">No accounts have been created.</td></tr>
            @endforelse
            </tbody></table></div>
            <div class="pagination">{{ $users->links() }}</div>
        </div>
    </div>
@endif
@endsection
