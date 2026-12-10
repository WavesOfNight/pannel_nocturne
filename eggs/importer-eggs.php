<?php

/*
 * Nocturne — import des eggs de la communauté (github.com/pterodactyl/game-eggs).
 *
 * Ce fichier est lancé par importer-eggs.sh :
 *   php importer-eggs.php <mode> <dossier du panel> <dossier game-eggs | -> [--mise-a-jour]
 *
 * Modes :
 *   plan          affiche ce que l'import va faire, sans rien modifier
 *   importer      crée les catégories (nests) manquantes et importe les eggs
 *   annuler-plan  affiche ce que l'annulation va retirer, sans rien modifier
 *   annuler       retire les eggs et catégories créés par ce script (jamais ceux qu'un serveur utilise)
 *   analyse       liste les eggs et leur catégorie sans ouvrir le panel (contrôle hors serveur)
 *
 * Codes de sortie : 0 = OK, 10 = rien à faire, 2 = terminé avec des erreurs, 1 = échec.
 *
 * Les eggs passent par les services du panel, exactement comme le bouton « Importer » de l'admin.
 */

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Nest;
use Pterodactyl\Models\Server;
use Pterodactyl\Services\Eggs\EggDeletionService;
use Pterodactyl\Services\Eggs\Sharing\EggImporterService;
use Pterodactyl\Services\Eggs\Sharing\EggUpdateImporterService;
use Pterodactyl\Services\Nests\NestCreationService;
use Pterodactyl\Services\Nests\NestDeletionService;

const AUTEUR_OFFICIEL = 'support@pterodactyl.io';
const DEPOT = 'github.com/pterodactyl/game-eggs';
const LONGUEUR_REGLES_PAR_DEFAUT = 191;

/*
 * Une catégorie (nest) par jeu. Clé : dossier de premier niveau du dépôt, en minuscules.
 * Quelques dossiers sont regroupés comme dans le README du dépôt (ARK, Left 4 Dead, Half-Life, DDNet).
 * « Minecraft » et « Rust » rejoignent les catégories d'origine du panel.
 * Un dossier absent de cette liste (jeu ajouté plus tard au dépôt) prend un nom tiré du dossier.
 */
