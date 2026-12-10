# Traduction française — Pterodactyl Panel 1.15.x (thème Nocturne)

Pterodactyl n’est livré qu’en anglais. Ce patch traduit **toute l’interface** en français, en tutoyant l’utilisateur :

- **l’espace client** (React) : connexion, tableau de bord, compte, double authentification, clés API et SSH, console, fichiers, bases de données, tâches planifiées, sous-utilisateurs et permissions, sauvegardes, réseau, démarrage, paramètres, journal d’activité, fenêtres d’aide (EULA, version de Java…), dates et tailles (« 3 Gio », « il y a 5 minutes ») ;
- **l’administration** (AdminLTE) : toutes les pages (paramètres, API, emplacements, nœuds, adresses, serveurs, nests, eggs, utilisateurs, montages, bases de données), boutons, fenêtres de confirmation et messages ;
- **les messages du panel** : erreurs renvoyées par le serveur (« Ce serveur est suspendu… »), alertes de l’admin, messages de validation des formulaires (fichiers de langue Laravel `resources/lang/fr`) ;
- **les e-mails** : création de compte, mot de passe oublié, ajout ou retrait d’un serveur, serveur installé, e-mail de test.

Les termes techniques propres à Pterodactyl restent tels quels : *Nest*, *Egg*, *Docker*, *cron*, *SFTP*, *Wings*.

```
traduction-fr/
├── install.sh       ← installe la traduction (sauvegarde + contrôle des fichiers)
├── uninstall.sh     ← remet le panel en anglais, exactement comme avant
├── controle.txt     ← empreintes des fichiers (avant / après traduction)
├── panel/           ← fichiers traduits, même arborescence que /var/www/pterodactyl
│   ├── app/…                         (messages et e-mails écrits dans le code PHP)
│   ├── resources/views/…             (pages de l’administration)
│   ├── resources/lang/fr/…           (fichiers de langue Laravel)
│   ├── resources/scripts/…           (sources de l’espace client)
│   └── public/assets/…               (espace client DÉJÀ COMPILÉ en français)
└── projet/          ← le projet de traduction (dictionnaire anglais → français)
```

---

## 1. Installation

**Prérequis** : Pterodactyl **1.15.3** avec le **thème Nocturne déjà installé** (`sudo bash install.sh` à la racine du dépôt).

Depuis le dossier du dépôt cloné sur le serveur :

```bash
cd traduction-fr
sudo bash install.sh
```

Recharge ensuite le panel avec **Ctrl + F5**. C’est tout : aucun Node.js n’est nécessaire, l’espace client est déjà compilé.

| Commande | Effet |
|---|---|
| `sudo bash install.sh` | Installe la traduction et pose une question : passer aussi les comptes existants en français ? |
| `sudo bash install.sh --yes` | Aucune question : tout passe en français, comptes compris |
| `sudo bash install.sh --garder-langue` | Traduit les fichiers mais ne change ni la langue par défaut ni les comptes |
| `sudo bash install.sh --dir=/chemin/panel` | Si le panel n’est pas dans `/var/www/pterodactyl` |
| `sudo bash install.sh --build` | Recompile en plus l’espace client sur le serveur (`yarn`) |

### Ce que fait le script

1. **Vérifie** que le thème Nocturne est en place et compare chaque fichier à remplacer avec sa version d’origine (Pterodactyl 1.15.3 + Nocturne). Si un fichier a été modifié à la main ou vient d’une autre version, il te le dit **avant** de toucher à quoi que ce soit, et tu peux annuler.
2. **Sauvegarde** les fichiers concernés dans `storage/nocturne-backups/` (`fr-original.tar.gz` garde l’état anglais de la première installation).
3. **Copie** les fichiers traduits et l’espace client compilé en français, puis **réactive le thème admin** et le pied de page Sata dans `admin.blade.php`.
4. **Règle la langue par défaut sur le français** : `APP_LOCALE=fr` dans `.env` et réglage « Langue par défaut » de l’admin (celui-ci a priorité sur le `.env`).
5. **Comptes existants** (si tu acceptes) : chaque compte Pterodactyl a sa propre langue, `en` par défaut. Le script les passe tous en `fr`. Les nouveaux comptes créés depuis l’admin seront en français par défaut.
6. Remet les bons droits sur les fichiers, vide les caches Laravel et redémarre le worker de file d’attente (pour que les e-mails partent en français).

