# VD Pharma — site vitrine Diabliss (Vert Distribution SARL.U)

Site web de **Vert Distribution SARL.U** (Abidjan, Côte d’Ivoire) présentant les deux formats de **Diabliss** — sachet refermable de 500 g et boîte de 40 sachets de 5 g — avec demande de commande par WhatsApp, **paiement en ligne optionnel via SasPay** (Mobile Money / carte), administration Filament, visualiseuse 3D optionnelle et base de référencement.

> Diabliss est un produit alimentaire et ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.

## Stack

| Brique | Version / choix |
| --- | --- |
| Framework | Laravel 13.47 (PHP 8.3+) |
| Administration | Filament 5 + Livewire 4 |
| Rôles et permissions | spatie/laravel-permission 7 |
| Front | Blade + Tailwind CSS 4 + Alpine.js + Vite 7 |
| Base de données | MySQL 8 (SQLite en mémoire pour les tests) |
| Images | Intervention Image 3 |
| 3D | Three.js (GLTFLoader + OrbitControls), chargé à la demande |
| Paiement en ligne | SasPay — checkout hébergé, webhooks signés (désactivé par défaut dans le code, actif en live sur la démo Render) |
| Médias immersifs | Google Flow (Veo 3.1 Lite, Nano Banana 3) — 5 vidéos + 13 illustrations intégrées au site |
| Tests | PHPUnit 12 (`php artisan test`) |

## Démo en ligne (Render — présentation client)

Une **démo publique** est déployée sur Render pour montrer le rendu au client :

- **URL** : https://vdpharma-demo.onrender.com
- **Administration** : https://vdpharma-demo.onrender.com/admin (identifiants de démonstration communiqués séparément, non versionnés)
- **Dépôt public** : https://github.com/Akismo/vdpharma-diabliss-demo
- **Fichiers de déploiement** : `Dockerfile` (PHP 8.4 + Apache + extensions PostgreSQL/GD/Intl), `docker/entrypoint.sh` (migrations, seed initial si base vide, caches Laravel), `render.yaml` (Blue Print de référence : service web Docker + PostgreSQL gratuit), `.dockerignore`.
- **Offre** : service web **Free** (512 Mo, mise en veille après inactivité : le premier chargement peut prendre ~50 s) + PostgreSQL **Free** (expire le **15 janvier 2027**). **Ce n’est pas un environnement de production** : les e-mails sont journalisés (`MAIL_MAILER=log`), les fichiers téléversés dans `public/` sont éphémères (les médias livrés sont dans l’image Docker), la base est réinitialisée si vide au démarrage, il n’y a ni cron ni sauvegarde.
- **Paiement en ligne SasPay (live)** : activé sur la démo le 17/12/2026 avec le compte marchand SasPay « Diabliss » (mode LIVE) — **de vrais paiements Mobile Money/carte peuvent être encaissés**. `SASPAY_ENABLED=true`, `SASPAY_ENVIRONMENT=live`, `SASPAY_API_KEY` (clé live scope Encaissement) et `SASPAY_WEBHOOK_SECRET` sont configurés uniquement dans les variables d’environnement Render (non versionnés). Webhook actif : `https://vdpharma-demo.onrender.com/webhooks/saspay`. Les prix (13 500 / 7 500 XOF) et les CGV publiées sur la démo sont des valeurs de démonstration à faire valider par la société avant production. Voir `docs/SASPAY.md`.
- **Variables d’environnement** configurées dans Render : `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `DB_CONNECTION=pgsql`, `DB_URL` (PostgreSQL Render), `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, `LOG_CHANNEL=stderr`, `MAIL_MAILER=log`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `SASPAY_ENABLED`, `SASPAY_ENVIRONMENT`, `SASPAY_API_KEY`, `SASPAY_WEBHOOK_SECRET`. `APP_URL` est déduit de `RENDER_EXTERNAL_URL` au démarrage.
- **HTTPS derrière proxy** : `bootstrap/app.php` fait confiance aux proxies (`trustProxies(at: '*')`) et `AppServiceProvider` force le schéma HTTPS en production.
- **Mise à jour** : après un `git push` sur `main`, déclencher « Manual Deploy → Deploy latest commit » dans Render si le redéploiement automatique n’est pas relié au dépôt public (Render reconstruit l’image et rejoue les migrations sans réinitialiser la base).

