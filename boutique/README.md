# Nocturne Boutique — page d'accueil, inscription et abonnements

Module pour **Pterodactyl 1.15.x** qui ajoute un site public dans le style du thème Nocturne. Tout est en français :

- **une page d'accueil** à l'adresse de ton panel : présentation, jeux disponibles, atouts, offres, étapes et questions fréquentes ;
- **une boutique** : chaque offre a sa page de commande (choix du jeu, nom du serveur, emplacement, moyen de paiement) ;
- **l'inscription** : les visiteurs créent leur compte eux-mêmes, avec le reCAPTCHA du panel s'il est activé ;
- **des abonnements Stripe et PayPal** : le serveur se crée tout seul après le paiement, il est suspendu en cas d'impayé et peut être supprimé plus tard ;
- **un espace « Mes abonnements »** : le client y suit ses abonnements, ses paiements, et peut résilier ;
- **les e-mails** partent par le SMTP configuré dans Pterodactyl : serveur prêt, paiement reçu, paiement refusé, résiliation, suspension, réactivation, suppression ;
- **une section « Boutique » dans l'administration** : tableau de bord, offres, abonnements, clés Stripe et PayPal, textes de l'accueil et **changement de favicon**.

Les clients déjà connectés qui ouvrent l'adresse du panel arrivent comme avant sur leurs serveurs. L'accueil reste accessible à tout le monde sur `/accueil`.

```
boutique/
├── install.sh     ← installe ou met à jour la boutique
├── uninstall.sh   ← la retire (les données restent en base, sauf --supprimer-donnees)
├── outils.php     ← utilisé par les deux scripts (déclaration dans Laravel, comptage, nettoyage)
└── panel/         ← fichiers à copier, même arborescence que /var/www/pterodactyl
    ├── app/Boutique/…                      (code : paiements, abonnements, création des serveurs, e-mails)
    ├── database/migrations/…               (4 tables boutique_*)
    ├── routes/boutique.php
    ├── resources/views/boutique/…          (pages publiques et pages d'administration)
    └── public/nocturne/boutique/…          (feuille de style, police IBM Plex Sans)
```

---

## 1. Installation

Depuis le dossier du thème, sur le serveur :

```bash
sudo bash boutique/install.sh
```

Le script :

1. vérifie PHP (8.2 ou plus), la version du panel, l'extension GD (pour la favicon) et la présence du thème ;
2. sauvegarde `config/app.php` et les favicons dans `storage/nocturne-backups/` ;
3. copie les fichiers, déclare la boutique dans `config/app.php` et crée les tables ;
4. vide les caches et relance la file d'attente ;
5. vérifie que la tâche planifiée (`schedule:run`) et le service `pteroq` tournent, puis affiche les adresses utiles.

Si une étape échoue, `config/app.php` est remis comme avant : le panel continue de fonctionner. Relancer le script met la boutique à jour sans toucher aux offres, abonnements ni réglages.

Options : `--dir=/chemin` si le panel n'est pas dans `/var/www/pterodactyl`, `--yes` pour ne rien demander.

**Avec le thème 1.2.0**, la barre du haut et la barre latérale du panel affichent « Boutique » et « Mes abonnements », et la page de connexion propose « Créer un compte ». Sans la boutique, ces liens n'apparaissent pas. La traduction française 1.1.0 contient les mêmes liens.

### Ce qui doit déjà fonctionner sur le panel

| Élément | Pourquoi | Vérification |
|---|---|---|
| Tâche planifiée `schedule:run` | Suspend les serveurs impayés, supprime les serveurs expirés, nettoie les commandes abandonnées (toutes les 10 minutes) | `crontab -l` doit contenir `* * * * * php /var/www/pterodactyl/artisan schedule:run` |
| File d'attente `pteroq` | Envoie les e-mails | `systemctl status pteroq` |
| SMTP du panel | Les e-mails de la boutique l'utilisent | Administration → Paramètres → E-mail → « Tester » |
| Au moins un nœud **public** avec des allocations libres | La boutique y crée les serveurs | Administration → Nœuds → (nœud) → « Public » coché |

