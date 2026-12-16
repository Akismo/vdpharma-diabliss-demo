# Informations à confirmer avant mise en ligne

Ce document recense toutes les informations qui n’ont pas pu être vérifiées à partir du kit fourni ou qui nécessitent une validation de Vert Distribution SARL.U. Chaque point indique où la valeur se règle dans l’administration.

Légende : 🔴 bloquant avant mise en ligne · 🟠 important · 🟢 facultatif / confort

## 1. Produits, prix et emballages

| # | Point | Statut actuel dans le site | Où le renseigner |
| --- | --- | --- | --- |
| 1.1 🔴 | **Prix public du 500 g** (13 500 XOF évoqué dans le kit, non confirmé) | `price_status = pending`, affichage « Prix à confirmer », aucune offre JSON-LD | `/admin > Produits > Diabliss 500 g > Prix et disponibilité` |
| 1.2 🔴 | **Prix public du 200 g** (7 500 XOF évoqué dans le kit, non confirmé) | Idem | `/admin > Produits > Diabliss 200 g` |
| 1.3 🟠 | **Disponibilité réelle** des deux formats | « Disponibilité sur demande » | `/admin > Produits > Disponibilité` |
| 1.4 🔴 | **Face arrière de la boîte de 200 g** (photo nette, lisible) | Tableau nutritionnel du 200 g masqué, signalé « en attente » ; aucune valeur extrapolée | Fournir la photo puis `/admin > Produits > Diabliss 200 g > Photos` et `Nutrition` |
| 1.5 🟠 | **Faces latérales / dessus / dessous** des deux emballages | Non publiées (une seule photo avant par produit) | `/admin > Produits > Photos` |
| 1.6 🟠 | Dimensions physiques réelles (largeur, hauteur, épaisseur) | Non affichées | Nécessaires aussi pour le modèle 3D |
| 1.7 🟢 | Origine « Inde » sur le 200 g | « Inde » (cohérent avec le 500 g, à confirmer sur la boîte) | `/admin > Produits > Origine` |
| 1.8 🟠 | Dénomination réglementaire du produit sur le marché ivoirien | Le site parle de « produit alimentaire à base de sucre de canne et d’extraits de plantes » | Valider le wording |
| 1.9 🟢 | Tableau nutritionnel : la dernière ligne « sel 0 g » est-elle bien ainsi imprimée ? | Reprise littérale de l’étiquette 500 g fournie | Vérifier sur l’emballage physique |

## 2. Société, légal et conformité

| # | Point | Statut actuel dans le site | Où le renseigner |
| --- | --- | --- | --- |
| 2.1 🔴 | **RCCM**, **capital social**, **numéro de contribuable**, **régime** | Marques « à compléter » dans les mentions légales | `/admin > Contenu > Pages > mentions-legales` |
| 2.2 🔴 | **Hébergeur** (nom, adresse, téléphone) et **directeur de la publication** | « à compléter » | `mentions-legales` |
| 2.3 🔴 | **Conditions générales de vente** | Brouillon non publié, `noindex`, absent du pied de page et du sitemap | Relire puis publier depuis `/admin > Contenu > Pages > conditions-generales-vente` |
| 2.4 🟠 | **Politique de confidentialité** : durées de conservation, responsable de traitement, procédure d’exercice des droits | Version rédigée à partir de la loi ivoirienne n° 2013-450 ; à valider | `/admin > Contenu > Pages > politique-confidentialite` |
| 2.5 🟠 | **Politique de retour / remboursement** et frais de livraison | Non détaillés (renvoyés à WhatsApp) | À rédiger ou publier dans les CGV |
| 2.6 🟠 | **Zones de livraison, frais et délais** | « Abidjan et environs », « frais et délais confirmés par WhatsApp » | `/admin > Paramètres du site > Livraison` |
| 2.7 🔴 | **Horaires d’ouverture** | « Lundi – samedi, 8 h – 18 h » — non confirmés (valeur de travail) | `/admin > Paramètres du site > Horaires` |
| 2.8 🟠 | **Allégations santé / indice glycémique** : aucune n’est publiée ; toute mention future doit être validée | Aucune allégation, avertissement obligatoire sur tout le site | Validation documentaire et réglementaire avant ajout |

