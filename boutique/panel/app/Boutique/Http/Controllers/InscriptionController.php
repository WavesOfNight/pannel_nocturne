<?php

namespace Pterodactyl\Boutique\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Pterodactyl\Boutique\Http\Middleware\ConnexionRequise;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Models\User;
use Pterodactyl\Rules\Username;
use Pterodactyl\Services\Users\UserCreationService;

/**
 * Création de compte publique. Le compte est un utilisateur Pterodactyl normal ; l'e-mail de
 * bienvenue du panel lui est envoyé.
 */
class InscriptionController extends Controller
{
    public function __construct(private Reglages $reglages, private UserCreationService $creation)
    {
    }

    public function formulaire(Request $request): View|RedirectResponse
    {
        if (!$this->reglages->bool('inscription')) {
            return redirect('/auth/login');
        }

        return view('boutique.inscription', [
            'suite' => ConnexionRequise::suite($request->query('suite'), ''),
            'captcha' => config('recaptcha.enabled') ? (string) config('recaptcha.website_key') : null,
        ]);
    }

    public function inscrire(Request $request): RedirectResponse
    {
        if (!$this->reglages->bool('inscription')) {
            return redirect('/auth/login');
        }

        $request->merge([
            'username' => mb_strtolower(trim((string) $request->input('username'))),
            'email' => trim((string) $request->input('email')),
        ]);

        $donnees = $request->validate([
            'username' => ['required', 'string', 'between:3,40', new Username(), 'unique:users,username'],
            'email' => ['required', 'email:strict', 'max:191', 'unique:users,email'],
            'name_first' => ['required', 'string', 'max:191'],
            'name_last' => ['required', 'string', 'max:191'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'cgv' => [$this->reglages->get('cgv') !== '' ? 'accepted' : 'nullable'],
        ], [
            'username.required' => 'Choisis un nom d’utilisateur.',
            'username.between' => 'Le nom d’utilisateur doit faire entre 3 et 40 caractères.',
            'username.unique' => 'Ce nom d’utilisateur est déjà pris.',
            'email.required' => 'Indique ton adresse e-mail.',
            'email.email' => 'Cette adresse e-mail n’est pas valide.',
            'email.unique' => 'Un compte existe déjà avec cette adresse e-mail.',
            'name_first.required' => 'Indique ton prénom.',
            'name_last.required' => 'Indique ton nom.',
            'password.required' => 'Choisis un mot de passe.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit faire au moins 8 caractères.',
            'cgv.accepted' => 'Tu dois accepter les conditions générales de vente.',
        ], [
            'username' => 'nom d’utilisateur',
        ]);

        $this->verifierCaptcha($request);

        $langues = array_keys((new User())->getAvailableLanguages());
        $langue = in_array(config('app.locale'), $langues, true) ? config('app.locale') : (in_array('fr', $langues, true) ? 'fr' : 'en');

        $user = $this->creation->handle([
            'username' => $donnees['username'],
            'email' => $donnees['email'],
            'name_first' => trim($donnees['name_first']),
            'name_last' => trim($donnees['name_last']),
            'password' => $donnees['password'],
            'language' => $langue,
            'root_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $suite = ConnexionRequise::suite($request->input('suite'), '');

        return redirect($suite !== '' ? $suite : '/')
            ->with('boutique:succes', 'Bienvenue ' . $user->name_first . ' ! Ton compte est créé.');
    }

    /** Même vérification reCAPTCHA que la page de connexion du panel. */
    private function verifierCaptcha(Request $request): void
    {
        if (!config('recaptcha.enabled')) {
            return;
        }

        $valide = false;
        if ($request->filled('g-recaptcha-response')) {
            try {
                $reponse = Http::asForm()->timeout(10)->post((string) config('recaptcha.domain'), [
                    'secret' => config('recaptcha.secret_key'),
                    'response' => $request->input('g-recaptcha-response'),
                ]);
                $hote = parse_url((string) $request->url(), PHP_URL_HOST);
                $valide = $reponse->json('success') === true
                    && (!config('recaptcha.verify_domain') || $reponse->json('hostname') === $hote);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        if (!$valide) {
            throw ValidationException::withMessages(['captcha' => 'La vérification anti-robot a échoué. Réessaie.']);
        }
    }
}
