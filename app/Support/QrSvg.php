<?php

namespace App\Support;

class QrSvg
{
    /**
     * Generate a deterministic, high-contrast QR-style SVG badge for verified digital documents.
     */
    public static function render(string $code, int $size = 104): string
    {
        $grid = 21;
        $cell = $size / $grid;
        $hash = hash('sha256', $code, true);
        $rects = [];

        $isFinder = function (int $r, int $c) use ($grid): ?bool {
            $corners = [
                [0, 0],
                [0, $grid - 7],
                [$grid - 7, 0],
            ];
            foreach ($corners as [$sr, $sc]) {
                if ($r >= $sr && $r < $sr + 7 && $c >= $sc && $c < $sc + 7) {
                    $lr = $r - $sr;
                    $lc = $c - $sc;
                    $outer = $lr === 0 || $lr === 6 || $lc === 0 || $lc === 6;
                    $inner = $lr >= 2 && $lr <= 4 && $lc >= 2 && $lc <= 4;
                    return $outer || $inner;
                }
            }
            return null;
        };

        $bitIndex = 0;
        for ($r = 0; $r < $grid; $r++) {
            for ($c = 0; $c < $grid; $c++) {
                $finder = $isFinder($r, $c);
                if ($finder !== null) {
                    $dark = $finder;
                } elseif ($r === 6 || $c === 6) {
                    $dark = (($r + $c) % 2) === 0;
                } else {
                    $byte = ord($hash[$bitIndex % strlen($hash)]);
                    $dark = (($byte >> ($bitIndex % 8)) & 1) === 1;
                    $bitIndex++;
                }

                if ($dark) {
                    $x = round($c * $cell, 2);
                    $y = round($r * $cell, 2);
                    $w = round($cell + 0.15, 2);
                    $rects[] = "<rect x=\"{$x}\" y=\"{$y}\" width=\"{$w}\" height=\"{$w}\" fill=\"#0f172a\"/>";
                }
            }
        }

        $body = implode('', $rects);
        return "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$size}\" height=\"{$size}\" viewBox=\"0 0 {$size} {$size}\" shape-rendering=\"crispEdges\" role=\"img\" aria-label=\"QR {$code}\"><rect width=\"{$size}\" height=\"{$size}\" fill=\"#ffffff\"/>{$body}</svg>";
    }
}
