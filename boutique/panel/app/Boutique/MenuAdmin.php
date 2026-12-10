<?php

namespace Pterodactyl\Boutique;

use Illuminate\Contracts\View\Factory;

/**
 * Ajoute le menu « Boutique » à la barre latérale de l'administration sans modifier
 * resources/views/layouts/admin.blade.php : une copie du gabarit, avec le menu inséré après
 * « Nests », est générée dans storage/ et servie à la place de l'original.
 *
 * La copie est refaite dès que l'original change (mise à jour du panel, du thème ou de la
 * traduction) ; si l'emplacement du menu est introuvable, le gabarit d'origine est utilisé tel quel.
 */
class MenuAdmin
{
    public const INCLUSION = "@include('boutique.admin.menu')";

    public static function dossier(): string
    {
        return storage_path('framework/boutique-vues');
    }

    public static function activer(Factory $vues): void
    {
        $source = resource_path('views/layouts/admin.blade.php');
        $copie = self::dossier() . '/layouts/admin.blade.php';

        try {
            clearstatcache(true, $source);
            $date = @filemtime($source);
            if ($date === false) {
                return;
            }

            // Empreinte de l'original : sa date et sa taille (une archive restaurée peut remettre une date ancienne).
            $empreinte = $date . ':' . (int) @filesize($source);
            $temoin = $copie . '.source';
            if (!is_file($copie) || @file_get_contents($temoin) !== $empreinte) {
                $contenu = self::inserer((string) file_get_contents($source));
                if ($contenu === null) {
                    return; // Gabarit inconnu : on n'y touche pas.
                }
                self::ecrire($copie, $contenu);
                self::ecrire($temoin, $empreinte);
            }

            $vues->getFinder()->prependLocation(self::dossier());
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    /** Insère le menu après l'entrée « Nests » (ou à la fin du menu). Null si impossible. */
    public static function inserer(string $gabarit): ?string
    {
        if (str_contains($gabarit, self::INCLUSION)) {
            return $gabarit;
        }

        $nests = strpos($gabarit, "route('admin.nests')");
        if ($nests !== false && ($fin = strpos($gabarit, '</li>', $nests)) !== false) {
            $position = $fin + strlen('</li>');

            return substr($gabarit, 0, $position) . "\n                        " . self::INCLUSION . substr($gabarit, $position);
        }

        $menu = strpos($gabarit, 'sidebar-menu');
        if ($menu !== false && ($fin = strpos($gabarit, '</ul>', $menu)) !== false) {
            return substr($gabarit, 0, $fin) . self::INCLUSION . "\n                    " . substr($gabarit, $fin);
        }

        return null;
    }

    private static function ecrire(string $chemin, string $contenu): void
    {
        $dossier = dirname($chemin);
        if (!is_dir($dossier) && !@mkdir($dossier, 0755, true) && !is_dir($dossier)) {
            throw new \RuntimeException("Impossible de créer $dossier");
        }

        $temporaire = $chemin . '.' . bin2hex(random_bytes(4)) . '.tmp';
        if (@file_put_contents($temporaire, $contenu) === false) {
            throw new \RuntimeException("Impossible d'écrire $temporaire");
        }
        @chmod($temporaire, 0644);
        if (!@rename($temporaire, $chemin)) {
            @unlink($temporaire);

            throw new \RuntimeException("Impossible de remplacer $chemin");
        }
    }
}
