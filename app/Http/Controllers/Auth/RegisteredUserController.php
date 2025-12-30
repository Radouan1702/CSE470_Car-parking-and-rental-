<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $roles = Role::whereIn('name', ['user', 'provider'])->get();
        
        return view('auth.register', compact('roles'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // Optional for compatibility with default Breeze tests / simple registration flows.
            // If omitted, we'll default to the "user" role.
            'role_id' => ['nullable', 'exists:roles,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'provider_type' => ['required_if:is_provider,1', 'nullable', 'in:parking,vehicle,both'],
            'is_provider' => ['boolean'],
        ]);

        // Determine role (default: user)
        $role = $request->filled('role_id')
            ? Role::find($request->role_id)
            : Role::where('name', 'user')->first();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role?->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => 'active',
        ]);

        // If user chose to register as provider, create provider record
        if (($role && $role->name === 'provider') || $request->boolean('is_provider')) {
            // Ensure role is set to provider
            if (!$role || $role->name !== 'provider') {
                $providerRole = Role::where('name', 'provider')->first();
                $user->update(['role_id' => $providerRole->id]);
            }

            Provider::create([
                'user_id' => $user->id,
                'provider_type' => $request->provider_type ?? 'parking',
                'verification_status' => 'pending',
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
