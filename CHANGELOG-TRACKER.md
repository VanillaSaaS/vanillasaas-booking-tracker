# Booking Tracker changelog

What changed in this app. `CHANGELOG.md` is the changelog of VanillaSaaS Core, the code it's built on, and `VERSION` holds Core's version.

## 1.1.1 — 2026-12-20

**One fix for some MariaDB servers.** Not a security release.

- **Fixed:** with the server setting `ONLY_FULL_GROUP_BY` on, MariaDB refused the query behind the client list, so the Clients, Appointments and Edit appointment pages showed an error. The setting is off by default in MariaDB, so if those pages work for you, you don't need this update.

**Updating from 1.1.0:** replace `app/custom/bookings.php`. If you've changed that file, make this edit in `client_all()` instead:

```sql
-- before
SELECT c.*, COUNT(a.id) AS appointment_count
           FROM clients c
           LEFT JOIN appointments a ON a.client_id = c.id
          WHERE c.user_id = ?
          GROUP BY c.id
          ORDER BY LOWER(c.name), c.name
-- after
SELECT c.*,
                (SELECT COUNT(*) FROM appointments a WHERE a.client_id = c.id) AS appointment_count
           FROM clients c
          WHERE c.user_id = ?
          ORDER BY LOWER(c.name), c.name
```

**Files:** `app/custom/bookings.php`. **Database:** no change. `VERSION` still says 1.2.0, because it holds Core's number.

## 1.1.0 — 2026-12-20

**Check this first if you put a copy online.** In 1.0.0, `app/config.local.example.php` was the settings file for a public demo, but the going-live steps tell you to copy it. Open `app/config.local.php` on your live site. If it says `'demo' => ['enabled' => true]` and the site has real users:

1. Remove that `demo` block. While it's there, `bin/demo-reset.php` will delete every account if it's run.
2. Remove any cron job that runs `bin/demo-reset.php`.
3. Set `mail.driver` to `mail` or `custom`. On `log`, password-reset emails are never sent.

**Fixed**

- Pages no longer scroll sideways on phones. Tables scroll inside their own panel.
- History stopped at 50 appointments and Upcoming at 100, with no way to see the rest. Both now have links to more.
- An appointment stays under Upcoming until it ends, not until it starts.
- "Earned, last 30 days" no longer counts completed appointments dated in the future.
- Dates show the year when it isn't this year.
- Notes of up to 1,000 characters save even when they contain line breaks.
- Clients sort A–Z whatever their capitals.
- Prices can be typed with a comma, such as 1,200.
- Screen readers hear which client or appointment each Edit link opens.

**Demo mode**

- The demo settings are now in `app/config.demo.example.php`.
- Settings leaves out the parts that need a password, because a demo visitor is never shown theirs.
- With SQLite, the nightly wipe also clears deleted names and emails out of the database file.
- The password-reset form does nothing unless mail is set to `log`.
- The banner no longer pushes Sign out off the bottom of the screen.

**Core** is updated from 1.0.2 to 1.2.0. See `CHANGELOG.md`.

**Updating your own copy:** this app is a starting point, so there's no installer. Update Core first, by following `UPGRADE.md`. Then compare your copy with this release and take the changes you want. Most are in `app/custom/bookings.php`, `public/appointments.php` and the end of `public/assets/css/app.css`. **Database:** no change.

## 1.0.0 — 2026-10-06

First release.