---

## 2. Configuration (Administration → Boutique)

La section **Boutique** apparaît toute seule dans le menu de gauche de l'administration :

- **Vue d'ensemble** : chiffre d'affaires, abonnements actifs, serveurs à créer, et une liste de contrôle qui signale ce qui manque (offre, moyen de paiement, webhooks, tâche planifiée) ;
- **Offres**, **Abonnements**, **Réglages et paiements**, **Favicon**.

### Réglages généraux

- **Boutique ouverte**, **inscriptions ouvertes**, **page d'accueil** : trois interrupteurs indépendants. Boutique fermée = les pages de la boutique répondent « introuvable », sauf pour les administrateurs, qui peuvent tout tester avant l'ouverture.
- **Devise** : EUR, USD, GBP, CHF ou CAD.
- **Marque**, **e-mail de contact**, **Discord**, **lien vers les CGV** (si un lien est donné, le client doit les accepter pour s'inscrire et pour commander).
- **Délai avant suspension** (en heures, 24 par défaut) : temps de grâce après la fin de la période payée.
- **Délai avant suppression** (en jours, 0 = jamais) : un serveur suspendu depuis plus longtemps est supprimé définitivement, avec ses fichiers.

### Page d'accueil

Badge, titre, sous-titre, bandeau d'annonce, atouts et questions fréquentes se modifient dans les réglages. Une ligne par élément : `Titre | Texte` pour les atouts, `Question | Réponse` pour les questions. Les deux derniers mots du titre s'affichent en dégradé.

L'accueil présente jusqu'à 3 offres visibles, dans l'ordre d'affichage. Si tu en as plus de 3, celles **mises en avant** passent d'abord ; toutes restent dans la page **Offres** de la boutique.

### Stripe

1. Dans le [tableau de bord Stripe](https://dashboard.stripe.com/apikeys), copie la **clé secrète** (`sk_live_…`, ou `sk_test_…` pour les essais).
2. Dans **Développeurs → Webhooks**, ajoute un point de terminaison :
   - URL : `https://ton-panel/boutique/webhook/stripe` (l'adresse exacte est affichée dans les réglages, avec un bouton pour la copier) ;
   - événements : `checkout.session.completed`, `invoice.paid`, `invoice.payment_failed`, `customer.subscription.updated`, `customer.subscription.deleted`.
3. Copie le **secret de signature** (`whsec_…`) dans les réglages, coche « Proposer le paiement par carte (Stripe) », enregistre, puis clique sur **Tester la clé enregistrée**.

Les produits et les prix sont créés automatiquement chez Stripe à la première commande de chaque offre : rien à préparer de ce côté.

### PayPal

1. Sur [developer.paypal.com](https://developer.paypal.com/dashboard/applications), crée une application (onglet **Sandbox** pour les essais, **Live** pour la production) et copie le **Client ID** et le **Secret**.
2. Dans cette application, ajoute un webhook :
   - URL : `https://ton-panel/boutique/webhook/paypal` ;
   - événements : `BILLING.SUBSCRIPTION.ACTIVATED`, `BILLING.SUBSCRIPTION.CANCELLED`, `BILLING.SUBSCRIPTION.SUSPENDED`, `BILLING.SUBSCRIPTION.EXPIRED`, `BILLING.SUBSCRIPTION.PAYMENT.FAILED`, `PAYMENT.SALE.COMPLETED`.
3. Copie l'**identifiant du webhook** dans les réglages, choisis le mode (Sandbox ou Live), coche « Proposer le paiement par PayPal », enregistre, puis clique sur **Tester les identifiants enregistrés**.

Les produits et plans d'abonnement PayPal sont créés automatiquement eux aussi. Si tu changes le prix d'une offre, un nouveau plan est créé pour les nouvelles commandes ; les abonnements en cours gardent leur prix.

Les clés secrètes sont **chiffrées** en base avec la clé `APP_KEY` du panel. Un champ secret laissé vide à l'enregistrement garde la valeur actuelle ; une case permet de l'effacer.

### Offres

Une offre = des ressources (mémoire, disque, CPU, swap, E/S, bases de données, sauvegardes, ports), un prix et une périodicité (mensuelle, trimestrielle, semestrielle ou annuelle). Le serveur reçoit un port principal ; les **ports en plus**, le client les ajoute lui-même depuis l'onglet Réseau, à condition d'activer Administration → Paramètres → Avancé → « Création automatique d'adresses » (*Automatic Allocation Creation* en anglais) avec une plage de ports libres sur le nœud. Tu choisis aussi :

- **les jeux proposés** (eggs) : le client en choisit un à la commande. L'administration prévient si un egg demande une variable sans valeur par défaut, car le serveur ne pourrait pas être créé automatiquement ;
- **les emplacements** (locations) : vide = tous les emplacements qui ont un nœud public ; avec plusieurs emplacements, le client choisit le sien ;
- **le stock** (vide = illimité), **la mise en avant** (bordure dégradée et ruban), **l'ordre d'affichage**, **la visibilité**.

« Dupliquer » crée une nouvelle offre à partir d'une existante. Une offre qui a des abonnements en cours n'est pas supprimée, seulement masquée.

### Favicon

**Administration → Boutique → Favicon** : envoie une image (PNG, JPG, WEBP ou GIF, 5 Mo maximum, carrée de préférence, 512 × 512 px idéalement). Toutes les tailles utilisées par le panel et la boutique sont régénérées : onglet du navigateur, raccourci iPhone et Android, tuile Windows, ainsi que `favicon.ico`. Les originales sont sauvegardées et le bouton **Restaurer la favicon d'origine** les remet. Il faut l'extension PHP GD (`apt install php8.3-gd`, adapte à ta version de PHP). Le navigateur peut garder l'ancienne icône en cache quelques minutes.

---

## 3. Vie d'un abonnement

| Étape | Ce qui se passe |
|---|---|
| Commande | Le client choisit son jeu, le nom du serveur et l'emplacement, puis paie chez Stripe ou PayPal. |
| Paiement abandonné | Rien n'est prélevé ; le client retrouve ses choix sur la page de l'offre. La commande non payée est effacée au bout de 2 jours (un paiement fait entre-temps est quand même pris en compte). |
| Paiement confirmé | Le serveur est créé sur un nœud public de l'emplacement choisi, avec les ressources de l'offre. E-mail « Ton serveur est prêt ». |
| Renouvellement | Prélevé automatiquement par Stripe ou PayPal. La date de fin avance. E-mail « Paiement reçu ». |
| Paiement refusé | Statut « Impayé », e-mail au client. Stripe et PayPal retentent le prélèvement. |
| Fin de période sans paiement | Après le délai de grâce, le serveur est **suspendu** (fichiers conservés). E-mail au client. Un paiement le réactive. |
| Suspension prolongée | Si un délai de suppression est réglé, le serveur est **supprimé** avec ses fichiers. E-mail au client. |
| Résiliation par le client | Stripe : l'abonnement s'arrête à la fin de la période déjà payée, et le client peut changer d'avis jusque-là. PayPal : l'abonnement est arrêté tout de suite chez PayPal (PayPal ne sait pas faire autrement), mais le serveur reste actif jusqu'à la fin de la période payée. |

**Si le serveur ne peut pas être créé** (plus de place sur les nœuds, plus d'allocation libre, variable d'egg manquante…), le paiement est conservé et l'abonnement est marqué « Serveur en attente ». Les administrateurs reçoivent un e-mail avec la raison exacte, et le client un e-mail qui le prévient. Dans **Abonnements**, le filtre « Serveur à créer » les liste. Corrige le problème, puis clique sur **Relancer la création du serveur**, ou bien **lie** un serveur que tu as créé à la main (le client doit en être le propriétaire) : indique son ID (liste des serveurs de l'administration) ou son identifiant court (les 8 caractères de son adresse dans le panel, par exemple `a1b2c3d4`).

Depuis la fiche d'un abonnement, l'administrateur peut aussi :

- le résilier : **Résilier en fin de période**, **Résilier et suspendre maintenant**, ou **Terminer et supprimer le serveur** ;
- **Relire l'état chez Stripe** (ou PayPal), au cas où un webhook se serait perdu ;
- ouvrir l'abonnement dans le tableau de bord Stripe ou PayPal.

Chaque webhook n'est traité qu'une fois : un webhook renvoyé deux fois ne crée pas deux serveurs, et un paiement n'est jamais compté deux fois.

---

## 4. Essayer sans argent réel

- **Stripe** : utilise les clés `sk_test_…` et la carte `4242 4242 4242 4242` (date future, n'importe quel code). Pour recevoir les webhooks sur un panel de test inaccessible depuis internet : `stripe listen --forward-to https://ton-panel/boutique/webhook/stripe` (Stripe CLI), puis colle le `whsec_…` qu'il affiche.
- **PayPal** : mode **Sandbox** et un compte acheteur fictif créé sur developer.paypal.com (Testing Tools → Sandbox Accounts).

Les administrateurs voient le message d'erreur exact du fournisseur quand un paiement ne démarre pas ; les clients voient un message simple.

---

## 5. Désinstallation

```bash
sudo bash boutique/uninstall.sh
```

- Les fichiers et le menu de la boutique sont retirés, la favicon d'origine est remise (`--garder-favicon` pour garder la tienne), et la page d'accueil du panel redevient la page de connexion.
- **Les abonnements ne sont pas résiliés chez Stripe et PayPal** : le script affiche combien sont encore actifs. Résilie-les d'abord, depuis l'administration ou depuis les tableaux de bord des fournisseurs, sinon les clients continuent d'être prélevés.
- Les offres, abonnements et réglages restent en base, une réinstallation les retrouve. `--supprimer-donnees` efface tout (les serveurs des clients, eux, restent en place).

---

## 6. Dépannage

| Problème | Solution |
|---|---|
| La page d'accueil ne s'affiche pas | Elle n'apparaît qu'aux visiteurs non connectés : ouvre une fenêtre de navigation privée. Vérifie aussi l'interrupteur « Page d'accueil » dans les réglages. |
| Erreur 500 après l'installation | `cd /var/www/pterodactyl && php artisan optimize:clear`, puis regarde `storage/logs/laravel-*.log`. |
| Le paiement passe mais rien ne se crée | Les webhooks n'arrivent pas : vérifie l'URL et le secret (Stripe : Développeurs → Webhooks → journal des tentatives). Le bouton « Relire l'état chez Stripe / PayPal » de la fiche abonnement rattrape l'état. |
| « Serveur en attente » | La raison est écrite sur la fiche de l'abonnement. Souvent : pas de nœud public, plus d'allocation libre, ou mémoire/disque du nœud dépassés. |
| Les e-mails n'arrivent pas | Teste le SMTP (Administration → Paramètres → E-mail), puis `systemctl status pteroq`. |
| Les serveurs impayés ne sont jamais suspendus | La tâche planifiée ne tourne pas : la vue d'ensemble l'indique (« dernière vérification »). Voir le tableau de la section 1. |
| La favicon ne change pas | Installe l'extension GD, puis vide le cache du navigateur (Ctrl + F5). |
| Le menu « Boutique » n'apparaît pas dans l'admin | `php artisan view:clear`. Le menu est ajouté à une copie de la mise en page de l'admin, régénérée automatiquement quand le thème ou la traduction la modifient. |

Le module ne modifie aucun fichier de Pterodactyl, à part une ligne dans `config/app.php` (la déclaration de la boutique), ainsi que les favicons si tu les changes. Une mise à jour de Pterodactyl remplace `config/app.php` : relance alors `sudo bash boutique/install.sh`.
