<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'company_tagline',
        'logo',
        'phone',
        'email',
        'website',
        'address',
        'bank_name',
        'bank_account',
        'bank_holder',
        'signature',
        'terms_conditions',
    ];

    public function getLogoDataUriAttribute(): ?string
    {
        if (!$this->logo) {
            return null;
        }

        $disk = Storage::disk('public');

        if (!$disk->exists($this->logo)) {
            return null;
        }

        $mimeType = $disk->mimeType($this->logo);

        if (!in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
            return null;
        }

        return 'data:' . $mimeType . ';base64,' . base64_encode($disk->get($this->logo));
    }
}