## Démarrage local

Prérequis : PHP 8.3+ avec extensions `pdo_mysql`, `gd` ou `imagick`, `mbstring`, `intl`, `zip` ; Composer 2 ; Node.js 20+ ; MySQL 8.

```bash
# 1. Dépendances PHP et JS
composer install
npm install

# 2. Environnement
cp .env.example .env
php artisan key:generate

# 3. Configurer la base MySQL dans .env (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
#    puis créer la base si besoin : CREATE DATABASE vdpharma CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 4. Renseigner le premier administrateur (jamais codé en dur)
#    ADMIN_EMAIL=...  ADMIN_PASSWORD=...  (dans .env)
#    Sans ADMIN_PASSWORD, un mot de passe aléatoire est généré et affiché une seule fois.

# 5. Base de données + contenus réels (produits, ingrédients, FAQ, pages, réglages, rôles)
php artisan migrate --seed

# 6. Assets front
npm run build

# 7. Lancer le serveur local
php artisan serve
```

- Site public : `http://localhost:8000`
- Administration : `http://localhost:8000/admin`

### Compte administrateur

Aucun identifiant n’est présent dans le code. `AdminUserSeeder` lit `ADMIN_EMAIL`, `ADMIN_PASSWORD` et `ADMIN_NAME` depuis `.env` (via `config/vdpharma.php`). En l’absence de `ADMIN_PASSWORD`, un mot de passe aléatoire est généré et affiché une seule fois dans la console.

Trois rôles sont préconfigurés par `RoleSeeder` :

| Rôle | Accès |
| --- | --- |
| `admin` | Tout le panneau (catalogue, contenu, commandes, messages, paramètres, utilisateurs, rôles) |
| `editor` | Produits, ingrédients, recettes, FAQ, pages, bandeaux ; lecture des demandes de commande |
| `orders` | Demandes de commande, messages de contact et paiements en ligne (lecture + vérification) ; lecture des produits |

### Régénérer les images

```bash
php scripts/image-prep.php          # variantes WebP des photos réelles + recadrages ingrédients
node scripts/make-placeholder.mjs   # image de remplacement si un produit n'a pas de photo
```

## Pages publiques

| URL | Contenu |
| --- | --- |
| `/` | Accueil : hero, deux formats, **sections immersives « Diabliss en mouvement » et « Diabliss au quotidien » (vidéos 3D, personas dont seniors, galerie)**, composition, utilisation, réassurance, recette, FAQ |
| `/produits` | Catalogue et tableau comparatif des deux formats |
| `/produits/diabliss-500g` | Fiche 500 g : galerie, prix « à confirmer », formulaire de demande, WhatsApp, **vidéo 3D + scènes du quotidien**, nutrition issue de l’étiquette |
| `/produits/diabliss-200g` | Fiche 200 g : galerie, prix « à confirmer », **vidéo 3D + scènes du quotidien**, nutrition non extrapolée |
| `/composition` | Les huit ingrédients dans l’ordre de l’étiquette + valeurs nutritionnelles vérifiées |
| `/utilisation` | Portions 4 g / sachet 5 g, repères nutritionnels, consignes diabète |
| `/recettes` et `/recettes/{slug}` | Trois recettes avec portion indiquée |
| `/a-propos` | Présentation de Vert Distribution SARL.U |
| `/faq` | 12 questions/réponses (données structurées FAQPage) |
| `/contact` | Formulaire (honeypot, consentement, limitation de fréquence) + coordonnées |
| `/mentions-legales`, `/politique-confidentialite` | Pages légales éditables dans l’administration (identifiants manquants signalés « à compléter ») |
| `/conditions-generales-vente` | Brouillon non publié, `noindex`, absent du pied de page tant qu’il n’est pas validé. Sa publication est aussi requise pour proposer le paiement en ligne. |
| `/paiement/retour/{reference}?token=…` | Page de retour SasPay (`noindex`) : vérifie le paiement auprès de l’API, jamais la seule redirection |
| `/sitemap.xml`, `/robots.txt` | Générés dynamiquement |

