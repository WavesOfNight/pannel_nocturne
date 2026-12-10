<?php

namespace Pterodactyl\Boutique;

/**
 * Affichage des prix, périodes et ressources, à la française.
 */
final class Format
{
    /** Périodes proposées dans l'administration : code => [intervalle, nombre, libellé, « par … »]. */
    public const PERIODES = [
        'mensuel' => ['month', 1, 'Mensuel', 'mois'],
        'trimestriel' => ['month', 3, 'Trimestriel', 'trimestre'],
        'semestriel' => ['month', 6, 'Semestriel', 'semestre'],
        'annuel' => ['year', 1, 'Annuel', 'an'],
    ];

    public static function prix(int $centimes, string $devise): string
    {
        $symbole = Reglages::DEVISES[strtoupper($devise)] ?? strtoupper($devise);
        $montant = number_format($centimes / 100, $centimes % 100 === 0 ? 0 : 2, ',', "\u{202F}");

        return $montant . "\u{00A0}" . $symbole;
    }

    public static function codePeriode(string $intervalle, int $nombre): string
    {
        foreach (self::PERIODES as $code => [$i, $n]) {
            if ($i === $intervalle && $n === $nombre) {
                return $code;
            }
        }

        return 'mensuel';
    }

    /** « mois », « trimestre », « 2 mois »… */
    public static function periode(string $intervalle, int $nombre): string
    {
        foreach (self::PERIODES as [$i, $n, , $libelle]) {
            if ($i === $intervalle && $n === $nombre) {
                return $libelle;
            }
        }

        return $nombre . ' ' . ($intervalle === 'year' ? 'ans' : 'mois');
    }

    /** Équivalent mensuel en centimes (revenu récurrent mensuel). */
    public static function mensuel(int $centimes, string $intervalle, int $nombre): int
    {
        $mois = max(1, $intervalle === 'year' ? 12 * $nombre : $nombre);

        return (int) round($centimes / $mois);
    }

    /** Mémoire ou disque en Mo → « 4 Go », « 512 Mo », « Illimité ». */
    public static function taille(int $mo): string
    {
        if ($mo <= 0) {
            return 'Illimité';
        }
        if ($mo < 1024) {
            return $mo . "\u{00A0}Mo";
        }
        $go = $mo / 1024;

        return str_replace('.', ',', (string) round($go, $go < 10 ? 1 : 0)) . "\u{00A0}Go";
    }

    /** Limite CPU en % → « 2 cœurs », « 50 % d’un cœur », « Illimité ». */
    public static function cpu(int $pourcent): string
    {
        if ($pourcent <= 0) {
            return 'Illimité';
        }
        if ($pourcent % 100 === 0) {
            $coeurs = intdiv($pourcent, 100);

            return $coeurs . ($coeurs > 1 ? "\u{00A0}cœurs" : "\u{00A0}cœur");
        }
        if ($pourcent < 100) {
            return $pourcent . "\u{00A0}% d’un cœur";
        }

        return str_replace('.', ',', (string) round($pourcent / 100, 1)) . "\u{00A0}cœurs";
    }

    public static function date(?\DateTimeInterface $date, bool $heure = false): string
    {
        if ($date === null) {
            return '—';
        }
        $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        $local = \Carbon\Carbon::instance($date)->setTimezone(config('app.timezone', 'UTC'));
        $texte = $local->day . ' ' . $mois[$local->month - 1] . ' ' . $local->year;

        return $heure ? $texte . ' à ' . $local->format('H:i') : $texte;
    }
}
