<?php

namespace App\Services\Shared;

use App\Enums\ParcelStatus;
use App\Enums\PayerType;
use App\Enums\PaymentStatus;
use App\Enums\ServiceType;
use App\Http\Requests\PostalPoint\PayParcelRequest;
use App\Models\Parcel;
use App\Models\Payment;
use App\Services\Pricing\DTO\CalculateParcelPriceDTO;
use App\Services\Pricing\ParcelPriceCalculationService;

final readonly class PaymentService
{
    public function initializeParcelPayments(Parcel $parcel): void
    {
        $parcel->load(['sender.customer', 'sender.businessCustomer']);
        $calculationDto = CalculateParcelPriceDTO::fromParcel($parcel);
        if (is_string($calculationDto)) {
            throw new \DomainException($calculationDto);
        }

        $calculationResult = app(ParcelPriceCalculationService::class)
            ->calculate($calculationDto);

        $now = now();

        $paymentsInitializationData = [
            [
                'parcel_id' => $parcel->id,
                'status' => PaymentStatus::Pending->value,
                'amount_cops' => $calculationResult['basic_tariff_price_cops'],
                'service_type' => ServiceType::Shipment->value,
                'payer_type' => $parcel->shipment_payer->value,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach($calculationResult['services'] as $serviceCalculationData) {
            $serviceType = ServiceType::from($serviceCalculationData['service']);
            $payerType = $serviceType === ServiceType::CashOnDelivery
                ? $parcel->cash_on_delivery_payer->value
                : PayerType::Receiver->value;

            $paymentsInitializationData []= [
                'parcel_id' => $parcel->id,
                'status' => PaymentStatus::Pending->value,
                'amount_cops' => $serviceCalculationData['price_cops'],
                'service_type' => $serviceCalculationData['service'],
                'payer_type' => $payerType,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        Payment::insert($paymentsInitializationData);
    }

    public function pay(Parcel $parcel, PayParcelRequest $data): ?string
    {
        if ($parcel->paymentsCount() === $parcel->successfulPaymentsCount()) {
            return 'All the payments for this parcel have already been payed.';
        }

        $services = $data->validated('services');
        $payer = PayerType::from($data->validated('payer_type'));
        $paymentsIdsToMarkPayed = [];
        foreach ($services as $service) {
            $serviceType = ServiceType::from($service['type']);
            $payment = $parcel->getPaymentByServiceType($serviceType);
            $error = $parcel->canPay(
                $payment,
               $serviceType,
               $payer,
               $service['amount_cops'],
            );

            if ($error) {
                return $error;
            }

            $paymentsIdsToMarkPayed []= $payment->id;
        }

        Payment::query()
            ->whereIn('id', $paymentsIdsToMarkPayed)
            ->update(['status' => PaymentStatus::Payed]);

        return null;
    }

    public function accept(Parcel $parcel): ?string
    {
        if ($parcel->start_location_id !== auth()->user()->employee->metadata['location_id']) {
            return 'Parcel could not be accepted at this point';
        }

        $senderPayments = $parcel->senderPayments();
        $payedSenderPayments = $parcel->senderPayments()->where('status', PaymentStatus::Payed);
        if ($senderPayments->count() !== $payedSenderPayments->count()) {
            return 'Not all the payments are payed from sender';
        }

        $parcel->update(['accepted_at' => now()]);
        app(ParcelStatusTransitionService::class)
            ->transit($parcel->status, ParcelStatus::AcceptedAtStartPoint);

        return null;
    }

    public function issue(Parcel $parcel): ?string
    {
        if ($parcel->finish_location_id !== auth()->user()->employee->metadata['location_id']) {
            return 'Parcel could not be issued at this point';
        }

        $receiverPayments = $parcel->receiverPayments();
        $payedReceiverPayments = $parcel->receiverPayments()->where('status', PaymentStatus::Payed);
        if ($receiverPayments->count() !== $payedReceiverPayments->count()) {
            return 'Not all the payments are payed from receiver';
        }

        $parcel->update(['issued_at' => now()]);
        app(ParcelStatusTransitionService::class)
            ->transit($parcel->status, ParcelStatus::IssuedToReceiver);

        return null;
    }
}
