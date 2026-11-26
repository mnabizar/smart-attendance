<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    private function checkRole(string $role): void
    {
        if (!in_array($role, ['teacher', 'parent'])) {
            abort(404);
        }
    }

    private function roleName(string $role): string
    {
        return $role === 'teacher' ? 'Guru' : 'Orang Tua';
    }

    public function index(string $role)
    {
        $this->checkRole($role);

        $accounts = User::where('role', $role)
            ->orderBy('name')
            ->paginate(10);

        return view('accounts.index', [
            'accounts' => $accounts,
            'role' => $role,
            'roleName' => $this->roleName($role),
        ]);
    }

    public function create(string $role)
    {
        $this->checkRole($role);

        return view('accounts.create', [
            'role' => $role,
            'roleName' => $this->roleName($role),
        ]);
    }

    public function store(Request $request, string $role)
    {
        $this->checkRole($role);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $role,
        ]);

        return redirect()
            ->route('accounts.index', ['role' => $role])
            ->with('success', 'Akun ' . $this->roleName($role) . ' berhasil ditambahkan.');
    }

    public function edit(string $role, User $user)
    {
        $this->checkRole($role);

        abort_unless($user->role === $role, 404);

        return view('accounts.edit', [
            'user' => $user,
            'role' => $role,
            'roleName' => $this->roleName($role),
        ]);
    }

    public function update(Request $request, string $role, User $user)
    {
        $this->checkRole($role);

        abort_unless($user->role === $role, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('accounts.index', ['role' => $role])
            ->with('success', 'Akun ' . $this->roleName($role) . ' berhasil diperbarui.');
    }

    public function destroy(string $role, User $user)
    {
        $this->checkRole($role);

        abort_unless($user->role === $role, 404);

        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'account' => 'Anda tidak dapat menghapus akun yang sedang digunakan.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('accounts.index', ['role' => $role])
            ->with('success', 'Akun ' . $this->roleName($role) . ' berhasil dihapus.');
    }
}
