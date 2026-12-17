<?php

namespace App\Http\Controllers;

use App\Support\InvoicePdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InvoiceController extends BaseController
{
    public function customer(int $order)
    {
        $row = DB::table('orders')->where('id', $order)->where('user_id', Auth::id())->first();
        abort_unless($row, 404);

        return $this->pdf($row);
    }

    public function admin(int $order)
    {
        $row = DB::table('orders')->where('id', $order)->first();
        abort_unless($row, 404);

        return $this->pdf($row);
    }

    private function pdf(object $row)
    {
        $details = DB::table('order_details')->where('order_id', $row->id)->get();
        $address = DB::table('address')->where('id', $row->address_id)->first();
        $adjust = Schema::hasTable('order_adjustments')
            ? DB::table('order_adjustments')->where('order_id', $row->id)->first()
            : null;
        $state = $address ? DB::table('state')->where('id', $address->state_id)->value('state_name') : null;
        $stateCode = $this->gstStateCode($state);
        $productIds = $details->pluck('product_id')->map(fn ($id) => (int) $id)->unique()->values();
        $products = DB::table('product')->whereIn('id', $productIds)->get(['id', 'gst_rate', 'hsn_number', 'sku_id'])->keyBy('id');
        $gross = 0.0;
        foreach ($details as $line) {
            $gross += (float) $line->amount_per_item * (int) $line->order_quantity;
        }
        $discount = round((float) ($adjust->discount ?? 0), 2);
        $lines = [];
        $taxTotal = 0.0;
        $payable = 0.0;
        $intraState = $stateCode === '07';
        foreach ($details as $line) {
            $qty = max(1, (int) $line->order_quantity);
            $inclusive = (float) $line->amount_per_item * (int) $line->order_quantity;
            $share = $gross > 0 ? ($inclusive / $gross) * $discount : 0;
            $netInclusive = round(max(0, $inclusive - $share), 2);
            $product = $products->get((int) $line->product_id);
            $rate = $product && $product->gst_rate !== null && $product->gst_rate !== '' ? (float) $product->gst_rate : 0.0;
            if ($rate > 0) {
                $tax = round($netInclusive * $rate / (100 + $rate), 2);
                $taxable = round($netInclusive - $tax, 2);
                $taxType = $stateCode ? ($intraState ? 'CGST+SGST' : 'IGST') : 'GST';
                $taxRate = rtrim(rtrim(number_format($rate, 2, '.', ''), '0'), '.').'%';
            } else {
                $tax = 0.0;
                $taxable = $netInclusive;
                $taxType = '';
                $taxRate = '';
            }
            $taxTotal += $tax;
            $payable += $netInclusive;
            $lines[] = [
                'title' => (string) $line->product_title,
                'sku' => $product->sku_id ?? '',
                'hsn' => $product->hsn_number ?? '',
                'qty' => (int) $line->order_quantity,
                'unit_price' => round($taxable / $qty, 2),
                'net' => $taxable,
                'tax_rate' => $taxRate,
                'tax_type' => $taxType,
                'tax_amount' => $tax,
                'total' => $netInclusive,
            ];
        }
        $payable = round($payable, 2);
        $taxTotal = round($taxTotal, 2);

        $addressLines = ['Customer'];
        if ($address) {
            $addressLines = array_values(array_filter([
                (string) $address->name,
                trim((string) $address->address.($address->locality ? ', '.$address->locality : '')),
                trim((string) $address->city.($state ? ', '.$state : '').' '.$address->pincode),
                $address->mobile_number ? (string) $address->mobile_number : null,
            ]));
        }

        $paymentRow = Schema::hasTable('payments')
            ? DB::table('payments')->where('order_id', $row->id)->orderByDesc('payment_id')->first()
            : null;
        if ((int) $row->booking_type === 2) {
            $paymentMode = 'Cash on Delivery';
        } elseif ((int) $row->booking_type === 1) {
            $paymentMode = 'Online';
        } else {
            $paymentMode = 'As recorded';
        }
        $date = $row->booking_date ? \Illuminate\Support\Carbon::parse($row->booking_date)->format('d.m.Y') : '';

        $pdf = InvoicePdf::make([
            'seller_name' => 'cranzo.co.in',
            'seller_lines' => [
                'D 1089 J J colony Shiv Vihar',
                'Hastsal, Uttam Nagar',
                'New Delhi, Delhi, 110059, India',
            ],
            'gstin' => '07AAYFM4676L1Z9',
            'order_number' => (string) $row->order_number,
            'invoice_number' => (string) $row->order_number,
            'order_date' => $date,
            'invoice_date' => $date,
            'billing' => $addressLines,
            'shipping' => [
                'D 1089 J J colony Shiv Vihar',
                'Hastsal, Uttam Nagar',
                'New Delhi, Delhi, 110059, India',
            ],
            'lines' => $lines,
            'discount' => $discount,
            'tax_total' => $taxTotal,
            'total' => $payable,
            'amount_words' => InvoicePdf::amountInWords($payable),
            'reverse_charge' => 'No',
            'payment_mode' => $paymentMode,
            'transaction_id' => $paymentRow->gateway_transaction_id ?? '',
        ], public_path('front/images/cranzo-logo.jpg'));

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="invoice-'.$row->order_number.'.pdf"',
        ]);
    }

    private function gstStateCode(?string $name): ?string
    {
        $key = strtoupper(trim((string) $name));
        $map = [
            'JAMMU AND KASHMIR' => '01',
            'HIMACHAL PRADESH' => '02',
            'PUNJAB' => '03',
            'CHANDIGARH' => '04',
            'UTTARAKHAND' => '05',
            'HARYANA' => '06',
            'DELHI' => '07',
            'RAJASTHAN' => '08',
            'UTTAR PRADESH' => '09',
            'BIHAR' => '10',
            'SIKKIM' => '11',
            'ARUNACHAL PRADESH' => '12',
            'NAGALAND' => '13',
            'MANIPUR' => '14',
            'MIZORAM' => '15',
            'TRIPURA' => '16',
            'MEGHALAYA' => '17',
            'ASSAM' => '18',
            'WEST BENGAL' => '19',
            'JHARKHAND' => '20',
            'ORISSA' => '21',
            'ODISHA' => '21',
            'CHATTISGARH' => '22',
            'CHHATTISGARH' => '22',
            'MADHYA PRADESH' => '23',
            'GUJARAT' => '24',
            'DAMAN AND DIU' => '26',
            'DADRA AND NAGAR HAVELI' => '26',
            'MAHARASHTRA' => '27',
            'KARNATAKA' => '29',
            'GOA' => '30',
            'LAKSHADWEEP' => '31',
            'KERALA' => '32',
            'TAMIL NADU' => '33',
            'PONDICHERRY' => '34',
            'PUDUCHERRY' => '34',
            'ANDAMAN AND NICOBAR ISLANDS' => '35',
            'TELANGANA' => '36',
            'ANDHRA PRADESH' => '37',
        ];

        return $map[$key] ?? null;
    }
}
