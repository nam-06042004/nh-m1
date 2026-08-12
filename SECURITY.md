# Security notes

## Database configuration

`connect_db.php` no longer contains hardcoded credentials. It reads:

| Variable | Default (local dev only) |
| --- | --- |
| `DB_HOST` | `localhost` |
| `DB_USER` | `root` |
| `DB_PASSWORD` | `` |
| `DB_NAME` | `6aesn` |

Set them in the web server / PHP-FPM environment (e.g. `SetEnv` in Apache, `env[...]`
in a PHP-FPM pool) before deploying. Never commit real credentials.

## Passwords

Accounts are stored with `password_hash()` (bcrypt). Legacy MD5 hashes are still
accepted at login and are transparently re-hashed on the next successful login, so
existing accounts keep working. `document/6aesn.sql` is demo seed data and still
contains legacy MD5 hashes for sample accounts — do not use it in production, and
reset the `admin` password after importing it.

## Reporting

Please report suspected vulnerabilities privately to the repository owner rather than
opening a public issue.
