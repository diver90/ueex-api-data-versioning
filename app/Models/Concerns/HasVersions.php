<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Generic version-tracking behavior for any Eloquent model that implements
 * App\Contracts\Versionable. Each host model is expected to have a sibling
 * "{Model}Version" model/table with a foreign key to it, a `version_number`
 * column, and one column per entry in versionedAttributes().
 *
 * @mixin Model
 */
trait HasVersions
{
    public function versions(): HasMany
    {
        return $this->hasMany($this->versionModelClass())->orderBy('version_number');
    }

    /**
     * Fully-qualified class name of this model's version model.
     * Override in the host model if it doesn't follow the "{Model}Version" convention.
     */
    public function versionModelClass(): string
    {
        return static::class.'Version';
    }

    public function latestVersionNumber(): int
    {
        return (int) $this->versions()->max('version_number');
    }

    /**
     * Whether any of versionedAttributes() differs between the current
     * model state and the given incoming data.
     */
    public function hasChangedAttributes(array $newData): bool
    {
        foreach ($this->versionedAttributes() as $attribute) {
            if (! array_key_exists($attribute, $newData)) {
                continue;
            }

            if ((string) $this->getAttribute($attribute) !== (string) $newData[$attribute]) {
                return true;
            }
        }

        return false;
    }

    /**
     * Snapshot the current versionedAttributes() into a new version row.
     */
    public function recordVersion(): Model
    {
        $versionModelClass = $this->versionModelClass();

        $snapshot = [];
        foreach ($this->versionedAttributes() as $attribute) {
            $snapshot[$attribute] = $this->getAttribute($attribute);
        }

        return $versionModelClass::create(array_merge($snapshot, [
            $this->getForeignKey() => $this->getKey(),
            'version_number' => $this->latestVersionNumber() + 1,
        ]));
    }
}
