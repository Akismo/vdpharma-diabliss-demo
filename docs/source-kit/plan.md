# PLAN.md — Refonte du site VD Pharma / Vert Distribution SARL.U

> Version de travail : 15 décembre 2026  
> Objectif : refondre le site vitrine de Vert Distribution SARL.U autour de la présentation et de la commande des produits Diabliss en Côte d'Ivoire.  
> Statut : plan de conception et de réalisation, à valider par le propriétaire avant développement et publication.

---

## 1. Vision du projet

Créer un site professionnel, rapide, rassurant et pensé d'abord pour les téléphones, qui présente clairement Vert Distribution SARL.U, les deux références Diabliss actuellement fournies (sachet 500 g et boîte 200 g), leur composition affichée sur les emballages, les informations d'utilisation et les moyens de contact/commande à Abidjan.

Le site doit être un outil de confiance et de conversion : un visiteur comprend ce qui est vendu, voit le véritable emballage, choisit le format, puis contacte le service commandes.

### Objectifs mesurables

- Augmenter les demandes qualifiées sur WhatsApp et par téléphone.
- Rendre les deux formats faciles à comparer.
- Afficher les coordonnées de la société de manière cohérente.
- Faciliter la mise à jour des prix, photos, informations de lots et disponibilités.
- Réduire les risques liés aux informations nutritionnelles ou aux promesses santé non vérifiées.
- Charger rapidement sur les réseaux mobiles et fonctionner proprement sur smartphone.

### Hors périmètre initial

- Paiement en ligne et panier e-commerce.
- Suivi logistique automatisé.
- Application mobile.
- Compte client.
- Promesses de guérison, de prévention ou de traitement du diabète.
- Publication de certifications, d'études, de témoignages ou de labels sans documents justificatifs.

Le parcours de commande de la V1 se fait par WhatsApp/téléphone ; une commande e-commerce complète pourra être une phase ultérieure.

---

## 2. Informations de référence

### Société et contact

| Élément | Information transmise |
|---|---|
| Dénomination | Vert Distribution SARL.U |
| Adresse | Cocody Riviera Attoban, Abidjan, Côte d'Ivoire |
| Responsable commandes | Donna |
| Téléphone commandes | +225 07 77 05 70 15 |
| Contact général | +225 07 99 10 76 43 |
| E-mail | vertdistributionsarl@gmail.com |
| Site existant communiqué | https://vdpharma.com/ |
| Site marque communiqué | https://www.diabliss.eu/en |

Le site `vdpharma.com` n'a pas pu être inspecté par l'outil de consultation au moment de la préparation. La maquette est donc une nouvelle proposition visuelle à partir des éléments transmis, et non une reproduction d'un audit complet du site actuel.

### Produits retenus pour la V1

| Produit | Visuel fourni | Information lisible sur le visuel |
|---|---|---|
| Diabliss 500 g | Sachet bleu refermable | Poids net 500 g |
| Diabliss 200 g | Boîte avec sachets individuels | 200 g ; 40 × 5 g indiqué sur l'image de produit |

Les prix vus sur les visuels publicitaires transmis sont **13 500 F CFA pour le sachet 500 g** et **7 500 F CFA pour la boîte 200 g**. Ils doivent être confirmés avant mise en ligne et modifiables depuis le back-office. Ils ne sont pas considérés comme des tarifs actuels vérifiés.

### Contacts à ne pas mélanger

Un visuel publicitaire fourni affiche aussi le numéro `07 08 94 78 62`, tandis que les coordonnées directement communiquées pour la société indiquent `07 77 05 70 15` pour les commandes et `07 99 10 76 43` comme contact général. La maquette utilise les coordonnées directement fournies pour la société. Confirmer le numéro de commande avant publication.

---

## 3. Direction artistique et identité visuelle

La maquette sépare deux niveaux :

1. **Identité de distribution** : VD Pharma / Vert Distribution SARL.U. Le logo officiel de la société n'a pas été fourni.
2. **Identité du produit** : Diabliss, avec son emballage bleu et son logo imprimé. Les photos de produit originales doivent rester intactes.

