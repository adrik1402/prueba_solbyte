<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'admin',
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Usuario admin creado correctamente.',
                    'user' => $user
                ]);
            }

            return redirect()->route('admin.users.create')
                            ->with('success', 'Usuario admin creado correctamente.');

        } catch (\Throwable $e) {
            $message = 'No se pudo crear el usuario: '.$e->getMessage();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 500);
            }
            return back()->withErrors(['error' => $message]);
        }
    }

}
