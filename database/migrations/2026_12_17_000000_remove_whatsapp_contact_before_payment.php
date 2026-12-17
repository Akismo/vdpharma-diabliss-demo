<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Le contact WhatsApp n'est proposé au client qu'après validation de son
 * paiement. Cette migration retire les invitations WhatsApp des contenus
 * déjà en base (FAQ, pages, réglages, méta-descriptions produits).
 * Les seeders ont été mis à jour pour les nouvelles installations.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $faqAnswers = [
            'Où acheter Diabliss à Abidjan ?' => 'Diabliss est distribué par Vert Distribution SARL.U à Abidjan. Vous pouvez régler votre commande en ligne sur la fiche produit lorsque le paiement en ligne est proposé, ou nous écrire via le formulaire de contact du site. Un conseiller confirme ensuite la disponibilité, le prix et les modalités de livraison.',
            'Quel est le prix de Diabliss ?' => 'Le prix est affiché sur la fiche produit lorsqu’il est confirmé ; sinon, il est communiqué par notre service commandes, par téléphone ou via le formulaire de contact. Il peut varier selon le format choisi et les conditions de livraison. Lorsque le prix est confirmé, un paiement en ligne via SasPay peut être proposé sur la fiche produit.',
            'Comment se passe une commande ?' => 'Vous réglez votre commande en ligne via SasPay sur la fiche produit lorsque l’option est proposée, ou vous nous écrivez via le formulaire de contact. Nous vous recontactons pour confirmer le produit, la quantité et les modalités de livraison. La commande n’est considérée comme confirmée qu’après cet échange avec un conseiller, même en cas de paiement en ligne.',
        ];

        foreach ($faqAnswers as $question => $answer) {
            DB::table('faqs')
                ->where('question', $question)
                ->update(['answer' => $answer, 'updated_at' => $now]);
        }

        $this->replaceInPage(
            'a-propos',
            'Chaque demande est traitée par un conseiller, par WhatsApp ou par téléphone,',
            'Chaque demande est traitée par un conseiller, par téléphone ou par e-mail,'
        );

        $this->replaceInPage(
            'conditions-generales-vente',
            'Une demande envoyée par WhatsApp ou par le formulaire est une demande de contact',
            'Une demande envoyée via le formulaire de contact est une demande de contact'
        );

        $productDescriptions = [
            'diabliss-500g' => 'Diabliss 500 g, sucre de canne aux extraits de plantes, distribué à Abidjan par Vert Distribution SARL.U. Composition, tableau nutritionnel et paiement en ligne sécurisé via SasPay.',
            'diabliss-200g' => 'Diabliss 200 g en boîte de 40 sachets de 5 g, distribué à Abidjan par Vert Distribution SARL.U. Paiement en ligne sécurisé via SasPay, prix confirmé avant livraison.',
        ];

        foreach ($productDescriptions as $slug => $description) {
            DB::table('products')
                ->where('slug', $slug)
                ->update(['meta_description' => $description, 'updated_at' => $now]);
        }

        $settings = [
            'delivery_note' => 'Frais et délais confirmés par téléphone ou e-mail avant toute expédition.',
            'meta_default_description' => 'Diabliss, sucre de canne aux extraits de plantes, distribué à Abidjan par Vert Distribution SARL.U. Formats 500 g et 200 g, paiement en ligne sécurisé via SasPay.',
        ];

        foreach ($settings as $key => $value) {
            DB::table('site_settings')
                ->where('key', $key)
                ->update(['value' => $value, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        // Contenu éditorial : pas de retour arrière automatique.
    }

    private function replaceInPage(string $slug, string $search, string $replace): void
    {
        $page = DB::table('pages')->where('slug', $slug)->first();

        if (! $page || ! is_string($page->body) || ! str_contains($page->body, $search)) {
            return;
        }

        DB::table('pages')->where('id', $page->id)->update([
            'body' => str_replace($search, $replace, $page->body),
            'updated_at' => now(),
        ]);
    }
};
