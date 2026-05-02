<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\User;

class AdminBaseController extends Controller
{
    protected function getAdminUser(): ?User
    {
        $adminId = session('admin_user_id');

        if (!$adminId) {
            return null;
        }

        return User::find($adminId);
    }

    protected function requireAdmin(Request $request)
    {
        if (!$this->getAdminUser()) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }
}
