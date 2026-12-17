<?php

namespace App\Services\SasPay;

use RuntimeException;

/**
 * Erreur normalisée renvoyée par l'API SasPay (ou par la couche réseau).
 *
 * Ne contient jamais la clé API. Le message technique est destiné aux logs
 * et à l'administration ; userMessage() fournit un texte affichable au client.
 */
class SasPayException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $status = 0,
        public readonly string $errorCode = 'saspay_error',
        public readonly array $errors = [],
    ) {
        parent::__construct($message);
    }

    public function isConnectionError(): bool
    {
        return $this->status === 0;
    }

    public function isAuthenticationError(): bool
    {
        return in_array($this->status, [401, 403], true);
    }

    public function isRateLimited(): bool
    {
        return $this->status === 429;
    }

    /**
     * Message affichable au client final (français, sans détail technique).
     */
    public function userMessage(): string
    {
        if ($this->isConnectionError()) {
            return 'Le service de paiement en ligne est momentanément injoignable. Vous pouvez réessayer dans quelques instants ou nous contacter via le formulaire de contact.';
        }

        return match (true) {
            $this->isAuthenticationError() => 'Le paiement en ligne est momentanément indisponible. Vous pouvez réessayer plus tard ou nous contacter via le formulaire de contact.',
            $this->isRateLimited() => 'Le service de paiement est momentanément surchargé. Merci de réessayer dans quelques instants.',
            $this->status === 409 => 'Une opération est déjà en cours pour ce paiement. Vérifiez son statut avant de réessayer.',
            $this->status === 404 => 'La session de paiement est introuvable ou a expiré. Vous pouvez relancer un paiement.',
            $this->status === 410 => 'La session de paiement a expiré. Vous pouvez relancer un paiement.',
            $this->status === 422 => 'Le paiement en ligne n’a pas pu être initié pour le moment. Vous pouvez réessayer ou nous contacter via le formulaire de contact.',
            default => 'Le paiement en ligne est momentanément indisponible. Vous pouvez réessayer ou nous contacter via le formulaire de contact.',
        };
    }
}