## 3. Contacts

| # | Point | Statut actuel dans le site | Où le renseigner |
| --- | --- | --- | --- |
| 3.1 🟠 | **Numéro WhatsApp de commande (Donna)** : `+225 07 77 05 70 15` | Utilisé pour WhatsApp et le téléphone commandes | `/admin > Paramètres du site > Numéro WhatsApp` |
| 3.2 🟠 | **Ligne générale** : `+225 07 99 10 76 43` | Affichée sur contact / à propos | `/admin > Paramètres du site > Téléphone accueil` |
| 3.3 🟠 | **Second numéro** `07 08 94 78 62` repéré sur un visuel promotionnel | **Non utilisé** (rôle inconnu, non confirmé) | Ne l’ajouter qu’après confirmation |
| 3.4 🟠 | **E-mail public** : `vertdistributionsarl@gmail.com` | Affiché et utilisé comme destinataire des notifications | `/admin > Paramètres du site > E-mail` |
| 3.5 🟢 | Réseaux sociaux (Facebook, Instagram, TikTok) | Aucun lien affiché (champs vides) | `/admin > Paramètres du site > Réseaux sociaux` |
| 3.6 🟠 | Adresse exacte (Cocody Riviera Attoban) : rue, repère, coordonnées GPS | Adresse textuelle uniquement | `/admin > Paramètres du site > Adresse` |

## 4. Identité visuelle et contenus

| # | Point | Statut actuel dans le site | Où le renseigner |
| --- | --- | --- | --- |
| 4.1 🟠 | **Logo officiel Vert Distribution / VD Pharma** | Non fourni → monogramme « VD » provisoire (`public/favicon.svg`, en-tête texte) | Fournir SVG/PNG ; remplacer `favicon.svg` et le nom dans `/admin > Paramètres du site` |
| 4.2 🟢 | **Logo officiel Diabliss** | Non utilisé | À obtenir avec autorisation d’usage |
| 4.3 🟠 | **Photos de contexte / recettes** | Seules les 4 photos réelles du kit sont utilisées ; recettes sans photo dédiée | Fournir des photos réelles |
| 4.4 🟢 | **Modèle 3D validé** (`.glb`) pour le 500 g et le 200 g | Aucun modèle : visionneuse masquée, photo seule | `/admin > Produits > Vue 3D` après production et validation |
| 4.5 🟢 | Recettes (3 proposées) : proportions, temps, glucides | Recettes rédigées avec portion de 4 g ; glucides des autres ingrédients signalés | Relire et publier via `/admin > Contenu > Recettes` |
| 4.6 🟢 | Textes « À propos » (ancienneté, chiffres, partenaires) | Aucune ancienneté ni partenariat inventé | Compléter via `/admin > Contenu > Pages > a-propos` |
| 4.7 🟢 | Témoignages / avis clients | Aucun (aucun avis réel fourni) | À n’ajouter que si authentiques et vérifiables |

## 5. Technique et hébergement

