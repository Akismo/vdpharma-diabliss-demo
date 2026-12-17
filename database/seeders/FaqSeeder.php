<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Qu’est-ce que Diabliss ?',
                'answer' => 'Diabliss est un produit alimentaire à base de sucre de canne et d’extraits de plantes (fenugrec, cannelle, poivre noir, amla, curcuma, grenade, gingembre). Il est proposé en sachet de 500 g et en boîte de 40 sachets de 5 g.',
                'category' => 'general',
                'sort_order' => 1,
            ],
            [
                'question' => 'Diabliss est-il un médicament ?',
                'answer' => 'Non. Diabliss est un produit alimentaire. Il ne remplace pas un traitement médical et ne dispense pas d’un suivi par un professionnel de santé. Les personnes vivant avec un diabète doivent prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.',
                'category' => 'general',
                'sort_order' => 2,
            ],
            [
                'question' => 'Comment utiliser Diabliss ?',
                'answer' => 'Le sachet de 500 g indique une portion de 4 g, soit environ une cuillère à café. La boîte de 200 g contient 40 sachets de 5 g, chacun correspondant à une portion déjà dosée. Diabliss s’utilise comme un produit alimentaire, dans le cadre d’une alimentation variée et équilibrée.',
                'category' => 'utilisation',
                'sort_order' => 3,
            ],
            [
                'question' => 'Quelle quantité de glucides contient Diabliss ?',
                'answer' => 'D’après l’étiquette du sachet de 500 g, le produit contient 100 g de glucides pour 100 g, dont 100 g de sucres, soit 4 g de glucides pour une portion de 4 g. Ces valeurs sont importantes à prendre en compte si vous suivez votre apport en glucides.',
                'category' => 'utilisation',
                'sort_order' => 4,
            ],
            [
                'question' => 'Puis-je consommer Diabliss si je vis avec un diabète ?',
                'answer' => 'Diabliss contient du sucre : une portion de 4 g apporte 4 g de glucides. Si vous vivez avec un diabète, parlez-en avec votre professionnel de santé avant de l’intégrer à votre alimentation et tenez compte des glucides consommés. Diabliss ne remplace pas l’insuline ni aucun traitement.',
                'category' => 'utilisation',
                'sort_order' => 5,
            ],
            [
                'question' => 'Où acheter Diabliss à Abidjan ?',
                'answer' => 'Diabliss est distribué par Vert Distribution SARL.U à Abidjan. Vous pouvez régler votre commande en ligne sur la fiche produit lorsque le paiement en ligne est proposé, ou nous écrire via le formulaire de contact du site. Un conseiller confirme ensuite la disponibilité, le prix et les modalités de livraison.',
                'category' => 'commande',
                'sort_order' => 6,
            ],
            [
                'question' => 'Quel est le prix de Diabliss ?',
                'answer' => 'Le prix est affiché sur la fiche produit lorsqu’il est confirmé ; sinon, il est communiqué par notre service commandes, par téléphone ou via le formulaire de contact. Il peut varier selon le format choisi et les conditions de livraison. Lorsque le prix est confirmé, un paiement en ligne via SasPay peut être proposé sur la fiche produit.',
                'category' => 'commande',
                'sort_order' => 7,
            ],
            [
                'question' => 'Comment se passe une commande ?',
                'answer' => 'Vous réglez votre commande en ligne via SasPay sur la fiche produit lorsque l’option est proposée, ou vous nous écrivez via le formulaire de contact. Nous vous recontactons pour confirmer le produit, la quantité et les modalités de livraison. La commande n’est considérée comme confirmée qu’après cet échange avec un conseiller, même en cas de paiement en ligne.',
                'category' => 'commande',
                'sort_order' => 8,
            ],
            [
                'question' => 'Livrez-vous en dehors d’Abidjan ?',
                'answer' => 'Les livraisons sont organisées à Abidjan et dans les environs. Pour une autre localité, contactez-nous : nous vous indiquerons si une expédition est possible et à quelles conditions.',
                'category' => 'commande',
                'sort_order' => 9,
            ],
            [
                'question' => 'Quels sont les ingrédients de Diabliss ?',
                'answer' => 'La liste figurant sur l’emballage est : sucre de canne, fenugrec, cannelle, poivre noir, amla (groseille indienne), curcuma, grenade et gingembre. Le produit est fabriqué en Inde.',
                'category' => 'produit',
                'sort_order' => 10,
            ],
            [
                'question' => 'Combien de portions contient le sachet de 500 g ?',
                'answer' => 'Le sachet de 500 g indique environ 125 portions de 4 g. La boîte de 200 g contient 40 sachets individuels de 5 g.',
                'category' => 'produit',
                'sort_order' => 11,
            ],
            [
                'question' => 'Diabliss convient-il aux enfants ou aux femmes enceintes ?',
                'answer' => 'Nous ne disposons pas d’indication spécifique validée pour ces situations. Comme pour tout produit alimentaire, demandez l’avis d’un professionnel de santé avant consommation par un enfant, une femme enceinte ou allaitante, ou en cas de traitement en cours.',
                'category' => 'produit',
                'sort_order' => 12,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                $faq + ['is_published' => true]
            );
        }
    }
}
