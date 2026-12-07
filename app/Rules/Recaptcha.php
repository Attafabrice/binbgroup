<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Throwable;

class Recaptcha implements ValidationRule
{
    /** Règles à fusionner dans validate() : vides si le captcha est désactivé. */
    public static function rules(): array{
        return config('services.recaptcha.secret')
            ? ['g-recaptcha-response' => ['required', new self]]
            : [];
    }

    public static function messages(): array{
        return ['g-recaptcha-response.required' => 'Merci de cocher « Je ne suis pas un robot ».'];
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void{
        try {
            $ok = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => config('services.recaptcha.secret'),
                'response' => $value,
                'remoteip' => request()->ip(),
            ])->json('success') === true;
        } catch (Throwable $e) {
            report($e);
            $ok = false;
        }

        if (! $ok) {
            $fail('La vérification anti-robot a échoué. Veuillez réessayer.');
        }
    }
}