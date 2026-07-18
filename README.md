# pmalink - phpMyAdmin Link for Pterodactyl

A [Blueprint](https://blueprintframework.org) extension for the [Pterodactyl](https://pterodactyl.io) panel. Adds an "Open in phpMyAdmin" quick-action to the client-facing Databases tab, one per database, deep-linked straight to the right database.

Requires a phpMyAdmin instance reachable by your users - this repo includes a ready-to-use Docker Compose stack for one if you don't already have it (`phpmyadmin/`).

## What it does

- Renders a row per existing database on the client Databases tab, styled to match the native list, right below it.
- Nothing renders at all for a server with no databases, or until the admin has configured a phpMyAdmin URL.
- Each row links to `https://your-phpmyadmin/index.php?db=<database-name>`, which phpMyAdmin resolves straight to that database once the user logs in.

## What it doesn't do

Login isn't prefilled. phpMyAdmin removed URL-based username/password parameters in version 4.9.0 (2019) as a deliberate security fix - see phpMyAdmin's [FAQ 4.8](https://docs.phpmyadmin.net/en/latest/faq.html#which-parameters-can-i-use-in-the-url-that-starts-phpmyadmin) and [issue #16680](https://github.com/phpmyadmin/phpmyadmin/issues/16680). There's no supported way around this short of phpMyAdmin's `signon` auth mode, which requires handing phpMyAdmin the real database password server-side - this extension deliberately never has that password (Pterodactyl doesn't expose it to extensions without extra API permissions, and even if it did, embedding working DB credentials anywhere retrievable is a bigger risk than asking the user to type a password once).

So: the button gets you to the login page with the right database already selected. You still type your password.

## Known limitation: not literally inline with the Eye/Trash buttons

Blueprint's `Components.yml` only exposes whole-block slots for the Databases page (`Server.Databases.BeforeContent`/`AfterContent`), not a per-row slot the way it does for the server list. Pterodactyl's own `DatabaseRow.tsx` also has no stable selector to hook into from outside (CSS-in-JS with hashed class names). So this renders as a matching-styled row directly beneath the real list rather than merged into it. If you want it literally inline, the only path is DOM-querying/portal injection, which is fragile against panel updates and isn't what this extension does.

## Install

Requires [Blueprint](https://blueprintframework.org) installed on your panel with Developer mode on (Admin panel -> Blueprint -> `developer: true`).

```bash
cp -r pmalink/* $PTERODACTYL_DIRECTORY/.blueprint/dev/
cd $PTERODACTYL_DIRECTORY
blueprint -build
```

Check `conf.yml`'s `target` field against your installed Blueprint version (`blueprint -version`) first - a mismatch just prints a warning and still installs, but worth knowing.

Then in the admin panel: Extensions -> phpMyAdmin Link, and set the phpMyAdmin base URL (e.g. `https://phpmyadmin.example.com`, no trailing slash). The button won't appear anywhere until this is set.

To package as a single `.blueprint` file for distribution instead of copying source directly:

```bash
blueprint -export
```

## Setting up phpMyAdmin (if you don't have it yet)

The `phpmyadmin/` directory has a working Docker Compose stack. Broad strokes:

1. Find your Pterodactyl Database Host's real address (Admin -> Databases -> your Database Host -> **Host** field). Not `0.0.0.0` - that's just how the client-facing endpoint column renders; you need the actual reachable host/IP.
2. Edit `phpmyadmin/config.user.inc.php` - replace every `mysql.example.com` with that real host (escape dots as `\.` in the regex line).
3. Bring the container up on the same Docker network as your reverse proxy:
   ```bash
   cd phpmyadmin
   docker compose up -d
   ```
4. Reverse-proxy it (Nginx Proxy Manager, Caddy, whatever you use) to a hostname of your choice, and put that same URL into the extension's admin settings page.
5. **Don't expose this on the open internet.** `PMA_ARBITRARY=1` plus a raw MySQL login form is worth keeping behind a VPN/Tailscale or LAN-only, same as any other admin surface. `ArbitraryServerRegexp` in `config.user.inc.php` restricts which hosts the login form will accept, but it's not a substitute for network-level access control.

## License

MIT - see `LICENSE`.
