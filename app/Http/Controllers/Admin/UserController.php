<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Lawyer;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
        public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'lawyer', 'client'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'oab_number' => ['nullable', 'string', 'max:50'],
            'specialty' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:50'],
            'document_number' => ['nullable', 'string', 'max:50'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'status' => $data['status'],
            ]);

            if ($data['role'] === 'lawyer') {
                Lawyer::create([
                    'user_id' => $user->id,
                    'oab_number' => $data['oab_number'] ?? null,
                    'specialty' => $data['specialty'] ?? null,
                ]);
            }

            if ($data['role'] === 'client') {
                Client::create([
                    'user_id' => $user->id,
                    'phone' => $data['phone'] ?? null,
                    'document_number' => $data['document_number'] ?? null,
                ]);
            }
        });

        return redirect()->route('admin.users.index')->with('success', 'Utilizador criado com sucesso.');
    }

    public function edit(User $user)
    {
        $user->load(['lawyer', 'client']);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'oab_number' => ['nullable', 'string', 'max:50'],
            'specialty' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:50'],
            'document_number' => ['nullable', 'string', 'max:50'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->status = $data['status'];

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        if ($user->isLawyer() && $user->lawyer) {
            $user->lawyer->update([
                'oab_number' => $data['oab_number'] ?? null,
                'specialty' => $data['specialty'] ?? null,
            ]);
        }

        if ($user->isClient() && $user->client) {
            $user->client->update([
                'phone' => $data['phone'] ?? null,
                'document_number' => $data['document_number'] ?? null,
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'Utilizador atualizado com sucesso.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::user()->id) {
            return back()->with('error', 'Não pode eliminar a sua própria conta.');
        }

        $user->delete();

        return back()->with('success', 'Utilizador eliminado.');
    }
}
