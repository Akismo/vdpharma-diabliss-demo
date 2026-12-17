# Guide de déploiement (production)

> ⚠️ **Aucun déploiement de production n’a été effectué.** Ce document décrit la procédure à suivre **après autorisation écrite** de Vert Distribution SARL.U et complétion de `docs/A_CONFIRMER.md`. Les points marqués 🔴 dans ce document sont bloquants.
>
> ℹ️ **Démo client déjà en ligne (Render, hors production)** : https://vdpharma-demo.onrender.com — service web Docker **Free** (Ohio) + PostgreSQL **Free** (expire le 15/01/2027), déployé depuis le dépôt public `https://github.com/Akismo/vdpharma-diabliss-demo`. Fichiers : `Dockerfile`, `docker/entrypoint.sh`, `render.yaml`, `.dockerignore`. La démo utilise `DB_CONNECTION=pgsql` + `DB_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `MAIL_MAILER=log`, `SASPAY_ENABLED=true` + `SASPAY_ENVIRONMENT=live` + `SASPAY_API_KEY` + `SASPAY_WEBHOOK_SECRET` (secrets stockés seulement dans Render), `QUEUE_CONNECTION=sync`, `LOG_CHANNEL=stderr` ; l’entrypoint lance `migrate --force`, `demo:seed-if-empty` (seed uniquement si la base est vide), met en cache config/vues/routes puis démarre Apache. `APP_URL` est déduit de `RENDER_EXTERNAL_URL`. **La démo encaisse de vrais paiements SasPay** (webhook actif sur `https://vdpharma-demo.onrender.com/webhooks/saspay` ; prix et CGV de démonstration à valider avant production). Limites de la démo : instance Free mise en veille après inactivité (premier chargement ~50 s), base Free limitée à 30 jours, disque éphémère (les médias livrés sont dans l’image), pas de SMTP, pas de cron (les paiements en attente sont revérifiés au retour du client ou via « Vérifier » dans l’admin). Après un `git push` sur `main`, utiliser « Manual Deploy → Deploy latest commit » dans Render. Ne pas confondre cette démo avec la mise en production décrite ci-dessous.

## 1. Pré-requis serveur

- PHP **8.3 ou 8.4** avec extensions : `pdo_mysql`, `mbstring`, `intl`, `gd` ou `imagick`, `zip`, `fileinfo`, `openssl`, `curl`, `bcmath`.
- MySQL **8.x** (ou MariaDB 10.6+ équivalent, non testé ici).
- Composer 2, Node.js 20+ (uniquement pour compiler les assets, possible en local puis transfert du dossier `public/build`).
- Serveur web Nginx ou Apache avec racine pointée **exclusivement sur `/public`**.
- Certificat TLS (Let’s Encrypt ou fournisseur) et redirection HTTP → HTTPS.

## 2. Variables d’environnement de production

Copier `.env.example` vers `.env` sur le serveur puis renseigner :

```dotenv
APP_NAME="VD Pharma"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<domaine>
APP_KEY=            # générer avec : php artisan key:generate

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<base>
DB_USERNAME=<utilisateur_mysql_dédié>
DB_PASSWORD=<mot_de_passe_fort>

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=<smtp>
MAIL_PORT=587
MAIL_USERNAME=<compte>
MAIL_PASSWORD=<mot_de_passe>
MAIL_FROM_ADDRESS="vertdistributionsarl@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"

WHATSAPP_ORDER_NUMBER=2250777057015

# Paiement en ligne SasPay — laisser désactivé tant que le compte marchand,
# les prix, les CGV et le webhook ne sont pas prêts (voir § 5).
SASPAY_ENABLED=false
SASPAY_ENVIRONMENT=live
SASPAY_API_KEY=<sk_live_...>
SASPAY_WEBHOOK_SECRET=<signing_secret_du_webhook>
SASPAY_CURRENCY=XOF
SASPAY_COUNTRY=CI
SASPAY_TIMEOUT=20
SASPAY_FEE_CHARGE_MODE=

ADMIN_EMAIL=<adresse_admin_réelle>
ADMIN_PASSWORD=<mot_de_passe_fort_unique>
ADMIN_NAME="Administrateur VD Pharma"
```

