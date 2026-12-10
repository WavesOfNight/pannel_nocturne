# Nocturne — thème pour Pterodactyl Panel 1.15.x

Thème sombre et moderne pour **l'espace client** (React) **et l'administration** (AdminLTE) de Pterodactyl.
Testé sur **Pterodactyl Panel 1.15.3**. Il ne touche à aucune route, aucun appel API et rien côté Wings : seules l'interface et la mise en page changent.

**Aux couleurs de Sata** :
- le logo Sata remplace le logo Pterodactyl partout (barre latérale, barre mobile, page de connexion, en-tête de l'admin) ;
- le pied de page affiche « © 2026 Sata » et mène à [sata-system.com](https://sata-system.com), côté client comme côté admin ;
- un lien « sata-system.com » apparaît dans la barre du haut ;
- l'invite de la console devient `container@sata~`.

```
Theme Pterodactyl/
├── install.sh              ← installe le thème (sauvegarde automatique)
├── uninstall.sh            ← remet le panel exactement comme avant
├── nocturne-theme.tar.gz   ← tout le dossier compressé, pratique à envoyer sur le serveur
├── traduction-fr/          ← patch optionnel : toute l'interface en français (voir section 8)
├── eggs/                   ← importe tous les eggs de pterodactyl/game-eggs (voir section 9)
├── boutique/               ← module optionnel : page d'accueil, inscription, abonnements Stripe/PayPal, favicon (voir section 10)
└── panel/                  ← fichiers du thème, même arborescence que /var/www/pterodactyl
    ├── tailwind.config.js
    ├── resources/scripts/…            (sources React/TypeScript)
    ├── public/themes/pterodactyl/css/nocturne-admin.css   (thème admin)
    ├── public/nocturne/logo.png       (logo Sata, utilisé par le client ET l'admin)
    └── public/assets/…                (assets DÉJÀ COMPILÉS → aucune compilation nécessaire)
```

---

## 1. Installation rapide (3 commandes)

> Pterodactyl n'a pas de dossier « themes » pour l'espace client : l'interface est compilée dans `public/assets`.
> Le script `install.sh` fait tout à ta place : sauvegarde, copie, activation du thème admin, droits, caches.

1. Envoie `nocturne-theme.tar.gz` sur ton serveur (WinSCP, FileZilla, ou `scp nocturne-theme.tar.gz root@IP_DU_SERVEUR:/root/`).
2. En SSH sur le serveur :

```bash
cd /root && tar -xzf nocturne-theme.tar.gz && cd nocturne-theme
sudo bash install.sh
```

3. Recharge le panel avec **Ctrl + F5**. Terminé.

Options utiles :

| Commande | Effet |
|---|---|
| `sudo bash install.sh` | Installe avec les assets précompilés (aucun Node.js requis) |
| `sudo bash install.sh --build` | Installe puis recompile sur le serveur (`yarn install` + `yarn build:production`) |
| `sudo bash install.sh --dir=/chemin/panel` | Si le panel n'est pas dans `/var/www/pterodactyl` |
| `sudo bash install.sh --yes` | Aucune question (scripts automatiques) |

Chaque installation crée une sauvegarde dans `/var/www/pterodactyl/storage/nocturne-backups/`.

---

## 2. Désinstallation

```bash
cd /root/nocturne-theme
sudo bash uninstall.sh
```

Restaure `original.tar.gz` (l'état du panel **avant** la première installation du thème).
Pour restaurer une sauvegarde précise : `sudo bash uninstall.sh --backup=/var/www/pterodactyl/storage/nocturne-backups/backup-AAAAMMJJ-HHMMSS.tar.gz`

---

## 3. Personnalisation

### Sans recompiler
- **Logo** : remplace `public/nocturne/logo.png` sur le serveur par ton image, de préférence un PNG transparent et clair, sans marges vides. Il change à la fois dans l'espace client et dans l'admin, puis Ctrl + F5. Pour que ce logo survive à une réinstallation, remplace aussi `panel/public/nocturne/logo.png` dans le dossier du thème.
- **Titre des onglets et des e-mails** : mets *Admin → Settings → Company Name* sur `Sata`. C'est un réglage du panel, le thème ne le modifie pas.
- **Pied de page de l'admin** : variables `BRAND_NAME` et `BRAND_URL` en haut de `install.sh`, puis relance l'installation.
- **Couleurs de l'admin** : variables CSS en haut de `public/themes/pterodactyl/css/nocturne-admin.css` (`--nc-primary`, `--nc-bg`, …). Il suffit d'éditer ce fichier, puis Ctrl + F5.

### Avec recompilation
Tout se règle dans **un seul fichier** : `resources/scripts/nocturne/config.ts`

| Option | Rôle |
|---|---|
| `language` | `'fr'` ou `'en'` : langue des libellés ajoutés par le thème |
| `brand.name` | Nom de la marque : texte alternatif du logo, invite de la console (`Sata`) |
| `brand.logoUrl` | Adresse du logo (`/nocturne/logo.png`). Vide = monogramme généré à partir du nom |
| `brand.logoStyle` | `'full'` : logo horizontal affiché seul (cas de Sata). `'icon'` : petit logo carré avec le nom écrit à côté |
| `website.url` / `website.label` | Lien dans la barre du haut (`https://sata-system.com`). Vide = masqué |
| `sidebar.showServerShortcuts` | Affiche ou masque « Accès rapide » (raccourcis vers tes serveurs) |
| `sidebar.serverShortcutsLimit` | Nombre de serveurs listés dans l'accès rapide |
| `footer.copyright` | `name` (`Sata`), `url` (`https://sata-system.com`) et `since` (année de départ facultative, `0` = année en cours seulement) |
| `footer.text` | Texte additionnel sous le copyright |

Les couleurs de l'espace client sont dans `tailwind.config.js` (palettes `night`, `indigo`, `coral`).

Après modification, recompile :

```bash
cd /var/www/pterodactyl
yarn install --frozen-lockfile
yarn build:production
php artisan view:clear
chown -R www-data:www-data /var/www/pterodactyl/public/assets
```

Prérequis de compilation : **Node.js 22 ou plus** et **yarn** (`npm i -g yarn`).
Sur un petit VPS (moins de 2 Go de RAM), si la compilation plante : `export NODE_OPTIONS=--max-old-space-size=2048` avant `yarn build:production`.
(Sur CentOS/Rocky avec nginx, remplace `www-data:www-data` par `nginx:nginx`.)

---

## 4. Améliorations UX/UI

### Modernisation visuelle
- Palette sombre « bleu nuit » à fort contraste (fond `#0e1028`, cartes dégradées, accents indigo `#5d6af0` et corail `#f0708f`), halos lumineux discrets en arrière-plan.
- Cartes arrondies (12 px), bordures subtiles, ombres douces, effets de survol et de focus, transitions de 150 ms. Les animations sont désactivées si le système demande « réduire les animations ».
- Toute l'interface native (fichiers, bases de données, sauvegardes, planificateur, réseau, utilisateurs…) est re-teintée automatiquement grâce au remappage des palettes Tailwind.
- Boutons, champs, menus déroulants, modales, interrupteurs, cases à cocher et messages d'alerte entièrement redessinés.
- Console « terminal » repensée : palette lisible, police 13 px, champ de commande mis en valeur au focus.
- Graphiques CPU, RAM et réseau avec dégradés, courbes lissées et légendes colorées.

### Lisibilité
- **Badges d'état** colorés et animés : En ligne, Démarrage, Arrêt, Hors ligne, Installation, Suspendu, Maintenance, Transfert.
- **Barres de progression** CPU / RAM / Disque sur chaque serveur, qui passent à l'orange à 80 % et au rouge à 90 %.
- Tableau de bord avec **4 compteurs** (serveurs, en ligne, hors ligne, autres états).
- Page console : en-tête avec nom, état en direct, description et boutons d'alimentation colorés et iconés (Démarrer, Redémarrer, Arrêter, Tuer).
- Blocs de statistiques (adresse, uptime, CPU, RAM, disque, réseau) avec icône teintée selon l'alerte.

### Organisation et navigation
- **Barre latérale fixe** à catégories :
  - Navigation (Mes serveurs, Administration) ;
  - Mon compte (Profil & sécurité, Clés API, Clés SSH, Activité) ;
  - **Accès rapide** à tes serveurs, avec pastille d'état.
- Dans un serveur, la barre latérale passe en mode serveur :
  - carte d'en-tête avec adresse copiable en un clic ;
  - pages groupées en **Serveur** (Console, Activité), **Gestion** (Fichiers, Bases de données, Sauvegardes) et **Configuration** (Réseau, Démarrage, Planificateur, Utilisateurs, Paramètres).
  - Les permissions des sous-utilisateurs sont respectées.
- **Fil d'Ariane** sur toutes les pages (Accueil › Mes serveurs › Serveur › Fichiers…).
- **Recherche** dans la barre du haut, raccourci **Ctrl + /** (⌘ + / sur Mac).
- **Filtre** des serveurs par nom, IP ou UUID (côté serveur) et par état (Tous / En ligne / Hors ligne).
- 100 % **responsive** : menu hamburger et tiroir latéral animé sur mobile, grilles qui s'adaptent, liste des serveurs en cartes.

### Administration (AdminLTE)
- Même identité visuelle que l'espace client : en-tête et barre latérale bleu nuit, élément actif lumineux.
- Cartes `box` dégradées, avec une bordure supérieure colorée selon leur type.
- Tableaux lisibles (en-têtes discrets, survol teinté), champs et listes Select2 sombres.
- Boutons, étiquettes, alertes, callouts, onglets, pagination, modales et confirmations SweetAlert harmonisés.

### Page de connexion
- Formulaire centré dans une carte, sous le grand logo Sata.
- Mise en page adaptée au mobile.

---

## 5. Fichiers du thème (fichier par fichier)

### Nouveaux fichiers
| Fichier | Rôle |
|---|---|
| `resources/scripts/nocturne/config.ts` | Configuration du thème (le seul fichier à personnaliser) |
| `resources/scripts/nocturne/strings.ts` | Textes FR / EN ajoutés par le thème |
| `components/nocturne/AppLayout.tsx` | Mise en page globale : barre latérale, tiroir mobile, fil d'Ariane |
| `components/nocturne/Sidebar.tsx` | Sections et liens de la barre latérale |
| `components/nocturne/SidebarServers.tsx` | « Accès rapide » à tes serveurs |
| `components/nocturne/ServerSidebar.tsx` | Menu d'un serveur (groupé, permissions respectées) |
| `components/nocturne/BrandLogo.tsx` | Logo (horizontal ou carré). Si l'image ne charge pas, affiche automatiquement le monogramme |
| `components/nocturne/Copyright.tsx` | Pied de page « © 2026 Sata », lien vers sata-system.com |
| `public/nocturne/logo.png` | Logo Sata, blanc et en HD, marges transparentes retirées |
| `components/nocturne/Breadcrumbs.tsx` | Fil d'Ariane |
| `components/nocturne/StatusBadge.tsx` | Badges d'état |
| `components/nocturne/UsageBar.tsx` | Barres de progression CPU / RAM / disque |
| `components/nocturne/serverStatus.ts` | Calcul de l'état affiché d'un serveur |
| `resources/scripts/nocturne/useBoutique.ts` | Détecte le module Boutique pour afficher ses liens (masqués s'il n'est pas installé) |
| `public/themes/pterodactyl/css/nocturne-admin.css` | Thème de l'administration |

### Fichiers modifiés (`resources/scripts/…`)
| Fichier | Changement |
|---|---|
| `tailwind.config.js` | Nouvelles palettes (gris → night, bleu → indigo, accent corail), ombres |
| `assets/css/GlobalStylesheet.ts`, `assets/tailwind.css` | Fond, sélection, barres de défilement, classes `nc-*` |
| `routers/DashboardRouter.tsx`, `routers/ServerRouter.tsx` | Utilisent `AppLayout` (même logique de routes, permissions et websocket). Liens « Boutique » et « Mes abonnements » si la boutique est installée |
| `routers/AuthenticationRouter.tsx`, `auth/*Container.tsx` | Page de connexion redessinée. Lien « Créer un compte » et retour vers la commande en cours si la boutique est installée |
| `components/NavigationBar.tsx` | Barre du haut : recherche, boutique, compte, admin, déconnexion |
| `dashboard/DashboardContainer.tsx`, `dashboard/ServerRow.tsx` | Tableau de bord : compteurs, filtres, cartes serveurs avec jauges |
| `dashboard/search/SearchContainer.tsx` | Champ de recherche, raccourci Ctrl + / |
| `server/console/*` | Console, boutons d'alimentation, statistiques, graphiques |
| `server/WebsocketHandler.tsx` | Bannière de connexion restylée |
| `server/files/style.module.css`, `server/users/UserRow.tsx` | Lignes du gestionnaire de fichiers, avatars |
| `elements/*` (Button, Input, Select, Switch, Modal, Spinner, SpinnerOverlay, ProgressBar, DropdownMenu, TitledGreyBox, GreyRowBox, ContentBox, PageContentBlock, ContentContainer, SubNavigation, ScreenBlock, Label, button/dialog/dropdown/inputs styles) | Composants de base redessinés, sans changement d'API |
| `components/Avatar.tsx`, `components/MessageBox.tsx` | Couleurs des avatars, alertes teintées |

`install.sh` modifie aussi `resources/views/layouts/admin.blade.php` :
- il ajoute une ligne pour charger `nocturne-admin.css` ;
- il remplace « Pterodactyl Software » par « Sata » (lien vers sata-system.com) dans le pied de page de l'admin.

Le fichier d'origine est sauvegardé et restauré à la désinstallation.

### Installation manuelle (sans script)
```bash
cd /var/www/pterodactyl
tar -czf ~/pterodactyl-backup.tar.gz resources/scripts resources/views/layouts/admin.blade.php tailwind.config.js public/assets
find public/assets -maxdepth 1 -type f \( -name '*.js' -o -name '*.map' -o -name '*.woff2' -o -name 'manifest.json' \) -delete
cp -R /root/nocturne-theme/panel/. /var/www/pterodactyl/
set +H   # empêche bash d'interpréter les « !! » de la ligne suivante
sed -i "/css\/pterodactyl\.css/a\            {!! Theme::css('css/nocturne-admin.css?t={cache-version}') !!}" resources/views/layouts/admin.blade.php
sed -i -e 's|Copyright &copy; 2015 - {{|Copyright \&copy; {{|' -e 's|<a href="https://pterodactyl.io/">Pterodactyl Software</a>|<a href="https://sata-system.com" target="_blank" rel="noopener">Sata</a>|' resources/views/layouts/admin.blade.php
php artisan view:clear
chown -R www-data:www-data /var/www/pterodactyl/*
```

---

## 6. Notes importantes

- **Mise à jour du panel** : une mise à jour de Pterodactyl remplace l'interface. Relance simplement `sudo bash install.sh` après la mise à jour, si la nouvelle version est encore une 1.15.x.
- **Autres addons** qui modifient l'interface React (Blueprint, addons de fichiers…) : les assets précompilés les écraseraient. Dans ce cas, utilise `install.sh --build`. Des conflits restent possibles si l'addon modifie les mêmes fichiers.
- **Langue** : les libellés ajoutés par le thème sont en français (ou en anglais via `config.ts`). Les textes d'origine de Pterodactyl restent en anglais, sauf si tu installes le patch `traduction-fr/` (section 8).
- **Graphique « nouveaux utilisateurs »** des captures de référence : l'API client ne donne pas cette donnée, réservée à l'admin. Le tableau de bord affiche à la place des statistiques réelles et en direct (serveurs en ligne, hors ligne…), sans aucune requête supplémentaire vers l'API admin.
- **Marque** : le thème est une création originale aux couleurs de Sata. Le fichier de licence MIT de Pterodactyl (`LICENSE.md` à la racine du panel) n'est pas touché.
- **Animations réduites** : si ton système demande de réduire les animations (sous Windows : « Effets d'animation » ou « Afficher les animations dans Windows » désactivé dans les paramètres d'accessibilité), les transitions deviennent instantanées et les effets en boucle (pulsations, squelettes de chargement) s'arrêtent. Les roues de chargement continuent de tourner, à un rythme posé (1,2 s par tour). Dans tous les cas, les indicateurs de chargement n'apparaissent qu'après 300 ms : un chargement rapide ne fait plus clignoter la page.
- **Icône d'onglet (favicon)** : c'est encore celle de Pterodactyl, car le logo Sata est horizontal alors qu'une favicon doit être carrée. Pour la changer, remplace les fichiers de `public/favicons/` par une version carrée du logo (par exemple le « @ » seul).

## 7. Dépannage

| Problème | Solution |
|---|---|
| Page blanche après installation | `php artisan view:clear`, puis Ctrl + F5. Vérifie que `public/assets/manifest.json` existe |
| L'ancien thème s'affiche encore | Cache navigateur ou Cloudflare : Ctrl + F5 ou purge du cache Cloudflare |
| `bad interpreter` / `$'\r': command not found` | Le fichier a été converti au format Windows : `sed -i 's/\r$//' install.sh uninstall.sh` |
| Les animations clignotent encore après une mise à jour | Le navigateur garde l'ancien code : Ctrl + F5 ou fenêtre privée (et purge du cache Cloudflare si tu l'utilises). Sur le serveur, `grep -c nc-appear-delayed /var/www/pterodactyl/public/assets/bundle.*.js` doit afficher `1` ; sinon, relance `install.sh` |
| L'admin n'est pas thémé | Vérifie la présence de `nocturne-admin.css` dans `resources/views/layouts/admin.blade.php`, puis `php artisan view:clear` |
| `yarn build:production` manque de mémoire | `export NODE_OPTIONS=--max-old-space-size=2048` puis relance |

## 8. Traduction française (optionnelle)

Pterodactyl n'existe qu'en anglais. Le dossier [`traduction-fr/`](traduction-fr/README.md) traduit **toute l'interface** : espace client, administration, messages d'erreur, validation des formulaires et e-mails. Une fois le thème installé :

```bash
cd traduction-fr
sudo bash install.sh
```

Pour revenir à l'anglais : `sudo bash uninstall.sh` dans ce même dossier, **avant** de désinstaller le thème. Détails, options et projet de traduction : [`traduction-fr/README.md`](traduction-fr/README.md).

## 9. Importer tous les eggs de la communauté

Le dépôt [pterodactyl/game-eggs](https://github.com/pterodactyl/game-eggs) propose environ 250 eggs (Minecraft, ARK, Valheim, Palworld, GTA, Counter-Strike…). Une seule commande les importe tous, depuis le dossier du thème sur le serveur :

```bash
sudo bash eggs/importer-eggs.sh
```

Le script télécharge la dernière version du dépôt et **affiche d'abord ce qu'il va faire**, sans rien modifier. Il n'importe qu'après ta confirmation.

- **Une catégorie (nest) par jeu**, par exemple « Valheim », « Palworld » ou « Grand Theft Auto (GTA) ». Les versions d'un même jeu sont regroupées comme dans le dépôt : « ARK » réunit Survival Evolved et Survival Ascended, « Left 4 Dead » réunit les deux épisodes.
- **Minecraft et Rust** rejoignent les catégories d'origine du panel. Les eggs livrés avec Pterodactyl (Paper, Rust…) ne sont jamais modifiés.
- **Aucun doublon** : relancer la commande n'importe que les nouveautés du dépôt. `--mise-a-jour` met aussi à jour les eggs déjà importés ; les serveurs existants continuent de fonctionner.
- **Annulable** : `sudo bash eggs/importer-eggs.sh --annuler` retire ce que le script a importé. Les eggs utilisés par un serveur, et les catégories qui contiennent d'autres eggs, sont conservés.
- **Règles trop longues** : 4 eggs (Arma Reforger, SourceCoop, V Rising et V Rising BepInEx) limitent une variable à une très longue liste de valeurs. Le panel ne peut stocker que 191 caractères de règles : à l'import manuel, cette liste serait coupée en plein milieu, et des valeurs valides seraient refusées. Le script retire donc la liste des valeurs autorisées : la variable accepte n'importe quel texte.

Options : `--dir=/chemin` si le panel n'est pas dans `/var/www/pterodactyl`, `--yes` pour ne rien demander, `--source=/dossier` pour utiliser une copie de game-eggs déjà téléchargée (serveur sans accès à internet). Le suivi de ce qui a été importé est dans `storage/nocturne-backups/eggs-importes.json`.

Une fois les eggs importés, chaque serveur se crée comme d'habitude (Administration → Serveurs → Créer). Certains jeux demandent une image Docker ou des ports particuliers : la page GitHub de chaque egg l'indique.

## 10. Boutique : page d'accueil, inscription et abonnements (optionnelle)

Le dossier [`boutique/`](boutique/README.md) transforme le panel en site d'hébergement complet, dans le style du thème et en français :

- **page d'accueil** pour les visiteurs (présentation, jeux, offres, questions fréquentes) ;
- **inscription** libre, avec le reCAPTCHA du panel s'il est activé ;
- **boutique** et **abonnements** payés par carte (**Stripe**) ou par **PayPal**. Le serveur se crée tout seul après le paiement, il est suspendu en cas d'impayé et peut être supprimé ensuite ;
- **e-mails** envoyés par le SMTP du panel ;
- **section « Boutique » dans l'administration** : offres, abonnements, clés API Stripe et PayPal, textes de l'accueil, et **changement de favicon**.

```bash
sudo bash boutique/install.sh
```

Ensuite : Administration → Boutique → Réglages pour coller les clés Stripe et PayPal, puis Offres pour créer les formules. Le thème 1.2.0 ajoute les liens « Boutique », « Mes abonnements » et « Créer un compte » dans le panel. Configuration des fournisseurs, vie d'un abonnement, désinstallation et dépannage : [`boutique/README.md`](boutique/README.md).
