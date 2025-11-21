<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ad;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Paginacija ne sme da bude collection, nego query:
        $users = User::orderBy('id')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $ads = $user->ads()->with('images')->get();

        return view('admin.users.show', compact('user', 'ads'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,customer',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Korisnik uspešno izmenjen.');
    }

    public function destroy(User $user)
    {
        // obriši i sve njegove oglase (opciono)
        $user->ads()->delete();

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Korisnik uspešno obrisan.');
    }

    public function create()
{
    return view('admin.users.create');
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email|confirmed',
            'password'   => 'required|min:8|confirmed',
            'role'       => 'required|in:admin,customer',
        ]);

        // Kreiranje korisnika
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Korisnik je uspešno kreiran!');
    }
}

