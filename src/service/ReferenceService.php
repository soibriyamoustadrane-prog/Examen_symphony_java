<?php

namespace App\Services;

class ReferenceService
{
    private const PREFIXE = 'SB';

    public function generate(int $numero): string
    {
        return sprintf('%s-%03d', self::PREFIXE, $numero);
    }
}