## Fonctionnement des commandes

1. Sur une fiche produit, le visiteur remplit le formulaire (nom, téléphone, commune, quantité, précisions) ou clique sur **Commander sur WhatsApp** (message prérempli avec produit, poids, quantité, commune). Lorsque le paiement en ligne est activé et que le produit est payable, un champ e-mail et une case d’acceptation des CGV apparaissent, avec un bouton **Payer en ligne** en plus de **Envoyer la demande**.
2. Le formulaire crée une **demande de commande** (`order_leads`) au statut `new`, avec une référence `VD-AAMMJJ-XXXX`. **Aucune commande n’est confirmée automatiquement.** Sans paiement en ligne, aucun paiement n’est encaissé ; avec paiement en ligne, le paiement suit son propre statut (`payments`) et la demande reste `new` jusqu’à son traitement par un conseiller.
3. Sans paiement en ligne, le visiteur arrive sur `/commandes/recue` : récapitulatif, rappel que la demande n’est pas confirmée, lien WhatsApp pour accélérer. Avec paiement en ligne, il est redirigé vers la page de paiement hébergée SasPay puis revient sur `/paiement/retour/{reference}?token=…`.
4. Un e-mail de notification est envoyé (si la messagerie est configurée) à l’adresse définie dans les paramètres du site. Un second e-mail est envoyé à la confirmation d’un paiement en ligne.
5. Dans `/admin`, le rôle `orders` ou `admin` traite la demande : statut (`Nouvelle`, `Contactée`, `Convertie`, `Clôturée`), notes internes, filtre, export CSV ; la colonne « Paiement » indique le statut du paiement en ligne éventuel.
6. Le numéro WhatsApp est modifiable dans `/admin > Paramètres du site` (`whatsapp_order_number`, chiffres uniquement).

## Paiement en ligne (SasPay)

