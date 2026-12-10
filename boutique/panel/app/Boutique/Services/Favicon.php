<?php

namespace Pterodactyl\Boutique\Services;

use Illuminate\Http\UploadedFile;
use Pterodactyl\Boutique\Reglages;

/**
 * Remplace la favicon du site (panel, administration, accueil et boutique) à partir d'une seule image :
 * toutes les tailles de public/favicons sont régénérées, ainsi que favicon.ico.
 * Les fichiers d'origine sont sauvegardés une fois pour pouvoir les restaurer.
 */
class Favicon
{
    /** Tailles intégrées au fichier favicon.ico. */
    private const TAILLES_ICO = [16, 32, 48];

    public function __construct(private Reglages $reglages)
    {
    }

    public function dossier(): string
    {
        return public_path('favicons');
    }

    public function sauvegarde(): string
    {
        return storage_path('nocturne-backups/favicons-origine');
    }

    public function aUneSauvegarde(): bool
    {
        return is_file($this->sauvegarde() . '/favicon.ico') || count(glob($this->sauvegarde() . '/*.png') ?: []) > 0;
    }

    public function gdDisponible(): bool
    {
        return function_exists('imagecreatetruecolor') && function_exists('imagepng');
    }

    /** Date de la dernière modification (sert aussi à forcer le rafraîchissement de l'aperçu). */
    public function version(): int
    {
        return (int) @filemtime($this->dossier() . '/favicon-32x32.png');
    }

    public function remplacer(UploadedFile $fichier): void
    {
        if (!$this->gdDisponible()) {
            throw new \RuntimeException('L’extension PHP GD est nécessaire pour générer les favicons (paquet php-gd).');
        }
        if (!is_dir($this->dossier()) || !is_writable($this->dossier())) {
            throw new \RuntimeException('Le dossier public/favicons n’est pas accessible en écriture par le serveur web.');
        }

        $source = $this->charger($fichier->getRealPath());
        $this->sauvegarderOrigine();

        try {
            // Chaque PNG existant est régénéré à sa taille d'origine (mêmes noms, mêmes liens).
            foreach (glob($this->dossier() . '/*.png') ?: [] as $chemin) {
                $infos = @getimagesize($chemin);
                $largeur = (int) ($infos[0] ?? 0);
                $hauteur = (int) ($infos[1] ?? 0);
                if ($largeur > 0 && $hauteur > 0) {
                    $this->ecrire($chemin, $this->png($source, $largeur, $hauteur));
                }
            }

            foreach (['android-chrome-192x192.png' => 192, 'android-chrome-512x512.png' => 512, 'apple-touch-icon.png' => 180, 'favicon-16x16.png' => 16, 'favicon-32x32.png' => 32] as $nom => $taille) {
                if (!is_file($this->dossier() . '/' . $nom)) {
                    $this->ecrire($this->dossier() . '/' . $nom, $this->png($source, $taille, $taille));
                }
            }

            $this->ecrire($this->dossier() . '/favicon.ico', $this->ico($source));
            $this->ecrireManifeste();
        } finally {
            imagedestroy($source);
        }
    }

    public function restaurer(): void
    {
        if (!$this->aUneSauvegarde()) {
            throw new \RuntimeException('Aucune favicon d’origine sauvegardée.');
        }

        foreach (glob($this->sauvegarde() . '/*') ?: [] as $chemin) {
            if (is_file($chemin)) {
                $this->ecrire($this->dossier() . '/' . basename($chemin), (string) file_get_contents($chemin));
            }
        }
    }

    private function sauvegarderOrigine(): void
    {
        if ($this->aUneSauvegarde()) {
            return;
        }
        if (!is_dir($this->sauvegarde()) && !@mkdir($this->sauvegarde(), 0755, true) && !is_dir($this->sauvegarde())) {
            throw new \RuntimeException('Impossible de créer le dossier de sauvegarde ' . $this->sauvegarde() . '.');
        }

        foreach (array_merge(glob($this->dossier() . '/*.png') ?: [], [$this->dossier() . '/favicon.ico', $this->dossier() . '/manifest.json', $this->dossier() . '/browserconfig.xml']) as $chemin) {
            if (is_file($chemin) && !@copy($chemin, $this->sauvegarde() . '/' . basename($chemin))) {
                throw new \RuntimeException('Impossible de sauvegarder ' . basename($chemin) . '.');
            }
        }
    }

