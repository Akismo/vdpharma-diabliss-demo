# Médias immersifs générés par IA (Google Flow)

> Projet Google Flow utilisé : <https://flow.google.com/project/5167ffa0-37f2-4a69-a4fb-dd5928543396> (compte Google du demandeur, 15–16 décembre 2026).
>
> **Transparence (document interne)** : tous les médias de ce dossier sont des **illustrations générées par IA** (personnes fictives). L’emballage s’inspire des photos réelles fournies, mais certaines mentions peuvent différer légèrement de l’étiquette physique. Ils ne doivent jamais être présentés comme des témoignages, des photos de clients réels, des certifications ou des allégations nutritionnelles / de santé.
>
> **Mise à jour du 16/12/2026** : à la demande du client, **tous les surtitrages, badges, légendes et notices « IA » ont été retirés de l’interface publique** (accueil et fiches produit). Les médias restent des contenus générés par IA ; cette information est conservée dans la documentation interne et doit être portée à la connaissance de la société pour validation (`docs/A_CONFIRMER.md` § 8).

## 1. Ce qui a été généré

### Vidéos (Veo 3.1 Lite, 8 s, 720p, 24 i/s, sans audio)

| Fichier public (`public/media/flow/videos/`) | Format | Poids | Contenu | Utilisation sur le site |
| --- | --- | --- | --- | --- |
| `diabliss-500g-packshot-3d.mp4` | 1280×720 (16:9) | 1,9 Mo | Sachet Diabliss 500 g sur podium en pierre, épices et grenade, travelling orbital + particules dorées | Accueil « Diabliss en mouvement » + fiche 500 g |
| `diabliss-200g-packshot-3d.mp4` | 1280×720 (16:9) | 1,8 Mo | Boîte Diabliss 200 g et sachets de 5 g sur podium, épices, grenade et menthe, travelling + particules dorées | Accueil « Diabliss en mouvement » + fiche 200 g |
| `lifestyle-woman-breakfast.mp4` | 720×900 (4:5) | 0,7 Mo | Femme ivoirienne préparant son thé avec Diabliss 500 g dans une cuisine lumineuse | Accueil « Diabliss au quotidien » |
| `lifestyle-senior-couple-tea.mp4` | 1280×720 (16:9) | 1,4 Mo | Couple de seniors ivoiriens partageant le thé sur une véranda avec Diabliss 500 g | Accueil « À tout âge » (seule vidéo en lecture automatique) |
| `lifestyle-senior-grandmother-grandson.mp4` | 720×900 (4:5) | 1,3 Mo | Grand-mère et petit-fils préparant leur bouillie avec les sachets Diabliss 200 g | Accueil « Avec les petits-enfants » |

Les deux vidéos verticales ont été générées en 9:16 avec des bandes noires ; elles ont été **recadrées en 4:5** (zone utile 720×900, y = 190) pour supprimer ces bandes.

### Affiches (posters) et images d’ambiance

- `public/media/flow/posters/*.webp` : image d’affiche extraite à 1 s de chaque vidéo (utilisée avant lecture / en poster).
- `public/media/flow/images/*.webp` : 13 visuels générés avec **Nano Banana 3** (0 crédit) — packshots 500 g et 200 g en deux variantes, femme au petit-déjeuner (2), famille sur la terrasse (2), pause café au bureau (2), macro cuillère (1), couple de seniors sur la véranda (1), grand-mère et petit-fils (1). Variantes responsives `-480.webp` et `-800.webp` générées pour le web.
- `source-media/flow/videos/*.mp4` et `source-media/flow/images/*.webp` : **originaux non compressés** (hors racine web `public/`), conservés pour régénérer ou re-encoder.

### Cible et représentations

Les visuels couvrent la cible visée par le produit : femme active au petit-déjeuner, famille ivoirienne sur une terrasse, jeune professionnelle au bureau, **couple de seniors** et **grand-mère avec son petit-fils** (3ᵉ âge et transmission intergénérationnelle). Aucun visuel ne montre de professionnel de santé, de blouse blanche ou de promesse médicale.

### Crédits Google Flow

- Compte sans abonnement : **50 crédits par jour** (renouvelés 24 h après la première génération, non reportés).
- Dépensés : 5 vidéos Veo 3.1 Lite × 10 crédits = **50 crédits** (les images Nano Banana 3 sont gratuites).
- Pour générer d’autres variantes, attendre le renouvellement ou utiliser un autre compte / forfait.

## 2. Intégration dans le site

- **Configuration** : `config/vdpharma_media.php` (listes des vidéos, posters, images, légendes, textes alternatifs et notice IA).
- **Composants Blade** :
  - `resources/views/components/flow-video.blade.php` (`<x-flow-video>`) — lecteur MP4, poster, contrôles natifs ; option `autoplay` avec bouton lecture/pause ; aucun surtitrage, badge ni légende.
  - `resources/views/components/flow-image.blade.php` (`<x-flow-image>`) — image responsive `srcset` 480/800, `loading="lazy"`, sans surtitrage ni badge.
