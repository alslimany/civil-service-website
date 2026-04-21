<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Support\AuditLog;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $search = trim((string) request()->query('search', ''));

        $items = User::query()
            ->with('roles:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString()
            ->through(fn (User $user) => $this->payload($user));

        return Inertia::render('Admin/Users/Index', [
            'items' => $items,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Users/Form', [
            'item' => null,
            'roles' => $this->assignableRoles(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::query()->create($request->validated());
        $user->syncRoles([$request->string('role')->toString()]);

        AuditLog::record(
            'User created',
            $user,
            ['assigned_role' => $request->string('role')->toString()],
            'users',
            'created',
            $request->user(),
        );

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('Admin/Users/Form', [
            'item' => $this->payload($user),
            'roles' => $this->assignableRoles(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $payload = $request->safe()->except(['role', 'password']);

        if ($request->filled('password')) {
            $payload['password'] = $request->input('password');
        }

        $user->update($payload);
        $user->syncRoles([$request->string('role')->toString()]);

        AuditLog::record(
            'User updated',
            $user,
            ['assigned_role' => $request->string('role')->toString()],
            'users',
            'updated',
            $request->user(),
        );

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === request()->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();

        AuditLog::record(
            'User deleted',
            null,
            ['deleted_user_name' => $name],
            'users',
            'deleted',
            request()->user(),
        );

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    private function payload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->getRoleNames()->first(),
            'two_factor_enabled' => $user->hasEnabledTwoFactorAuthentication(),
            'two_factor_confirmed_at' => $user->two_factor_confirmed_at?->toDateTimeString(),
            'created_at' => $user->created_at?->toDateTimeString(),
        ];
    }

    private function assignableRoles(): array
    {
        return [
            ['value' => 'editor', 'label' => 'Editor'],
            ['value' => 'publisher', 'label' => 'Publisher'],
        ];
    }
}
