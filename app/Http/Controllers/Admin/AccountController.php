<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        $currentUser = auth()->user();

        // Admin users cannot see owner accounts
        if ($currentUser->role === 'admin') {
            $query->where('role', '!=', 'owner');
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        $accounts = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        return view('admin.accounts', compact('accounts'));
    }

    public function create()
    {
        $roles = $this->getAvailableRoles();
        return view('admin.accounts-form', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
            'role' => ['required', Rule::in($this->getAvailableRoles())],
        ]);

        // Password will be auto-hashed by User model's 'hashed' cast

        User::create($validated);

        return redirect()->route('admin.accounts.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $account)
    {
        $this->authorizeAccess($account);
        $roles = $this->getAvailableRoles();
        return view('admin.accounts-form', compact('account', 'roles'));
    }

    public function update(Request $request, User $account)
    {
        $this->authorizeAccess($account);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($account->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'role' => ['required', Rule::in($this->getAvailableRoles())],
        ]);

        if ($account->id === auth()->id() && $validated['role'] !== $account->role) {
            return back()->with('error', 'Tidak dapat mengubah role akun sendiri.')->withInput();
        }

        if ($account->role === 'owner' && $validated['role'] !== 'owner' && User::where('role', 'owner')->count() <= 1) {
            return back()->with('error', 'Harus ada minimal satu akun Owner aktif.')->withInput();
        }

        // Password will be auto-hashed by User model's 'hashed' cast
        $passwordChanged = !empty($validated['password']);
        if (!$passwordChanged) {
            unset($validated['password']);
        }

        $account->update($validated);

        // Revoke active database sessions and remember token when another user's password is changed
        if ($passwordChanged && $account->id !== auth()->id()) {
            $sessionConnection = config('session.connection');
            $sessionTable = config('session.table', 'sessions');
            if (Schema::connection($sessionConnection)->hasTable($sessionTable)) {
                DB::connection($sessionConnection)
                    ->table($sessionTable)
                    ->where('user_id', $account->id)
                    ->delete();
            }
            $account->setRememberToken(Str::random(60));
            $account->saveQuietly();
        }

        return redirect()->route('admin.accounts.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $account)
    {
        $this->authorizeAccess($account);

        if ($account->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        if ($account->role === 'owner' && User::where('role', 'owner')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus satu-satunya akun Owner.');
        }

        $account->delete();

        return redirect()->route('admin.accounts.index')
            ->with('success', 'Akun berhasil dihapus.');
    }

    private function getAvailableRoles(): array
    {
        if (auth()->user()->role === 'owner') {
            return ['owner', 'admin', 'staff'];
        }
        return ['admin', 'staff'];
    }

    private function authorizeAccess(User $account): void
    {
        $currentUser = auth()->user();

        if ($currentUser->role === 'admin') {
            if ($account->role === 'owner') {
                abort(403, 'Anda tidak memiliki akses.');
            }
            if ($account->role === 'admin' && $account->id !== $currentUser->id) {
                abort(403, 'Admin tidak dapat mengubah atau menghapus akun admin lain.');
            }
        }
    }
}
