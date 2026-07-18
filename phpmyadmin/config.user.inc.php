<?php
/**
 * Loaded on top of phpMyAdmin's own config (which the official Docker image
 * builds from the PMA_* env vars in docker-compose.yml). This file only
 * exists to lock down PMA_ARBITRARY so the "arbitrary server" login isn't a
 * wide-open relay to any MySQL host on the internet - only your real
 * Pterodactyl Database Host is allowed through.
 *
 * EDIT the regex below to match your actual Database Host address (Admin ->
 * Locations/Database Hosts in Pterodactyl) before starting the container.
 * It matches "host" or "host:port" exactly.
 */

// Replace with the real host from Pterodactyl's Database Host config
// (Admin > Databases > your Database Host). Escape dots as \. e.g. a value of
// db.internal becomes db\.internal below.
$cfg['ArbitraryServerRegexp'] = '/^mysql\.example\.com(:\d+)?$/';

// A server slot must exist for the login form to render at all - without at
// least one entry here, phpMyAdmin has nothing to build the Server/Username/
// Password form around and just shows a blank info page instead. This one
// entry also acts as the pre-filled default value on the login form; users
// can still type a different host into the Server field as long as it
// matches ArbitraryServerRegexp above.
$cfg['Servers'] = [];
$cfg['Servers'][1]['auth_type'] = 'cookie';
$cfg['Servers'][1]['host'] = 'mysql.example.com'; // same host as ArbitraryServerRegexp above
$cfg['Servers'][1]['AllowNoPassword'] = false;
$cfg['ServerDefault'] = 1;
