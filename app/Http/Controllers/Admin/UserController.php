<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends ResourceController
{
    public function index(Request $request): View
    {
        return $this->indexView('Pengguna', 'admin.users', User::class, User::query()->orderBy('name')->paginate(10)->withQueryString(), [
            'name' => 'Nama',
            'email' => 'Email',
            'role' => 'Peran',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return $this->createView('Pengguna', 'admin.users', User::class, $this->fields());
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return $this->editView('Pengguna', 'admin.users', User::class, $user, $this->fields($user));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        abort_if($user->is(auth()->user()), 422, 'Akun yang sedang digunakan tidak dapat dihapus.');

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?User $user = null): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true, 'value' => $user?->name],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'value' => $user?->email],
            ['name' => 'role', 'label' => 'Peran', 'type' => 'select', 'required' => true, 'value' => $user?->role ?? User::ROLE_EDITOR, 'options' => [User::ROLE_ADMIN => 'Admin', User::ROLE_EDITOR => 'Editor']],
            ['name' => 'password', 'label' => $user ? 'Kata sandi baru (opsional)' : 'Kata sandi', 'type' => 'password', 'required' => ! $user],
            ['name' => 'password_confirmation', 'label' => 'Konfirmasi kata sandi', 'type' => 'password', 'required' => ! $user],
        ];
    }
}