const CATEGORIES = [
    '7_days_to_die' => '7 Days to Die',
    'abiotic_factor' => 'Abiotic Factor',
    'aloft' => 'Aloft',
    'americas_army' => "America's Army",
    'among_us' => 'Among Us',
    'archean' => 'Archean',
    'ark_survival_ascended' => 'ARK',
    'ark_survival_evolved' => 'ARK',
    'arma' => 'Arma',
    'aska' => 'Aska',
    'assetto_corsa' => 'Assetto Corsa',
    'astro_colony' => 'Astro Colony',
    'astroneer' => 'Astroneer',
    'automobilista2' => 'Automobilista 2',
    'avorion' => 'Avorion',
    'banana_shooter' => 'Banana Shooter',
    'barotrauma' => 'Barotrauma',
    'battalion_legacy' => 'BATTALION: Legacy',
    'beamng' => 'BeamNG.drive',
    'black_mesa' => 'Black Mesa',
    'brickadia' => 'Brickadia',
    'carrier_command_2' => 'Carrier Command 2',
    'citadel' => 'Citadel: Forged with Fire',
    'classicube' => 'ClassiCube',
    'clone_hero' => 'Clone Hero',
    'cod' => 'Call of Duty',
    'colony_survival' => 'Colony Survival',
    'conan_exiles' => 'Conan Exiles',
    'contagion' => 'Contagion',
    'core_keeper' => 'Core Keeper',
    'counter_strike' => 'Counter-Strike',
    'craftopia' => 'Craftopia',
    'cryofall' => 'CryoFall',
    'cs2d' => 'CS2D',
    'cubeengine' => 'Cube Engine',
    'cubic_odyssey' => 'Cubic Odyssey',
    'dayz' => 'DayZ',
    'ddnet' => 'DDNet (DDRace Network)',
    'ddracenetwork' => 'DDNet (DDRace Network)',
    'dead_matter' => 'Dead Matter',
    'dont_starve' => "Don't Starve Together",
    'doom' => 'Doom',
    'eco' => 'Eco',
    'eft' => 'Escape from Tarkov',
    'empyrion' => 'Empyrion: Galactic Survival',
    'enshrouded' => 'Enshrouded',
    'factorio' => 'Factorio',
    'fof' => 'Fistful of Frags',
    'fortresscraft_evolved' => 'FortressCraft Evolved',
    'foundry' => 'Foundry',
    'foundry_vtt' => 'Foundry Virtual Tabletop',
    'frozen_flame' => 'Frozen Flame',
    'ftl_tachyon' => 'FTL Tachyon',
    'gmod' => "Garry's Mod",
    'ground_branch' => 'Ground Branch',
    'gta' => 'Grand Theft Auto (GTA)',
    'half_life_2_deathmatch' => 'Half-Life',
    'hlds_server' => 'Half-Life',
    'hogwarp' => 'Hogwarp (Hogwarts Legacy)',
    'holdfast' => 'Holdfast: Nations at War',
    'humanitz' => 'HumanitZ',
    'hurtworld' => 'Hurtworld',
    'hytale' => 'Hytale',
    'icarus' => 'Icarus',
    'insurgency_sandstorm' => 'Insurgency: Sandstorm',
    'iosoccer' => 'IOSoccer',
    'just_cause' => 'Just Cause',
    'killing_floor_2' => 'Killing Floor 2',
    'ksp' => 'Kerbal Space Program',
    'league sandbox' => 'League Sandbox',
    'left4dead' => 'Left 4 Dead',
    'left4dead_2' => 'Left 4 Dead',
    'longvinter' => 'Longvinter',
    'losangelescrimes' => 'Los Angeles Crimes',
    'midnight_ghost_hunt' => 'Midnight Ghost Hunt',
    'mindustry' => 'Mindustry',
    'minecraft' => 'Minecraft',
    'minetest' => 'Minetest',
    'modiverse' => 'Modiverse',
    'mohaa' => 'Medal of Honor: Allied Assault',
    'mordhau' => 'Mordhau',
    'mount_blade_ii_bannerlord' => 'Mount & Blade II: Bannerlord',
    'myth_of_empires' => 'Myth of Empires',
    'nazi zombies portable' => 'Nazi Zombies: Portable',
    'necesse' => 'Necesse',
    'neosvr' => 'Neos VR',
    'neverwinter_nights_ee' => 'Neverwinter Nights: Enhanced Edition',
    'night_of_the_dead' => 'Night of the Dead',
    'nightingale' => 'Nightingale',
    'nmrih' => 'No More Room in Hell',
    'no_love_lost' => 'No Love Lost',
    'no_one_survived' => 'No One Survived',
    'novalife_amboise' => 'Nova-Life: Amboise',
    'nuclear_option' => 'Nuclear Option',
    'onset' => 'Onset',
    'open_fortress' => 'Open Fortress',
    'openarena' => 'OpenArena',
    'openra' => 'OpenRA',
    'openrct2' => 'OpenRCT2',
    'openttd' => 'OpenTTD',
    'operation_harsh_doorstop' => 'Operation Harsh Doorstop',
    'palworld' => 'Palworld',
    'path_of_titans' => 'Path of Titans',
    'pavlov_vr' => 'Pavlov VR',
    'pixark' => 'PixARK',
    'plains_of_pain' => 'Plains of Pain',
    'portal_knights' => 'Portal Knights',
    'post_scriptum' => 'Post Scriptum',
    'project_zomboid' => 'Project Zomboid',
    'puck' => 'Puck',
    'quake_live' => 'Quake Live',
    'r5reloaded' => 'R5Reloaded (Apex Legends)',
    'rdr' => 'RedM (Red Dead Redemption 2)',
    'renown' => 'Renown',
    'resonite' => 'Resonite',
    'return_to_moria' => 'The Lord of the Rings: Return to Moria',
    'rimworld' => 'RimWorld',
    'rising_world' => 'Rising World',
    'risk_of_rain_2' => 'Risk of Rain 2',
    'romestead' => 'Romestead',
    'rust' => 'Rust',
    'satisfactory' => 'Satisfactory',
    'scpsl' => 'SCP: Secret Laboratory',
    'scum' => 'SCUM',
    'smalland_survive_the_wilds' => 'Smalland: Survive the Wilds',
    'solace_crafting' => 'Solace Crafting',
    'soldat' => 'Soldat',
    'soldat_2' => 'Soldat 2',
    'sonic_robo_blast_2' => 'Sonic Robo Blast 2',
    'sonsoftheforest' => 'Sons of the Forest',
    'soulmask' => 'Soulmask',
    'sourcecoop' => 'SourceCoop',
    'space_engineers' => 'Space Engineers',
    'spacestation_14' => 'Space Station 14',
    'squad' => 'Squad',
    'starbound' => 'Starbound',
    'starmade' => 'StarMade',
    'starrupture' => 'StarRupture',
    'stationeers' => 'Stationeers',
    'stormworks' => 'Stormworks: Build and Rescue',
    'subnautica_nitrox_mod' => 'Subnautica',
    'sunkenland' => 'Sunkenland',
    'supertuxkart' => 'SuperTuxKart',
    'svencoop' => 'Sven Co-op',
    "swords_'n_magic_and_stuff" => "Swords 'n Magic and Stuff",
    'team_fortress_2' => 'Team Fortress 2',
    'team_fortress_2_classic' => 'Team Fortress 2 Classic',
    'teeworlds' => 'Teeworlds',
    'terraria' => 'Terraria',
    'terratech_worlds' => 'TerraTech Worlds',
    'the_forest' => 'The Forest',
    'the_isle' => 'The Isle',
    'thefront' => 'The Front',
    'tower_unite' => 'Tower Unite',
    'trackmania' => 'Trackmania',
    'truck-simulator' => 'Truck Simulator (ETS2 / ATS)',
    'unturned' => 'Unturned',
    'urbanterror' => 'Urban Terror',
    'v_rising' => 'V Rising',
    'valheim' => 'Valheim',
    'vein' => 'VEIN',
    'veloren' => 'Veloren',
    'vintage_story' => 'Vintage Story',
    'voyagers_of_nera' => 'Voyagers of Nera',
    'windrose' => 'Windrose',
    'wine' => 'Wine (générique)',
    'wolfenstein_enemy_territory' => 'Wolfenstein: Enemy Territory',
    'wurm_unlimited' => 'Wurm Unlimited',
    'xonotic' => 'Xonotic',
];