    /** @return \GdImage */
    private function charger(string $chemin)
    {
        $infos = @getimagesize($chemin);
        $image = match ($infos[2] ?? null) {
            IMAGETYPE_PNG => @imagecreatefrompng($chemin),
            IMAGETYPE_JPEG => @imagecreatefromjpeg($chemin),
            IMAGETYPE_GIF => @imagecreatefromgif($chemin),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($chemin) : false,
            default => false,
        };

        if ($image === false) {
            throw new \RuntimeException('Image illisible : envoie un fichier PNG, JPG, WEBP ou GIF.');
        }
        if (!imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }
        imagesavealpha($image, true);

        return $image;
    }

    /** Image redimensionnée sans déformation, centrée sur un fond transparent. */
    private function png($source, int $largeur, int $hauteur): string
    {
        $sl = imagesx($source);
        $sh = imagesy($source);
        $ratio = min($largeur / $sl, $hauteur / $sh);
        $l = max(1, (int) round($sl * $ratio));
        $h = max(1, (int) round($sh * $ratio));

        $image = imagecreatetruecolor($largeur, $hauteur);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
        imagecopyresampled($image, $source, intdiv($largeur - $l, 2), intdiv($hauteur - $h, 2), 0, 0, $l, $h, $sl, $sh);

        ob_start();
        imagepng($image, null, 9);
        $png = (string) ob_get_clean();
        imagedestroy($image);

        return $png;
    }

    /** Fichier .ico contenant des images PNG (format accepté par tous les navigateurs actuels). */
    private function ico($source): string
    {
        $images = array_map(fn (int $taille) => $this->png($source, $taille, $taille), self::TAILLES_ICO);

        $entete = pack('vvv', 0, 1, count($images));
        $repertoire = '';
        $donnees = '';
        $decalage = 6 + 16 * count($images);

        foreach ($images as $i => $png) {
            $taille = self::TAILLES_ICO[$i];
            $repertoire .= pack('CCCCvvVV', $taille >= 256 ? 0 : $taille, $taille >= 256 ? 0 : $taille, 0, 0, 1, 32, strlen($png), $decalage);
            $donnees .= $png;
            $decalage += strlen($png);
        }

        return $entete . $repertoire . $donnees;
    }

    /** Manifeste et configuration des tuiles Windows, avec les bons chemins et le nom du site. */
    private function ecrireManifeste(): void
    {
        $icones = [];
        foreach ([192, 512] as $taille) {
            if (is_file($this->dossier() . "/android-chrome-{$taille}x{$taille}.png")) {
                $icones[] = ['src' => "/favicons/android-chrome-{$taille}x{$taille}.png", 'sizes' => "{$taille}x{$taille}", 'type' => 'image/png'];
            }
        }

        $this->ecrire($this->dossier() . '/manifest.json', json_encode([
            'name' => $this->reglages->marque(),
            'short_name' => $this->reglages->marque(),
            'icons' => $icones,
            'theme_color' => '#0c0e23',
            'background_color' => '#0c0e23',
            'display' => 'standalone',
            'start_url' => '/',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");

        $this->ecrire($this->dossier() . '/browserconfig.xml', '<?xml version="1.0" encoding="utf-8"?>' . "\n"
            . '<browserconfig><msapplication><tile>'
            . '<square70x70logo src="/favicons/ms-icon-70x70.png"/>'
            . '<square150x150logo src="/favicons/ms-icon-150x150.png"/>'
            . '<square310x310logo src="/favicons/ms-icon-310x310.png"/>'
            . '<TileColor>#0c0e23</TileColor>'
            . '</tile></msapplication></browserconfig>' . "\n");
    }

    private function ecrire(string $chemin, string $contenu): void
    {
        $temporaire = $chemin . '.tmp-' . bin2hex(random_bytes(4));
        if (@file_put_contents($temporaire, $contenu) === false || !@rename($temporaire, $chemin)) {
            @unlink($temporaire);

            throw new \RuntimeException('Impossible d’écrire ' . basename($chemin) . ' (droits du dossier public/favicons ?).');
        }
        @chmod($chemin, 0644);
    }
}
