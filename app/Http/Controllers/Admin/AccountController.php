<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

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
                $q->whereContains('full_name', $request->search)
                  ->orWhereContains('username', $request->search);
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
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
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
        return $this->changeAccount($account, function (User $account, User $actor, int $ownerCount) use ($request) {
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($account->id)],
                'password' => ['nullable', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
                'role' => ['required', Rule::in($this->getAvailableRoles($actor))],
            ]);

            if ($account->id === $actor->id && $validated['role'] !== $account->role) {
                return back()->with('error', 'Tidak dapat mengubah role akun sendiri.')
                    ->withInput($request->only(['full_name', 'username', 'role']));
            }

            if ($account->role === 'owner' && $validated['role'] !== 'owner' && $ownerCount <= 1) {
                return back()->with('error', 'Harus ada minimal satu akun Owner aktif.')
                    ->withInput($request->only(['full_name', 'username', 'role']));
            }

            // Password will be auto-hashed by User model's 'hashed' cast
            $passwordChanged = !empty($validated['password']);
            if (!$passwordChanged) {
                unset($validated['password']);
            }

            $account->update($validated);

            // Revoke active database sessions and remember token when another user's password is changed
            if ($passwordChanged && $account->id !== $actor->id) {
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
        });
    }

    public function destroy(User $account)
    {
        return $this->changeAccount($account, function (User $account, User $actor, int $ownerCount) {
            if ($account->id === $actor->id) {
                return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
            }

            if ($account->role === 'owner' && $ownerCount <= 1) {
                return back()->with('error', 'Tidak dapat menghapus satu-satunya akun Owner.');
            }

            $account->delete();

            return redirect()->route('admin.accounts.index')
                ->with('success', 'Akun berhasil dihapus.');
        });
    }

    private function changeAccount(User $account, \Closure $change)
    {
        return DB::transaction(function () use ($account, $change) {
            $owners = User::where('role', 'owner')->orderBy('id')->lockForUpdate()->get(['id']);
            $actor = User::query()->lockForUpdate()->findOrFail(auth()->id());
            abort_unless(in_array($actor->role, ['owner', 'admin'], true), 403);
            $target = User::query()->lockForUpdate()->findOrFail($account->getKey());
            $this->authorizeAccess($target, $actor);

            return $change($target, $actor, $owners->count());
        }, 3);
    }

    private function getAvailableRoles(?User $actor = null): array
    {
        if (($actor ?? auth()->user())->role === 'owner') {
            return ['owner', 'admin', 'staff'];
        }
        return ['admin', 'staff'];
    }

    private function authorizeAccess(User $account, ?User $actor = null): void
    {
        $currentUser = $actor ?? auth()->user();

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
