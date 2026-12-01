# Handover: Botterverse site, session 8 (written 1 December 2026)

Read this first. Then read `Handover-session-7.md` for the open items that are still open (its sections 3 and 4 and 5) and `Handover-session-6.md` for the full record of earlier work. Then read `Handover-session-5.md`: the facts that must stay right in copy (section 5) and the writing rules (section 6) and the routes to the live site (section 8). This file records what changed between 25 November and 1 December and what is open now.

## 1. Where things stand

The site and the Lab are live. The Founders offer now ends at the close of 11 December (the owner changed the end date of the FOUNDER50 coupon on live on 1 December. The banner and the Founders page read it from the coupon through `{{cpn_dateend_founder50}}` so they now say 11th December). The viral campaign "Become a Botter" runs from 28 November to 11 December with no budget and counts paid sign-ups only.

Work method (unchanged): change everything on local first and then copy it to live by the route for that content type. Run a dry run first. Never print `Docos/Server-Info.txt` or the passphrase. Use `tools/live-ssh.sh` for the live server. Never change files in the app repository.

## 2. Done on 1 December 2026

**Selling fee is 3.5% plus 30 cents on Pro and Master (5% plus 30 cents on Novice and Expert).** The old 3% is replaced in the live source files and on live:
- Repository `botterversewp`: `home.html` and `pricing.html` and `faq.html` and `README.md`. Committed and pushed as `f83545f`. The same edits were made in the local mirror `site/btv-theme/pages` and `site/README.md` so that `publish-to-repo.py` does not undo them.
- Live: pulled on the server and the three pages written with `deploy.sh --pages=home,pricing,faq --backed-up`. Fetched afterwards: all three show 3.5% and none shows a bare 3% fee.
- Brand notes: `state/brand-profile.md` and `state/hook-primer.md` and `state/dashboard-fields.md` and `Docos/pages-copy-v1.md`. The dashboard copy of the brand profile may lag behind the file (see the memory note on brand-profile sync).
- Left alone on purpose: `Designs-WP/Pages-Old` and `Designs-WP/Restyle` and `Designs-WP/Pages/pricing.html` and the earlier draft and Genesis run files in `Docos`. They are old drafts. The app's help and legal text state no fee percentage.

**Help articles of 1 December** (`wp-agent-help-republish-1-december.md` in the app repository's handoffs folder). Three articles: `embed-widget` changed (Embed only section) and `signing-up` changed (Username hint) and `access-codes` new (the fourth in "Paywall and selling access"). Built with `tools/build-docs.py` and applied locally and then live. A second dry run on live shows 0 changed. Snapshots `output/docs-snapshot-local-1dec.json` and live `/home/btrvers/backups/docs-snapshot-1dec-20261201.json`. **There is no database backup from before this republish** (see section 5).

**Live database backup** `/home/btrvers/backups/pre-fee-pages-20261201.sql` (18.6 MB), taken just before the fee pages were written. It already contains the three new help articles.

**Sales page for the Lab owners.** Four versions are in `Designs-WP/Pages` (`sales-page-v1.html` to `sales-page-v4.html`). **v4 is the current one.** Its plain copy and a change log are in `Docos/sales-page-v4-copy.md`. v1 and v2 and v3 stay as they are. Notes:
- Audience: internet marketers who built custom GPTs. Angle: "Big AI" as the common enemy (never name a company) and the real December 11 deadline (a big AI company withdraws the custom GPTs on 11 December 2026 and the Founders offer closes the same day).
- Structure follows the Sales Page Blueprint (`F:\Marketing Info\Copywriting\Useful Info\Sales Page Blueprint Notes 01.txt`). No testimonials and no founder. Proof is facts that can be checked. The guarantee slot holds the real 30-day money-back guarantee (every plan) and the Export Promise.
- The tagline "Build it. Share it. Sell it." appears three times and no more. The demo bot and the FAQ bot embeds use the same ids as the home page.
- `Docos/sales-page-v2-review.md` is the writing review (adverbs and "-ing" forms and AI phrases and so on). Its fixes are in v3 and v4. v3 and v4 use contractions and a sparing "I" (no personal experiences and no founder).
- Bot used for the fascination bullets: Genesis `bionic-bullet-bot` (output in the scratchpad was not kept). `copy-instincts` was used to choose and sharpen them.
- Supporting files: `sales-page-inputs.md` (facts and hard rules, fee corrected to 3.5%) and `sales-page-pain-analysis.md` (ranked level 3 pains) and `sales-page-brief.md`. `sales-page-genesis-run.md` and the two `sales-page-copy-draft-*.md` files are history and contain the old name and the 3% fee. Do not use them.

**Member's Guide logo.** Pink version only: `Logos/SVG/btv-members-guide-logo-transparent.svg` and `Logos/PNG/btv-members-guide-logo-transparent.png` and a 600 px version `-600.png`.

## 3. Waiting on others

| Item | Who | What I do after |
|---|---|---|
| Add a line about the 30-day plan guarantee to the Member's Guide (`members-guide.md` section 5.4 covers only an owner's own bot guarantee) | App agent | Nothing on the site |
| The home page says every visitor is told they are talking to an AI. The guide (section 4.5) says only the embed does that. Decide which is right | Owner and app agent | Change the home page text if it overclaims |
| Decide whether the BFCM copy and the Handover 7 notes should move to 11 December (they say 1st December) | Owner | Update `bfcm-festive-copy-v1.md` and the sign-up sequences if yes |
| Review of the Black Friday and festive copy (still open from session 7) | Owner | See `Handover-session-7.md` section 4 |