| # | Point | Statut actuel | À faire avant production |
| --- | --- | --- | --- |
| 5.1 🔴 | **Hébergement, nom de domaine, DNS, certificat SSL** | Non choisis ; `APP_URL=http://localhost:8000` | Choisir l’hébergement, pointer le domaine `vdpharma.com` (ou autre) et activer HTTPS |
| 5.2 🔴 | **Messagerie SMTP** | `MAIL_MAILER=log` (les e-mails ne partent pas) | Configurer un SMTP (compte Google Workspace / SMTP du domaine) dans `.env` |
| 5.3 🟠 | **Sauvegardes** base + médias (`public/images`, `public/models`) | Non configurées | Mettre en place une sauvegarde automatique hors serveur |
| 5.4 🟠 | **Google Search Console / Bing** | Sitemap dynamique prêt | Soumettre `https://<domaine>/sitemap.xml` après mise en ligne |
| 5.5 🟠 | **Authentification forte administrateurs** (2FA, mots de passe uniques) | Rôles et permissions en place ; mot de passe local de démonstration uniquement | Créer les comptes réels, supprimer le compte de démo, activer 2FA Filament si souhaité |
| 5.6 🟢 | **Analytics** (Matomo/Plausible/GA) | Aucun installé | À ajouter selon le choix et le consentement |
| 5.7 🟠 | **Autorisation de mise en production** | Aucun déploiement effectué | Obtenir l’accord écrit de la société |

## 6. Ce qui a volontairement été écarté

- Toute mention « zéro sucre », « sans calories », « guérit / prévient le diabète », « remplace l’insuline », « sans effet secondaire ».
- Tout chiffre d’index glycémique non étayé.
- Toute certification, distinction, ancienneté, statistique ou avis non fourni.
- Toute face d’emballage ou image générée présentée comme photo produit.
- Le second numéro de téléphone non confirmé (`07 08 94 78 62`).

## 7. Paiement en ligne (SasPay)

L’intégration technique est en place (voir `docs/SASPAY.md`) mais **désactivée par défaut**. Pour l’activer en production, il faut réunir les éléments suivants :

| # | Point | Statut actuel dans le site | Où le renseigner |
| --- | --- | --- | --- |
| 7.1 🔴 | **Compte marchand SasPay** (KYC validé, marchand actif) et **clé API** avec scope `PAYIN` ou `BOTH` — d’abord sandbox (`sk_test_…`), puis live (`sk_live_…`) | Aucune clé fournie : `SASPAY_API_KEY` vide, paiement masqué | `.env` sur le serveur (`SASPAY_API_KEY`) |
| 7.2 🔴 | **Webhook SasPay** : URL `https://<domaine>/webhooks/saspay`, événements `transaction.success`, `transaction.failed`, `transaction.cancelled` (+ `webhook.test`) et **secret de signature** (affiché une seule fois) | Aucun webhook déclaré : `SASPAY_WEBHOOK_SECRET` vide → tous les webhooks sont refusés (403) | Tableau de bord `app.saspay.me` puis `.env` (`SASPAY_WEBHOOK_SECRET`) |
| 7.3 🔴 | **Prix confirmés et disponibilité** des deux formats (déjà 1.1 à 1.3) | Prix `pending` → bouton « Payer en ligne » masqué | `/admin > Produits` |
| 7.4 🔴 | **CGV validées et publiées**, en intégrant la clause « Paiement en ligne via SasPay » ajoutée au brouillon (déjà 2.3) | Brouillon non publié → paiement masqué | `/admin > Contenu > Pages > conditions-generales-vente` |
| 7.5 🟠 | **Mode de prise en charge des frais** : `ADD_ON` (le client paie les frais en plus) ou `DEDUCTED` (déduits du net marchand), et activation éventuelle de l’option « Autoriser le choix du mode de frais par l’API » | `SASPAY_FEE_CHARGE_MODE` vide → réglage du compte marchand | Tableau de bord SasPay (`Paramètres > Frais`) et `.env` |
| 7.6 🟠 | **Politique de remboursement** si un paiement est confirmé mais que la commande ne peut pas être livrée (le brouillon CGV mentionne un remboursement « selon les modalités à préciser ») | À rédiger et valider | CGV / procédure interne (remboursement manuel depuis le tableau de bord SasPay, non automatisé) |
| 7.7 🟠 | **Devise / pays / réseaux réellement disponibles** sur le compte marchand (XOF, CI : Orange Money CI avec OTP pré-paiement, MTN MoMo CI, Moov Money CI, Wave CI, carte) et frais applicables | `SASPAY_CURRENCY=XOF`, `SASPAY_COUNTRY=CI` ; réseaux non vérifiés faute de clé | Lancer `php artisan saspay:check` avec la clé réelle et valider les réseaux affichés |
| 7.8 🟠 | **Recette sandbox puis live** : paiement de test complet (numéros de test : dernier chiffre `0` succès, `1` échec, `2` solde insuffisant, `9` attente), `webhook.test`, vérification dans `/admin > Paiements en ligne`, puis premier paiement live d’un petit montant | Non exécutée (aucune clé) | Procédure dans `docs/SASPAY.md` § 7 |
| 7.9 🔴 | **HTTPS public (`APP_URL=https://…`) et cron `schedule:run`** (revérification des paiements en attente toutes les 5 minutes) | `APP_URL=http://localhost:8000` en local | Serveur de production, voir `docs/DEPLOYMENT.md` |
| 7.10 🟢 | **Reçus / factures** : le site n’émet pas de facture PDF ; SasPay propose une facture PDF via son API (non intégrée) | Aucun reçu automatique | À prévoir si la société en a besoin |

