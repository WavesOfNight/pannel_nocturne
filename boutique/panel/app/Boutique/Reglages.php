<?php

namespace Pterodactyl\Boutique;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\Encrypter;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;

/**
 * Réglages de la boutique, stockés dans la table « settings » du panel (clés « boutique:… »).
 * Les clés d'API secrètes sont chiffrées avec la clé de l'application, comme le mot de passe SMTP.
 */
class Reglages
{
    private const PREFIXE = 'boutique:';

    /** Valeurs chiffrées en base et jamais réaffichées dans l'administration. */
    public const SECRETS = ['stripe:secret', 'stripe:webhook', 'paypal:secret'];

    public const DEVISES = ['EUR' => '€', 'USD' => '$', 'GBP' => '£', 'CHF' => 'CHF', 'CAD' => '$ CA'];

    private const DEFAUTS = [
        'active' => '1',
        'inscription' => '1',
        'accueil' => '1',
        'devise' => 'EUR',
        'marque:nom' => 'Sata',
        'marque:url' => 'https://sata-system.com',
        'contact' => '',
        'discord' => '',
        'cgv' => '',
        'delai_suspension' => '24',
        'delai_suppression' => '0',

        'accueil:badge' => 'Hébergement de serveurs de jeu',
        'accueil:titre' => 'Ton serveur de jeu, prêt en quelques minutes.',
        'accueil:sous_titre' => 'Choisis ton jeu, ton offre, et c’est parti : le serveur s’installe tout seul et se gère depuis un panel complet, sans engagement.',
        'accueil:annonce' => '',
        'accueil:atouts' => "Installation automatique | Ton serveur est créé et installé dès que le paiement est validé.\n"
            . "Panel complet | Console en direct, gestionnaire de fichiers, SFTP, bases de données, sauvegardes et tâches planifiées.\n"
            . "Sans engagement | Résilie quand tu veux depuis ton espace : ton serveur reste actif jusqu’à la fin de la période payée.\n"
            . "Paiement sécurisé | Carte bancaire avec Stripe ou compte PayPal. Aucune donnée bancaire ne passe par nos serveurs.\n"
            . "Ressources garanties | La mémoire, le processeur et le stockage de ton offre te sont réservés.\n"
            . 'Des dizaines de jeux | Minecraft, ARK, Rust, Valheim, Palworld, GTA et bien d’autres, prêts à l’emploi.',
        'accueil:faq' => "Combien de temps faut-il pour que mon serveur soit prêt ? | Le serveur est créé automatiquement dès la validation du paiement. L’installation du jeu prend ensuite de quelques secondes à quelques minutes selon le jeu.\n"
            . "Puis-je changer de jeu plus tard ? | Oui : depuis le panel, tu peux réinstaller ton serveur. Pour un autre jeu, contacte-nous.\n"
            . "Comment résilier mon abonnement ? | Depuis « Mes abonnements », en un clic. Ton serveur reste disponible jusqu’à la fin de la période déjà payée.\n"
            . 'Que se passe-t-il si un paiement échoue ? | Tu reçois un e-mail. Sans paiement, le serveur est suspendu à la fin de la période, puis réactivé dès que le paiement passe.',

        'stripe:actif' => '0',
        'stripe:secret' => '',
        'stripe:webhook' => '',

        'paypal:actif' => '0',
        'paypal:mode' => 'sandbox',
        'paypal:client_id' => '',
        'paypal:secret' => '',
        'paypal:webhook_id' => '',
    ];

    private array $cache = [];

    public function __construct(private SettingsRepositoryInterface $settings, private Encrypter $encrypter)
    {
    }

    public function get(string $cle): string
    {
        if (!array_key_exists($cle, $this->cache)) {
            $valeur = $this->settings->get(self::PREFIXE . $cle, null);

            if (is_string($valeur) && $valeur !== '' && in_array($cle, self::SECRETS, true)) {
                try {
                    $valeur = (string) $this->encrypter->decrypt($valeur);
                } catch (DecryptException) {
                    // Clé de l'application changée depuis l'enregistrement : la valeur est perdue.
                    $valeur = '';
                }
            }

            $this->cache[$cle] = $valeur ?? (self::DEFAUTS[$cle] ?? '');
        }

        return (string) $this->cache[$cle];
    }

    public function bool(string $cle): bool
    {
        return in_array($this->get($cle), ['1', 'true', 'on'], true);
    }

    public function int(string $cle): int
    {
        return max(0, (int) $this->get($cle));
    }

    public function set(string $cle, ?string $valeur): void
    {
        $valeur = $valeur === null ? '' : trim($valeur);
        $stocke = $valeur !== '' && in_array($cle, self::SECRETS, true) ? $this->encrypter->encrypt($valeur) : $valeur;

        $this->settings->set(self::PREFIXE . $cle, $stocke);
        unset($this->cache[$cle]);
    }

    /** Un secret a-t-il été enregistré ? (pour l'afficher masqué dans l'administration) */
    public function aSecret(string $cle): bool
    {
        return $this->get($cle) !== '';
    }

    public function devise(): string
    {
        $devise = strtoupper($this->get('devise'));

        return array_key_exists($devise, self::DEVISES) ? $devise : 'EUR';
    }

    public function marque(): string
    {
        return $this->get('marque:nom') !== '' ? $this->get('marque:nom') : (string) config('app.name', 'Pterodactyl');
    }

    /**
     * Lit un champ « une entrée par ligne, Titre | Texte » (atouts, FAQ).
     *
     * @return list<array{titre: string, texte: string}>
     */
    public function lignes(string $cle): array
    {
        $resultat = [];
        foreach (preg_split('/\R/', $this->get($cle)) ?: [] as $ligne) {
            $ligne = trim($ligne);
            if ($ligne === '') {
                continue;
            }
            [$titre, $texte] = array_pad(array_map('trim', explode('|', $ligne, 2)), 2, '');
            $resultat[] = ['titre' => $titre, 'texte' => $texte];
        }

        return $resultat;
    }
}
