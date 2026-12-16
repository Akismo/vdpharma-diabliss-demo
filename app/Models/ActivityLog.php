<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    public const EVENT_CREATED = 'created';

    public const EVENT_UPDATED = 'updated';

    public const EVENT_DELETED = 'deleted';

    protected $fillable = [
        'user_id', 'subject_type', 'subject_id', 'subject_label', 'event', 'changes',
    ];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
        ];
    }

    /** Libellés français des champs suivis. */
    public const FIELD_LABELS = [
        'name' => 'Nom',
        'title' => 'Titre',
        'slug' => 'Identifiant URL',
        'subtitle' => 'Sous-titre',
        'short_description' => 'Description courte',
        'description' => 'Description',
        'usage_notes' => 'Mode d’emploi',
        'composition_summary' => 'Résumé de la composition',
        'question' => 'Question',
        'answer' => 'Réponse',
        'category' => 'Catégorie',
        'body' => 'Contenu',
        'excerpt' => 'Accroche',
        'duration_label' => 'Temps / repère',
        'image_path' => 'Visuel',
        'price_amount' => 'Prix',
        'currency' => 'Devise',
        'price_status' => 'Statut du prix',
        'availability_status' => 'Disponibilité',
        'net_weight_grams' => 'Poids net (g)',
        'packaging_type' => 'Type de conditionnement',
        'packaging_label' => 'Libellé du format',
        'units_per_pack' => 'Unités par pack',
        'unit_weight_grams' => 'Poids d’une unité (g)',
        'origin' => 'Origine',
        'nutrition_source_note' => 'Note nutritionnelle',
        'is_published' => 'Publié',
        'is_featured' => 'Mis en avant',
        'is_active' => 'Actif',
        'is_confirmed' => 'Confirmé',
        'is_public' => 'Public',
        'sort_order' => 'Ordre d’affichage',
        'template' => 'Gabarit',
        'meta_title' => 'Titre SEO',
        'meta_description' => 'Description SEO',
        'viewer_enabled' => 'Visionneuse 3D activée',
        'model_3d_status' => 'Statut du modèle 3D',
        'model_3d_path' => 'Modèle 3D',
        'model_poster_path' => 'Image de secours 3D',
        'value' => 'Valeur',
        'type' => 'Type',
        'group' => 'Groupe',
        'label' => 'Libellé',
        'hint' => 'Aide',
        'key' => 'Clé',
        'cta_label' => 'Libellé du bouton',
        'cta_url' => 'Lien du bouton',
        'starts_at' => 'Début de diffusion',
        'ends_at' => 'Fin de diffusion',
        'source_note' => 'Note de source',
    ];

    public const VALUE_LABELS = [
        'price_status' => [
            'pending' => 'À confirmer',
            'confirmed' => 'Confirmé',
            'hidden' => 'Masqué',
        ],
        'availability_status' => [
            'available' => 'Disponible',
            'on_request' => 'Sur demande',
            'out_of_stock' => 'Rupture de stock',
        ],
        'model_3d_status' => [
            'none' => 'Aucun',
            'preview' => 'Aperçu non validé',
            'validated' => 'Validé',
        ],
        'category' => [
            'general' => 'Produit et composition',
            'utilisation' => 'Utilisation et glucides',
            'commande' => 'Commande et livraison',
            'produit' => 'Informations complémentaires',
        ],
        'template' => [
            'page' => 'Page standard',
            'legal' => 'Page légale',
            'about' => 'À propos',
        ],
        'packaging_type' => [
            'pouch' => 'Sachet refermable',
            'box' => 'Boîte',
            'bag' => 'Sachet',
        ],
        'group' => [
            'identite' => 'Identité',
            'contact' => 'Contact',
            'livraison' => 'Livraison',
            'contenu' => 'Contenu',
            'seo' => 'SEO',
            'reseaux' => 'Réseaux sociaux',
            'systeme' => 'Système',
        ],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function getEventLabelAttribute(): string
    {
        return match ($this->event) {
            self::EVENT_CREATED => 'Création',
            self::EVENT_UPDATED => 'Modification',
            self::EVENT_DELETED => 'Suppression',
            default => $this->event,
        };
    }

    public function getSubjectTypeLabelAttribute(): string
    {
        return match (class_basename((string) $this->subject_type)) {
            'Product' => 'Produit',
            'Ingredient' => 'Ingrédient',
            'Faq' => 'Question FAQ',
            'Recipe' => 'Recette',
            'Page' => 'Page',
            'Banner' => 'Bandeau',
            'SiteSetting' => 'Paramètre du site',
            default => class_basename((string) $this->subject_type),
        };
    }

    public function getChangesSummaryAttribute(): string
    {
        // Attention : $this->changes désignerait la propriété protégée du
        // modèle Eloquent, d'où le passage explicite par getAttribute().
        $changes = $this->getAttribute('changes');

        if (blank($changes)) {
            return $this->event === self::EVENT_CREATED ? 'Élément créé' : '—';
        }

        return collect($changes)
            ->map(fn ($change, $field) => $this->fieldLabel($field).' : '.$this->formatValue($field, $change['old'] ?? null).' → '.$this->formatValue($field, $change['new'] ?? null))
            ->implode(' · ');
    }

    public function fieldLabel(string $field): string
    {
        return self::FIELD_LABELS[$field] ?? Str::headline($field);
    }

    public function formatValue(string $field, mixed $value): string
    {
        if ($value === null || $value === '') {
            return 'vide';
        }

        if (is_bool($value)) {
            return $value ? 'Oui' : 'Non';
        }

        if (isset(self::VALUE_LABELS[$field][$value])) {
            return self::VALUE_LABELS[$field][$value];
        }

        if ($field === 'price_amount' && is_numeric($value)) {
            return number_format((int) $value, 0, ',', ' ').' XOF';
        }

        if (is_array($value)) {
            return Str::limit(json_encode($value, JSON_UNESCAPED_UNICODE), 80);
        }

        return Str::limit(strip_tags((string) $value), 80);
    }
}
