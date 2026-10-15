<?php

namespace App\Http\Controllers\Concerns;

trait ScopedToAdminUnit
{
    /** Unit milik Admin Unit yang sedang login. Tanpa unit: ditolak. */
    protected function unitId(): int
    {
        return (int) (auth()->user()->unit_id ?? abort(403));
    }
}