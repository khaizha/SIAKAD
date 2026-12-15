<?php

namespace App\Http\Middleware;

use App\Models\Dosen;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DosenLocalPreview
{
    private const PREVIEW_NIDN = '0412038801';

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() === null) {
            if (! app()->environment('local')) {
                abort(401);
            }

            $previewUser = Dosen::query()
                ->with('user')
                ->find(self::PREVIEW_NIDN)
                ?->user;

            abort_unless(
                $previewUser instanceof User && $previewUser->role === 'dosen',
                403,
                'Akun dosen preview lokal tidak tersedia.'
            );

            $request->setUserResolver(
                static fn (): User => $previewUser
            );
        }

        return $next($request);
    }
}
