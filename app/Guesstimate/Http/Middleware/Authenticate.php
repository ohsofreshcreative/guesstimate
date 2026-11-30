<?php

namespace App\Guesstimate\Http\Middleware;

use App\Guesstimate\Auth\AppLogin;
use App\Guesstimate\Auth\Capabilities;
use App\Guesstimate\Offers\ViewTracker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Wpuszcza do /app/ tylko zalogowanych użytkowników WordPressa z capability gst_access_app.
 * Przy okazji oznacza urządzenie jako urządzenie zespołu, żeby otwarcia ofert z niego nie były liczone (`ViewTracker`).
 */
class Authenticate
{
	public function handle(Request $request, Closure $next): Response
	{
		if (! is_user_logged_in()) {
			if ($request->expectsJson()) {
				abort(401, 'Sesja wygasła. Zaloguj się ponownie.');
			}

			return redirect()->away(AppLogin::url('login', ['redirect_to' => $request->fullUrl()]));
		}

		if (! current_user_can(Capabilities::ACCESS_APP)) {
			abort(403, 'To konto nie ma dostępu do aplikacji Guesstimate.');
		}

		$response = $next($request);

		if (! ViewTracker::isTeamDevice($request)) {
			$response->headers->setCookie(ViewTracker::teamCookie());
		}

		return $response;
	}
}
