<?php

namespace App\Http\Requests;

use App\Enums\FulfillmentType;
use App\Enums\PaymentMode;
use App\Services\Orders\CheckoutData;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'regex:/^\+?[0-9 ]{8,20}$/'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'customer_area' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'fulfillment' => ['required', Rule::enum(FulfillmentType::class)],
            'delivery_zone_id' => ['required_if:fulfillment,delivery', 'nullable', 'integer', 'exists:delivery_zones,id'],
            'delivery_address' => ['required_if:fulfillment,delivery', 'nullable', 'string', 'max:255'],
            'scheduled_date' => ['required', 'date_format:Y-m-d'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'payment_mode' => ['required', Rule::enum(PaymentMode::class)],
            'promo_code' => ['nullable', 'string', 'max:40'],
            'website' => ['prohibited'], // honeypot anti-spam
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'nom',
            'customer_phone' => 'téléphone WhatsApp',
            'customer_area' => 'quartier',
            'delivery_zone_id' => 'zone de livraison',
            'delivery_address' => 'adresse de livraison',
            'scheduled_date' => 'date',
            'scheduled_time' => 'heure',
        ];
    }

    public function toData(): CheckoutData
    {
        return new CheckoutData(
            customerName: $this->string('customer_name')->trim(),
            customerPhone: $this->string('customer_phone')->trim(),
            customerEmail: $this->input('customer_email'),
            customerArea: $this->input('customer_area'),
            notes: $this->input('notes'),
            fulfillment: $this->enum('fulfillment', FulfillmentType::class),
            deliveryZoneId: $this->filled('delivery_zone_id') ? $this->integer('delivery_zone_id') : null,
            deliveryAddress: $this->input('delivery_address'),
            scheduledAt: CarbonImmutable::createFromFormat('Y-m-d H:i', $this->input('scheduled_date').' '.$this->input('scheduled_time')),
            paymentMode: $this->enum('payment_mode', PaymentMode::class),
            promoCode: $this->filled('promo_code') ? strtoupper(trim($this->input('promo_code'))) : null,
            source: $this->session()->get('utm_source'),
        );
    }
}
