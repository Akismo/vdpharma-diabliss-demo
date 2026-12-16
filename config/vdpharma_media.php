<?php

/*
|--------------------------------------------------------------------------
| Médias immersifs (vidéos et illustrations)
|--------------------------------------------------------------------------
| Fichiers publics dans public/media/flow/ ; originaux dans source-media/flow/.
| Les textes alternatifs (alt) restent descriptifs pour l'accessibilité ;
| aucune mention ni badge ne s'affiche sur les médias.
*/

return [
    'products' => [
        'diabliss-500g' => [
            'video' => [
                'slug' => 'diabliss-500g-packshot-3d',
                'ratio' => '16/9',
                'label' => 'Aperçu 3D du sachet Diabliss 500 g posé sur un podium en pierre, entouré de gingembre, cannelle, grenade et curcuma',
            ],
            'stills' => [
                [
                    'image' => 'lifestyle-woman-breakfast-b',
                    'ratio' => '4/5',
                    'alt' => 'Une femme ivoirienne verse une cuillère de Diabliss 500 g dans sa tasse de thé, dans une cuisine lumineuse',
                ],
                [
                    'image' => 'lifestyle-macro-spoon-a',
                    'ratio' => '4/5',
                    'alt' => 'Gros plan sur une cuillère de Diabliss 500 g au-dessus d’une tasse de thé fumant, sachet posé à côté',
                ],
                [
                    'image' => 'lifestyle-woman-breakfast-a',
                    'ratio' => '4/5',
                    'alt' => 'Une femme prépare son petit-déjeuner avec le sachet Diabliss 500 g et des fruits frais',
                ],
            ],
        ],
        'diabliss-200g' => [
            'video' => [
                'slug' => 'diabliss-200g-packshot-3d',
                'ratio' => '16/9',
                'label' => 'Aperçu 3D de la boîte Diabliss 200 g et de ses sachets de 5 g sur un podium en pierre, avec épices et grenade',
            ],
            'stills' => [
                [
                    'image' => 'lifestyle-office-break-a',
                    'ratio' => '4/5',
                    'alt' => 'Une jeune professionnelle verse un sachet Diabliss de 5 g dans son café au bureau, boîte Diabliss 200 g ouverte sur le bureau',
                ],
                [
                    'image' => 'lifestyle-office-break-b',
                    'ratio' => '4/5',
                    'alt' => 'Une jeune professionnelle ouvre un sachet Diabliss de 5 g à côté de la boîte de 200 g et de son ordinateur portable',
                ],
                [
                    'image' => 'lifestyle-senior-grandmother-grandson',
                    'ratio' => '4/5',
                    'alt' => 'Une grand-mère et son petit-fils versent chacun un sachet Diabliss de 5 g dans leur bol de bouillie, boîte Diabliss 200 g sur la table',
                ],
            ],
        ],
    ],

    'home' => [
        // Section « Diabliss en mouvement » : les deux aperçus 3D.
        'product_videos' => ['diabliss-500g-packshot-3d', 'diabliss-200g-packshot-3d'],

        // Section « Diabliss au quotidien ».
        'feature_video' => [
            'slug' => 'lifestyle-senior-couple-tea',
            'ratio' => '16/9',
            'title' => 'Un thé partagé, à tout âge',
            'text' => 'Sur la véranda, un couple de seniors ivoiriens prend le temps de partager un thé préparé avec Diabliss 500 g. Un rituel simple, à transmettre en famille.',
            'label' => 'Un couple de seniors ivoiriens partage le thé sur une véranda avec le sachet Diabliss 500 g',
        ],

        'portrait_videos' => [
            [
                'slug' => 'lifestyle-woman-breakfast',
                'ratio' => '4/5',
                'title' => 'Le rituel du matin',
                'text' => 'Une cuillère de Diabliss 500 g dans le thé, au calme, avant de commencer la journée.',
                'label' => 'Une femme prépare son thé avec Diabliss 500 g dans une cuisine lumineuse',
            ],
            [
                'slug' => 'lifestyle-senior-grandmother-grandson',
                'ratio' => '4/5',
                'title' => 'Avec les petits-enfants',
                'text' => 'La grand-mère et son petit-fils préparent leur bouillie du matin avec les sachets Diabliss 200 g.',
                'label' => 'Une grand-mère et son petit-fils versent des sachets Diabliss dans leur bouillie',
            ],
        ],

        // Galerie d’ambiance : deux visuels larges (16:9) puis trois portraits (4:5).
        'stills_wide' => [
            [
                'image' => 'lifestyle-family-breakfast-a',
                'ratio' => '16/9',
                'alt' => 'Une famille ivoirienne prend son petit-déjeuner sur une terrasse ensoleillée avec la boîte Diabliss 200 g et des sachets de 5 g',
            ],
            [
                'image' => 'lifestyle-family-breakfast-b',
                'ratio' => '16/9',
                'alt' => 'Une famille ivoirienne partage fruits frais et boissons chaudes autour de la boîte Diabliss 200 g',
            ],
        ],
        'stills_portrait' => [
            [
                'image' => 'lifestyle-office-break-a',
                'ratio' => '4/5',
                'alt' => 'Une jeune professionnelle verse un sachet Diabliss de 5 g dans son café au bureau',
            ],
            [
                'image' => 'lifestyle-macro-spoon-a',
                'ratio' => '4/5',
                'alt' => 'Gros plan sur une cuillère de Diabliss au-dessus d’une tasse de thé fumant avec le sachet 500 g à côté',
            ],
            [
                'image' => 'lifestyle-woman-breakfast-a',
                'ratio' => '4/5',
                'alt' => 'Une femme prépare son petit-déjeuner avec Diabliss 500 g, des fruits frais et un bol de bouillie',
            ],
        ],
    ],
];
