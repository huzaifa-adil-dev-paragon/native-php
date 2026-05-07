<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function create(array $input)
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        try {
            $response = Http::post('http://127.0.0.1:8000/v1/auth/register', [
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
            ]);

            $response = json_decode($response->body());

            if (isset($response->meta)) {
                session()->put('bearer_token', $response->meta->token);

                return redirect()->route('dashboard');
            }

        } catch (\Throwable $th) {
            return false;
        }
    }
}