### Palette de travail

Les couleurs ci-dessous sont estimées à partir des photos d'emballage Diabliss, pas extraites d'une charte officielle de Vert Distribution.

| Couleur | Code | Usage proposé |
|---|---|---|
| Bleu profond | `#14285B` | Navigation, titres, pied de page |
| Bleu produit | `#167FC0` | Boutons secondaires, repères produits |
| Bleu clair | `#E8F3FA` | Fonds de cartes et zones d'information |
| Vert accent | `#368B5A` | CTA principal et validation |
| Ivoire | `#F7F6F1` | Fonds doux et sections éditoriales |
| Or doux | `#D7B66A` | Petit accent, jamais couleur dominante |
| Texte | `#16233B` | Corps de texte |

### Typographie proposée

- Titres éditoriaux : Georgia ou une serif sobre, avec une hiérarchie nette.
- Texte, navigation et interface : Inter ou system-ui.
- Éviter les polices trop décoratives, les capitales excessives et les textes trop serrés.

### Signature visuelle

Fond clair, titres bleu profond, grand visuel alimentaire lumineux, packaging Diabliss original non retouché, accent vert réservé à l'action principale. Ne pas multiplier les dégradés, badges, effets de verre, animations ou grosses ombres.

### Logo de Vert Distribution

Le bloc « VD Pharma » de la maquette est une **piste typographique temporaire**, pas un logo officiel. À la validation, remplacer ce bloc par le logo officiel fourni par l'entreprise (SVG/PNG transparent). Ne pas dessiner un faux logo et ne pas modifier le logotype Diabliss.

---

## 4. Arborescence du site

### Pages publiques

| Route suggérée | Page | Objectif |
|---|---|---|
| `/` | Accueil | Présenter la société, la gamme et orienter vers commande |
| `/produits` | Catalogue | Comparer les formats disponibles |
| `/produits/diabliss-500g` | Produit 500 g | Détail, photo, nutrition de l'emballage, commande |
| `/produits/diabliss-200g` | Produit 200 g | Détail, boîte, sachets individuels, commande |
| `/composition` | Composition | Présenter uniquement les ingrédients confirmés |
| `/utilisation` | Utilisation / recettes | Contextes d'usage culinaire sans promesse médicale |
| `/a-propos` | À propos | Présenter Vert Distribution et son service |
| `/contact` | Contact / commandes | Téléphone, WhatsApp, adresse, e-mail |
| `/mentions-legales` | Mentions légales | Identité de l'éditeur et informations utiles |
| `/confidentialite` | Confidentialité | Données collectées, finalités, conservation, droits |

### Sections conseillées sur la page d'accueil

1. Bandeau haut : localisation et service commandes.
2. En-tête : logo, menu simple et bouton de commande.
3. Hero : promesse de découverte du produit, photographie culinaire, CTA.
4. Deux cartes produit : 500 g et 200 g.
5. Composition : les ingrédients qui figurent sur le sachet réellement vendu.
6. Utilisation : boissons et préparations.
7. Encadré de prudence : le produit contient du sucre et ne remplace aucun traitement.
8. Présentation de Vert Distribution.
9. CTA WhatsApp final.
10. Pied de page : contacts, pages légales et avertissement produit.

---

## 5. Contenu éditorial — règles à respecter

### Positionnement recommandé

Présenter Diabliss comme un **sucre de canne associé à des extraits de plantes, d'épices et de fruits**, destiné à un usage alimentaire. Présenter Vert Distribution comme l'entreprise qui renseigne les clients et prend les commandes en Côte d'Ivoire.

### Formulations acceptables sous réserve de vérification d'étiquetage

- « Sucre de canne aux extraits végétaux ».
- « À utiliser dans les boissons et préparations culinaires ».
- « Deux formats présentés : 500 g et 200 g ».
- « Informations nutritionnelles reprises de l'emballage photographié, à vérifier sur le lot vendu ».

### Affirmations à ne pas publier sans validation documentaire et réglementaire

Ne pas utiliser dans le site ou les publicités :