## 4. Open on my side

- Viral campaign: choose the social platforms to set up first (suggested X and YouTube and a Facebook page; the owner enters the passwords and the codes and accepts the terms). Load the broadcast emails BD1 to BD6. Record the Shorts. The kit is `Docos/social-accounts-kit-v1.md` and the memory note `botterverse-viral-campaign.md` has the rules.
- Sales page v4: check it on a real phone (only headless Chrome and a 390 px frame were used). The demo and FAQ bot boxes show a dashed placeholder in the design file and load on the live site where `{{domain}}` is replaced. Turning v4 into a theme page and a WordPress page is not started.
- The Google Docs 403 from the dashboard (Genesis runs cannot create a Doc): the Google connection may need re-authorising in the dashboard. Text can be recovered with `npx @aicopycoders/exodus read-doc <runId>`.
- `tools/publish-to-repo.py --dry-run` wants to update `wp-content/plugins/btv-sync/data/emails.json` in the repository. This was not part of the fee fix. Find out why before running the script.
- The FOUNDER40 plan and the closed-state days in `Handover-session-7.md` section 4 may need new dates now that FOUNDER50 ends on 11 December. Ask the owner.

## 5. Things to know

- **Database backups on the live server.** `wp db export` creates no file and prints no error, because `proc_open` is disabled and WP-CLI cannot run there. Use `mysqldump` instead. The working pattern (sent through `tools/live-ssh.sh` on standard input): read `DB_NAME` and `DB_USER` and `DB_HOST` and `DB_PASSWORD` with `grep` and `sed` from `public_html/wp-config.php` into shell variables without printing them and pass the password with `MYSQL_PWD`. Dump with `mysqldump --single-transaction` into `/home/btrvers/backups/<name>.sql` and stop if the file is smaller than 200 KB. `mysqldump` prints a harmless "Deprecated program name" notice.
- **`deploy.sh` for page text.** Page text lives in the database. Use `bash deploy.sh --wp=$HOME/public_html --host=botterverse.com --pages=home,pricing,faq --backed-up` from `~/botterversewp` and run it with `--dry-run` first. `--backed-up` confirms a database backup was taken.
- **Help articles route.** Local run: `BTV_WP=D:/Users/Quokka/Desktop/Websites/botterverse/public BTV_HOST=botterverse.debbie BTV_JSON=<json> php -d auto_prepend_file=<prepend file> tools/apply-docs.php` (PHP at `D:/Programs/Web/Wamp/bin/php/active/php.exe`). Live: send the JSON and the script as base64 through `tools/live-ssh.sh` into `~/tmp/<name>`, dry run and apply with `BTV_APPLY=1 BTV_SNAPSHOT=<file>`, then remove the folder.
- **Boosts and credits.** Boosts are the Botter Booster Packs. Credits are the contents of the packs and what each plan includes (memory note `botterverse-boosts-vs-credits`). The old pricing prototype in `Designs-WP/Pages` still says "boosts each month" for plan allowances. Ignore it.
- **Dates.** Sales copy for the Lab owners uses the American date format (December 11). Site and email copy use the ordinal format (11th December) because `{{cpn_dateend_founder50}}` prints "11th December".
- **Never name a competitor or any company** in sales copy. Use "a big AI company" and "Big AI". The model family names Claude and GPT and Gemini and Grok are allowed.
- **Subagents.** The sales page versions were written by Opus agents given a brief that carries the hard rules. Check their output with your own scripts (dashes and commas before "and" and "or" and "get" and company names and the fee) before reporting.

## 6. Writing rules

British English. No comma before "and" or "or". Hyphens only (no em or en dashes). Avoid the word "get" in prose. No opening platitudes. Be succinct. Put questions inline in the reply and never in a popup. Push back where warranted and ask when unsure. Use "per" for rates.
