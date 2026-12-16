# Guide éditorial et règles de contenu — VD Pharma

## Voix

Professionnelle, chaleureuse, factuelle. Vocabulaire alimentaire et commercial. Jamais de ton médical, jamais de promesse thérapeutique.

## Formulations autorisées (conformes à l'emballage fourni)

- « Sucre de canne associé à sept extraits de plantes, d'épices et de fruits. »
- « À utiliser dans les boissons chaudes et les préparations culinaires. »
- « Sachet refermable de 500 g ; boîte de 40 sachets de 5 g (200 g au total). »
- « Informations nutritionnelles reprises de l'emballage du format 500 g photographié. »
- « Produit de l'Inde — information imprimée sur l'emballage. »

## Formulations interdites (bloquées dans le code et dans l'admin)

Le site ne doit **jamais** afficher :

- « zéro sucre », « sans sucre », « sans calories », « 0 calorie » ;
- « guérit le diabète », « soigne le diabète », « prévient le diabète », « élimine le diabète » ;
- « remplace l'insuline », « agit comme l'insuline », « libère l'insuline » ;
- « sans effet secondaire », « sans danger pour tous les diabétiques » ;
- un indice glycémique chiffré (« IG < 44 », « IG 46,2 », etc.) ;
- des certifications, labels, avis, témoignages ou partenariats non documentés.

Un test automatisé (`ContentSafetyTest`) vérifie l'absence de ces chaînes dans les vues publiques et les seeders.

## Avertissement obligatoire

> Diabliss est un produit alimentaire contenant du sucre, des glucides et des calories. Il n'est pas un médicament et ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent tenir compte des glucides consommés et demander conseil à leur professionnel de santé.

Affiché : sous le hero, sur les deux fiches produit, sur `/utilisation`, sur `/composition`, et dans le footer de toutes les pages.

## Mentions de provenance

Toute valeur nutritionnelle affichée porte la mention : « Relevé sur l'emballage du format 500 g fourni — à vérifier sur le lot vendu. »
Toute information sur le 200 g non visible sur le visuel porte la mention « à confirmer sur l'emballage ».

## SEO — intentions de recherche visées

| Page | Intention | Titre cible |
|---|---|---|
| `/` | marque + distributeur | VD Pharma — Diabliss à Abidjan \| Vert Distribution |
| `/produits` | achat sucre de canne Abidjan | Diabliss 500 g et 200 g disponibles à Abidjan |
| `/produits/diabliss-500g` | produit précis | Diabliss Sucre de Canne 500 g — Abidjan |
| `/produits/diabliss-200g` | format boîte | Diabliss 200 g — 40 sachets de 5 g — Abidjan |
| `/composition` | ingrédients | Composition Diabliss : sucre de canne et 7 plantes |
| `/utilisation` | usages | Comment utiliser Diabliss : thé, café, pâtisserie |
| `/a-propos` | confiance | Vert Distribution SARL.U — distributeur à Abidjan |
| `/contact` | commande | Commander Diabliss à Abidjan — contact et WhatsApp |

Aucune donnée structurée `Product` avec prix ou avis tant que le prix n'est pas confirmé : le schéma n'est émis qu'avec disponibilité et marque, sans `offers` inventé.
