# Audit des ressources — VD Pharma / Vert Distribution SARL.U

> Phase 1 — inventaire réalisé le 15 décembre 2026 avant toute écriture de code.
> Toutes les informations ci-dessous proviennent des fichiers du kit ou des emballages photographiés fournis.

## 1. Inventaire des fichiers reçus

| Fichier | Nature | Exploitation prévue |
|---|---|---|
| `README.md` | Note de cadrage du kit | Conservé comme source, remplacé par le README projet |
| `plan.md` | Plan fonctionnel et technique complet | Référence de périmètre |
| `brand-guidelines.md` | Direction artistique de travail | Base du design system |
| `modeling-guide-3d.md` | Méthode de prises de vues, mesures, UV, Three.js | Base du module 3D |
| `prototype.html` | Maquette statique multi-pages | Référence UX/UI à améliorer |
| `assets/diabliss-500g-front-original.webp` | **Photo réelle** — face avant du sachet 500 g | Visuel principal produit + texture 3D |
| `assets/diabliss-500g-rear-original.webp` | **Photo réelle** — dos du sachet 500 g, prise en main, légèrement inclinée | Source des données nutritionnelles + galerie (non utilisable telle quelle comme texture UV) |
| `assets/diabliss-200g-original-composition.webp` | **Photo réelle** — boîte 200 g + sachets individuels | Visuel principal produit 200 g |
| `assets/diabliss-ingredients-original.webp` | **Photo réelle** — pack + ingrédients (grenade, citron, curcuma, gingembre, fenugrec, cannelle, poivre) | Section composition, hero secondaire |
| `guides/angles-diabliss-500g.png` | Planche de vues, partiellement générée | Référence de silhouette uniquement |
| `guides/angles-diabliss-200g.png` | Planche de vues, partiellement générée | Référence de silhouette uniquement |
| `guides/direction-artistique.png` | Palette, typographie, piste de logotype | Design system |
| `mockups/maquettes-pages-apercu.png` | Aperçu desktop 4 pages | Référence de mise en page |
| `mockups/maquette-mobile.png` | Aperçu mobile-first | Référence de mise en page |

## 2. Faits vérifiés sur l'emballage 500 g (photo du dos lisible)

- Dénomination imprimée : **Diabliss — Le bien-être pour tous — Sucre de Canne / Cane Sugar**.
- Poids net : **500 g**.
- Ingrédients imprimés : **sucre de canne, fenugrec, cannelle, poivre noir, groseille indienne (amla), curcuma, grenade, gingembre**.
- Mention « 100 % d'ingrédients naturels ».
- Valeurs nutritionnelles moyennes, **pour 100 g / pour 1 portion de 4 g** :
  - Énergie : 1 570 kJ (375 kcal) / 63 kJ (15 kcal)
  - Matières grasses : 0 g / 0 g — dont acides gras saturés : 0 g / 0 g
  - Glucides : 100 g / 4 g — dont sucres : 100 g / 4 g
  - Protéines : 0 g / 0 g — Sel : 0 g / 0 g
  - Vitamine D, calcium, fer, potassium : 0
- Nombre de portions indiqué : **125** ; portion : **1 cuillère à café (4 g)**.
- Origine imprimée : **Produit de l'Inde**.
- Code-barres : **8 908003 545707**.
- Distributeur européen imprimé : Vedaworld Nutrisanté, ZI Chanoux, Neuilly-sur-Marne (France) — information fabricant, non distributeur ivoirien.
- Conservation : à température ambiante, à l'abri de l'humidité.

## 3. Informations du 200 g

- Poids net : **200 g**.
- Présentation imprimée sur le visuel : **40 × 5 g sachets**.
- Visuel : boîte bleue + sachets individuels.
- **La face arrière de la boîte n'a pas été fournie** : aucune valeur nutritionnelle ni ingrédient propre au 200 g n'est donc affiché comme certain. La fiche indique la source et renvoie à l'emballage.

## 4. Éléments absents / à confirmer (bloquants de publication, non bloquants de développement)

1. Logo officiel Vert Distribution (aucun fichier fourni) → emplacement provisoire balisé.
2. Prix actuels (visuels mentionnent 13 500 et 7 500 F CFA, non confirmés) → champ prix nullable + statut « à confirmer ».
3. Numéro WhatsApp de commande (deux numéros circulent) → paramétrable, valeur du brief retenue.
4. Zones, frais et délais de livraison.
5. Photos des faces latérales/arrière du 200 g, photos détourées du 500 g.
6. Mesures physiques réelles des deux emballages.
7. Fiche technique du lot réellement importé ; allégations IG non reprises.
8. Mentions légales complètes (RCCM, capital, régime fiscal) non fournies.
9. Coordonnées GPS exactes de l'agence.

## 5. Risques identifiés et parades

| Risque | Parade mise en place |
|---|---|
| Allégations santé interdites (« zéro sucre », « guérit le diabète ») | Aucune de ces formulations dans le code, les seeders ou les vues ; avertissement obligatoire affiché sur toutes les pages produit et le footer ; note interne dans l'admin. |
| Confusion des formulations (7 plantes vs 16 extraits fabricant) | La fiche affiche la liste de l'emballage fourni, avec mention de source et de vérification du lot. Aucun IG chiffré. |
| Emballage IA présenté comme réel | Seules les 4 photos originales sont utilisées comme visuels produit ; les planches de vues ne sont pas publiées. |
| Prix non validés affichés comme définitifs | `price_status` + `price_amount` nullable → affichage « Prix à confirmer » + CTA WhatsApp. |
| Numéro WhatsApp erroné | Numéro stocké en base, modifiable via Filament, validé par test. |
| Dépendance Three.js sur mobile | Chargement à la demande (IntersectionObserver + clic), fallback image, détection WebGL et `prefers-reduced-motion`. |
| Modèle 3D non fidèle présenté comme produit réel | Le visualiseur n'apparaît que si un GLB **et** un statut de validation sont renseignés ; sinon image de secours et mention « aperçu 3D en préparation ». |

## 6. Environnement de développement constaté

- PHP 8.4.28 (extensions : pdo_mysql, pdo_sqlite, gd, intl, fileinfo, zip, mbstring, openssl, curl)
- Composer 2.8.12
- Node 26.1.0 / npm 11.13.0
- MySQL 8.4.8 (serveur local initialisé pour le développement)
- Git 2.54
- Laravel 13.47.0 disponible sur Packagist

## 7. Décisions d'architecture

- **Laravel 13** + **Blade** + **Livewire** (formulaire de contact et petit état interactif) + **Tailwind CSS 4** + **Vite**.
- **Filament 5** pour `/admin` (compatible Laravel 13).
- **spatie/laravel-permission** pour les rôles ; aucun identifiant pré-créé dans le code, création via commande artisan.
- **intervention/image** pour la conversion WebP et les miniatures à l'upload.
- **Three.js** chargé dynamiquement uniquement sur les fiches produit, en `import()` séparé.
- **Sitemap** généré par route (`/sitemap.xml`), `robots.txt` statique.
- **Pest** pour les tests, **Pint** pour le style, **GitHub Actions** fourni.
- Stockage média sur le disque `public` via `Storage::disk('public')`, avec URLs `asset('storage/...')` ; les 4 photos sources sont copiées dans `public/images/source/` pour rester disponibles même sans lien symbolique.
