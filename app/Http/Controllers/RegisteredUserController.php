<?php

namespace App\Http\Controllers;

//use Illuminate\Foundation\Auth\User;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Spatie\Permission\Models\Role;


class RegisteredUserController extends Controller
{
    protected $creator;

    public function __construct(CreatesNewUsers $creator)
    {
        $this->creator = $creator;
    }

    // Show the registration form (for authenticated users)
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Bitte zuerst einloggen.');
        }
        $roles = Role::all();
        return view('auth.register',compact('roles')); // Ensure this Blade file exists
    }

    // Handle registration
    public function store(Request $request)
    {

       $customMessages = [
            'photo.mimes' => 'Nur JPG-, JPEG- und PNG- Dateien sind zulässig.',
          //  'photo.max' => 'Das Bild darf nicht größer als 10 MB sein.',
            //'password.required' => 'Bitte geben Sie ein Passwort ein.',
         //   'password.min' => 'Das Passwort muss mindestens 8 Zeichen lang sein.',
        ];

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            //'phone_number' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            //'password' => 'required|string|min:8|confirmed', // 🔥
            'photo' => 'nullable|mimes:jpg,jpeg,png|max:10240', // Optionales Bild
            'role' => 'required|exists:roles,id', // Stelle sicher, dass Rolle existiert
        ], $customMessages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = new User();
        $user->name = trim($request->input('name'));
        $user->email = trim($request->input('email'));
        $user->phone_number = trim($request->input('phone_number',''));
        $user->position = trim($request->input('position',' '));
        $user->address = trim($request->input('address',' '));


       if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photo_name = str()->uuid() . '.' . $file->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('/', $file, $photo_name);
            $user->photo = $photo_name;
        }

        $user->activation_status = "active";
        $user->password = Hash::make('password');
        $user->save();

        $role = Role::findById($request->input('role'));
        $user->assignRole($role);

        if ($user->wasRecentlyCreated) {
            return redirect()->route('register')->with('success', 'Benutzer erfolgreich registriert.');
        } else {
            return redirect()->route('register')->with('error', 'Die Benutzerregistrierung war nicht erfolgreich.');
        }

    }
}