- **Pages** :
  - Accueil : sections **« Diabliss en mouvement »** (les deux aperçus 3D) et **« Diabliss au quotidien »** (vidéo senior en lecture automatique, deux vidéos portrait avec titres et textes éditoriaux, galerie 2 larges + 3 portraits, avertissement produit). Aucune mention « IA » visible.
  - Fiches `/produits/diabliss-500g` et `/produits/diabliss-200g` : section **« … en mouvement »** avec la vidéo 3D du format et trois scènes du quotidien correspondantes, sans badge ni notice.
- **Styles** : `resources/css/app.css` (bloc « Médias immersifs (Google Flow / IA) »).
- **Comportement JS** (`resources/js/app.js`) :
  - les vidéos « cliquer pour lire » utilisent les contrôles natifs, `preload="none"`, mutées par défaut ;
  - seule la vidéo senior de l’accueil démarre automatiquement (muette, en boucle) : bouton lecture/pause accessible, mise en pause hors écran (`IntersectionObserver`), respect de `prefers-reduced-motion` (aucune lecture automatique si l’utilisateur préfère réduire les animations) ;
  - une seule vidéo « cliquer pour lire » à la fois.
- **Accessibilité** : `aria-label` descriptif sur chaque vidéo, images avec `alt` descriptif et dimensions intrinsèques, contrastes élevés (textes sur fond bleu nuit), cible du bouton pause ≥ 24 px, aucune information portée par la couleur seule. Les textes alternatifs ne mentionnent pas « IA ».
- **Performance** : vidéos H.264 `-preset slow -crf 27 -movflags +faststart -an` (0,7 à 1,9 Mo), posters WebP 63–166 Ko, images 480/800 WebP 19–102 Ko, `preload="none"` pour les vidéos non automatiques, `loading="lazy"` pour les images. La vidéo senior en lecture automatique (1,4 Mo) ne se charge que lorsque la section approche du viewport.

## 3. Garde-fous éditoriaux et transparence

- **Interface publique** : à la demande du client (16/12/2026), plus aucun badge, surtitrage, `figcaption`, texte de légende, notice ni mention « IA » n’est affiché sur les médias (vérifié par test : `MediaImmersifTest`). Les médias sont présentés comme des visuels d’ambiance et des aperçus 3D, sans surtitrage.
- **Traçabilité interne** : l’origine des médias (générés par IA) reste documentée ici et dans `docs/A_CONFIRMER.md` § 8 ; la société doit valider leur utilisation et peut demander à rétablir une mention si elle le juge nécessaire.
- Les textes éditoriaux restent culinaires et factuels : rituels du matin, partage en famille, portion repère de 4 g, sachets de 5 g, format à emporter. **Aucune allégation santé** (« guérit », « prévient le diabète », « sans sucre », « remplace l’insuline », index glycémique, etc.) n’a été ajoutée ; un test automatisé vérifie l’absence de ces formulations.
- Aucun avis client, aucune certification, aucune donnée chiffrée inventée.
- Les personnes représentées sont fictives (générées par IA) ; ne pas les présenter comme des clients ou des témoins.
- L’emballage des visuels s’inspire des photos réelles mais reste une **reconstitution IA** : certaines petites mentions (langues, pictogrammes, mentions légales) peuvent différer. Les fiches produit continuent d’afficher uniquement les photos réelles pour l’étiquetage et les valeurs nutritionnelles.

## 4. Modifier, remplacer ou retirer

- Remplacer un fichier en conservant le même nom dans `public/media/flow/videos/` et `posters/` (ou modifier `config/vdpharma_media.php`).
- Pour retirer une section : supprimer le bloc correspondant dans `resources/views/pages/home.blade.php` et/ou la section média dans `resources/views/pages/products/show.blade.php` ; les tests `tests/Feature/MediaImmersifTest.php` sont à ajuster en conséquence.
- Pour régénérer des médias : utiliser le projet Google Flow (lien en tête de document) ; respecter la charte mémoire enregistrée dans le projet (emballage fidèle, aucune allégation santé, personnes fictives) ; recompresser avec ffmpeg (`libx264`, `-crf 27`, `-an`, `+faststart`) et recadrer les vidéos verticales pour supprimer d’éventuelles bandes noires (`cropdetect`).

## 5. À valider avant mise en production

Voir `docs/A_CONFIRMER.md` § 8 : validation par Vert Distribution SARL.U de l’usage de visuels générés par IA (dont seniors) sans mention publique, de l’opportunité de rétablir une mention, de la fidélité des emballages reconstitués et des conditions d’utilisation commerciale des contenus Google Flow.
