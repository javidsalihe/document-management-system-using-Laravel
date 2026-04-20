<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ], [
            "name.required" => "Bitte geben Sie Ihren Namen ein",
            "name.string" => "Der Name muss eine gültige Zeichenfolge sein",
            "name.max" => "Der Name darf nicht länger als 255 Zeichen sein",
            "email.required" => "Bitte geben Sie Ihre E-Mail ein",
            "email.string" => "Die E-Mail muss eine gültige Zeichenfolge sein",
            "email.email" => "Die E-Mail muss eine gültige E-Mail-Adresse sein",
            "email.max" => "Die E-Mail darf nicht länger als 255 Zeichen sein",
            "password.required" => "Bitte geben Sie Ihr Passwort ein",
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
