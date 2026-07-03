<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyVersion extends Model
{
    /**
     * @inheritDoc
     */
    protected $fillable = [
        'company_id',
        'version_number',
        'name',
        'edrpou',
        'address',
    ];

    /**
     * Get the company that owns the version.
     *
     * @return BelongsTo
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