// -----------------------------------------------------------------------------
//  Lancement
// -----------------------------------------------------------------------------

$mode = (string) ($argv[1] ?? '');
$panel = rtrim((string) ($argv[2] ?? ''), '/');
$source = rtrim((string) ($argv[3] ?? '-'), '/');
$miseAJour = in_array('--mise-a-jour', $argv, true);

if (!in_array($mode, ['plan', 'importer', 'annuler-plan', 'annuler', 'analyse'], true)) {
    fwrite(STDERR, "Usage : php importer-eggs.php <plan|importer|annuler-plan|annuler|analyse> <panel> <game-eggs|-> [--mise-a-jour]\n");
    exit(1);
}

if ($mode === 'analyse') {
    exit(analyser($source));
}

if ($panel === '' || !is_file($panel . '/vendor/autoload.php') || !is_file($panel . '/bootstrap/app.php')) {
    fwrite(STDERR, "Panel introuvable dans « $panel » (vendor/autoload.php ou bootstrap/app.php absent).\n");
    exit(1);
}

require $panel . '/vendor/autoload.php';
$app = require $panel . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$fichierEtat = storage_path('nocturne-backups/eggs-importes.json');

try {
    if ($mode === 'plan' || $mode === 'importer') {
        if (!is_dir($source)) {
            throw new RuntimeException("Dossier des eggs introuvable : $source");
        }
        exit(importer($source, $fichierEtat, $mode === 'importer', $miseAJour));
    }

    exit(annuler($fichierEtat, $mode === 'annuler'));
} catch (Throwable $exception) {
    fwrite(STDERR, 'Erreur : ' . premiereLigne($exception->getMessage(), 500) . "\n");
    exit(1);
}

// -----------------------------------------------------------------------------
//  Lecture du dépôt game-eggs
// -----------------------------------------------------------------------------

/**
 * Nom de la catégorie (nest) d'un dossier de premier niveau du dépôt.
 */
function nomCategorie(string $dossier): string
{
    $cle = mb_strtolower($dossier);
    if (array_key_exists($cle, CATEGORIES)) {
        return CATEGORIES[$cle];
    }

    $nom = trim((string) preg_replace('/[\s_\-]+/u', ' ', $dossier));

    return $nom === '' ? 'Autres' : ucwords($nom);
}

/**
 * Parcourt le dépôt et renvoie les eggs retenus (un par nom et par catégorie), triés par catégorie puis par nom,
 * ainsi que les fichiers écartés (doublons, eggs sans nom).
 *
 * @return array{eggs: list<array<string, mixed>>, doublons: list<string>, rejetes: list<string>}
 */
