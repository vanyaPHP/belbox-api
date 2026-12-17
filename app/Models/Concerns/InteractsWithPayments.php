<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Enums\PayerType;
use App\Enums\PaymentStatus;
use App\Enums\ServiceType;
use App\Models\Payment;

trait InteractsWithPayments
{
    public function paymentsCount(): int
    {
        return $this->payments()->count();
    }

    public function successfulPaymentsCount(): int
    {
        return $this->payments()->where('status', PaymentStatus::Payed)->count();
    }

    public function hasSuccessfulPaymentOfType(ServiceType $serviceType): bool
    {
        return $this->payments()->where('status', PaymentStatus::Payed)
            ->where('service_type', $serviceType)
            ->exists();
    }

    public function senderPayments()
    {
        return $this->payments()->where('payer_type', PayerType::Sender)->get();
    }

    public function receiverPayments()
    {
        return $this->payments()->where('payer_type', PayerType::Receiver)->get();
    }

    public function getPaymentByServiceType(ServiceType $serviceType): ?Payment
    {
        return $this->payments()->where('service_type', $serviceType)->first();
    }

    public function canPay(
        ?Payment $payment,
        ServiceType $serviceType,
        PayerType $payerType,
        int $amountCops
    ): ?string {
        if (! $payment) {
            return "Payment for service {$serviceType->value} is not included for this parcel.";
        }
        if ($payment->status === PaymentStatus::Payed) {
            return "Payment for service {$serviceType->value} have already been payed";
        }
        if ($payment->status === PaymentStatus::Refunded) {
            return "Payment for service {$serviceType->value} have been refunded and is not included for this parcel anymore.";
        }
        if ($amountCops !== $payment->amount_cops) {
            return "Payment amount for service {$serviceType->value} is incorrect";
        }
        if ($payerType !== $payment->payer_type) {
            return "Payment is supposed to be charged from {$payment->payer_type->value}";
        }

        return null;
    }
}
