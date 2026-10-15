<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUnitWritable
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isUnitReadOnly()) {
            $aksi = $request->route()?->getActionMethod();

            // Menolak semua perubahan, termasuk membuka formulir tambah dan ubah
            if (! $request->isMethodSafe() || in_array($aksi, ['create', 'edit'], true)) {
                abort(403, 'Unit Anda sedang nonaktif. Anda hanya dapat melihat data. Menambah, mengubah, dan menghapus tidak diizinkan.');
            }
        }

        return $next($request);
    }
}