function scannerEggs(string $racine): array
{
    $trouves = [];
    $rejetes = [];

    $iterateur = new RecursiveIteratorIterator(
        new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator($racine, FilesystemIterator::SKIP_DOTS),
            // Les dossiers cachés (.github…) ne contiennent pas d'eggs.
            fn (SplFileInfo $element) => !str_starts_with($element->getFilename(), '.')
        )
    );

    /** @var SplFileInfo $fichier */
    foreach ($iterateur as $fichier) {
        if (!$fichier->isFile() || mb_strtolower($fichier->getExtension()) !== 'json') {
            continue;
        }

        $contenu = @file_get_contents($fichier->getPathname());
        $json = is_string($contenu) ? json_decode($contenu, true) : null;

        // Un egg Pterodactyl se reconnaît à son format, pas au nom du fichier : les autres JSON
        // du dépôt sont des fichiers de configuration de jeux.
        if (!is_array($json) || !in_array($json['meta']['version'] ?? null, ['PTDL_v1', 'PTDL_v2'], true)) {
            continue;
        }

        $relatif = ltrim(str_replace('\\', '/', substr($fichier->getPathname(), strlen($racine))), '/');
        $nom = $json['name'] ?? null;
        if (!is_string($nom) || trim($nom) === '') {
            $rejetes[] = $relatif;
            continue;
        }

        $parties = explode('/', $relatif);
        $exporte = is_string($json['exported_at'] ?? null) ? strtotime($json['exported_at']) : false;

        $trouves[] = [
            'fichier' => $fichier->getPathname(),
            'relatif' => $relatif,
            'nom' => $nom,
            'categorie' => nomCategorie(count($parties) > 1 ? $parties[0] : ''),
            'date' => $exporte === false ? 0 : $exporte,
            'json' => $json,
        ];
    }

    // Deux fichiers du même nom dans la même catégorie : on garde l'export le plus récent.
    $retenus = [];
    $doublons = [];
    foreach ($trouves as $egg) {
        $cle = mb_strtolower($egg['categorie']) . "\n" . mb_strtolower(trim($egg['nom']));
        if (!isset($retenus[$cle])) {
            $retenus[$cle] = $egg;
            continue;
        }

        $actuel = $retenus[$cle];
        $plusRecent = $egg['date'] > $actuel['date']
            || ($egg['date'] === $actuel['date'] && strcmp($egg['relatif'], $actuel['relatif']) < 0);
        if ($plusRecent) {
            $doublons[] = $actuel['relatif'];
            $retenus[$cle] = $egg;
        } else {
            $doublons[] = $egg['relatif'];
        }
    }

    $eggs = array_values($retenus);
    usort($eggs, fn (array $a, array $b) => [mb_strtolower($a['categorie']), mb_strtolower($a['nom'])]
        <=> [mb_strtolower($b['categorie']), mb_strtolower($b['nom'])]);

    sort($doublons);

    return ['eggs' => $eggs, 'doublons' => $doublons, 'rejetes' => $rejetes];
}

/**
 * La colonne des règles de variables du panel est courte (191 caractères). Une règle plus longue serait
 * coupée en plein milieu, comme à l'import manuel : une liste « in:… » tronquée refuserait des valeurs
 * valides, parfois même la valeur par défaut. On retire donc la liste des valeurs autorisées.
 *
 * @return array{0: array<string, mixed>, 1: list<string>} l'egg ajusté et les variables concernées
 */
function ajusterRegles(array $json, int $longueurMax): array
{
    $ajustees = [];
    $variables = is_array($json['variables'] ?? null) ? $json['variables'] : [];
    foreach ($variables as $index => $variable) {
        if (!is_array($variable) || !is_string($variable['rules'] ?? null)) {
            continue;
        }

        $regles = $variable['rules'];
        if (mb_strlen($regles) <= $longueurMax) {
            continue;
        }

        $simplifiees = trim((string) preg_replace('/(^|\|)in:[^|]*/', '', $regles), '|');
        if ($simplifiees === '' || mb_strlen($simplifiees) > $longueurMax) {
            $simplifiees = (preg_match('/(^|\|)required(\||$)/', $regles) === 1 ? 'required' : 'nullable') . '|string';
        }

        $json['variables'][$index]['rules'] = $simplifiees;
        $ajustees[] = is_string($variable['env_variable'] ?? null) ? $variable['env_variable'] : '?';
    }

    return [$json, $ajustees];
}