**Ne jamais committer le `.env`.** Vérifier que `.gitignore` exclut `.env`, `storage/logs/*`, `public/models/*` (médias téléversés en production).

## 3. Déploiement des fichiers

```bash
# Sur le serveur (ou en local puis transfert)
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# Permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

Le disque `assets` (`config/filesystems.php`) écrit directement dans `public/images/products`, `public/models`, `public/images/ingredients`, `public/images/recipes`, `public/images/banners`. Ces dossiers doivent être **inscriptibles par le serveur web** et **inclus dans les sauvegardes**.

## 4. Base de données et contenus

```bash
php artisan migrate --force
php artisan db:seed --force
```

`db:seed` est idempotent pour les contenus (produits, ingrédients, FAQ, pages, réglages, rôles, recettes) et crée le premier administrateur à partir de `ADMIN_EMAIL` / `ADMIN_PASSWORD`.

Ensuite, dans `/admin > Paramètres du site` :

- vérifier l’adresse e-mail de notification des commandes (`admin_notification_email`) ;
- vérifier le numéro WhatsApp (`whatsapp_order_number`) ;
- vérifier l’avertissement produit ;
- compléter la livraison et les horaires.

## 5. Paiement en ligne SasPay (uniquement après validation des points 🔴 de `docs/A_CONFIRMER.md`)

1. Créer le compte marchand sur `https://app.saspay.me`, compléter le KYC, générer une clé **sandbox** `sk_test_…` (scope `PAYIN` ou `BOTH`). Le détail figure dans `docs/SASPAY.md`.
2. Déclarer le webhook dans le tableau de bord SasPay :
   - URL : `https://<domaine>/webhooks/saspay` ;
   - événements : `transaction.success`, `transaction.failed`, `transaction.cancelled`, `webhook.test` ;
   - copier le **secret de signature** (affiché une seule fois) dans `SASPAY_WEBHOOK_SECRET`.
3. Renseigner dans `.env` : `SASPAY_ENABLED=true`, `SASPAY_ENVIRONMENT=sandbox`, `SASPAY_API_KEY=sk_test_…`, `SASPAY_WEBHOOK_SECRET=…`, puis `APP_URL=https://<domaine>`.
4. Dans `/admin` : confirmer les **prix** et la **disponibilité** des produits, relire/valider et **publier les CGV** (elles contiennent la clause paiement en ligne), vérifier l’e-mail de notification des commandes et le SMTP.
5. Vérifier : `php artisan config:clear && php artisan saspay:check` (réseaux, OTP pré-paiement, frais, CGV, produits payables). Le serveur doit disposer d’un bundle de certificats CA valide pour PHP/cURL.
6. Recette sandbox complète depuis un téléphone ou un navigateur : « Payer en ligne » → page hébergée SasPay → retour sur `/paiement/retour/…` → `/admin > Commandes > Paiements en ligne` → `webhook.test` visible dans `/admin > Réglages > Webhooks SasPay`. Vérifier que la demande reste « Nouvelle » malgré le paiement.
7. Passer en production : clé `sk_live_…`, `SASPAY_ENVIRONMENT=live`, webhook sur le compte live (nouveau secret), `php artisan config:cache`, puis **premier paiement réel d’un petit montant** et vérification dans le tableau de bord SasPay.
8. En cas de problème : remettre `SASPAY_ENABLED=false` masque immédiatement le paiement en ligne sans interrompre les demandes gratuites ni WhatsApp.

> Sans autorisation écrite et sans les éléments 7.1 à 7.9 de `docs/A_CONFIRMER.md`, laisser `SASPAY_ENABLED=false`.

