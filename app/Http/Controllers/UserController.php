<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.include.index', [
            'users' => User::with('roles')->orderBy('name')->get(),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function assignRole(Request $request, User $user)
    {
        $veri = $request->validate(['role_id' => ['required', 'integer', 'exists:roles,id']]);
        $rol = Role::findById($veri['role_id'], 'web');

        // Sistemde yönetici kalmazsa kimse rol atayamaz
        $sonYonetici = $user->hasRole('Admin') && User::role('Admin')->count() === 1;

        if ($sonYonetici && $rol->name !== 'Admin') {
            return back()->with('error', 'Son yöneticinin rolü değiştirilemez.');
        }

        $user->syncRoles($rol);

        return back()->with('success', 'Rol başarıyla atandı.');
    }
}
