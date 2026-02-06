# Tabdeal

Mautic plugin that adds an admin settings page with one checkbox and two text fields. Data is stored in the `tabdeal_settings` table.

**Requirements:** Mautic 6 or 7, PHP 8.2+, MySQL 8.4+ or MariaDB 10.11+

---

## Installation

Put the plugin in your Mautic `plugins/` directory so the path is `plugins/MauticTabdealBundle/`. From the project root run `composer install` if needed. In Mautic go to **Settings → Plugins**, find Tabdeal and install/enable it. Clear cache when done (`php bin/console cache:clear`, or with ddev: `ddev exec "php bin/console cache:clear"`).

## Usage

After enabling, open the admin menu (gear icon) and go to **Tabdeal Settings**. You can fill in the checkbox and the two text fields and save.

---

## Docker

Docker files live in the plugin root. From the plugin directory (where `docker-compose.yml` is), run:

```bash
docker compose up -d
```

Web is at http://localhost:8080 and the database on port 3307. On first run, inside the `web` container you need to install Mautic (e.g. `composer install` and `php bin/console mautic:install ...` with db host `db` and the rest of the options). Then install and enable the Tabdeal plugin from Mautic.

To stop: `docker compose down`. To remove the database volume too: `docker compose down -v`.