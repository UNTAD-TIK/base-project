<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Spatie\Permission\PermissionRegistrar;

class SwitchRoleController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'role_id' => 'required|integer|exists:roles,id',
        ]);

        $user = Auth::user();
        $roleId = $request->input('role_id');

        // Check if user has the role
        $role = $user->roles()->where('id', $roleId)->first();

        if (!$role) {
            return Redirect::back()->withErrors(['Anda tidak memiliki role ini.']);
        }

        // Set active role in session
        session(['active_role_id' => $role->id]);

        // Clear permission cache to apply changes
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect('/admin')->with('success', 'Role berhasil diganti ke ' . $role->name);
    }
}