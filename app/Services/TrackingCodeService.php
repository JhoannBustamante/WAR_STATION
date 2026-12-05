<?php

namespace App\Services;

use App\Models\ServiceOrder;

class TrackingCodeService
{
    public function generate(): string
    {
        do {
            $year      = now()->year;
            $random    = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6));
            $candidate = "WAR-{$year}-{$random}";
        } while (ServiceOrder::where('tracking_code', $candidate)->exists());

        return $candidate;
    }
}
