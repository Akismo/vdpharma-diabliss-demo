# Guide de prise de vues et de modélisation 3D — Diabliss

## Objectif

Obtenir des modèles 3D crédibles et fidèles aux emballages réellement vendus. Les planches de vues fournies servent de guide de cadrage, pas de relevé dimensionnel. Les vues annotées « schéma » ou « perspective indicative » ne doivent pas être utilisées comme véritables textures.

## 1. Prise de vues à réaliser

Photographier l'emballage sur fond gris clair ou blanc mat, sans main, sans reflet direct et sans perspective grand-angle. Garder le produit au même endroit, l'objectif à distance constante et l'appareil parallèle à la face photographiée.

Vues minimales pour chaque format :

1. face avant parfaitement de face ;
2. face arrière parfaitement de face ;
3. profil gauche ;
4. profil droit ;
5. vue du dessus ;
6. vue du dessous ;
7. trois-quarts avant gauche ;
8. trois-quarts arrière droit.

Réglages conseillés :
- focale équivalente 50–85 mm ;
- trépied, mise au point fixe ;
- lumière diffuse des deux côtés ;
- balance des blancs fixe ;
- résolution native élevée ;
- conserver une copie non retouchée de chaque photo.

Placer une règle ou un réglet à côté du produit pour documenter l'échelle, puis refaire les photos sans règle pour les textures finales.

## 2. Mesures physiques à relever

Ne pas déduire les dimensions du sachet à partir de la seule photo.

### Sachet 500 g

- largeur du corps ;
- hauteur totale ;
- hauteur du zip et de la soudure ;
- largeur de la zone scellée ;
- profondeur du soufflet inférieur ;
- épaisseur du sachet rempli à plusieurs niveaux ;
- position de l'encoche d'ouverture ;
- rayon des coins et plis latéraux.

Mesurer le sachet rempli comme il sera photographié sur le site ; la forme peut changer selon le niveau de remplissage.

### Boîte 200 g

- largeur, hauteur et profondeur de la boîte ;
- épaisseur du carton ;
- largeur des rabats ;
- lignes de pliage ;
- bords collés ;
- position des sachets individuels si ceux-ci doivent être modélisés séparément.

Il manque une photo réelle de la face arrière de la boîte 200 g dans le dossier actuel. Ne pas recréer son texte ou ses informations nutritionnelles.

## 3. Modélisation du sachet 500 g dans Blender

1. Commencer par une silhouette simple en vue latérale et frontale.
2. Créer une grille peu dense, suffisamment segmentée verticalement et horizontalement pour permettre un léger bombé.
3. Utiliser proportional editing ou un lattice pour donner au sac une forme souple et légèrement gonflée.
4. Ajouter une faible épaisseur avec Solidify.
5. Modéliser le zip et les soudures sans exagérer leur relief.
6. Déplier les UV du panneau avant et du panneau arrière.
7. Appliquer les photos corrigées en perspective comme textures avant/arrière.
8. Ajouter quelques plis très subtils uniquement là où ils existent réellement.
9. Contrôler la silhouette en vues orthographiques et à l'échelle mesurée.

Matériau indicatif : plastique laminé semi-mat ; roughness à ajuster à partir de l'emballage réel. Éviter les reflets miroir qui rendent le texte illisible.

## 4. Modélisation de la boîte 200 g

1. Créer un volume de parallélépipède aux dimensions réellement mesurées.
2. Ajouter un bevel très léger sur les arêtes.
3. Déplier les UV des six faces.
4. Placer le vrai visuel avant sur la face avant.
5. Attendre la vraie photo arrière avant de finaliser la texture arrière.
6. Reproduire les plis et rabats uniquement si visibles sur le conditionnement.
7. Modéliser un sachet individuel distinct si le site doit montrer l'ouverture de la boîte.

Le dos neutre dans la planche actuelle est seulement un emplacement de texture à compléter.

## 5. Textures et export

- Travailler en haute résolution lors du dépliage UV.
- Corriger la perspective des photos avant de les utiliser.
- Supprimer les reflets, mains et arrière-plans des textures, sans modifier les textes imprimés.
- Garder les textures du produit et les lumières de scène séparées.
- Exporter en GLB.
- Tester le GLB dans un visualiseur indépendant avant intégration web.
- Garder une version source `.blend` et les textures non compressées.

## 6. Intégration web

- Utiliser Three.js uniquement sur les pages qui ont un viewer 3D.
- Charger le GLB après une action utilisateur ou lorsque le viewer approche de l'écran.
- Montrer immédiatement la photo produit en attendant le chargement.
- Contrôles : rotation, zoom raisonnable, réinitialisation.
- Désactiver les animations automatiques si `prefers-reduced-motion` est activé.
- Limiter les textures et la complexité géométrique pour les téléphones.
- Prévoir un fallback image si WebGL n'est pas disponible ou si le chargement échoue.

## 7. Contrôle qualité

Le modèle n'est validé que si :
- le ratio de l'emballage correspond au produit physique ;
- le logo et les inscriptions sont fidèles ;
- les faces avant et arrière sont les bonnes ;
- la perspective du viewer n'étire pas le packaging ;
- le modèle reste lisible à l'écran d'un téléphone ;
- le dos de la boîte 200 g utilise la bonne photo de l'emballage.

## 8. Sources visuelles reçues

- `assets/diabliss-500g-front-original.webp` — photo avant isolée du sachet.
- `assets/diabliss-500g-rear-original.webp` — photo réelle du dos du sachet 500 g, à redresser.
- `assets/diabliss-200g-original-composition.webp` — boîte 200 g et sachets individuels sur une composition.
- `guides/angles-diabliss-500g.png` — planche de vues du sachet 500 g.
- `guides/angles-diabliss-200g.png` — planche de vues de la boîte 200 g.

Les planches de vues produites par génération d'image sont des références visuelles de forme. Les photographies originales restent la source d'autorité pour les textures et informations imprimées.