## 6. Optimisation Laravel

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize   # si disponible dans votre version de Filament
```

⚠️ Après la mise en cache de la configuration, les seules variables d’environnement lues sont celles référencées dans `config/`. Le projet est conforme (les seeders lisent `config('vdpharma.admin.*')`).

## 7. Serveur web

### Nginx (exemple)

```nginx
server {
    listen 443 ssl http2;
    server_name <domaine>;
    root /var/www/vdpharma/public;

    index index.php;
    charset utf-8;
    client_max_body_size 25M;   # modèles .glb

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* { deny all; }
}
```

### Apache

Le `.htaccess` fourni dans `public/` suffit ; activer `mod_rewrite`, `AllowOverride All`, et désactiver `Indexes`.

## 8. Tâches planifiées et file d’attente

Le site n’envoie pas d’e-mail en file d’attente : l’envoi est synchrone et encapsulé dans un `try/catch` (un échec SMTP n’empêche pas l’enregistrement d’une demande). Aucun worker n’est donc requis.

En revanche, le **cron est obligatoire** si le paiement en ligne est activé : `routes/console.php` planifie `payments:verify-pending` toutes les 5 minutes (revérification des paiements en attente, filet de sécurité si un webhook est perdu). Le même cron sert au reste (`schedule:run`) :

```cron
* * * * * cd /var/www/vdpharma && php artisan schedule:run >> /dev/null 2>&1
```

Vérifier que l’utilisateur du cron a les droits d’écriture sur `storage/` et `bootstrap/cache/`.

## 9. Après mise en ligne — vérifications

- [ ] `https://<domaine>/` et toutes les pages de `README.md` répondent en 200.
- [ ] `/admin` : connexion avec le compte réel, parcours des ressources (produits, demandes, messages, pages, paramètres, utilisateurs).
- [ ] Créer un compte `editor` et un compte `orders`, vérifier le cloisonnement.
- [ ] Supprimer ou désactiver tout compte de test éventuel.
- [ ] Tester un envoi réel : formulaire de commande → e-mail reçu + ligne dans `/admin > Demandes de commande` → lien WhatsApp correct.
- [ ] Tester le formulaire de contact → e-mail reçu + ligne dans `/admin > Messages de contact`.
- [ ] Vérifier que le numéro WhatsApp s’ouvre depuis un téléphone réel (`wa.me/2250777057015`).
- [ ] Vérifier que les prix sont toujours « Prix à confirmer » **ou** ont été confirmés et saisis.
- [ ] Vérifier que `/conditions-generales-vente` reste `noindex` tant que le brouillon n’est pas validé.
- [ ] Paiement en ligne : si `SASPAY_ENABLED=false`, vérifier que le bouton « Payer en ligne » n’apparaît pas et que `POST /commandes` avec `payment_method=online` est refusé. S’il est activé : `php artisan saspay:check` OK, cron actif, webhook `https://<domaine>/webhooks/saspay` déclaré, `webhook.test` reçu dans `/admin > Réglages > Webhooks SasPay`, paiement réel de test et statut « Payé » dans `/admin > Paiements en ligne` avec la demande restée au statut `Nouvelle`.
- [ ] Vérifier que `APP_URL` est bien en `https://` (utilisé pour `return_url` et vérifié par `saspay:check` en mode live).
- [ ] `https://<domaine>/sitemap.xml` et `https://<domaine>/robots.txt` répondent correctement (le fichier `public/robots.txt` statique a été supprimé pour laisser la route dynamique).
- [ ] Soumettre le sitemap à Google Search Console et Bing Webmaster Tools.
- [ ] Tester sur mobile réel (360–430 px) : absence de débordement horizontal, menu, formulaires, bouton WhatsApp.
- [ ] Vérifier les en-têtes HSTS, HTTPS forcé, et le refus d’accès aux fichiers sensibles.
- [ ] Activer et tester la restauration des sauvegardes (base + médias).

## 10. Sauvegardes

Sauvegarder quotidiennement et hors serveur :

- dump MySQL (`mysqldump --single-transaction`) — inclut les tables `payments` et `payment_webhook_logs` ;
- `storage/app` et `public/images`, `public/models` (médias téléversés) ;
- `.env` (chiffré, coffre-fort de mots de passe — contient les secrets SasPay).

## 11. Mise à jour

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm ci && npm run build
php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Relire les contenus de santé et de nutrition (avertissement, allégations) avant chaque campagne, et vérifier les prix à chaque changement de lot.
