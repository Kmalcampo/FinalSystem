<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserRoleController extends Controller
{
    public function index()
    {
        $this->authorizeManage();

        $users = User::with('roles')->orderBy('name')->paginate(15);
        $roles = Role::orderBy('name')->get();

        return view('user-roles.index', compact('users', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeManage();

        $validated = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $user->roles()->sync($validated['roles'] ?? []);

        return redirect()->route('user-roles.index')->with('success', 'User roles updated successfully.');
    }

    private function authorizeManage(): void
    {
        abort_unless(Auth::user()->hasPermission('rbac.manage'), 403);
    }
}
