<?php

namespace App\Support;

class InvoicePdf
{
    public static function make(array $invoice, ?string $logoPath = null): string
    {
        $jpeg = null;
        $imageWidth = 0;
        $imageHeight = 0;
        if ($logoPath && is_file($logoPath)) {
            $info = @getimagesize($logoPath);
            if ($info && ($info[2] ?? null) === IMAGETYPE_JPEG) {
                $jpeg = file_get_contents($logoPath);
                $imageWidth = (int) $info[0];
                $imageHeight = (int) $info[1];
            }
        }

        $content = self::page($invoice, $jpeg !== null);
        $resources = '<< /Font << /F1 5 0 R /F2 6 0 R >>'.($jpeg !== null ? ' /XObject << /Im1 7 0 R >>' : '').' >>';
        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Count 1 /Kids [3 0 R] >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources {$resources} >>\nendobj\n",
            "4 0 obj\n<< /Length ".strlen($content)." >>\nstream\n".$content."endstream\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            "6 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n",
        ];
        if ($jpeg !== null) {
            $objects[] = "7 0 obj<< /Type /XObject /Subtype /Image /Width {$imageWidth} /Height {$imageHeight} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ".strlen($jpeg)." >>stream\n".$jpeg."\nendstream\nendobj\n";
        }

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }
        $xref = strlen($pdf);
        $size = count($objects) + 1;
        $pdf .= "xref\n0 {$size}\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= "trailer<< /Size {$size} /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }

    private static function page(array $invoice, bool $logo): string
    {
        $ink = [0.12, 0.12, 0.12];
        $muted = [0.35, 0.35, 0.35];
        $line = [0.75, 0.75, 0.75];
        $stream = '';
        $y = 800;
        if ($logo) {
            $stream .= "q\n56 0 0 56 28 746 cm\n/Im1 Do\nQ\n";
            $stream .= self::text('F2', 16, 96, 786, 'Tax Invoice', $ink);
            $stream .= self::text('F1', 8, 96, 768, 'Original for recipient', $muted);
            $y = 734;
        } else {
            $stream .= self::text('F2', 16, 28, $y, 'Tax Invoice', $ink);
            $y -= 16;
            $stream .= self::text('F1', 8, 28, $y, 'Original for recipient', $muted);
        }
        $y -= 18;
        $stream .= self::rule(28, $y + 10, 567, $line);

        $sellerTop = $y;
        $stream .= self::text('F2', 8, 28, $y, 'Sold by', $muted);
        $y -= 14;
        $stream .= self::text('F2', 11, 28, $y, self::clip((string) ($invoice['seller_name'] ?? 'cranzo.co.in'), 42), $ink);
        $y -= 13;
        foreach ($invoice['seller_lines'] ?? [] as $sellerLine) {
            $stream .= self::text('F1', 9, 28, $y, self::clip((string) $sellerLine, 52), $ink);
            $y -= 12;
        }
        if (! empty($invoice['gstin'])) {
            $stream .= self::text('F1', 9, 28, $y, 'GST Registration No: '.$invoice['gstin'], $ink);
            $y -= 12;
        }
        $sellerBottom = $y;

        $meta = [
            ['Order Number', (string) ($invoice['order_number'] ?? '')],
            ['Order Date', (string) ($invoice['order_date'] ?? '')],
            ['Invoice Number', (string) ($invoice['invoice_number'] ?? '')],
            ['Invoice Date', (string) ($invoice['invoice_date'] ?? '')],
        ];
        $metaY = $sellerTop;
        foreach ($meta as [$label, $value]) {
            $stream .= self::text('F1', 8, 330, $metaY, $label, $muted);
            $stream .= self::text('F2', 9, 420, $metaY, self::clip($value, 24), $ink);
            $metaY -= 14;
        }

        $y = min($sellerBottom, $metaY) - 8;
        $stream .= self::rule(28, $y + 6, 567, $line);
        $boxTop = $y - 8;
        $stream .= self::text('F2', 8, 28, $boxTop, 'Billing address', $muted);
        $stream .= self::text('F2', 8, 310, $boxTop, 'Shipping address', $muted);
        $billY = $boxTop - 14;
        foreach (array_slice($invoice['billing'] ?? [], 0, 5) as $index => $addressLine) {
            $stream .= self::text($index === 0 ? 'F2' : 'F1', 9, 28, $billY, self::clip((string) $addressLine, 42), $ink);
            $billY -= 12;
        }
        $shipY = $boxTop - 14;
        foreach (array_slice($invoice['shipping'] ?? [], 0, 5) as $index => $addressLine) {
            $stream .= self::text($index === 0 ? 'F2' : 'F1', 9, 310, $shipY, self::clip((string) $addressLine, 48), $ink);
            $shipY -= 12;
        }
        $y = min($billY, $shipY) - 16;

        $columns = [
            ['Sl.', 28, false],
            ['Description', 46, false],
            ['Unit Price', 292, true],
            ['Qty', 322, true],
            ['Net Amt', 378, true],
            ['Tax %', 418, true],
            ['Type', 468, true],
            ['Tax Amt', 520, true],
            ['Total', 567, true],
        ];
        $stream .= sprintf("0.94 0.94 0.94 rg\n28 %d 539 18 re f\n", $y - 4);
        foreach ($columns as [$label, $x, $alignRight]) {
            $stream .= $alignRight
                ? self::right('F2', 7, $x, $y, $label, $ink)
                : self::text('F2', 7, $x, $y, $label, $ink);
        }
        $y -= 8;
        $stream .= self::rule(28, $y, 567, $line);
        $y -= 14;

        $taxTotal = 0.0;
        $grand = 0.0;
        foreach (array_slice($invoice['lines'] ?? [], 0, 8) as $index => $item) {
            $title = self::wrap((string) ($item['title'] ?? ''), 38);
            $metaLine = trim(implode('  ', array_filter([
                ! empty($item['sku']) ? 'SKU '.$item['sku'] : '',
                ! empty($item['hsn']) ? 'HSN:'.$item['hsn'] : '',
            ])));
            $rowTop = $y;
            $stream .= self::text('F1', 8, 28, $rowTop, (string) ($index + 1), $ink);
            $lineY = $rowTop;
            foreach (array_slice($title, 0, 2) as $part) {
                $stream .= self::text('F1', 8, 48, $lineY, $part, $ink);
                $lineY -= 11;
            }
            if ($metaLine !== '') {
                $stream .= self::text('F1', 7, 48, $lineY, self::clip($metaLine, 42), $muted);
                $lineY -= 11;
            }
            $stream .= self::right('F1', 7, 292, $rowTop, self::money($item['unit_price'] ?? 0), $ink);
            $stream .= self::right('F1', 7, 322, $rowTop, (string) ($item['qty'] ?? ''), $ink);
            $stream .= self::right('F1', 7, 378, $rowTop, self::money($item['net'] ?? 0), $ink);
            $stream .= self::right('F1', 7, 418, $rowTop, (string) ($item['tax_rate'] ?? ''), $ink);
            $stream .= self::right('F1', 7, 468, $rowTop, (string) ($item['tax_type'] ?? ''), $ink);
            $stream .= self::right('F1', 7, 520, $rowTop, self::money($item['tax_amount'] ?? 0), $ink);
            $stream .= self::right('F2', 7, 567, $rowTop, self::money($item['total'] ?? 0), $ink);
            $taxTotal += (float) ($item['tax_amount'] ?? 0);
            $grand += (float) ($item['total'] ?? 0);
            $y = $lineY - 4;
            $stream .= self::rule(28, $y + 8, 567, $line);
            $y -= 8;
        }

        if ((float) ($invoice['discount'] ?? 0) > 0) {
            $stream .= self::right('F1', 8, 468, $y, 'Discount', $muted);
            $stream .= self::right('F1', 8, 567, $y, self::money($invoice['discount']), $ink);
            $y -= 14;
        }

        $stream .= self::right('F2', 9, 468, $y, 'TOTAL', $ink);
        $stream .= self::right('F2', 8, 520, $y, self::money($invoice['tax_total'] ?? $taxTotal), $ink);
        $stream .= self::right('F2', 9, 567, $y, self::money($invoice['total'] ?? $grand), $ink);
        $y -= 18;
        $stream .= self::rule(28, $y + 10, 567, $line);
        $y -= 6;

        $stream .= self::text('F2', 8, 28, $y, 'Amount in words', $muted);
        $y -= 12;
        $stream .= self::text('F1', 9, 28, $y, self::clip((string) ($invoice['amount_words'] ?? ''), 90), $ink);
        $y -= 20;

        $stream .= self::text('F2', 8, 28, $y, 'Payment', $muted);
        $y -= 13;
        $stream .= self::text('F1', 9, 28, $y, 'Mode of payment: '.self::clip((string) ($invoice['payment_mode'] ?? ''), 40), $ink);
        $y -= 12;
        if (! empty($invoice['transaction_id'])) {
            $stream .= self::text('F1', 9, 28, $y, 'Payment transaction ID: '.self::clip((string) $invoice['transaction_id'], 42), $ink);
            $y -= 12;
        }
        $stream .= self::text('F2', 9, 28, $y, 'Invoice value: Rs '.self::money($invoice['total'] ?? $grand), $ink);

        $stream .= self::rule(28, 48, 567, $line);
        $stream .= self::text('F1', 8, 28, 34, 'www.cranzo.co.in', $muted);
        $stream .= self::right('F1', 8, 567, 34, 'Page 1 of 1', $muted);

        return $stream;
    }

    public static function amountInWords(float $amount): string
    {
        $rupees = (int) floor($amount + 0.001);
        $paise = (int) round(($amount - $rupees) * 100);
        if ($paise === 100) {
            $rupees++;
            $paise = 0;
        }
        $text = self::indian($rupees);
        if ($paise > 0) {
            $text .= ' and '.self::indian($paise).' Paise';
        }

        return $text.' only';
    }

    private static function indian(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        $chunk = function (int $value) use ($ones, $tens): string {
            if ($value < 20) {
                return $ones[$value];
            }
            $ten = $tens[intdiv($value, 10)];
            $one = $value % 10;

            return $one ? $ten.'-'.strtolower($ones[$one]) : $ten;
        };
        $parts = [];
        foreach ([['Crore', 10000000], ['Lakh', 100000], ['Thousand', 1000]] as [$label, $size]) {
            $count = intdiv($number, $size);
            $number %= $size;
            if ($count) {
                $parts[] = $chunk($count).' '.$label;
            }
        }
        $hundred = intdiv($number, 100);
        $number %= 100;
        if ($hundred) {
            $parts[] = $ones[$hundred].' Hundred';
        }
        if ($number) {
            $parts[] = $chunk($number);
        }

        return implode(' ', $parts);
    }

    private static function rule(float $x1, float $y, float $x2, array $rgb): string
    {
        return sprintf("%.3f %.3f %.3f RG\n0.6 w\n%.2f %.2f m %.2f %.2f l S\n", $rgb[0], $rgb[1], $rgb[2], $x1, $y, $x2, $y);
    }

    private static function wrap(string $value, int $width): array
    {
        $value = trim(preg_replace('/\s+/', ' ', $value) ?? '');
        if ($value === '') {
            return [''];
        }
        $lines = [];
        $line = '';
        foreach (explode(' ', $value) as $word) {
            $next = $line === '' ? $word : $line.' '.$word;
            if (strlen($next) > $width && $line !== '') {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $next;
            }
        }
        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines === [] ? [''] : $lines;
    }

    private static function text(string $font, int $size, float $x, float $y, string $value, array $rgb = [0.06, 0.09, 0.16]): string
    {
        return sprintf(
            "%.3f %.3f %.3f rg\nBT /%s %d Tf %.2f %.2f Td (%s) Tj ET\n",
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $font,
            $size,
            $x,
            $y,
            self::escape($value)
        );
    }

    private static function right(string $font, int $size, float $right, float $y, string $value, array $rgb = [0.06, 0.09, 0.16]): string
    {
        $x = $right - (strlen($value) * $size * 0.5);

        return self::text($font, $size, max(28, $x), $y, $value, $rgb);
    }

    private static function money(mixed $amount): string
    {
        return number_format((float) $amount, 2);
    }

    private static function clip(string $value, int $length): string
    {
        $value = trim(preg_replace('/\s+/', ' ', $value) ?? '');
        if (strlen($value) <= $length) {
            return $value;
        }

        return substr($value, 0, $length - 1).'.';
    }

    private static function escape(string $value): string
    {
        $value = preg_replace('/[^\x20-\x7E]/', '', $value) ?? '';

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
    }
}
