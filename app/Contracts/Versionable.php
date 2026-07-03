<?php

namespace App\Contracts;

interface Versionable
{
    /**
     * Names of the model attributes that are tracked and snapshotted
     * into a version row whenever any of them change.
     *
     * @return array<int, string>
     */
    public function versionedAttributes(): array;
}