## 8. Médias générés par IA (Google Flow)

Des vidéos et illustrations ont été générées avec Google Flow (Veo 3.1 Lite, Nano Banana 3) à partir des photos réelles de l’emballage, et intégrées au site (accueil « Diabliss en mouvement » / « Diabliss au quotidien », fiches produit). Voir `docs/MEDIAS_IA.md`.

| # | Point | Statut actuel dans le site | Où le renseigner / le valider |
| --- | --- | --- | --- |
| 8.1 🟠 | **Validation par la société** de l’utilisation de visuels générés par IA (personnes fictives : femme au petit-déjeuner, famille, jeune professionnelle, couple de seniors, grand-mère et petit-fils) **sans mention publique** — les badges, légendes et notices « IA » ont été retirés de l’interface le 16/12/2026 à la demande du client ; dire si une mention doit être rétablie | Aucune mention « IA » ni surtitrage sur le site ; traçabilité interne dans `docs/MEDIAS_IA.md` | Validation écrite de Vert Distribution SARL.U avant mise en production |
| 8.2 🟠 | **Fidélité des emballages reconstitués** : les visuels IA s’inspirent des photos réelles, mais certaines petites mentions de l’étiquette peuvent différer (langues, pictogrammes, texte secondaire) | Les fiches produit conservent les photos réelles pour l’étiquetage et les valeurs nutritionnelles ; les médias IA sont dans une section « En images » séparée | Relire les visuels ; remplacer un fichier dans `public/media/flow/` ou retirer la section si nécessaire (`docs/MEDIAS_IA.md` § 4) |
| 8.3 🟠 | **Conditions d’utilisation commerciale** des contenus générés via Google Flow (compte Google du demandeur) | Compte Google personnel du demandeur utilisé ; 50 crédits quotidiens consommés (5 vidéos) | Vérifier les conditions Google Flow / droits d’usage pour la société avant diffusion payante |
| 8.4 🟠 | **Textes et représentations** : « Un thé partagé, à tout âge », « Avec les petits-enfants », « portion repère de 4 g », « sachet de 5 g » | Aucune allégation santé, aucun témoignage, aucune certification, aucun surtitrage sur les médias ; avertissement produit présent dans la section « Au quotidien » | Relire les textes ; toute modification doit rester culinaire et factuelle |
| 8.5 🟢 | **Renouvellement des crédits Google Flow** (50 crédits/jour, non reportés) pour régénérer ou compléter les médias | Crédits du 16/12 épuisés ; originaux non compressés dans `source-media/flow/` | Attendre le renouvellement (24 h après la première génération) ou utiliser un forfait |
