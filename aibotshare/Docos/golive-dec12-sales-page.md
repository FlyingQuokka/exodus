# December 12 go-live: sales page v7 and the FOUNDER40 band

Prepared on 10 December 2026. Run after FOUNDER50 closes at midnight Eastern on December 11 (05:00 UTC on December 12). Nothing here is live yet.

## What is ready

- `site/btv-theme/pages/getbotterverse-005-after-deadline.html` is the theme version of `Designs-WP/Pages/sales-page-v7.html` (past-tense rug pull headline, FOUNDER40 to January 1). It was installed on the local site, checked (200, seven main buttons, FOUNDER40 text) and then taken off again. The install copy `getbotterverse.html` is still version 004.
- It uses the existing `.v3` styles, so no CSS change is needed.
- `site/btv-theme/pages/founders-002-founder40.html` is the FOUNDER40 Founders page (40% off, prices $3.00 to $178.20, the date from `{{cpn_dateend_founder40}}`). It was tested on local the same way and taken off again. `founders-001-founder50.html` is a copy of the current page. The install copy `founders.html` is still the FOUNDER50 version.
- The FOUNDER40 coupon on live was read on 10 December: status scheduled, 40, from 2026-12-12 05:00:00 to 2027-01-02 04:59:59 (UTC). FOUNDER50 ends 2026-12-12 04:59:59. The site time zone is Europe/London, which is UTC in winter, so the band end date below matches the coupon.

## Still to check on December 12

- That FluentCart has switched FOUNDER40 from scheduled to active. The date on the Founders page and the band shows "a date to be confirmed" until the coupon is active.

## Steps

1. **Sales page on local.** In `site/btv-theme/pages` copy `getbotterverse-005-after-deadline.html` over `getbotterverse.html`. Run `php bin/install-pages.php --wp=D:/Users/Quokka/Desktop/Websites/botterverse/public --host=botterverse.debbie --only=getbotterverse` from `site/btv-theme` and check `https://botterverse.debbie/getbotterverse/`.
2. **Band on local.** In `site/btv-sync/data/banners.json` keep the key `founders-offer` and change two values:
   - `"ends": "2027-01-02 04:59:59"`
   - `"html": "<div class=\"band\">Founders offer: 40% off every plan for life with code FOUNDER40. Closes on {{cpn_dateend_founder40}}. <a href=\"/founders/\">See the offer</a></div>"`

   Run the sync on local (`php site/btv-sync/bin/run-sync.php --wp=<local WordPress> --user=agentuser`) and check the band shows on a few pages. The end date is read in the site's time zone (Europe/London), which matches the coupon.
3. **Founders page on local.** In `site/btv-theme/pages` copy `founders-002-founder40.html` over `founders.html` and install it with `--only=founders`. Check `/founders/`.
4. **Repository.** Run `python tools/publish-to-repo.py`. In `botterversewp` commit only the files from steps 1 to 3. On 10 December the script also wanted to add the BD1 to BD6 broadcast emails to `emails.json`. Leave that out unless the owner says otherwise. Push.
5. **Backup.** Take a `mysqldump` on the server (pattern in `Handover-session-8.md`), for example `/home/btrvers/backups/pre-founder40-20261212.sql`.
6. **Deploy.** First with `--dry-run`, then for real:
   `bash ~/botterversewp/deploy.sh --wp=/home/btrvers/public_html --host=botterverse.com --pages=getbotterverse,founders --user=agentuser --sync --backed-up`
   The sync applies all of `site/btv-sync/data` from the repository, not only the band. Read its dry-run output before running it for real.
7. **Check** with curl: `/getbotterverse/` shows the past-tense headline and FOUNDER40, the band shows FOUNDER40 with the January date and `/founders/` shows FOUNDER40.