- « zéro sucre », « sans sucre », « sans calories » ;
- « agit comme l'insuline » ou « libère l'insuline » ;
- « soigne », « guérit », « prévient » ou « élimine le diabète » ;
- « sans aucun effet secondaire » ou « sans danger pour tous les diabétiques » ;
- « réduit l'obésité, l'hypertension ou les maladies cardiovasculaires » ;
- des certificats ISO, Halal, essais cliniques ou approbations locales sans copies valides et applicables au produit commercialisé.

### Pourquoi ces précautions ?

- La photo du sachet 500 g fournie indique 375 kcal pour 100 g et 15 kcal pour une portion de 4 g, ainsi que 100 g de glucides/dont sucres par 100 g. Ce n'est donc pas un produit « sans calories » ni « zéro sucre ».
- Le conditionnement local photographié présente 7 ingrédients végétaux, fruits et épices autour du sucre de canne : fenugrec, cannelle, poivre noir, amla, curcuma, grenade et gingembre.
- Une fiche fabricant consultée en décembre 2026 décrit une formulation de 16 extraits botaniques et indique un indice glycémique mesuré inférieur à 55 (valeur 46,2 dans l'étude rapportée). Ce n'est pas identique à la présentation « 7 herbs » sur le paquet fourni ni à la promesse « IG < 44 » figurant sur le visuel publicitaire. La version commercialisée localement doit être confirmée avant d'afficher un chiffre d'IG ou une liste exhaustive d'ingrédients.
- Le texte transmis par le client comporte aussi une valeur de 400 kcal et 99,6 % de glucides, qui diffère de l'étiquette photographiée. Utiliser la fiche technique et l'étiquette du lot réellement vendu, pas un mélange de versions.

### Avertissement recommandé

> Diabliss est un produit alimentaire contenant du sucre, des glucides et des calories. Il n'est pas un médicament et ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent tenir compte des glucides consommés et demander conseil à leur professionnel de santé.

Faire valider la formulation finale par le responsable produit et, si nécessaire, un conseil réglementaire local.

---

## 6. Parcours utilisateur et conversion

### Parcours principal

1. L'utilisateur arrive sur la page d'accueil.
2. Il comprend immédiatement qu'il est sur le site de Vert Distribution.
3. Il voit les deux formats et ouvre la fiche souhaitée.
4. Il vérifie le poids, la présentation, la composition et les précautions.
5. Il clique sur « Commander sur WhatsApp ».
6. Un message prérempli indique le format sélectionné.
7. Le service commandes confirme prix, disponibilité, zone et livraison.

### Liens de commande

Numéro WhatsApp proposé pour la maquette : `2250777057015` (format international sans `+`, espaces ni ponctuation). Vérifier qu'il s'agit bien du WhatsApp actif de Donna.

Le numéro de contact général : `+225 07 99 10 76 43`.

### Message prérempli

« Bonjour, je souhaite commander Diabliss [format]. Pouvez-vous me confirmer le prix, la disponibilité et les modalités de livraison à [commune] ? »

La V1 ne doit pas confirmer une commande ni encaisser un paiement automatiquement. La confirmation reste faite par un opérateur.

---

## 7. Architecture technique recommandée

### Stack

- **Backend** : Laravel 13.
- **Runtime** : PHP 8.3 à 8.6, selon l'hébergement retenu.
- **Base de données** : MySQL 8.x ou MariaDB supportée par la version Laravel.
- **Front public** : Blade + Livewire (ou Blade classique si les interactions restent faibles).
- **Administration** : Filament, dans une version compatible avec Laravel 13.
- **Styles** : Tailwind CSS.
- **Bundler** : Vite.
- **Interactions légères** : Alpine.js si nécessaire.
- **3D** : Blender pour la création des modèles, Three.js côté navigateur pour l'affichage de fichiers `.glb`.
- **Tests** : Pest ou PHPUnit, tests navigateur sur les parcours critiques.
- **Versionnement et CI** : GitHub + GitHub Actions.

Laravel 13 est la version stable identifiée dans la documentation officielle consultée pour ce plan. La documentation Laravel indique PHP 8.3 à 8.6 comme versions compatibles. Vérifier à nouveau les versions de Filament, Livewire, Tailwind et PHP lors de l'initialisation du dépôt.

### Pourquoi ne pas imposer React / React Three Fiber ?

Le site est principalement un site vitrine avec un petit catalogue et un visualiseur produit. Blade + Livewire limite la complexité et convient au socle Laravel. Three.js peut être chargé uniquement sur les fiches produit qui affichent le modèle 3D. React Three Fiber ne se justifie que si le projet devient une expérience 3D nettement plus complexe.

### Structure Laravel indicative

```text
app/
  Models/
    Product.php
    ProductImage.php
    Ingredient.php
    Recipe.php
    Faq.php
    OrderLead.php
    SiteSetting.php
  Http/
    Controllers/
      HomeController.php
      ProductController.php
      ContentController.php
      ContactController.php
    Requests/
      StoreOrderLeadRequest.php
  Filament/
    Resources/
      ProductResource.php
      IngredientResource.php
      RecipeResource.php
      FaqResource.php
      OrderLeadResource.php
      SiteSettingResource.php
resources/
  views/
    layouts/
    components/
    pages/
    products/
  css/
  js/
public/
  images/
  models/
  build/
routes/
  web.php
database/
  migrations/
  seeders/
tests/
  Feature/
  Browser/
```

---

## 8. Modèle de données

### `products`

- `id`
- `slug`
- `name`
- `short_description`
- `description`
- `net_weight`
- `packaging_type`
- `units_per_pack` (nullable)
- `unit_weight` (nullable)
- `price_amount` (nullable)
- `currency` = `XOF`
- `price_status` (`draft`, `confirmed`, `hidden`)
- `availability_status` (`available`, `out_of_stock`, `on_request`)
- `nutrition_source_note`
- `product_warning`
- `is_published`
- `sort_order`
- timestamps

### `product_images`

- `id`
- `product_id`
- `path`
- `alt_text`
- `view_type` (`front`, `back`, `side`, `lifestyle`, `detail`, `3d_preview`)
- `is_primary`
- `sort_order`

### `ingredients`

- `id`
- `name`
- `description`
- `image_path` nullable
- `is_confirmed_for_current_sku`
- `sort_order`

### `recipes`

- `id`
- `title`
- `slug`
- `excerpt`
- `body`
- `image_path`
- `published_at`
- `is_published`

### `faqs`

- `id`
- `question`
- `answer`
- `category`
- `sort_order`
- `is_published`

### `order_leads`

- `id`
- `product_id` nullable
- `customer_name` nullable
- `phone` (si le formulaire est activé)
- `commune` nullable
- `quantity` nullable
- `message`
- `source` (`whatsapp`, `phone`, `website`)
- `status` (`new`, `contacted`, `converted`, `closed`)
- timestamps

Éviter de collecter des informations médicales ou de demander si le visiteur est diabétique. Ce n'est pas nécessaire pour une demande de commande.

### `site_settings`

Gérer sans redéploiement :
- nom de la société ;
- adresse et coordonnées ;
- numéro WhatsApp de commande ;
- numéro de contact général ;
- adresse e-mail ;
- texte d'avertissement produit ;
- zone et frais de livraison (quand validés) ;
- réseaux sociaux ;
- éléments SEO ;
- annonces/bandeaux.

---

## 9. Administration

### Tableau de bord

- demandes de commandes récentes ;
- produits publiés / non publiés ;
- prix à confirmer ;
- messages à traiter ;
- raccourcis vers les paramètres.

### Gestion produits

- créer, modifier, publier/dépublier ;
- changer le prix et le statut du prix ;
- mettre à jour les photos ;
- préciser le poids, le format et le nombre de sachets ;
- renseigner la nutrition depuis une source identifiée ;
- ajouter un avertissement produit ;
- activer ou désactiver le visualiseur 3D.

### Gestion de contenus

- FAQ ;
- ingrédients ;
- recettes ;
- présentation de la société ;
- coordonnées ;
- mentions légales et politique de confidentialité.

### Gestion des demandes

- consulter la demande ;
- attribuer un statut ;
- noter la date de prise de contact ;
- exporter les demandes si besoin ;
- limiter les accès aux personnes autorisées.

---

## 10. Parcours de développement — de A à Z

### Phase 0 — Validation métier

- [ ] Confirmer la raison sociale et les informations légales à afficher.
- [ ] Confirmer le numéro WhatsApp de Donna et le contact général.
- [ ] Confirmer les prix actuels des formats 500 g et 200 g.
- [ ] Confirmer les zones de livraison, frais, délais et politique de retour.
- [ ] Obtenir les fiches techniques correspondant au lot réellement importé/vendu.
- [ ] Confirmer la dénomination réglementaire du produit sur le marché ivoirien.
- [ ] Confirmer les affirmations autorisées sur l'indice glycémique.
- [ ] Obtenir les logos officiels VD Pharma / Vert Distribution et Diabliss en fichiers propres.
- [ ] Obtenir les photos nettes de la face arrière de la boîte 200 g et des faces latérales des deux produits.

**Livrable :** fiche de validation métier signée.

### Phase 1 — UX / UI et contenu

- [ ] Valider la palette et les polices.
- [ ] Valider les maquettes desktop, tablette et mobile.
- [ ] Valider l'arborescence.
- [ ] Valider le wording et les avertissements.
- [ ] Valider le parcours WhatsApp.
- [ ] Préparer les textes SEO et les métadonnées.

**Livrable :** maquettes approuvées et contenu relu.

### Phase 2 — Initialisation du dépôt

- [ ] Créer le dépôt Git.
- [ ] Installer Laravel 13 et PHP compatible.
- [ ] Configurer `.env` local.
- [ ] Configurer MySQL/MariaDB.
- [ ] Installer Filament et Livewire compatibles.
- [ ] Installer et compiler Tailwind via Vite.
- [ ] Configurer Pint, tests et GitHub Actions.
- [ ] Créer les environnements `local`, `staging`, `production`.

### Phase 3 — Base de données et administration

- [ ] Créer les migrations.
- [ ] Créer les modèles et relations.
- [ ] Créer les seeders pour les deux produits.
- [ ] Construire les ressources Filament.
- [ ] Mettre en place les rôles administrateur/éditeur.
- [ ] Ajouter la gestion des images avec validation MIME, taille et dimensions.
- [ ] Mettre en place l'historique de modification des prix et contenus.

### Phase 4 — Front public

- [ ] Construire le layout global.
- [ ] Construire l'en-tête responsive et la navigation mobile.
- [ ] Construire la page d'accueil.
- [ ] Construire le catalogue.
- [ ] Construire les deux fiches produit.
- [ ] Construire la composition et l'utilisation.
- [ ] Construire à propos et contact.
- [ ] Construire FAQ et pages légales.
- [ ] Brancher les boutons WhatsApp avec message prérempli.
- [ ] Ajouter les états « prix à confirmer » et « indisponible ».

### Phase 5 — Photographies et assets

- [ ] Conserver les photos d'emballage originales.
- [ ] Retoucher uniquement le détourage, la lumière ou le cadrage sans changer les textes/labels.
- [ ] Produire les visuels culinaires et photos de contexte.
- [ ] Générer des versions WebP/AVIF.
- [ ] Renseigner les textes alternatifs.
- [ ] Générer favicon et partage Open Graph avec assets autorisés.
- [ ] Ne pas publier une image IA comme photo documentaire du packaging.

### Phase 6 — Modélisation 3D

**Pour le 500 g :**
- [ ] Prendre les mesures du sachet fermé et rempli : largeur, hauteur, épaisseur, soufflet, zone de soudure, zip.
- [ ] Photographier face avant, arrière, profil gauche/droit, dessus et dessous avec appareil parallèle au produit.
- [ ] Redresser les photos de face avant/arrière.
- [ ] Créer une forme souple (pouch) avec subdivision contrôlée.
- [ ] Déplier les UV et appliquer les textures réelles.
- [ ] Ajouter un matériau plastique semi-mat et les plis légers.
- [ ] Vérifier le rendu face avant/arrière contre l'emballage réel.

**Pour le 200 g :**
- [ ] Mesurer largeur, hauteur, profondeur, épaisseur carton, rabats et pliages.
- [ ] Photographier toutes les faces.
- [ ] Créer la boîte avec arêtes légèrement biseautées.
- [ ] Créer les UV des 6 faces.
- [ ] Appliquer les textures réelles du carton.
- [ ] Modéliser un sachet individuel séparément si nécessaire.
- [ ] Ne pas inventer la face arrière ; attendre la photo du vrai emballage.

**Export et intégration :**
- [ ] Exporter chaque produit en GLB.
- [ ] Optimiser géométrie, textures, compression et poids.
- [ ] Ajouter une prévisualisation statique de secours.
- [ ] Charger Three.js uniquement lorsqu'un visiteur ouvre le viewer.
- [ ] Ajouter rotation, zoom et bouton de retour à la vue initiale.
- [ ] Détecter `prefers-reduced-motion` et désactiver les mouvements automatiques.
- [ ] Ne pas imposer le rendu 3D sur les téléphones bas de gamme.

### Phase 7 — SEO et performance

- [ ] URLs propres, titre et description uniques pour chaque page.
- [ ] Balises canonical et Open Graph.
- [ ] Sitemap XML et robots.txt.
- [ ] Données structurées Organization et Product sans prix ou avis inventés.
- [ ] Optimiser LCP, CLS et INP.
- [ ] Images responsive `srcset`, dimensionnement explicite et lazy-loading hors écran.
- [ ] Mise en cache, minification et compression.
- [ ] Éviter de charger la scène 3D sur la page d'accueil sans interaction.

### Phase 8 — Sécurité, confidentialité et conformité

- [ ] HTTPS obligatoire.
- [ ] Secrets uniquement dans `.env`, jamais dans Git.
- [ ] CSRF, validation serveur et protection XSS.
- [ ] Limitation de fréquence pour formulaires et endpoints.
- [ ] Captcha seulement si les spams le justifient.
- [ ] Permissions minimales pour les comptes administrateurs.
- [ ] Authentification forte pour les administrateurs.
- [ ] Sauvegardes automatiques de la base et des médias.
- [ ] Politique de conservation des demandes.
- [ ] Consentement distinct pour les communications marketing.
- [ ] Politique de confidentialité conforme aux exigences applicables en Côte d'Ivoire, notamment la loi n° 2013-450 du 19 juin 2013 sur les données personnelles.
- [ ] Valider la conformité des contenus, de l'étiquetage et des allégations alimentaires auprès des interlocuteurs compétents.

### Phase 9 — Tests

- [ ] Tests unitaires des modèles et règles de prix.
- [ ] Tests Feature des pages publiques.
- [ ] Tests des boutons WhatsApp et téléphone.
- [ ] Tests de formulaires et de validation.
- [ ] Tests d'accès aux ressources Filament.
- [ ] Tests multi-navigateurs.
- [ ] Tests sur iPhone/Android réels.
- [ ] Vérifier aucune barre de défilement horizontale.
- [ ] Vérifier tailles de cibles tactiles et contrastes.
- [ ] Vérifier fallback du visualiseur 3D.
- [ ] Faire relire les prix, contacts, ingrédients et avertissements.

### Phase 10 — Mise en production

- [ ] Choisir et configurer l'hébergement.
- [ ] Configurer DNS et certificat SSL.
- [ ] Déployer la version de staging.
- [ ] Tester formulaire, e-mail, WhatsApp et analytics.
- [ ] Configurer sauvegardes hors serveur.
- [ ] Configurer logs et supervision.
- [ ] Déployer la version de production.
- [ ] Tester le site depuis un téléphone avec réseau mobile.
- [ ] Soumettre le sitemap aux moteurs de recherche.
- [ ] Remettre les accès et une courte documentation à Vert Distribution.

### Phase 11 — Maintenance

- Mise à jour régulière des dépendances.
- Contrôle des sauvegardes.
- Révision des informations produits et tarifs à chaque changement de lot.
- Suivi des demandes WhatsApp.
- Contrôle des performances et erreurs serveur.
- Révision des contenus de santé et de nutrition avant chaque campagne publicitaire.

---

## 11. Performance mobile et accessibilité

Approche mobile-first :

- navigation mobile simple avec menu replié ;
- bouton WhatsApp visible sans gêner le contenu ;
- images adaptées à la largeur réelle de l'écran ;
- typographie fluide et lisible ;
- boutons et zones tactiles d'au moins 44 × 44 px comme cible de conception ;
- contrastes suffisants ;
- textes alternatifs pour les images utiles ;
- navigation clavier et focus visible ;
- respect de `prefers-reduced-motion` ;
- scènes 3D facultatives et chargées à la demande.

Cible de qualité : WCAG 2.2 niveau AA pour les éléments essentiels, sous réserve d'un audit réel.

---

## 12. Maquette livrée dans ce kit

Le fichier `prototype.html` est une maquette statique navigable ; il ne contient pas de backend, de panier ni de base de données.

Pages simulées :
- Accueil ;
- Catalogue ;
- Fiche Diabliss 500 g ;
- Fiche Diabliss 200 g ;
- Composition ;
- Utilisation ;
- À propos ;
- Contact ;
- Mentions et précautions.

Les images originales transmises sont dans `assets/`. Les planches de vues produit sont dans `guides/`.

---

## 13. Définition du « prêt à publier »

Le site ne sera considéré prêt que si :

- les prix affichés ont été confirmés ;
- le numéro WhatsApp de commande est confirmé ;
- la formulation locale et les ingrédients de chaque format sont confirmés ;
- la fiche nutritionnelle du lot vendu a été validée ;
- les affirmations relatives à l'indice glycémique disposent d'une preuve applicable au produit commercialisé ;
- les photos manquantes du 200 g sont reçues ;
- le logo officiel est intégré ;
- les mentions et la politique de confidentialité sont validées ;
- les parcours mobile, contact et commande ont été testés.

---

## 14. Sources et références techniques

### Produit et marque

- Diabliss Europe (site communiqué) : https://www.diabliss.eu/en
- Diabliss — fiche officielle fabricant, version consultée en décembre 2026 : https://diabliss.in/factsheet/
- Diabliss — détails produit : https://diabliss.in/low-glycemic-index-foods/
- Diabliss — produit Low GI Herbal Sugar : https://diabliss.in/products/low-gi-herbal-sugar/
- Les photos originales d'emballage fournies par Vert Distribution constituent la référence de la version locale photographiée. Elles priment sur les visuels publicitaires pour retranscrire ce qui est réellement imprimé.

### Références techniques

- Laravel 13 — versions PHP et politique de support : https://laravel.com/docs/releases
- Three.js — documentation WebGLRenderer : https://threejs.org/docs/pages/WebGLRenderer.html
- W3C — Web Content Accessibility Guidelines 2.2 : https://www.w3.org/TR/WCAG22/
- ANSSI Côte d'Ivoire — textes nationaux, dont la loi n° 2013-450 sur les données personnelles : https://anssi.gouv.ci/reglementations/textes-nationaux/lois/

### Skills GitHub consultés

- Web 3D integration patterns : https://github.com/freshtechbro/claudedesignskills/blob/main/.claude/skills/web3d-integration-patterns/SKILL.md
- Responsive design : https://github.com/roshankodi/agent-skills/blob/main/skills/responsive-design/SKILL.md
- Canva Magic Studio Workbench : https://github.com/samuelmatus/canva-magic-studio-workbench
- Brand Skills : https://github.com/cofoundy/brand-skills
- Lenny Product Skills : https://github.com/RefoundAI/lenny-skills

Les références de skills servent de documentation d'implémentation et de méthode ; elles ne remplacent ni la validation des informations produits ni un audit juridique ou technique.