L’intégration SasPay ([docs.saspay.me](https://docs.saspay.me/)) ajoute un règlement **Mobile Money ou carte** via la page de paiement hébergée SasPay. Sur les fiches produit, le formulaire ne propose plus que **« Payer en ligne »** (les boutons « Envoyer la demande » et « Commander sur WhatsApp » ont été retirés) ; **le contact WhatsApp n’est proposé au client qu’après un paiement validé** (bouton « Confirmer la livraison via WhatsApp » sur la page de retour d’un paiement payé). Aucun autre lien WhatsApp n’est affiché sur le site public (en-tête, pied de page, accueil, contact, FAQ, utilisation, bulle flottante). L’intégration est **désactivée par défaut** (`SASPAY_ENABLED=false`) et n’apparaît que si :

- `SASPAY_ENABLED=true` et `SASPAY_API_KEY` sont renseignés ;
- le produit a un **prix confirmé** (> 0) dans la devise `SASPAY_CURRENCY` (XOF) et n’est pas en rupture ;
- la page **Conditions générales de vente** est **publiée**.

Fonctionnement :

- le montant est calculé **côté serveur** (prix × quantité) et envoyé en chaîne décimale à `POST /checkout-sessions/` ; le client est redirigé vers `checkout_url` ;
- la page de retour (`/paiement/retour/{reference}?token=…`) **revérifie toujours** le statut auprès de l’API (`GET /checkout-sessions/{id}/status/`, puis `GET /payments/{id}/verify/` si besoin) ; un paiement en attente se rafraîchit toutes les 10 secondes et peut être relancé après échec, expiration ou annulation ;
- les webhooks `transaction.success` / `failed` / `cancelled` sont reçus sur `POST /webhooks/saspay`, **vérifiés par signature HMAC** sur le corps brut et horodatage (± 300 s), puis traités de façon idempotente ; montant et devise sont contrôlés avant de marquer un paiement payé ;
- la commande planifiée `payments:verify-pending` (toutes les 5 min via `php artisan schedule:run`) revérifie les paiements en attente ;
- **un paiement confirmé ne confirme jamais la commande** : la demande reste « Nouvelle » jusqu’à traitement par un conseiller.

Configuration dans `.env` (voir `.env.example`) :

```dotenv
SASPAY_ENABLED=false
SASPAY_ENVIRONMENT=sandbox          # sandbox ou live
SASPAY_API_KEY=
SASPAY_WEBHOOK_SECRET=
SASPAY_CURRENCY=XOF
SASPAY_COUNTRY=CI
```

Vérification de la configuration et des réseaux disponibles : `php artisan saspay:check` (ou `--offline`). URL de webhook à déclarer dans le tableau de bord SasPay : `https://<domaine>/webhooks/saspay`. Procédure complète, sandbox, dépannage et limites : **`docs/SASPAY.md`**.

## Médias immersifs (Google Flow)

Le site intègre des médias générés par IA via **Google Flow** (projet du demandeur, 50 crédits quotidiens utilisés pour 5 vidéos Veo 3.1 Lite 8 s 720p ; images Nano Banana 3 gratuites). **À la demande du client, tous les surtitrages, badges, légendes et notices « IA » ont été retirés de l’interface publique** ; l’origine des médias reste documentée en interne (`docs/MEDIAS_IA.md`).

- **Vidéos 3D produit** : `diabliss-500g-packshot-3d.mp4` et `diabliss-200g-packshot-3d.mp4` (16:9) — accueil « Diabliss en mouvement » et fiche du format correspondant.
- **Personas et scènes du quotidien** : femme au petit-déjeuner (4:5), famille sur la terrasse (2 visuels 16:9), pause café au bureau (2 visuels 4:5), macro cuillère (4:5), **couple de seniors sur la véranda** (vidéo 16:9 en lecture automatique + visuel), **grand-mère et petit-fils** (vidéo 4:5 + visuel).
- **Composants** : `<x-flow-video>` et `<x-flow-image>`, pilotés par `config/vdpharma_media.php` ; médias publics dans `public/media/flow/` (MP4 H.264 compressés, WebP responsives 480/800, posters) ; originaux non compressés dans `source-media/flow/`. Aucun surtitrage, badge ni légende sous les médias.
- **Cadre éditorial** : les textes restent culinaires et factuels (aucune allégation santé, aucun témoignage, aucune certification) ; les personnes représentées sont fictives et ne doivent pas être présentées comme des clientes.
- **Accessibilité et performance** : toutes les vidéos sont muettes ; seule la vidéo senior de l’accueil démarre automatiquement, avec bouton lecture/pause, mise en pause hors écran et respect de `prefers-reduced-motion`. Les autres vidéos sont en lecture au clic (`preload="none"`, contrôles natifs). Images en `loading="lazy"` et `srcset`.

Détail complet (inventaire, prompts, cadre éditorial, crédits, remplacement) : **`docs/MEDIAS_IA.md`**. L’usage des visuels générés par IA sans mention publique reste à valider par la société avant production (`docs/A_CONFIRMER.md` § 8).

## Administration (Filament)

- **Tableau de bord** : nouvelles demandes, messages à traiter, paiements en ligne confirmés (montant total et nombre en attente), dernière demande, produits publiés, prix à confirmer ; tableau des 8 dernières demandes.
- **Catalogue** : Produits (prix + statut `À confirmer / Confirmé / Masqué`, disponibilité, photos multiples, ingrédients, tableau nutritionnel, SEO, publication, vue 3D), Ingrédients.
- **Commandes** : Demandes de commande (filtres statut / produit / origine / paiement en ligne, actions WhatsApp / « Marquer contactée », export CSV enrichi des colonnes de paiement), Paiements en ligne (lecture seule : statut, montant, environnement sandbox/production, transaction, réseau, montants net/débité/frais, lien vers la demande ; action « Vérifier » auprès de SasPay pour `payments.update`), Messages de contact.
- **Contenu** : Pages (éditeur riche), FAQ (réordonnable), Recettes, Bandeaux.
- **Réglages** : Paramètres du site (identité, contact, livraison, avertissement produit, SEO, réseaux), Utilisateurs, Rôles et permissions, Journal des modifications, Webhooks SasPay (journal des livraisons reçues, admin uniquement).
- **Journal des modifications** (admin uniquement) : trace horodatée des créations, modifications et suppressions effectuées dans l’administration sur les produits (dont prix et statut du prix), ingrédients, FAQ, recettes, pages, bandeaux et paramètres du site, avec l’utilisateur et l’ancienne/nouvelle valeur.

### Vue 3D

La visionneuse (`resources/js/viewer3d.js`, composant `x-product-viewer`) n’est affichée que si **un modèle `.glb` est présent ET que `model_3d_status = validated` ET `viewer_enabled = true`**. Sinon, la photo produit est utilisée seule. Three.js est chargé par import dynamique uniquement sur les pages qui affichent la visionneuse. Un modèle validé se téléverse dans `/admin > Produits > Vue 3D` (disque `assets`, dossier `models/`). Aucun modèle 3D n’a été fourni dans le kit : la fonctionnalité est prête mais désactivée.

## Sécurité et conformité

- Aucun identifiant en dur ; secrets dans `.env` uniquement.
- Jetons CSRF sur tous les formulaires, validation serveur, protection XSS Blade.
- Honeypot invisible + consentement obligatoire sur les deux formulaires ; limitation de fréquence (`contact` : 4/min, 20/jour ; `orders` : 5/min, 30/jour par IP).
- Hachage d’IP (`sha256`) pour la traçabilité, sans stockage de l’IP en clair.
- Accès `/admin` réservé aux utilisateurs ayant un rôle autorisé (`User::canAccessPanel`).
- Pages non publiées (`CGV`) : `noindex, nofollow`, corps du brouillon masqué, absentes du sitemap et du pied de page.
- Avertissement produit obligatoire partagé par la vue et affiché sur les fiches produit, l’utilisation, la FAQ, le contact, les recettes et le pied de page.
- Aucune allégation interdite dans les contenus publiés (vérifié par test automatisé).
- Paiement en ligne SasPay : clé API et secret de webhook uniquement dans `.env` (jamais exposés dans les pages, testé) ; montant calculé côté serveur et comparé au montant/à la devise renvoyés par SasPay avant tout passage à « payé » ; jeton aléatoire de 48 caractères sur la page de retour et la relance ; webhooks hors CSRF mais authentifiés par signature HMAC-SHA256 sur le corps brut + horodatage (± 300 s) comparée en temps constant ; journal des webhooks ; redirection de checkout limitée à `https://` ; aucune confirmation automatique de commande ; un paiement payé ne peut jamais régresser ni être réinitialisé.
- Accessibilité : audit automatisé axe-core sans violation (WCAG 2.0/2.1/2.2 A et AA) sur les 13 pages publiques à 1280 px et 390 px — contrastes des boutons et textes secondaires renforcés, lien de marque sans `aria-label` redondant, listes de définitions valides pour les caractéristiques produit, tableaux défilables focusables au clavier. Le panneau Filament conserve quelques contrastes de son interface native en thème sombre. L’interface « Payer en ligne » (affichée seulement si configurée) a été contrôlée visuellement à 390 px (aucun débordement, total recalculé avec la quantité) mais n’a pas été repassée dans l’audit axe-core. Les sections de médias immersifs (vidéos IA, galerie) ont été vérifiées en navigateur à 390 px et 1440 px (aucun débordement horizontal, lecture/pause de la vidéo automatique, lecture au clic) mais pas encore dans un audit axe-core complet.

## Tests

```bash
php artisan test
```

Les tests utilisent SQLite en mémoire (`phpunit.xml`) et rejouent les migrations et les seeders. Couverture :

- rendu des pages publiques, avertissement obligatoire, prix en attente, absence d’allégations interdites ;
- création d’une demande de commande, statut `new`, consentement, honeypot, validation, lien WhatsApp ;
- formulaire de contact (e-mail ou téléphone requis, consentement, honeypot, longueur) ;
- accès à l’administration et cloisonnement des rôles (`admin`, `editor`, `orders`, sans rôle) ;
- journal des modifications : traçage des changements de prix et de contenus, visibilité réservée à l’admin ;
- sitemap, robots, JSON-LD sans offre lorsque le prix n’est pas confirmé, `noindex` du brouillon CGV ;
- **paiement en ligne SasPay** (HTTP simulé via `Http::fake`, aucune requête réelle) : affichage conditionnel (activation, prix confirmé, CGV publiées, disponibilité), création de la demande + paiement + redirection vers le checkout hébergé, contenu exact de la requête et calcul serveur du montant, validation e-mail/CGV/consentement, échec d’initiation, page de retour (jeton, payé, en attente, vérification complémentaire, expiration + relance, refus), webhooks (signature, horodatage, secret absent, succès idempotent, échec, montant incohérent, transaction inconnue, rapprochement par référence, événements ignorés, absence de CSRF), non-confirmation automatique de la commande, droits d’accès admin/orders/editor, journal des webhooks, commandes `saspay:check` et `payments:verify-pending` ;
- **médias immersifs** : présence des sections/vidéos (dont seniors) sur l’accueil et les fiches produit, une seule vidéo en lecture automatique avec bouton pause, aucune lecture automatique sur les fiches produit, absence de surtitrage/badge/mention IA dans l’interface publique, existence et poids des fichiers référencés (MP4, posters, images 480/800), absence d’allégations interdites.

Les résultats réels figurent dans `BUILD_STATUS.md`.

## Documentation

- `BUILD_STATUS.md` — état détaillé par phase, résultats des tests et de l’audit accessibilité, limites et points restants.
- `docs/SASPAY.md` — intégration du paiement en ligne SasPay : principes, configuration, webhooks, sandbox, sécurité, dépannage, ce qui reste non vérifié.
- `docs/MEDIAS_IA.md` — médias immersifs générés par Google Flow : inventaire, intégration, garde-fous de transparence, crédits, remplacement.
- `docs/A_CONFIRMER.md` — informations manquantes à obtenir de la société avant mise en ligne.
- `docs/DEPLOYMENT.md` — procédure de mise en production (à exécuter uniquement après autorisation).
- `docs/SOURCE_AUDIT.md` — audit du kit source et des informations vérifiées.
- `docs/CONTENT_GUIDE.md` — règles éditoriales et SEO.
- `docs/source-kit/` — kit d’origine conservé tel quel (plan, maquette, photos, logo non fourni…).

## Limites connues

- Les prix (13 500 XOF / 7 500 XOF évoqués dans le kit) restent **à confirmer par écrit par la société** : ils sont affichés « Prix à confirmer » sur une base neuve et ont été confirmés uniquement dans la base de la démo Render pour permettre le paiement en ligne.
- La face arrière de la boîte de 200 g n’a pas été fournie : son tableau nutritionnel est masqué et signalé.
- Les conditions générales de vente sont un brouillon dans les seeders (non publié sur une base neuve). Sur la démo Render, elles ont été nettoyées et publiées pour activer SasPay ; **leur relecture juridique et leur validation par la société restent requises avant production** (mentions légales à compléter).
- SasPay : le compte marchand « Diabliss » est actif en LIVE et la démo Render encaisse de vrais paiements (clé et secret uniquement dans Render). Ont été vérifiés en live : `saspay:check`, réseaux CI/frais, webhook `webhook.ping` signé, session de checkout créée/annulée. **Aucun paiement réel complet n’a encore été exécuté** ; la démo gratuite n’a pas de cron. Le code reste désactivé par défaut (`SASPAY_ENABLED=false`). Voir `docs/SASPAY.md` § 9.
- Le logo officiel de Vert Distribution n’a pas été fourni : monogramme « VD » provisoire.
- Aucun modèle 3D validé (`.glb`) n’est disponible : la visionneuse Three.js reste masquée ; les aperçus 3D diffusés sont des **vidéos générées par IA** à partir des photos réelles (mention « IA » retirée de l’interface publique à la demande du client).
- Les vidéos et illustrations d’ambiance sont **générées par IA** (personnes fictives) : l’emballage reconstitué peut présenter de légères différences de mentions par rapport à l’étiquette physique ; elles ne remplacent pas les photos réelles pour l’étiquetage. Validation de la société requise avant production (`docs/A_CONFIRMER.md` § 8). Les crédits Google Flow sont épuisés pour la journée du 16/12 (50/50 utilisés) ; les originaux sont conservés dans `source-media/flow/`.
- Le second numéro aperçu sur un visuel promotionnel (07 08 94 78 62) n’est pas utilisé faute de confirmation.
