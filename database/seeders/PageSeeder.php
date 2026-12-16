<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'a-propos',
                'title' => 'À propos de Vert Distribution',
                'subtitle' => 'Distributeur de Diabliss à Abidjan',
                'template' => 'about',
                'meta_title' => 'À propos — Vert Distribution SARL.U, distributeur Diabliss à Abidjan',
                'meta_description' => 'Vert Distribution SARL.U distribue Diabliss à Abidjan depuis Cocody Riviera Attoban. Découvrez notre approche du conseil et de la distribution de produits alimentaires.',
                'body' => <<<'HTML'
<p>Vert Distribution SARL.U est une société de distribution basée à Cocody Riviera Attoban, à Abidjan. Nous assurons la distribution de Diabliss en Côte d’Ivoire et accompagnons les personnes qui souhaitent découvrir ce produit alimentaire.</p>

<h2>Une distribution de proximité</h2>
<p>Notre rôle est simple : rendre Diabliss disponible à Abidjan, informer clairement sur ce que contient le produit et répondre aux questions avant l’achat. Chaque demande est traitée par un conseiller, par WhatsApp ou par téléphone, afin de confirmer la disponibilité, le prix et les modalités de livraison.</p>

<h2>Une communication factuelle</h2>
<p>Nous publions uniquement les informations vérifiées sur les emballages fournis : composition, poids net, valeurs nutritionnelles du format 500 g et provenance. Lorsqu’une information n’est pas disponible, nous l’indiquons plutôt que de la compléter par une estimation.</p>
<p>Diabliss est un produit alimentaire. Il ne remplace pas un traitement médical et ne dispense pas d’une alimentation équilibrée. Les personnes vivant avec un diabète doivent prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.</p>

<h2>Nous contacter</h2>
<p>Pour une question sur un produit, une commande ou un partenariat de distribution, écrivez-nous à <a href="mailto:vertdistributionsarl@gmail.com">vertdistributionsarl@gmail.com</a> ou appelez le <a href="tel:+2250777057015">+225 07 77 05 70 15</a>.</p>
HTML,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'mentions-legales',
                'title' => 'Mentions légales',
                'subtitle' => 'Informations relatives à l’éditeur du site',
                'template' => 'legal',
                'meta_title' => 'Mentions légales | VD Pharma',
                'meta_description' => 'Mentions légales du site VD Pharma, édité par Vert Distribution SARL.U, Abidjan, Côte d’Ivoire.',
                'body' => <<<'HTML'
<h2>Éditeur du site</h2>
<p>Le site vdpharma.com est édité par <strong>Vert Distribution SARL.U</strong>, société de distribution établie à Cocody Riviera Attoban, Abidjan, Côte d’Ivoire.</p>
<ul>
<li>Téléphone commandes : <a href="tel:+2250777057015">+225 07 77 05 70 15</a></li>
<li>Téléphone accueil : <a href="tel:+2250799107643">+225 07 99 10 76 43</a></li>
<li>E-mail : <a href="mailto:vertdistributionsarl@gmail.com">vertdistributionsarl@gmail.com</a></li>
</ul>
<p><strong>Informations à compléter par la société avant mise en ligne :</strong> numéro RCCM, numéro de compte contribuable, capital social et nom du représentant légal. Ces mentions ne sont pas publiées tant qu’elles n’ont pas été communiquées.</p>

<h2>Directeur de la publication</h2>
<p>Le représentant légal de Vert Distribution SARL.U.</p>

<h2>Hébergement</h2>
<p>Les coordonnées de l’hébergeur du site seront ajoutées ici avant la mise en ligne effective. Elles doivent inclure la raison sociale, l’adresse et un contact de l’hébergeur.</p>

<h2>Propriété intellectuelle</h2>
<p>Les marques, logos et visuels des produits Diabliss appartiennent à leurs titulaires respectifs. Les textes et la mise en page du site sont produits par Vert Distribution SARL.U. Toute reproduction sans autorisation est interdite.</p>

<h2>Responsabilité</h2>
<p>Les informations publiées sur ce site sont fournies à titre indicatif et peuvent évoluer. Diabliss est un produit alimentaire et ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.</p>
HTML,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'politique-confidentialite',
                'title' => 'Politique de confidentialité',
                'subtitle' => 'Données personnelles collectées sur le site',
                'template' => 'legal',
                'meta_title' => 'Politique de confidentialité | VD Pharma',
                'meta_description' => 'Quelles données le site VD Pharma collecte, pourquoi, combien de temps et comment exercer vos droits.',
                'body' => <<<'HTML'
