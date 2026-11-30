<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function request(){
        return view('auth.forgot-password');
    }

    public function email(Request $request){
        $request->validate(['email' => ['required', 'email']]);

        // Résultat volontairement ignoré : même message si le compte n'existe pas
        Password::sendResetLink($request->only('email'));
        return back()->with('status', 'Si un compte existe avec cette adresse, un lien de réinitialisation vient d’être envoyé.');
    }

    public function reset(Request $request, string $token){
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // Token déjà utilisé ou expiré : page claire plutôt qu'un formulaire voué à l'échec
        $user = Password::getUser(['email' => (string) $request->query('email')]);
        if (! $user || ! Password::tokenExists($user, $token)) {
            return view('auth.reset-expired');
        }
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request){
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $data = $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset($data, function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Mot de passe défini avec succès. Vous pouvez maintenant vous connecter.');
        }

        // Token absent : souvent un second envoi après un premier succès
        return redirect()->route('login')->with('status', 'Ce lien a déjà été utilisé ou a expiré. Si vous avez déjà défini votre mot de passe, connectez-vous. Sinon, demandez un nouveau lien.');
    }
}