<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::orderByDesc('role')->orderBy('name')->get()]);
    }

    /** New and edit open as pop-ups on the user list. */
    public function create(): RedirectResponse
    {
        return redirect()->route('admin.users.index')->withInput(['_modal' => 'user-new']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, new User);
        User::create($data);

        return redirect()->route('admin.users.index')->with('ok', $data['name'] . ' can now sign in.');
    }

    public function edit(User $user): RedirectResponse
    {
        return redirect()->route('admin.users.index')->withInput(['_modal' => 'user-' . $user->id]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($user->is($request->user())) {
            // Never lock yourself out.
            $data['role'] = $user->role;
            $data['is_active'] = true;
        } elseif ($user->isSuperAdmin() && ($data['role'] !== 'super_admin' || ! $data['is_active']) && User::where('role', 'super_admin')->where('is_active', true)->count() <= 1) {
            return back()->withErrors(['role' => 'At least one active Super Admin is required.'])->withInput();
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('ok', $user->name . ' saved.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        if ($user->isSuperAdmin() && User::where('role', 'super_admin')->count() <= 1) {
            return back()->withErrors(['user' => 'At least one Super Admin is required.']);
        }
        $user->delete();

        return back()->with('ok', $user->name . ' removed.');
    }

    private function validated(Request $request, User $user): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => [$user->exists ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
