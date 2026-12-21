<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Memastikan pengguna yang sedang login memiliki hak administrator sebelum mengakses halaman terlindungi.
     *
     * @param  Request  $request  Permintaan HTTP yang sedang diproses.
     * @param  Closure  $next  Callback untuk meneruskan permintaan ke middleware atau controller berikutnya.
     * @return Response Respons dari proses berikutnya jika pengguna memiliki hak admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->is_admin, 403, 'Akses khusus administrator.');

        return $next($request);
    }
}
