<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withTrashed()->with('gender')->when($request->boolean('deleted'), fn ($q) => $q->onlyTrashed(), fn ($q) => $q->whereNull('deleted_at'))->orderBy('fio')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'Пользователь удалён (его можно восстановить).');
    }

    public function restore($id)
    {
        User::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Пользователь восстановлен.');
    }
}