<h2>Données collectées</h2>
<p>Le site collecte uniquement les données que vous transmettez volontairement :</p>
<ul>
<li>formulaire de demande de commande : nom, numéro de téléphone, commune, quantité, message éventuel ;</li>
<li>demande de commande avec paiement en ligne : nom, numéro de téléphone, adresse e-mail, commune, quantité, message éventuel, date d’acceptation des conditions générales de vente, ainsi que les informations de paiement traitées par notre prestataire SasPay (montant, devise, réseau de paiement, numéro débité, identifiant et statut de la transaction) ;</li>
<li>formulaire de contact : nom, e-mail et/ou téléphone, objet, message ;</li>
<li>données techniques minimales : adresse IP sous forme hachée, nécessaire à la limitation des envois abusifs.</li>
</ul>

<h2>Finalités</h2>
<p>Ces données servent exclusivement à répondre à votre demande, organiser une livraison et assurer le suivi commercial associé. Elles ne sont ni vendues ni cédées à des tiers à des fins publicitaires.</p>

<h2>Base et durée de conservation</h2>
<p>Les demandes sont conservées le temps nécessaire au traitement, puis archivées pendant trois ans à compter du dernier contact, conformément aux usages de prospection commerciale. Vous pouvez demander leur suppression à tout moment.</p>

<h2>Destinataires</h2>
<p>Les données sont accessibles aux seuls collaborateurs de Vert Distribution SARL.U chargés du traitement des commandes et du service client.</p>
<p>Lorsque vous choisissez le paiement en ligne, les informations nécessaires au règlement (nom, adresse e-mail, numéro de téléphone, montant et libellé de la commande) sont transmises à notre prestataire d’encaissement SasPay, qui traite le paiement pour notre compte. Aucune donnée bancaire n’est collectée ni conservée sur ce site : la saisie s’effectue sur la page de paiement hébergée par SasPay.</p>

<h2>Cookies</h2>
<p>Le site n’utilise pas de cookie publicitaire ni de traceur tiers. Seuls des cookies techniques de session sont déposés pour assurer le bon fonctionnement des formulaires et la protection contre les requêtes frauduleuses. La page de paiement SasPay, éditée par SasPay, applique sa propre politique de confidentialité.</p>

<h2>Vos droits</h2>
<p>Vous pouvez demander l’accès, la rectification ou la suppression de vos données en écrivant à <a href="mailto:vertdistributionsarl@gmail.com">vertdistributionsarl@gmail.com</a>. Nous répondons dans un délai raisonnable après vérification de votre identité.</p>

<h2>Sécurité</h2>
<p>Les échanges avec le site sont chiffrés lorsque le site est servi en HTTPS. Les accès à l’administration sont protégés par authentification et par des rôles distincts.</p>
HTML,
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'conditions-generales-vente',
                'title' => 'Conditions générales de vente',
                'subtitle' => 'Projet en attente de validation',
                'template' => 'legal',
                'meta_title' => 'Conditions générales de vente | VD Pharma',
                'meta_description' => 'Conditions générales de vente du site VD Pharma.',
                'body' => <<<'HTML'
<h2>Document en attente de validation</h2>
<p>Les conditions générales de vente définitives doivent être validées par Vert Distribution SARL.U avant publication. Les principes ci-dessous décrivent le fonctionnement actuel des commandes.</p>

<h2>Commande</h2>
<p>Une demande envoyée par WhatsApp ou par le formulaire est une demande de contact : elle n’est confirmée qu’après échange avec un conseiller, qui valide le produit, la quantité, le prix et les modalités de livraison.</p>

<h2>Paiement en ligne via SasPay (lorsque l’option est proposée)</h2>
<p>Lorsque le paiement en ligne est proposé sur la fiche produit, le règlement s’effectue sur la page de paiement sécurisée de notre prestataire SasPay (Mobile Money ou carte bancaire, selon les moyens proposés sur cette page). Le montant à régler est affiché avant la redirection vers SasPay. Aucune donnée bancaire n’est saisie sur ce site.</p>
<p>La commande n’est considérée comme payée qu’après confirmation du paiement par SasPay. Un paiement confirmé ne vaut pas confirmation de livraison : un conseiller contacte le client pour confirmer la disponibilité, le prix et les modalités de livraison avant toute expédition. Si une commande payée ne peut pas être livrée, le remboursement est organisé avec le service client selon les modalités à préciser par Vert Distribution SARL.U.</p>
<p>Les frais éventuels liés au paiement en ligne sont ceux affichés sur la page de paiement SasPay au moment du règlement.</p>

<h2>Prix</h2>
<p>Lorsque le prix est affiché sur la fiche produit, il s’entend hors frais de livraison, précisés avant l’expédition. À défaut de prix affiché, il est communiqué lors de la confirmation de la commande et peut varier selon le format et la zone de livraison.</p>

<h2>Livraison</h2>
<p>Les livraisons sont organisées à Abidjan et dans les environs. Les frais et délais sont précisés avant l’expédition.</p>

<h2>Produit</h2>
<p>Diabliss est un produit alimentaire. Il ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.</p>
HTML,
                'is_published' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