Le script peut être relancé sans risque : un panel déjà traduit est simplement remis à jour.

> **Pourquoi la langue des comptes compte** : l’espace client et les pages de l’admin sont traduits directement dans le code, donc en français pour tout le monde. Mais les messages de validation (« Le champ e-mail est obligatoire ») et quelques textes de l’admin passent par les fichiers de langue de Laravel, qui suivent la langue de chaque compte. Un compte resté en `en` verrait ces messages-là en anglais.

---

## 2. Désinstallation

À faire **avant** de désinstaller le thème Nocturne :

```bash
cd traduction-fr
sudo bash uninstall.sh
```

Restaure les fichiers anglais d’avant la première installation, supprime les fichiers de langue français, remet `APP_LOCALE`, le réglage « Langue par défaut » et les comptes comme avant. Une sauvegarde de l’état traduit est faite au passage (`fr-before-uninstall-….tar.gz`).

---

## 3. Mises à jour

- **Après une mise à jour du thème Nocturne** (`sudo bash install.sh` à la racine) : relance `traduction-fr/install.sh`, car le thème réinstalle son espace client en anglais.
- **Mise à jour de Pterodactyl** : désinstalle d’abord la traduction, mets à jour le panel puis le thème, et n’installe la traduction que si elle annonce la même version de Pterodactyl. Pour une autre version, le dictionnaire du dossier `projet/` permet de régénérer le patch (voir ci-dessous) : il signale précisément chaque texte qui a changé.

---

## 4. Choix de traduction

| Anglais | Français | | Anglais | Français |
|---|---|---|---|---|
| Node | Nœud | | Allocation | Adresse (IP:port) |
| Location | Emplacement | | Mount | Montage |
| Schedule | Tâche planifiée | | Task | Action |
| Subuser | Sous-utilisateur | | Backup | Sauvegarde |
| Startup | Démarrage | | Build configuration | Ressources |
| Two-factor | Double authentification | | Suspended | Suspendu |

Ton : tutoiement partout, apostrophe typographique (’), espaces avant `: ? !` comme en français.

---

## 5. Le projet de traduction (`projet/`)

Tout le patch est généré à partir d’un dictionnaire lisible : rien n’est traduit à la main dans les fichiers.

```
projet/
├── appliquer.js            ← applique le dictionnaire sur une copie du panel
├── dictionnaire/
│   ├── _outils.js          ← aide : ligne(en, fr) pour remplacer des lignes entières
│   ├── 01-auth.js … 09-divers.js        espace client
│   ├── 10-admin-structure.js … 15-admin-serveurs.js   administration
│   └── 16-php.js           ← messages PHP, e-mails, langue des pages HTML
└── nouveaux-fichiers/      ← fichiers ajoutés tels quels (resources/lang/fr, permissions en français)
```

Chaque module exporte `{ 'chemin/du/fichier': [[anglais, français], …] }`. Le texte anglais est remplacé partout dans le fichier ; `ligne(en, fr)` compare des lignes entières en ignorant l’indentation.

**Régénérer le patch** (par exemple pour une autre version de Pterodactyl) :

```bash
# 1. Une copie des sources du panel avec le thème Nocturne déjà copié dedans
node projet/appliquer.js /chemin/copie-du-panel --verifier   # bilan, n'écrit rien
node projet/appliquer.js /chemin/copie-du-panel              # applique

# 2. Remet en forme les fichiers de l'espace client comme le reste du projet
cd /chemin/copie-du-panel
git diff --name-only -- resources/scripts | xargs npx eslint --fix

# 3. Vérifie et compile
npx tsc --noEmit
yarn build:production
```

`appliquer.js` peut être relancé autant de fois que tu veux : une traduction déjà en place est simplement comptée comme « déjà présente ». Si un texte anglais n’est plus trouvé (fichier changé par une mise à jour), il s’arrête avec la liste exacte des textes à revoir, sans rien laisser à moitié traduit.
