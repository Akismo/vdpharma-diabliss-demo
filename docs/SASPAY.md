# Paiement en ligne — intégration SasPay

> Documentation officielle : <https://docs.saspay.me/> · Spécification OpenAPI : <https://docs.saspay.me/api-reference/openapi.json> · Tableau de bord : <https://app.saspay.me>
>
> **État (17/12/2026) : intégration active en LIVE sur la démo Render** (<https://vdpharma-demo.onrender.com>) avec le compte marchand SasPay « Diabliss » (KYC vérifié, mode LIVE). La clé API live (scope Encaissement/PAYIN, nommée « Site VD Pharma — Diabliss ») et le secret de signature du webhook sont stockés **uniquement dans les variables d’environnement Render** (jamais dans le dépôt). Le code reste **désactivé par défaut** (`SASPAY_ENABLED=false` dans `.env.example`) et le paiement reste invisible tant que les conditions ci-dessous ne sont pas réunies.
>
> **Vérifié en live le 17/12/2026** : `php artisan saspay:check` (API joignable, réseaux CI et frais réels), webhook actif sur `https://vdpharma-demo.onrender.com/webhooks/saspay` avec `webhook.ping` reçu et signature HMAC validée, session de checkout réelle créée puis annulée via l’API (aucun débit). **Aucun paiement réel n’a été effectué** : le premier paiement live d’un petit montant reste à faire avec l’accord du marchand.

## 1. Principe

Le site propose, **en plus** de la demande de commande gratuite et de WhatsApp, un règlement en ligne via **SasPay** (agrégateur Mobile Money / carte pour l’Afrique de l’Ouest et du Centre) :

1. Le visiteur choisit **Payer en ligne** sur la fiche produit (après avoir saisi nom, téléphone, e-mail, commune, quantité et accepté les CGV).
2. Le serveur crée une **demande de commande** (`order_leads`, statut `new`) et un **paiement** (`payments`, statut `pending`).
3. Le serveur appelle **`POST /checkout-sessions/`** (checkout hébergé SasPay) avec le montant calculé côté serveur (prix du produit × quantité), l’e-mail, le nom, le téléphone et l’URL de retour.
4. Le visiteur est redirigé vers `checkout_url` (page SasPay : `pay.saspay.me` en production, `sandbox-checkout.saspay.me` en sandbox). **Aucune donnée bancaire n’est saisie sur le site.**
5. SasPay redirige le navigateur vers `/paiement/retour/{référence}?token=…` après un paiement réussi. **Cette redirection ne prouve rien** : la page interroge `GET /checkout-sessions/{id}/status/`, puis **systématiquement** `GET /payments/{transaction_id}/verify/` dès qu’une transaction est associée. Un statut de session `PAID` ne suffit jamais à marquer le paiement payé : seules la transaction vérifiée `SUCCESS` (avec montant et devise conformes) ou un webhook signé `SUCCESS` le permettent.
6. Les **webhooks signés** (`transaction.success`, `transaction.failed`, `transaction.cancelled`) mettent à jour le paiement en temps réel. Un paiement encore en attente est aussi revérifié toutes les 5 minutes par la commande planifiée `payments:verify-pending`.
7. **Un paiement confirmé ne change jamais le statut de la demande de commande** : elle reste « Nouvelle » dans l’administration tant qu’un conseiller ne l’a pas traitée (confirmation de la livraison). Un e-mail « Paiement confirmé — commande … » est envoyé à l’adresse de notification des commandes. **Le contact WhatsApp n’est proposé au client que sur la page de retour d’un paiement confirmé** (bouton « Confirmer la livraison via WhatsApp ») ; aucun autre lien WhatsApp n’est présent sur le site public, et les pages « en attente » ou « échouée/annulée » n’en affichent pas.

## 2. Conditions d’affichage du paiement en ligne

Le bouton **Payer en ligne** et l’acceptation des CGV n’apparaissent sur une fiche produit que si **toutes** les conditions suivantes sont réunies :

- `SASPAY_ENABLED=true` et `SASPAY_API_KEY` renseignée ;
- le produit est **publié** ;
- son prix est **confirmé** (`price_status = confirmed`) et strictement positif ;
- sa devise est identique à `SASPAY_CURRENCY` (XOF par défaut) ;
- il n’est pas en **rupture de stock** (`availability_status ≠ out_of_stock`) ;
- la page **Conditions générales de vente** est **publiée** (elle est livrée en brouillon non publié).

Une requête `POST /commandes` avec `payment_method=online` est refusée (erreur de validation) si ces conditions ne sont pas remplies. Le formulaire de demande gratuite et WhatsApp restent disponibles dans tous les cas.

## 3. Configuration

### 3.1 Variables d’environnement (`.env`)

| Variable | Défaut | Rôle |
| --- | --- | --- |
| `SASPAY_ENABLED` | `false` | Active l’affichage du paiement en ligne (si les autres conditions sont réunies). |
| `SASPAY_ENVIRONMENT` | `sandbox` | `sandbox` ou `live`. Détermine l’URL de base appelée. |
| `SASPAY_BASE_URL` | vide | Surcharge explicite (sinon `https://sandbox-api.saspay.me/api/v1` ou `https://api.saspay.me/api/v1`). |
| `SASPAY_API_KEY` | vide | Clé secrète `sk_test_…` (sandbox) ou `sk_live_…` (live). **Serveur uniquement.** |
| `SASPAY_WEBHOOK_SECRET` | vide | Secret de signature du webhook (`signing_secret`), affiché une seule fois par SasPay. |
| `SASPAY_CURRENCY` | `XOF` | Devise des paiements en ligne. |
| `SASPAY_COUNTRY` | `CI` | Pays transmis à SasPay (présélection sur la page hébergée). |
| `SASPAY_TIMEOUT` | `20` | Délai maximal des appels serveur (secondes). |
| `SASPAY_FEE_CHARGE_MODE` | vide | `ADD_ON`, `DEDUCTED` ou vide (réglage du compte marchand). Pris en compte par SasPay seulement si l’option « Autoriser le choix du mode de frais par l’API » est activée. |

> ⚠️ L’environnement réel est déterminé par **l’URL de base appelée**, pas par le préfixe de la clé. Une clé `sk_test_` utilisée sur `api.saspay.me` traite de l’argent réel. `php artisan saspay:check` alerte si le préfixe de la clé ne correspond pas à `SASPAY_ENVIRONMENT`.

### 3.2 Compte SasPay et webhook (tableau de bord `app.saspay.me`)

1. Créer le compte marchand, vérifier l’e-mail, compléter le KYC.
2. Générer une clé API **sandbox** (`sk_test_…`, compte sandbox séparé) pour les tests, puis une clé **live** (`sk_live_…`) pour la production. La clé doit avoir le scope `PAYIN` ou `BOTH`.
3. **Webhooks** (création/modification uniquement dans le tableau de bord) :
   - URL : `https://<domaine>/webhooks/saspay` ;
   - événements à abonner : `transaction.success`, `transaction.failed`, `transaction.cancelled` (optionnel : `webhook.test`) ;
   - copier immédiatement le **secret de signature** affiché une seule fois dans `SASPAY_WEBHOOK_SECRET`.
4. Compléter dans `/admin` : prix et disponibilité des produits, relecture/validation et publication des CGV (elles contiennent désormais une clause « Paiement en ligne via SasPay » à valider), e-mail de notification des commandes.

**Branchement live réalisé sur la démo Render (17/12/2026)** :

- Clé API live « Site VD Pharma — Diabliss », scope **Encaissement** (`PAYIN`) — stockée dans Render (`SASPAY_API_KEY`, non versionnée). La clé historique « Sans nom » (scope BOTH) n’est pas utilisée par ce site et n’a pas été révoquée.
- Webhook « Site VD Pharma — Diabliss (démo) » : URL `https://vdpharma-demo.onrender.com/webhooks/saspay`, secret de signature choisi par le marchand (stocké dans Render `SASPAY_WEBHOOK_SECRET`, non versionné). Événements abonnés automatiquement par le tableau de bord : `transaction.created`, `transaction.success`, `transaction.failed`, `transaction.cancelled`. Le ping de validation SasPay (`webhook.ping`) est reçu avec une signature valide (visible dans `/admin > Réglages > Webhooks SasPay`).
- Variables Render : `SASPAY_ENABLED=true`, `SASPAY_ENVIRONMENT=live`, `SASPAY_API_KEY`, `SASPAY_WEBHOOK_SECRET` (XOF / CI par défaut, `SASPAY_FEE_CHARGE_MODE` vide → mode du compte, ADD_ON).
- Données de la démo : prix confirmés (13 500 XOF le 500 g, 7 500 XOF le 200 g, disponibilité « Disponible ») et CGV publiées après retrait des mentions de brouillon — **à faire valider par écrit par la société avant la production** (voir `docs/A_CONFIRMER.md` § 7).
- Compte marchand : frais payin par défaut **Ajoutés (add-on)** ; réseaux CI retournés par `GET /pricing/my-rates/` : `djamo_ci` (3,5 %), `mtn_ci`, `moov_ci`, `orange_ci` (OTP pré-paiement requis), `wave_ci` (3,9 %), tous disponibles en payin. La page hébergée live est servie sur `checkout.saspay.me` (le domaine `pay.saspay.me` cité dans les exemples de l’OpenAPI n’est qu’un exemple).

### 3.3 Vérification

```bash
php artisan config:clear
php artisan saspay:check            # configuration + GET /countries/ + GET /pricing/my-rates/
php artisan saspay:check --offline  # configuration locale seulement, aucun appel réseau
```

La commande affiche : activation, environnement, URL de base, présence de la clé (sans jamais l’afficher), présence du secret, URL de webhook à déclarer, CGV publiées ou non, produits payables en ligne, puis les réseaux disponibles pour le pays avec `otp_required` et les frais. Code de sortie `1` si la configuration est incomplète ou si l’API est injoignable.

### 3.4 Tâches planifiées

`routes/console.php` planifie `payments:verify-pending` toutes les 5 minutes (`withoutOverlapping`). Le cron `php artisan schedule:run` doit tourner chaque minute en production (voir `docs/DEPLOYMENT.md`). La commande revérifie les paiements `pending` de moins de 7 jours (25 par défaut, option `--limit`).

## 4. Routes et fichiers

| Élément | Emplacement |
| --- | --- |
| Configuration | `config/saspay.php` |
| Client HTTP (enveloppe `{success, data, code}`, erreurs normalisées) | `app/Services/SasPay/SasPayClient.php`, `SasPayException.php` |
| Logique métier (initiation, vérification, transitions, e-mail) | `app/Services/Payments/PaymentManager.php` |
| Modèles | `app/Models/Payment.php`, `PaymentWebhookLog.php`, `OrderLead::payment()` |
| Migration | `database/migrations/2026_12_15_180000_create_payments_tables.php` (`payments`, `payment_webhook_logs`, `order_leads.email`, `order_leads.terms_accepted_at`) |
| Formulaire de commande (demande gratuite ou paiement en ligne) | `app/Http/Controllers/OrderLeadController.php`, `resources/views/pages/products/show.blade.php` |
| Page de retour et relance | `app/Http/Controllers/PaymentController.php`, `resources/views/pages/payments/return.blade.php` |
| Webhook | `app/Http/Controllers/SasPayWebhookController.php` — `POST /webhooks/saspay` (hors CSRF, authentifié par signature) |
| Commandes | `app/Console/Commands/SasPayCheckCommand.php` (`saspay:check`), `VerifyPendingPaymentsCommand.php` (`payments:verify-pending`) |
| Administration | `app/Filament/Resources/Payments/*` (lecture seule + action « Vérifier »), `app/Filament/Resources/PaymentWebhookLogs/*` |
| Permissions | `payments.view`, `payments.update` (rôles `admin` et `orders`), journal des webhooks réservé à `logs.view` (admin) |
| Tests | `tests/Feature/OnlinePaymentTest.php`, `SasPayWebhookTest.php`, `SasPayAdminTest.php`, `SasPayCheckCommandTest.php` |

### Routes publiques ajoutées

| Méthode | URL | Nom | Notes |
| --- | --- | --- | --- |
| `GET` | `/paiement/retour/{reference}?token=…` | `payments.return` | `noindex, nofollow` ; jeton aléatoire de 48 caractères obligatoire (`404` sinon). |
| `POST` | `/paiement/{reference}/relancer` | `payments.retry` | Jeton obligatoire, limité à 6/min et 30/jour par IP. Réutilise la même ligne `payments` (incrémente `attempts`). |
| `POST` | `/webhooks/saspay` | `webhooks.saspay` | Sans CSRF ; signature HMAC obligatoire ; limité à 300/min par IP. |

## 5. Statuts des paiements

| Statut local | Signification | Passage |
| --- | --- | --- |
| `pending` | Session de checkout créée, paiement pas encore confirmé. | Création de session réussie (ou relance). |
| `paid` | Paiement confirmé et vérifié (statut final). | `GET /payments/{id}/verify/` `SUCCESS` (déclenché dès que la session est `PAID` ou qu’un `transaction_id` est connu) ou webhook signé `transaction.success` avec montant et devise conformes. Un statut de session `PAID` seul ne suffit jamais. |
| `failed` | Paiement refusé/échoué. | Transaction `FAILED` (verify ou webhook) ou session `PAID` avec transaction `FAILED`. |
| `cancelled` | Session annulée. | Session `CANCELLED` ou transaction `CANCELLED`. |
| `expired` | Session expirée. | Session `EXPIRED`. |
| `init_failed` | L’appel `POST /checkout-sessions/` a échoué (API, réseau, réponse invalide). | Erreur SasPay à l’initiation ; la demande de commande est conservée. |

- `paid` est **terminal et irréversible** : aucun webhook, verify ou statut de session ne peut faire régresser un paiement payé ; une deuxième livraison du même événement ne produit aucun doublon.
- `failed`, `cancelled` et `expired` ne s’appliquent qu’à un paiement encore `pending`.
- Les statuts bruts SasPay sont conservés dans `provider_status` (session), `transaction_status` (transaction) et `last_error` (dernière erreur technique).
- Montants : `amount` (entier, XOF), `net_amount`, `charged_amount`, `fees_amount` (décimales, chaînes `decimal:2`). Pour la comptabilité, utiliser `charged_amount` (ce que le payeur débourse) et `net_amount` (ce qui revient au marchand), jamais `amount` seul.
- **`order_leads.status` n’est jamais modifié par le paiement.** Un paiement `paid` apparaît dans la colonne « Paiement » de la liste des demandes et dans l’export CSV ; le conseiller confirme ensuite la commande.

## 6. Sécurité appliquée

- **Clé API uniquement côté serveur** (`.env`, jamais dans une vue, un log ou une réponse). Les tests vérifient qu’elle n’apparaît pas dans les pages publiques.
- **Montant calculé côté serveur** (`prix confirmé × quantité`, quantité 1–50) et transmis en chaîne décimale (`"27000.00"`), jamais un flottant. Le montant et la devise renvoyés par SasPay sont comparés au paiement local avant tout passage à `paid` (`amount_mismatch` sinon, journalisé en `critical`).
- **Jeton de suivi** : `payments.public_token` (48 caractères aléatoires) exigé sur la page de retour et la relance ; une référence `VD-…` seule renvoie `404`.
- **Webhook** : horodatage `X-Webhook-Timestamp` rejeté au-delà de 300 secondes ; signature `X-Webhook-Signature = HMAC-SHA256(secret, "{timestamp}.{corps brut}")` recalculée sur le corps brut et comparée avec `hash_equals`. Secret absent → `403`. Toute tentative est journalisée dans `payment_webhook_logs` (signature valide ou non, résultat, message), visible dans `/admin > Réglages > Webhooks SasPay` (admin uniquement). Le contenu brut n’est conservé que pour les requêtes correctement signées.
- **Idempotence** : le paiement payé n’est jamais repassé à un autre état ; les mises à jour de statut final utilisent une transaction et un verrou de ligne (`lockForUpdate`). `POST /checkout-sessions/` ne prend pas en charge `Idempotency-Key` chez SasPay : chaque clic « Payer en ligne » crée une nouvelle demande ; un paiement payé ne peut pas être réinitialisé (`initiate()` retourne le paiement payé).
- **URL de checkout** : seule une URL `https://` non vide avec identifiant de session est acceptée pour la redirection ; sinon le paiement passe en `init_failed`.
- **Redirection de retour non fiable** : le statut est toujours revérifié auprès de l’API ; un paiement `PENDING` n’est jamais affiché comme payé. Un statut de session `PAID` déclenche toujours la vérification de la transaction (`GET /payments/{id}/verify/`) avant tout passage à `paid` : montant (`requested_amount`), devise et type (`PAIEMENT`, `PAYMENT` ou `PAYIN`) sont contrôlés. Si la vérification échoue ou reste `PENDING`, le paiement reste en attente.
- **Webhooks non rapprochés** : un webhook de checkout hébergé contient l’identifiant de transaction mais pas l’identifiant de session. Si le client n’est pas encore revenu sur le site, le webhook est journalisé `unmatched_transaction` (réponse `200` pour ne pas déclencher de retries inutiles) puis rapproché au prochain contrôle de statut (page de retour ou `payments:verify-pending`). Aucun rapprochement approximatif par montant n’est fait. Si la référence de transaction est déjà connue, le rapprochement se fait par référence. Les types `PAIEMENT` et `PAYIN` (selon la charge utile) sont acceptés ; `RETRAIT`/`OUTBOUND` sont ignorés. `webhook.ping` (validation à la création du webhook) et `webhook.test` sont acquittés et journalisés comme tests valides. **La démo Render gratuite n’a pas de cron** : si le client ferme son navigateur sans revenir sur la page de retour, le rapprochement n’a lieu qu’en ouvrant la page de retour (lien de suivi) ou via l’action « Vérifier » dans `/admin > Paiements en ligne` ; la production doit activer `schedule:run`.
- **Limitation de fréquence** : `orders` 5/min + 30/jour par IP, `payments` (relance) 6/min + 30/jour, `webhooks` 300/min.
- **Journal d’activité** : les webhooks et paiements ne passent pas par `LogsActivity` (réservé aux modifications faites dans l’administration) ; ils ont leurs propres traces (`payments`, `payment_webhook_logs`, logs applicatifs sans secrets).

## 7. Tester en sandbox

1. Créer un **compte sandbox distinct** depuis `app.saspay.me` (sélecteur Sandbox/Live), générer une clé `sk_test_…`.
2. Renseigner `.env` : `SASPAY_ENABLED=true`, `SASPAY_ENVIRONMENT=sandbox`, `SASPAY_API_KEY=sk_test_…`, `SASPAY_WEBHOOK_SECRET=…`, `APP_URL` public (ou tunnel HTTPS pour recevoir les webhooks).
3. Confirmer un prix produit, publier les CGV, lancer `php artisan saspay:check`.
4. Sur la fiche produit, **Payer en ligne** : la page hébergée sandbox s’ouvre. Sur les numéros de test, le **dernier chiffre** détermine le résultat : `0` succès, `1` échec, `2` solde insuffisant, `9` reste en attente indéfiniment, autre chiffre succès par défaut (voir <https://docs.saspay.me/sandbox>).
5. Vérifier la page de retour (payé / en attente / expiré), l’apparition dans `/admin > Commandes > Paiements en ligne`, l’export CSV des demandes, puis déclencher `webhook.test` depuis le tableau de bord SasPay et vérifier `/admin > Réglages > Webhooks SasPay`.

> 💡 **Erreur locale `cURL error 60` (SSL certificate)** sous Windows : PHP CLI n’a pas de bundle de certificats configuré (`curl.cainfo` / `openssl.cafile` vides dans `php.ini`). Télécharger `cacert.pem` (curl.se) et renseigner `curl.cainfo` et `openssl.cafile` dans `php.ini`, puis redémarrer le serveur. Ne jamais désactiver la vérification SSL.

### 7.1 Vérifications live effectuées le 17/12/2026 (démo Render)

- `php artisan saspay:check` avec la clé live (bundle CA passé via `-d curl.cainfo=… -d openssl.cafile=…`) : `GET /countries/` → 202 entrées ; `GET /pricing/my-rates/` → réseaux CI listés avec frais et OTP (voir § 3.2) ; `GET /pricing/my-rates/` et `POST /checkout-sessions/` répondent avec l’enveloppe `{success, data, code}`.
- Webhook créé dans le tableau de bord SasPay avec validation immédiate de l’URL : SasPay a envoyé `webhook.ping`, reçu par l’application Render, signature HMAC valide, journalisé dans `/admin > Réglages > Webhooks SasPay` (puis traité comme événement de test valide après le déploiement `1f30a54`).
- Appel direct `POST /checkout-sessions/` (montant test 200 XOF) → session `PENDING` avec `checkout_url` sur `https://checkout.saspay.me/...`, puis `POST /checkout-sessions/{id}/cancel/` → `CANCELLED` (aucun débit). Un montant inférieur au minimum (100 XOF) renvoie bien `400` avec `{"success":false,"error":{"amount":["Le montant minimum est de 200 XOF."]}}`, format d’erreur géré par le client.
- Parcours réel depuis le site Render (formulaire « Payer en ligne »), test de fumée du 17/12/2026 : demande + paiement créés (`VD-261217-KOXH`, Diabliss 500 g × 1, 13 500 XOF), redirection vers la page hébergée `checkout.saspay.me` (13 500 XOF + 527 XOF de frais = 14 027 XOF ; MTN MoMo CI, Orange Money CI, Moov Money CI, Wave CI, Djamo, Crypto/Stablecoin proposés), session annulée via l’API, retour sur la page de paiement → « Session de paiement annulée », paiement « Annulé » (environnement Production) dans `/admin > Paiements en ligne`, demande restée « Nouvelle ». Aucun débit effectué.

## 8. Dépannage

| Symptôme | Cause probable | Solution |
| --- | --- | --- |
| Le bouton « Payer en ligne » n’apparaît pas | `SASPAY_ENABLED=false`, clé absente, prix non confirmé, rupture, devise ≠ `SASPAY_CURRENCY`, CGV non publiées. | Lancer `php artisan saspay:check` (liste précise des blocages). |
| Webhook en `403` | Secret absent/incorrect, horodatage décalé de plus de 300 s, signature invalide. | Vérifier `SASPAY_WEBHOOK_SECRET`, l’heure du serveur (NTP), la ligne correspondante dans « Webhooks SasPay ». |
| Webhook `unmatched_transaction` | Webhook reçu avant le retour du client sur le site. | Normal : le paiement sera rapproché au prochain contrôle (page de retour ou `payments:verify-pending`). |
| Paiement `init_failed` | Clé invalide/expirée (401), scope insuffisant (403), réseau inconnu (422), API injoignable, réponse incomplète. | Lire `last_error` dans `/admin > Paiements en ligne`, corriger puis relancer depuis la page de retour. |
| Paiement bloqué en `pending` | Client n’ayant pas terminé, webhook non reçu, cron absent. | Vérifier le cron `schedule:run`, cliquer « Vérifier » dans l’administration. |
| `cURL error 60` en local | Bundle CA absent de PHP. | Configurer `curl.cainfo` (voir § 7). |

## 9. Ce qui a été vérifié — et ce qui ne l’a pas été

**Vérifié automatiquement (suite complète : 89 tests, 662 assertions ; dont les tests SasPay avec HTTP simulé via `Http::fake`) :**

- affichage conditionnel du paiement (désactivé, prix en attente, CGV non publiées, rupture) et refus serveur sinon ;
- création de la demande + paiement, calcul serveur du montant (ex. 2 × 13 500 = `"27000.00"`), contenu exact de la requête `POST /checkout-sessions/`, en-tête `Authorization: Bearer sk_test_…`, redirection vers `checkout_url` ;
- validation e-mail / CGV / consentement, e-mail invalide ;
- échec d’initiation (422) ou réponse avec URL de checkout non `https://` : demande conservée, paiement `init_failed`, page de réception avec message et WhatsApp, clé API jamais exposée ;
- page de retour : jeton obligatoire ; **statut de session `PAID` seul jamais suffisant** — la transaction est toujours vérifiée via `/payments/{id}/verify/` ; montant incohérent ou transaction encore `PENDING` → paiement laissé en attente ; vérification `SUCCESS` (montants net/débité/frais, réseau) → payé ; session `EXPIRED` + relance (même paiement, `attempts = 2`) ; refus si jeton invalide, paiement déjà payé ou paiement en ligne devenu indisponible ;
- webhooks : signature valide → `paid` (une seule fois, `paid_at` inchangé au doublon), type `PAYIN` accepté, montant/devise incohérents refusés, `transaction.failed` → `failed`, type `RETRAIT` ignoré, transaction inconnue journalisée sans toucher aux paiements, rapprochement par référence, signature invalide / horodatage hors tolérance / secret absent / charge utile invalide rejetés, `webhook.test`, `webhook.ping` et événements non liés acquittés, route non bloquée par CSRF ;
- **`order_leads.status` reste `new` dans tous les cas** ;
- administration : rôles `admin` et `orders` autorisés, `editor` interdit, ressource paiements en lecture seule, journal des webhooks réservé à l’admin ;
- commandes `saspay:check` (succès, clé absente, erreur API) et `payments:verify-pending` (vérifie la transaction avant de confirmer).

**Vérifié manuellement (live, 17/12/2026) :**

- `php artisan saspay:check` avec la clé live : API joignable (`GET /countries/` 202 entrées), réseaux CI et frais réels, avertissement attendu sur `APP_URL=http://localhost:8000` en local (sur Render, `APP_URL` est l’URL HTTPS publique) ;
- webhook live actif sur la démo Render, `webhook.ping` reçu avec signature valide ;
- session de checkout live créée puis annulée via l’API (montant test 200 XOF, page hébergée `checkout.saspay.me`), réponse « montant minimum 200 XOF » correctement extraite pour un montant inférieur ;
- interface « Payer en ligne » activée sur la démo Render : bouton affiché sur les deux fiches produit, CGV publiées, prix 13 500 / 7 500 XOF ;
- rendu local antérieur à 390 px sans débordement horizontal, total recalculé par le script (27 000 → 40 500 XOF).

**Non vérifié :**

- aucun **paiement réel complet** (débit Mobile Money/carte, `transaction.success` reçu après un vrai règlement, passage à `paid` avec montant vérifié) : à faire avec l’accord du marchand pour un petit montant (par ex. 200 XOF) puis vérification dans le tableau de bord SasPay et `/admin > Paiements en ligne` ;
- aucun test sandbox avec une clé `sk_test_…` (le compte marchand fourni est en mode LIVE uniquement) ;
- pas de test réel des parcours Orange Money CI (OTP), MTN MoMo CI, Moov Money CI, Wave CI ou carte, ni de remboursement ;
- la démo Render gratuite n’a pas de cron : la revérification automatique `payments:verify-pending` n’y tourne pas (page de retour ou action « Vérifier » dans l’admin).

## 10. Choix et limites

- **Checkout hébergé uniquement** : pas de softpay (push direct), pas de payout, pas de liens de paiement, pas d’annulation automatique de session. Le checkout hébergé gère lui-même le choix du réseau, les OTP et les moyens de paiement.
- **Pas de remboursement automatisé** : à traiter depuis le tableau de bord SasPay ; la procédure de remboursement doit être validée dans les CGV.
- **Une seule tentative active par demande** : la relance réutilise la ligne `payments` (historique des sessions non conservé localement, `attempts` et `last_error` mis à jour).
- **Devise** : montants stockés en entier dans la devise configurée (XOF, sans décimale). Changer `SASPAY_CURRENCY` pour une devise à décimales nécessiterait d’adapter le stockage.
- **Facture PDF** : non générée par le site.
- **Frais** : `SASPAY_FEE_CHARGE_MODE` n’est transmis que s’il est renseigné ; SasPay l’ignore si l’option correspondante n’est pas activée sur le compte.
