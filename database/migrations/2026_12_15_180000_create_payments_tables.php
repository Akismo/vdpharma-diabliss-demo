<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_leads', function (Blueprint $table) {
            $table->string('email')->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Un paiement par demande de commande. Si la demande est supprimée
            // depuis l'administration, la trace comptable est conservée
            // (order_reference + order_lead_id mis à null).
            $table->foreignId('order_lead_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('order_reference')->index();

            $table->string('provider')->default('saspay');
            $table->string('environment', 20)->default('sandbox');

            // pending | paid | failed | cancelled | expired | init_failed
            $table->string('status', 30)->default('pending')->index();

            // Montant en unité entière de la devise (XOF : 1 = 1 franc).
            $table->unsignedBigInteger('amount');
            $table->string('currency', 3)->default('XOF');
            $table->string('description')->nullable();

            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone', 40)->nullable();
            $table->string('country', 2)->default('CI');

            // Session de checkout hébergé SasPay.
            $table->string('checkout_session_id')->nullable()->index();
            $table->text('checkout_url')->nullable();
            $table->string('checkout_slug')->nullable();
            $table->string('provider_status', 30)->nullable();

            // Transaction SasPay associée (renseignée par le statut ou le webhook).
            $table->string('transaction_id')->nullable()->index();
            $table->string('transaction_reference')->nullable()->index();
            $table->string('transaction_status', 30)->nullable();

            $table->string('network', 40)->nullable();
            $table->string('payer_msisdn', 40)->nullable();
            $table->decimal('net_amount', 14, 2)->nullable();
            $table->decimal('charged_amount', 14, 2)->nullable();
            $table->decimal('fees_amount', 14, 2)->nullable();

            // Jeton aléatoire présent dans l'URL de retour et le formulaire de
            // relance, pour qu'un numéro de référence seul ne donne pas accès
            // au suivi du paiement.
            $table->string('public_token', 64)->unique();

            $table->unsignedSmallInteger('attempts')->default(1);
            $table->text('last_error')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamp('last_webhook_at')->nullable();

            $table->timestamps();

            $table->index('created_at');
        });

        Schema::create('payment_webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->default('saspay');
            $table->string('event')->nullable()->index();
            $table->string('transaction_id')->nullable()->index();
            $table->string('reference')->nullable();
            $table->boolean('signature_valid')->default(false);
            $table->string('outcome', 40)->default('received')->index();
            $table->text('message')->nullable();
            $table->json('payload')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_logs');
        Schema::dropIfExists('payments');

        Schema::table('order_leads', function (Blueprint $table) {
            $table->dropColumn(['email', 'terms_accepted_at']);
        });
    }
};
