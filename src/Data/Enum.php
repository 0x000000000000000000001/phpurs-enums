<?php
declare(strict_types=1);

function toCharCode(string $c): int
{
    $b0 = \ord($c[0]);
    if ($b0 < 0x80) {
        return $b0;
    }
    if ($b0 < 0xe0) {
        return (($b0 & 0x1f) << 6) | (\ord($c[1]) & 0x3f);
    }

    return (($b0 & 0x0f) << 12) | ((\ord($c[1]) & 0x3f) << 6) | (\ord($c[2]) & 0x3f);
}

function fromCharCode(int $c): string
{
    $c &= 0xffff;
    if ($c < 0x80) {
        return \chr($c);
    }
    if ($c < 0x800) {
        return \chr(0xc0 | ($c >> 6)) . \chr(0x80 | ($c & 0x3f));
    }

    return \chr(0xe0 | ($c >> 12)) . \chr(0x80 | (($c >> 6) & 0x3f)) . \chr(0x80 | ($c & 0x3f));
}
