<?php

// NOTE: this route is deliberately a closure, not a controller class. An
// earlier version used `use {appcontext}\DatabaseLinkController;` (Blueprint's
// documented pattern for requests.app-bound controllers), but Blueprint's own
// placeholder substitution corrupted that backslash-heavy namespace string
// when generating this file - Laravel's log showed it trying to resolve
// "PterodactylBlueprintFrameworkxtensionspmalink\DatabaseLinkController"
// (every backslash gone, plus a dropped "E" from "Extensions"), a
// BindingResolutionException every time. Only {identifier} (a plain string,
// no backslashes) substitutes cleanly. Keeping this route self-contained and
// only importing standard, non-templated Laravel/Pterodactyl classes avoids
// the bug entirely - nothing left for the placeholder engine to mangle.

use Illuminate\Support\Facades\Route;
use Illuminate\Http\JsonResponse;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;

// Reachable at /api/client/extensions/{identifier}/config
Route::get('/config', function (SettingsRepositoryInterface $settings): JsonResponse {
    $url = (string) $settings->get('{identifier}::phpmyadmin_url', '');

    return response()->json([
        'phpmyadmin_url' => rtrim($url, '/'),
    ]);
});