/**
 * Mode « analyse » : liste ce que contient le dépôt, sans ouvrir le panel.
 */
function analyser(string $source): int
{
    if (!is_dir($source)) {
        fwrite(STDERR, "Dossier des eggs introuvable : $source\n");

        return 1;
    }

    $scan = scannerEggs($source);
    $categories = [];
    foreach ($scan['eggs'] as $egg) {
        $categories[$egg['categorie']][] = $egg;
        [, $ajustees] = ajusterRegles($egg['json'], LONGUEUR_REGLES_PAR_DEFAUT);
        $note = $ajustees === [] ? '' : '  [règles simplifiées : ' . implode(', ', $ajustees) . ']';
        echo $egg['categorie'] . "\t" . $egg['nom'] . "\t" . $egg['relatif'] . $note . "\n";
    }

    echo sprintf("\n%d catégories · %d eggs · %d doublon(s) écarté(s) · %d sans nom\n",
        count($categories), count($scan['eggs']), count($scan['doublons']), count($scan['rejetes']));
    foreach ($scan['doublons'] as $doublon) {
        echo "  doublon écarté : $doublon\n";
    }

    return 0;
}

// -----------------------------------------------------------------------------
//  Suivi de ce que le script a créé (pour les relances et l'annulation)
// -----------------------------------------------------------------------------

/**
 * @return array{nests: list<array<string, mixed>>, eggs: list<array<string, mixed>>}
 */
function lireEtat(string $chemin): array
{
    $etat = [];
    if (is_file($chemin)) {
        $etat = json_decode((string) file_get_contents($chemin), true);
        // Repartir de zéro effacerait le souvenir des imports précédents (et donc leur annulation).
        if (!is_array($etat)) {
            throw new RuntimeException("Fichier de suivi illisible : $chemin. Restaure-le, ou supprime-le pour repartir de zéro (les eggs déjà importés ne pourront alors plus être retirés par --annuler).");
        }
    }

    $liste = fn (string $cle): array => is_array($etat[$cle] ?? null)
        ? array_values(array_filter($etat[$cle], 'is_array'))
        : [];

    return ['nests' => $liste('nests'), 'eggs' => $liste('eggs')];
}

function ecrireEtat(string $chemin, array $etat): void
{
    if ($etat['nests'] === [] && $etat['eggs'] === []) {
        if (is_file($chemin)) {
            unlink($chemin);
        }

        return;
    }

    if (!is_dir(dirname($chemin)) && !mkdir(dirname($chemin), 0755, true) && !is_dir(dirname($chemin))) {
        throw new RuntimeException('Impossible de créer ' . dirname($chemin));
    }

    $json = json_encode(
        ['source' => DEPOT, 'nests' => $etat['nests'], 'eggs' => $etat['eggs']],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );
    if ($json === false || file_put_contents($chemin . '.tmp', $json . "\n") === false || !rename($chemin . '.tmp', $chemin)) {
        throw new RuntimeException("Impossible d'écrire $chemin");
    }
}

function trouverNest(string $categorie, array $etat): ?Nest
{
    // Une catégorie créée par ce script est retrouvée même si elle a été renommée depuis.
    foreach ($etat['nests'] as $entree) {
        if (($entree['categorie'] ?? null) !== $categorie) {
            continue;
        }
        $nest = Nest::query()
            ->where('id', (int) ($entree['id'] ?? 0))
            ->where('uuid', (string) ($entree['uuid'] ?? ''))
            ->first();
        if ($nest instanceof Nest) {
            return $nest;
        }
    }

    return Nest::query()->where('name', $categorie)->orderBy('id')->first();
}

/**
 * @return array{0: ?Egg, 1: bool} l'egg déjà présent dans le panel, et s'il a été importé par ce script
 */
function trouverEgg(array $egg, ?Nest $nest, array $etat): array
{
    // Un egg importé par ce script est retrouvé par son fichier, même si son nom a changé.
    foreach ($etat['eggs'] as $entree) {
        if (($entree['fichier'] ?? null) !== $egg['relatif']) {
            continue;
        }
        $trouve = Egg::query()
            ->where('id', (int) ($entree['id'] ?? 0))
            ->where('uuid', (string) ($entree['uuid'] ?? ''))
            ->first();
        if ($trouve instanceof Egg) {
            return [$trouve, true];
        }
    }

    if (!$nest instanceof Nest) {
        return [null, false];
    }

    return [Egg::query()->where('nest_id', $nest->id)->where('name', $egg['nom'])->orderBy('id')->first(), false];
}

