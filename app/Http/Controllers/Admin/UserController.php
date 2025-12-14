<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $users = User::when($search, function($q) use($search) {
            $q->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%");
        })->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,'.$user->id,
            'phone'   => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
            'role'    => 'required|in:customer,admin',
            'status'  => 'required|in:active,banned',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'address', 'role', 'status']));
        $user->banned_at = $request->status === 'banned' ? now() : null;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật thành công!');
    }

    public function toggleStatus(User $user)
    {
        $user->status = $user->status === 'active' ? 'banned' : 'active';
        $user->banned_at = $user->status === 'banned' ? now() : null;
        $user->save();

        return back()->with('success', 'Đã '.($user->status === 'banned' ? 'khóa' : 'mở khóa').' tài khoản!');
    }

    public function resetPassword(User $user)
    {
        $user->update(['password' => bcrypt('12345678')]);
        return back()->with('success', 'Đã reset mật khẩu về 12345678 thành công!');
    }
}