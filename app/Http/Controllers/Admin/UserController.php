<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->filled('q'), function ($q) use ($request) {
            $term = trim($request->q);
            $q->where(fn($sub) => $sub->where('name', 'like', "%{$term}%")
                ->orWhere('username', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%"));
        })->when($request->filled('role'), fn($q) => $q->where('role', $request->role))
          ->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create', ['user' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'cashier', 'kitchen'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'cashier', 'kitchen'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (auth()->id() === $user->id && ($data['role'] !== 'admin' || !$request->boolean('is_active'))) {
            return back()->withInput()->withErrors(['role' => 'Akun admin yang sedang digunakan tidak boleh dinonaktifkan atau diubah rolenya sendiri.']);
        }

        if (empty($data['password'])) unset($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }
        if ($user->orders()->exists() || $user->orderStatusHistories()->exists()) {
            $user->update(['is_active' => false]);
            return back()->with('success', 'Akun memiliki riwayat operasional, sehingga dinonaktifkan dan tidak dihapus.');
        }
        $user->delete();
        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
