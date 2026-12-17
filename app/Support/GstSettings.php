<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GstSettings
{
    public static function current(): ?object
    {
        if (! Schema::hasTable('gst_settings')) {
            return null;
        }

        return Cache::remember('gst_settings.row', 60, function () {
            return DB::table('gst_settings')->orderBy('id')->first();
        });
    }

    public static function forget(): void
    {
        Cache::forget('gst_settings.row');
    }

    public static function applies(): bool
    {
        $row = self::current();

        return $row && (int) $row->enabled === 1 && $row->rate !== null && (float) $row->rate > 0;
    }

    public static function included(): bool
    {
        $row = self::current();

        return self::applies() && $row && (int) ($row->prices_include_gst ?? 0) === 1;
    }

    public static function businessState(): ?int
    {
        $row = self::current();
        if ($row && $row->business_state_id) {
            return (int) $row->business_state_id;
        }

        return config('shop.business_state_id') ? (int) config('shop.business_state_id') : null;
    }

    public static function rateFor(mixed $productRate): ?float
    {
        if ($productRate !== null && $productRate !== '') {
            $rate = (float) $productRate;

            return $rate > 0 ? $rate : null;
        }
        if (! self::applies()) {
            return null;
        }

        return (float) self::current()->rate;
    }

    public static function line(float $taxable, mixed $productRate, ?int $shipState): array
    {
        $rate = self::rateFor($productRate);
        $business = self::businessState();
        if ($rate === null || $taxable <= 0) {
            return ['amount' => 0.0, 'label' => 'GST not configured', 'included' => false];
        }

        if (self::included() || ($productRate !== null && $productRate !== '')) {
            return [
                'amount' => round($taxable * $rate / (100 + $rate), 2),
                'label' => self::label($rate, $shipState, $business).' included',
                'included' => true,
            ];
        }

        $line = Money::tax($taxable, $rate, $shipState, $business);
        $line['included'] = false;

        return $line;
    }

    public static function note(mixed $productRate): ?string
    {
        $rate = self::rateFor($productRate);
        if ($rate === null) {
            return null;
        }
        $shown = self::formatRate($rate);
        if ($productRate !== null && $productRate !== '') {
            return 'Price includes GST '.$shown.'%.';
        }
        if (self::included()) {
            return 'Price includes GST '.$shown.'%.';
        }
        if (self::applies()) {
            return 'GST '.$shown.'% is added at checkout.';
        }

        return 'GST '.$shown.'% is added at checkout.';
    }

    public static function label(float $rate, ?int $shipState, ?int $businessState): string
    {
        $shown = self::formatRate($rate);
        if ($businessState && $shipState && $shipState === $businessState) {
            return 'CGST + SGST '.$shown.'%';
        }
        if ($businessState && $shipState) {
            return 'IGST '.$shown.'%';
        }

        return 'GST '.$shown.'%';
    }

    public static function formatRate(float $rate): string
    {
        return rtrim(rtrim(number_format($rate, 2, '.', ''), '0'), '.');
    }
};
