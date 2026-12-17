<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'VD Pharma', 'type' => 'text', 'group' => 'identite', 'label' => 'Nom du site', 'hint' => 'Affiché dans l’en-tête, le pied de page et les e-mails.'],
            ['key' => 'legal_name', 'value' => 'Vert Distribution SARL.U', 'type' => 'text', 'group' => 'identite', 'label' => 'Raison sociale', 'hint' => 'Nom légal de la société.'],
            ['key' => 'address', 'value' => 'Cocody Riviera Attoban, Abidjan, Côte d’Ivoire', 'type' => 'text', 'group' => 'identite', 'label' => 'Adresse', 'hint' => 'Adresse affichée sur le site.'],
            ['key' => 'order_phone', 'value' => '+225 07 77 05 70 15', 'type' => 'tel', 'group' => 'contact', 'label' => 'Téléphone commandes', 'hint' => 'Numéro de téléphone pour les commandes.'],
            ['key' => 'contact_phone', 'value' => '+225 07 99 10 76 43', 'type' => 'tel', 'group' => 'contact', 'label' => 'Téléphone accueil', 'hint' => 'Numéro général.'],
            ['key' => 'email', 'value' => 'vertdistributionsarl@gmail.com', 'type' => 'email', 'group' => 'contact', 'label' => 'E-mail de contact'],
            ['key' => 'hours', 'value' => 'Lundi – samedi, 8 h – 18 h', 'type' => 'text', 'group' => 'contact', 'label' => 'Horaires', 'hint' => 'À confirmer avec la société.'],
            ['key' => 'whatsapp_order_number', 'value' => '2250777057015', 'type' => 'text', 'group' => 'contact', 'label' => 'Numéro WhatsApp (format international)', 'hint' => 'Chiffres uniquement, sans + ni espaces. Utilisé pour le contact WhatsApp proposé uniquement après un paiement validé.'],
            ['key' => 'delivery_zones', 'value' => 'Abidjan et environs', 'type' => 'text', 'group' => 'livraison', 'label' => 'Zones de livraison', 'hint' => 'Communiqué avant la commande.'],
            ['key' => 'delivery_note', 'value' => 'Frais et délais confirmés par téléphone ou e-mail avant toute expédition.', 'type' => 'text', 'group' => 'livraison', 'label' => 'Note livraison'],
            ['key' => 'product_warning', 'value' => 'Diabliss est un produit alimentaire et ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.', 'type' => 'textarea', 'group' => 'contenu', 'label' => 'Avertissement produit', 'hint' => 'Affiché sur toutes les pages produit et dans le pied de page.'],
            ['key' => 'meta_default_title', 'value' => 'VD Pharma — Diabliss à Abidjan | Vert Distribution SARL.U', 'type' => 'text', 'group' => 'seo', 'label' => 'Titre SEO par défaut'],
            ['key' => 'meta_default_description', 'value' => 'Diabliss, sucre de canne aux extraits de plantes, distribué à Abidjan par Vert Distribution SARL.U. Formats 500 g et 200 g, paiement en ligne sécurisé via SasPay.', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Description SEO par défaut'],
            ['key' => 'announcement', 'value' => 'Diabliss est un produit alimentaire et ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.', 'type' => 'textarea', 'group' => 'contenu', 'label' => 'Bandeau d’information'],
            ['key' => 'logo_path', 'value' => null, 'type' => 'image', 'group' => 'identite', 'label' => 'Logo (facultatif)', 'hint' => 'Le logo officiel de Vert Distribution n’a pas été fourni. Le site utilise un monogramme provisoire.'],
            ['key' => 'facebook_url', 'value' => null, 'type' => 'url', 'group' => 'reseaux', 'label' => 'Page Facebook', 'hint' => 'Laisser vide tant que l’adresse n’est pas confirmée.'],
            ['key' => 'instagram_url', 'value' => null, 'type' => 'url', 'group' => 'reseaux', 'label' => 'Compte Instagram', 'hint' => 'Laisser vide tant que l’adresse n’est pas confirmée.'],
            ['key' => 'tiktok_url', 'value' => null, 'type' => 'url', 'group' => 'reseaux', 'label' => 'Compte TikTok', 'hint' => 'Laisser vide tant que l’adresse n’est pas confirmée.'],
            ['key' => 'maintenance_message', 'value' => null, 'type' => 'textarea', 'group' => 'systeme', 'label' => 'Message de maintenance', 'hint' => 'Affiché si le mode maintenance est activé.', 'is_public' => false],
            ['key' => 'admin_notification_email', 'value' => 'vertdistributionsarl@gmail.com', 'type' => 'email', 'group' => 'systeme', 'label' => 'E-mail de notification des commandes', 'hint' => 'Reçoit une copie des demandes envoyées depuis le site.', 'is_public' => false],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting + ['is_public' => true]
            );
        }
    }
}
