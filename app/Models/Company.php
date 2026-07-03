<?php

namespace App\Models;

use App\Contracts\Versionable;
use App\Models\Concerns\HasVersions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model implements Versionable
{
    use HasFactory;
    use HasVersions;

    /**
     * @inheritDoc
     */
    protected $fillable = [
        'name',
        'edrpou',
        'address',
    ];

    /**
     * @inheritDoc
     */
    public function versionedAttributes(): array
    {
        return [
            'name',
            'edrpou',
            'address',
        ];
    }
}
