<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }
    public function createUser()
{
    return view('admin.users.create');
}

public function storeUser(\Illuminate\Http\Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'role' => 'nullable|string',
    ]);

    \App\Models\User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
        'role' => $data['role'] ?? 'user',
    ]);

    return redirect()->route('admin.users.create')->with('success', 'Utilisateur ajouté avec succès !');
}
public function usersIndex(\Illuminate\Http\Request $request)
{
    $query = \App\Models\User::query();

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    }

    $users = $query->latest()->paginate(10);

    return view('admin.users.index', compact('users'));
}

public function deleteUser(\App\Models\User $user)
{
    $user->delete();

    return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès !');
}
}