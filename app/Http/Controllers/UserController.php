<?php
namespace App\Http\Controllers;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class UserController extends Controller
{
    public function index(): View { return view('users.index', ['users' => User::orderBy('name')->paginate(15), 'activePage' => 'users']); }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => 'required|email|max:190|unique:users,email', 'password' => 'required|string|min:8', 'role' => 'required|in:admin,teacher']);
        $user = User::create($data + ['is_active' => true]);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'user.created', 'record_type' => 'User', 'record_id' => $user->id, 'details' => ['role' => $user->role]]);
        return back()->with('success', 'Account created.');
    }
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => 'required|email|max:190|unique:users,email,'.$user->id, 'role' => 'required|in:admin,teacher']);
        $user->update($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'user.updated', 'record_type' => 'User', 'record_id' => $user->id, 'details' => ['role' => $user->role]]);
        return back()->with('success', 'Account updated.');
    }
    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 409, 'You cannot deactivate your own account.');
        $user->update(['is_active' => ! $user->is_active]);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'user.status_changed', 'record_type' => 'User', 'record_id' => $user->id, 'details' => ['is_active' => $user->is_active]]);
        return back()->with('success', 'Account status updated.');
    }
}