function longueurMaxRegles(): int
{
    try {
        $ligne = DB::selectOne(
            'SELECT CHARACTER_MAXIMUM_LENGTH AS longueur FROM information_schema.COLUMNS'
            . ' WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            [DB::getTablePrefix() . 'egg_variables', 'rules']
        );
        $longueur = (int) ($ligne->longueur ?? 0);

        return $longueur > 0 ? $longueur : LONGUEUR_REGLES_PAR_DEFAUT;
    } catch (Throwable) {
        return LONGUEUR_REGLES_PAR_DEFAUT;
    }
}

// -----------------------------------------------------------------------------
//  Import
// -----------------------------------------------------------------------------

function importer(string $source, string $cheminEtat, bool $appliquer, bool $miseAJour): int
{
    $scan = scannerEggs($source);
    if ($scan['eggs'] === []) {
        throw new RuntimeException("Aucun egg trouvé dans $source");
    }

    $etat = lireEtat($cheminEtat);
    $longueurMax = longueurMaxRegles();

    $parCategorie = [];
    foreach ($scan['eggs'] as $egg) {
        $parCategorie[$egg['categorie']][] = $egg;
    }

    $total = ['nests' => 0, 'nouveaux' => 0, 'maj' => 0, 'presents' => 0, 'officiels' => 0, 'erreurs' => 0];
    $reglesAjustees = [];
    $temporaires = [];

    echo $appliquer ? '' : sprintf(
        "  %d eggs trouvés dans %d jeux%s.\n\n",
        count($scan['eggs']),
        count($parCategorie),
        $scan['doublons'] === [] ? '' : sprintf(' (%d doublon(s) écarté(s))', count($scan['doublons']))
    );

    try {
        foreach ($parCategorie as $categorie => $eggs) {
            $categorie = (string) $categorie;
            $nest = trouverNest($categorie, $etat);
            $compte = ['nouveaux' => 0, 'maj' => 0, 'presents' => 0, 'officiels' => 0, 'erreurs' => 0];
            $erreurs = [];
            $nestCree = false;

            foreach ($eggs as $egg) {
                [$existant, $importeParLeScript] = trouverEgg($egg, $nest, $etat);

                if ($existant instanceof Egg && !$importeParLeScript && $existant->author === AUTEUR_OFFICIEL) {
                    // Egg livré avec Pterodactyl (Paper, Rust…) : c'est le panel qui le met à jour, on n'y touche pas.
                    $compte['officiels']++;
                    continue;
                }
                if ($existant instanceof Egg && !$miseAJour) {
                    $compte['presents']++;
                    continue;
                }

                [$json, $ajustees] = ajusterRegles($egg['json'], $longueurMax);
                if ($ajustees !== []) {
                    $reglesAjustees[] = sprintf('%s (%s)', $egg['nom'], implode(', ', $ajustees));
                }

                if (!$appliquer) {
                    $compte[$existant instanceof Egg ? 'maj' : 'nouveaux']++;
                    continue;
                }

                try {
                    $chemin = $egg['fichier'];
                    if ($ajustees !== []) {
                        $chemin = (string) tempnam(sys_get_temp_dir(), 'egg-');
                        $temporaires[] = $chemin;
                        $encode = json_encode($json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        if ($encode === false || file_put_contents($chemin, $encode) === false) {
                            throw new RuntimeException('impossible de préparer le fichier ajusté');
                        }
                    }
                    $fichier = new UploadedFile($chemin, basename($egg['relatif']), 'application/json', null, true);

                    if ($existant instanceof Egg) {
                        app(EggUpdateImporterService::class)->handle($existant, $fichier);
                        $compte['maj']++;
                        continue;
                    }

                    if (!$nest instanceof Nest) {
                        $nest = app(NestCreationService::class)->handle([
                            'name' => $categorie,
                            'description' => "Serveurs $categorie — eggs de la communauté importés depuis " . DEPOT . '.',
                        ]);
                        $etat['nests'][] = [
                            'id' => $nest->id,
                            'uuid' => $nest->uuid,
                            'categorie' => $categorie,
                            'cree_le' => date('Y-m-d H:i:s'),
                        ];
                        ecrireEtat($cheminEtat, $etat);
                        $nestCree = true;
                        $total['nests']++;
                    }

                    $cree = app(EggImporterService::class)->handle($fichier, (int) $nest->id);
                    $etat['eggs'][] = [
                        'id' => $cree->id,
                        'uuid' => $cree->uuid,
                        'nom' => $cree->name,
                        'categorie' => $categorie,
                        'fichier' => $egg['relatif'],
                        'importe_le' => date('Y-m-d H:i:s'),
                    ];
                    ecrireEtat($cheminEtat, $etat);
                    $compte['nouveaux']++;
                } catch (Throwable $exception) {
                    $compte['erreurs']++;
                    $erreurs[] = sprintf('%s : %s', $egg['nom'], premiereLigne($exception->getMessage()));
                }
            }

            foreach (['nouveaux', 'maj', 'presents', 'officiels', 'erreurs'] as $cle) {
                $total[$cle] += $compte[$cle];
            }

            echo ligneCategorie(
                $nest instanceof Nest ? (string) $nest->name : $categorie,
                $nest instanceof Nest && !$nestCree,
                $compte,
                $appliquer
            );
            foreach ($erreurs as $erreur) {
                echo "      ✗ $erreur\n";
            }
        }
    } finally {
        foreach ($temporaires as $temporaire) {
            @unlink($temporaire);
        }
    }

    if (!$appliquer) {
        $total['nests'] = count(array_filter(
            array_keys($parCategorie),
            fn ($categorie) => !trouverNest((string) $categorie, $etat) instanceof Nest
        ));
    }

    echo "\n" . resume($total, $appliquer) . "\n";

    if ($reglesAjustees !== []) {
        echo "\n  Règles simplifiées (liste de valeurs trop longue pour le panel, elle aurait été coupée) :\n";
        foreach (array_unique($reglesAjustees) as $ligne) {
            echo "    - $ligne\n";
        }
    }

    if ($appliquer) {
        return $total['erreurs'] > 0 ? 2 : 0;
    }

    return $total['nouveaux'] + $total['maj'] === 0 ? 10 : 0;
}

/**
 * @param array<string, int> $compte
 */
function ligneCategorie(string $categorie, bool $existante, array $compte, bool $appliquer): string
{
    $details = [];
    if ($compte['nouveaux'] > 0) {
        $details[] = $compte['nouveaux'] . ($appliquer ? ' importé(s)' : ' à importer');
    }
    if ($compte['maj'] > 0) {
        $details[] = $compte['maj'] . ($appliquer ? ' mis à jour' : ' à mettre à jour');
    }
    if ($compte['presents'] > 0) {
        $details[] = $compte['presents'] . ' déjà présent(s)';
    }
    if ($compte['officiels'] > 0) {
        $details[] = $compte['officiels'] . ' officiel(s) conservé(s)';
    }
    if ($compte['erreurs'] > 0) {
        $details[] = $compte['erreurs'] . ' en erreur';
    }

    if ($appliquer) {
        $symbole = $compte['erreurs'] > 0 ? '✗' : '✓';
    } else {
        $symbole = $existante ? '=' : '+';
    }

    return sprintf("  %s %s %s\n", $symbole, completer($categorie, 42), implode(' · ', $details));
}

/**
 * @param array<string, int> $total
 */
function resume(array $total, bool $appliquer): string
{
    if ($appliquer) {
        return sprintf(
            '  Terminé : %d catégorie(s) créée(s) · %d egg(s) importé(s) · %d mis à jour · %d déjà présent(s) · %d officiel(s) conservé(s) · %d erreur(s).',
            $total['nests'], $total['nouveaux'], $total['maj'], $total['presents'], $total['officiels'], $total['erreurs']
        );
    }

    return sprintf(
        "  Légende : + nouvelle catégorie · = catégorie déjà dans le panel\n"
        . '  À faire : %d catégorie(s) à créer · %d egg(s) à importer · %d à mettre à jour · %d déjà présent(s) · %d officiel(s) conservé(s).',
        $total['nests'], $total['nouveaux'], $total['maj'], $total['presents'], $total['officiels']
    );
}

// -----------------------------------------------------------------------------
//  Annulation
// -----------------------------------------------------------------------------

function annuler(string $cheminEtat, bool $appliquer): int
{
    $etat = lireEtat($cheminEtat);
    if ($etat['eggs'] === [] && $etat['nests'] === []) {
        echo "  Aucun import enregistré par ce script.\n";

        return 10;
    }

    $eggsRestants = [];
    $eggsRetires = [];
    $conserves = [];
    $erreurs = 0;

    foreach ($etat['eggs'] as $entree) {
        $egg = Egg::query()
            ->where('id', (int) ($entree['id'] ?? 0))
            ->where('uuid', (string) ($entree['uuid'] ?? ''))
            ->first();
        if (!$egg instanceof Egg) {
            continue; // déjà supprimé depuis l'admin
        }

        $serveurs = Server::query()->where('egg_id', $egg->id)->count();
        $dependants = Egg::query()
            ->where(fn ($requete) => $requete->where('config_from', $egg->id)->orWhere('copy_script_from', $egg->id))
            ->count();
        if ($serveurs > 0 || $dependants > 0) {
            $conserves[] = sprintf('egg %s (%s)', $egg->name, $serveurs > 0 ? "utilisé par $serveurs serveur(s)" : 'utilisé par un autre egg');
            $eggsRestants[] = $entree;
            continue;
        }

        if ($appliquer) {
            try {
                app(EggDeletionService::class)->handle((int) $egg->id);
            } catch (Throwable $exception) {
                $conserves[] = sprintf('egg %s (%s)', $egg->name, premiereLigne($exception->getMessage(), 120));
                $eggsRestants[] = $entree;
                $erreurs++;
                continue;
            }
        }
        $eggsRetires[(int) $egg->id] = (int) $egg->nest_id;
    }

    $nestsRestants = [];
    $nestsRetires = 0;
    foreach ($etat['nests'] as $entree) {
        $nest = Nest::query()
            ->where('id', (int) ($entree['id'] ?? 0))
            ->where('uuid', (string) ($entree['uuid'] ?? ''))
            ->first();
        if (!$nest instanceof Nest) {
            continue;
        }

        // Une catégorie n'est retirée que vide : supprimer un nest supprime aussi tous ses eggs,
        // y compris ceux ajoutés à la main depuis.
        $eggsDansNest = Egg::query()->where('nest_id', $nest->id)->count();
        if (!$appliquer) {
            $eggsDansNest -= count(array_filter($eggsRetires, fn (int $nestId) => $nestId === (int) $nest->id));
        }
        $serveurs = Server::query()->where('nest_id', $nest->id)->count();
        if ($eggsDansNest > 0 || $serveurs > 0) {
            $conserves[] = sprintf('catégorie %s (%s)', $nest->name, $serveurs > 0 ? "$serveurs serveur(s)" : "$eggsDansNest egg(s) conservé(s)");
            $nestsRestants[] = $entree;
            continue;
        }

        if ($appliquer) {
            try {
                app(NestDeletionService::class)->handle((int) $nest->id);
            } catch (Throwable $exception) {
                $conserves[] = sprintf('catégorie %s (%s)', $nest->name, premiereLigne($exception->getMessage(), 120));
                $nestsRestants[] = $entree;
                $erreurs++;
                continue;
            }
        }
        $nestsRetires++;
    }

    if ($appliquer) {
        ecrireEtat($cheminEtat, ['nests' => $nestsRestants, 'eggs' => $eggsRestants]);
    }

    echo sprintf(
        "  %s : %d egg(s) · %d catégorie(s).\n",
        $appliquer ? 'Retiré' : 'À retirer',
        count($eggsRetires),
        $nestsRetires
    );
    if ($conserves !== []) {
        echo "  Conservé :\n";
        foreach ($conserves as $ligne) {
            echo "    - $ligne\n";
        }
    }

    if ($appliquer) {
        return $erreurs > 0 ? 2 : 0;
    }

    return count($eggsRetires) + $nestsRetires === 0 ? 10 : 0;
}

// -----------------------------------------------------------------------------
//  Outils d'affichage
// -----------------------------------------------------------------------------

function premiereLigne(string $texte, int $max = 220): string
{
    $lignes = preg_split('/\R/', trim($texte)) ?: [''];
    $ligne = trim((string) $lignes[0]);

    return mb_strlen($ligne) > $max ? mb_substr($ligne, 0, $max) . '…' : $ligne;
}

function completer(string $texte, int $largeur): string
{
    return $texte . str_repeat(' ', max(1, $largeur - mb_strlen($texte)));
}
