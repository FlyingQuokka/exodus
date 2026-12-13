# Handover: Botterverse site, session 8 (written 1 December 2026, updated 2 December)

Read this first. Then read `Handover-session-7.md` for the open items that are still open (its sections 3 and 4 and 5) and `Handover-session-6.md` for the full record of earlier work. Then read `Handover-session-5.md`: the facts that must stay right in copy (section 5) and the writing rules (section 6) and the routes to the live site (section 8). This file records what changed between 25 November and 2 December and what is open now. Where sections 2A and 2B differ from section 2 or 4, the later section is right.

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

## 2A. Done on 2 December 2026

**Sales page as home (done on 1 and 2 December, live).** The sales page was made the home page: `pages/getbottered-001-first-draft.html` (then named `home-002-sales-v1.html`) copied over `pages/home.html`, with `assets/css/btv-sales.css` (everything scoped under `.sales`) and a change to `inc/assets.php`. The previous home page is `pages/home-001-original-layout.html` (then named `home-001-main-v1.html`). Committed to both repositories and deployed. **Live still shows this version.**

**Founders banner.** Its Advanced Ads expiry was still 30 November so it stopped showing on live. The owner fixed the date in Advanced Ads and `btv-sync/data/banners.json` now has `"ends": "2026-12-12 04:59:59"` to match the coupon.

**Bonuses (local and live).** `members-guide.pdf` and `bot-starter-packs-bonus.zip` (in `Bonuses`) are attached to product 45, variations 21 to 30 (Novice Botter and above, monthly and annual), labelled "Bonus 1: Member's Guide" and "Bonus 2: Bot Starter Packs". Apprentice Botter, the Botter Booster Packs and bump products have none. The files are in `wp-content/uploads/fluent-cart/` with a `.htaccess` that denies direct access (direct URL 403, signed buyer link 200, checked on live). No real purchase was made. Existing Novice Botter and above orders will also show them. Live backup before the change: `/home/btrvers/backups/pre-bonus-downloads-20261202.sql`.

**Download order changed on 2 December (local only so far).** The owner wants the starter packs first: on local the labels are now "Bonus 1: Bot Starter Packs" and "Bonus 2: Member's Guide". **Live still has the Member's Guide first.** FluentCart lists downloads by row id, so the two rows of `fct_product_downloads` swap their contents (including `download_identifier`, which is unique, so park both on temporary values first). Take a database backup before doing it on live. The app agent's `wp-agent-bonus-packs.md` still says the guide goes first.

**Pack terms.** Buyers may use and change the bots, sell access and list them with Personal use, Resell rights or Master resell rights. Not PLR. They may not share or sell the pack files.

**Old test product.** "Members Guide" (post 302, slug `test-bump-product`) was removed from local. It never existed on live. Its rows are saved in the local `backups/test-product-302-removed-2dec.json`.

**Two sales pages from here (local only, not committed, not live).**
- `/getbottered/` (new page, local page 600, title "Get Bottered", template `page-landing`) holds the sales page. Source copy that installs: `pages/getbottered.html`. Current version: `pages/getbottered-002-bonus-section.html`.
- `/` (home) is back to the original: `pages/home.html` equals `pages/home-001-original-layout.html`.
- Versioned files are named `{page-name}-nnn-{short-title}.html` (owner's rule of 2 December): page-name is the page (`home` or `getbottered`) and short-title is 2 or 3 words on the main change in that version. Both pages will have many revisions: edit or add a versioned file, then copy it over `home.html` or `getbottered.html`. The `sales-page-vN` design files are no longer maintained.
- `bin/install-pages.php` has a `getbottered` entry. `inc/assets.php` loads `btv-sales.css` on any page wrapped in `.sales`.
- getbottered-002 adds the bonus section (starter packs first), full tier names throughout ("Novice Botter" and so on) and names OpenAI once, in the first P.S.

**To take the pages live:** back up the database, copy the files to the `botterversewp` repository (rename its old `home-001-main-v1.html` and `home-002-sales-v1.html` there too), check that `deploy.sh` accepts `getbottered`, then deploy `--pages=home,getbottered` with a dry run first. At the same time swap the live download order (see "Download order changed" above) so that Bot Starter Packs is Bonus 1 on the page and in the downloads: database backup first, then swap the two rows and check that both signed links download the right file.

## 2B. Taken live on 2 December

- **Home** is the original layout again and `/getbottered/` was created (live page 540, content equal to `pages/getbottered.html`). Repository `botterversewp` commit `88d7299`, pushed and deployed with `--pages=home,getbottered`. `deploy.sh` now accepts `getbottered`. Database backup: `/home/btrvers/backups/pre-getbottered-20261202.sql`.
- **Download order** swapped on live: Bot Starter Packs is Bonus 1 and the Member's Guide is Bonus 2. Both signed links download the right file.
- **Resolved, see 2C:** a Pretty Link named "Get Bottered" (slug `getbottered`, created 25 November) redirects `botterverse.com/getbottered/` to `lab.botterverse.com/register` before WordPress can serve the page. `tryit` goes to the same place. Waiting for the owner to choose: remove that Pretty Link or give the page another slug.
- The Exodus repository changes are not committed.

## 2C. Sales page moved to `/getbotterverse/` (2 December, local and live)

The owner chose a new slug so that the `getbottered` Pretty Link can stay. On local the page (600) is now slug `getbotterverse` with title "Get Botterverse". Source files are `pages/getbotterverse.html` (installs), `pages/getbotterverse-001-first-draft.html` and `pages/getbotterverse-002-bonus-section.html` (current). `install-pages.php` and `site/deploy.sh` use the new slug. Sections 2A and 2B use the old name.

**Live (done 2 December).** `botterversewp` commit `557b6ec`, pushed and deployed. Live page 540 was renamed to slug `getbotterverse` and title "Get Botterverse". Database backup: `/home/btrvers/backups/pre-getbotterverse-slug-20261202.sql`. Checked: 200, nine buttons, both bots, Bot Starter Packs as Bonus 1. The Pretty Link "Get Bottered" now points to `https://botterverse.com/getbotterverse` (seen at the check, not changed by Claude), so `/getbottered` lands on the sales page. `tryit` still goes to the Lab register page.

## 3. Waiting on others

| Item | Who | What I do after |
|---|---|---|
| Add a line about the 30-day plan guarantee to the Member's Guide (`members-guide.md` section 5.4 covers only an owner's own bot guarantee) | App agent | Nothing on the site |
| The home page says every visitor is told they are talking to an AI. The guide (section 4.5) says only the embed does that. Decide which is right | Owner and app agent | Change the home page text if it overclaims |
| Decide whether the BFCM copy and the Handover 7 notes should move to 11 December (they say 1st December) | Owner | Update `bfcm-festive-copy-v1.md` and the sign-up sequences if yes |
| Review of the Black Friday and festive copy (still open from session 7) | Owner | See `Handover-session-7.md` section 4 |

## 4. Open on my side

- Viral campaign: choose the social platforms to set up first (suggested X and YouTube and a Facebook page; the owner enters the passwords and the codes and accepts the terms). Load the broadcast emails BD1 to BD6. Record the Shorts. The kit is `Docos/social-accounts-kit-v1.md` and the memory note `botterverse-viral-campaign.md` has the rules.
- Sales page: check it on a real phone (only headless Chrome and a 390 px frame were used). Local pages need the local bot ids written into the local database after each install (live ids do not work locally).
- The Google Docs 403 from the dashboard (Genesis runs cannot create a Doc): the Google connection may need re-authorising in the dashboard. Text can be recovered with `npx @aicopycoders/exodus read-doc <runId>`.
- `tools/publish-to-repo.py --dry-run` wants to update `wp-content/plugins/btv-sync/data/emails.json` in the repository. This was not part of the fee fix. Find out why before running the script.
- The FOUNDER40 plan and the closed-state days in `Handover-session-7.md` section 4 may need new dates now that FOUNDER50 ends on 11 December. Ask the owner.

## 5. Things to know

- **Database backups on the live server.** `wp db export` creates no file and prints no error, because `proc_open` is disabled and WP-CLI cannot run there. Use `mysqldump` instead. The working pattern (sent through `tools/live-ssh.sh` on standard input): read `DB_NAME` and `DB_USER` and `DB_HOST` and `DB_PASSWORD` with `grep` and `sed` from `public_html/wp-config.php` into shell variables without printing them and pass the password with `MYSQL_PWD`. Dump with `mysqldump --single-transaction` into `/home/btrvers/backups/<name>.sql` and stop if the file is smaller than 200 KB. `mysqldump` prints a harmless "Deprecated program name" notice.
- **`deploy.sh` for page text.** Page text lives in the database. Use `bash deploy.sh --wp=$HOME/public_html --host=botterverse.com --pages=home,pricing,faq --backed-up` from `~/botterversewp` and run it with `--dry-run` first. `--backed-up` confirms a database backup was taken.
- **Help articles route.** Local run: `BTV_WP=D:/Users/Quokka/Desktop/Websites/botterverse/public BTV_HOST=botterverse.debbie BTV_JSON=<json> php -d auto_prepend_file=<prepend file> tools/apply-docs.php` (PHP at `D:/Programs/Web/Wamp/bin/php/active/php.exe`). Live: send the JSON and the script as base64 through `tools/live-ssh.sh` into `~/tmp/<name>`, dry run and apply with `BTV_APPLY=1 BTV_SNAPSHOT=<file>`, then remove the folder.
- **UpdraftPlus** takes a daily backup of the live database and files. Still take a `mysqldump` just before a change so there is a restore point from that moment.
- **Boosts and credits.** Boosts are the Botter Booster Packs. Credits are the contents of the packs and what each plan includes (memory note `botterverse-boosts-vs-credits`). The old pricing prototype in `Designs-WP/Pages` still says "boosts each month" for plan allowances. Ignore it.
- **Dates.** Sales copy for the Lab owners uses the American date format (December 11). Site and email copy use the ordinal format (11th December) because `{{cpn_dateend_founder50}}` prints "11th December".
- **Never name a competitor or any company** in sales copy, with one exception the owner chose on 2 December: the first P.S. of the sales page says "OpenAI, a big AI company". Use "a big AI company" and "Big AI". The model family names Claude and GPT and Gemini and Grok are allowed.
- **Subagents.** The sales page versions were written by Opus agents given a brief that carries the hard rules. Check their output with your own scripts (dashes and commas before "and" and "or" and "get" and company names and the fee) before reporting.

## 6. Writing rules

British English. No comma before "and" or "or". Hyphens only (no em or en dashes). Avoid the word "get" in prose. No opening platitudes. Be succinct. Put questions inline in the reply and never in a popup. Push back where warranted and ask when unsure. Use "per" for rates.

## 7. Affiliate applications (3 December, local only)

Source: `docs/handoffs/wp-agent-affiliate-application-emails.md` in the app repository (`public/lab` of the local site). Release only after the app's affiliate applications stream is live. On 3 December `lab.botterverse.com/register?affiliate=1` showed no affiliate line, so it was not live.

Done on local: O08-1 and M3-preview (sources and `emails.json` and local sync), eight help articles (snapshot `output/docs-snapshot-local-3dec.json`) and the affiliate page, which keeps both links: the top button goes to `/pricing/` and a line under it ("No plan yet? Create an account and apply to join") goes to `https://lab.{{domain}}/register?affiliate=1`. Committed on the `dev` branch of this workspace repository. Nothing copied to the `botterversewp` repository.

To release: database backup, then the two emails by the sync route, the eight help articles and `--pages=affiliates`, with dry runs first. Do not deploy the affiliates page or sync live before then.

The owner decided on 3 December to leave the affiliate page's wording as it is, including "Choose Novice Botter or above" and the rule about dropping to Apprentice.

## 8. Rug pull sales page (5 December, local only)

New sales page version `site/btv-theme/pages/getbotterverse-003-rug-pull.html`, copied to `getbotterverse.html` and installed on local. Written for the 11 December deadline only; a later page is to replace it after that date. Its extra styles are the `.v3` rules at the end of `assets/css/btv-sales.css`. The previous version stays as `getbotterverse-002-bonus-section.html`. `Designs-WP/Pages/sales-page-v5.html` was the design draft and is no longer maintained. **Live (done 5 December).** Workspace `dev` commit `25fe4ae`; `botterversewp` commit `b5e27f7`, pushed and deployed with `--pages=getbotterverse` (live page 540). Database backup: `/home/btrvers/backups/pre-rugpull-page-20261205.sql`. Checked: 200, seven main buttons, price table stacks on a narrow screen and both bots load. The demo and FAQ bots do not load on local because the page uses the live ids.

**Do not run `tools/publish-to-repo.py` until the affiliate applications release.** On `dev` it would also copy the affiliate page and the two affiliate emails (section 7). The three sales page files were copied into `botterversewp` by hand.

## 9. Affiliate applications released to live (5 December)

Done on live after the app's release showed on the register page. `botterversewp` commit `ac54ad3`, deployed with `--pages=affiliates`. O08-1 and M3-preview were changed directly in `fc_campaigns` (rows 114 and 17) by a one-off script rather than a full sync, so nothing else was touched. Old values: `/home/btrvers/backups/two-emails-before-20261205.json`. Nine help articles republished (the eight in the note plus `settings`), local first then live; live snapshot `/home/btrvers/backups/docs-snapshot-affiliate-20261205.json`. Database backup: `/home/btrvers/backups/pre-affiliate-applications-20261205.sql`.

The warning in section 8 about `publish-to-repo.py` and the affiliate files no longer applies. The script would still add the BD1 to BD6 and BC1 entries to the live repository's `emails.json`.

Open: the terms need a new section 8 (owner, `terms-affiliate-applications.md` in the app repository). The menu order sentence in email T1 was corrected on local and live the same day (live row 2 in `fc_campaigns`, backup `pre-menu-line-20261205.sql`, repository commit `4f75f0a`).

## 10. Help articles of 9 December and two drafts (9 December)

The five articles in `wp-agent-help-republish-9-december.md` (`data-export`, `email-and-password`, `import-a-bot`, `member-menu`, `signing-up`) were republished on local and then live. Live snapshot `/home/btrvers/backups/docs-snapshot-9dec-20261209.json`; database backup `/home/btrvers/backups/pre-help-9dec-20261209.sql`.

Two new help entries are drafted in `Docos/help-drafts-9-december.md` for the owner to approve: "Moving From A Custom GPT" and "Who Can See And Copy A Bot". Nothing is published. If approved the app agent adds the files in the app repository first.

## 11. Two help entries published (9 December 2026)

`moving-from-a-custom-gpt` and `who-can-see-and-copy-a-bot` were approved by the owner and added to the app's `docs/help` by the app agent. Applied on local and live with the help route (77 unchanged and 2 new). Live backup `/home/btrvers/backups/pre-help-new2-20261209.sql` (19.3 MB, dump completed) and snapshot `docs-snapshot-new2-20261209.json`. The drafts file `Docos/help-drafts-9-december.md` is now only a record. The suggested links from the marketing site (FAQ and How it works and Bot Market pages) were not added.

Links to the two new help entries added to the marketing pages on 9 December 2026 and live: FAQ (new question "Can people see my instructions?" and a link on "Can I move my custom GPT?"), How it works (Build your bot row) and Bot Market (note under the four licences). Live backup `/home/btrvers/backups/pre-help-links-20261209.sql`. Live repo commit `2c914f2`.

## 12. Styles (looks) switchable by one setting (9 December 2026, local only, not live)

**What it is.** The look is now held in `site/btv-theme/assets/css/styles/`, one file per style named after the style. `pleasant-pink.css` is the default and lists every style variable (colours, text colours, lines, shapes, shadows, fonts). It always loads first. The chosen style loads last and lists only what differs, plus any ordinary rules it needs under `html[data-style="name"]`. `nightshift.css` is the dark style and includes fixes for the help centre plugin's own light colours.

**How it is chosen.** `inc/style.php` reads the site option `btv_style` (default `pleasant-pink`, an unknown name falls back to it) and prints `data-style` on the `<html>` tag, so there is no flash and no script. The login screens use it too. Visitors cannot change it. To change it, use **Appearance > Site Style** in the WordPress admin (admins only). The list shows every file in `styles/`, so a new style appears once its file is added, and it says which styles have their own email style. The same setting switches the emails.

**What changed in the base CSS.** Every raw colour and fixed corner radius and shadow in `btv-theme.css` and `btv-home.css` and `btv-pages.css` and `btv-sales.css` and the login file is now a variable. The second token set (`--bv-*`) is gone, merged into the main one. A new style needs only a new file in `styles/`.

**Checked.** Eight pages (home and pricing and FAQ and Bot Market and How it works and Affiliates and Support and Founders) are pixel-identical before and after on the default style (the only differences are an animated mascot and a random sum question and the FAQ bot frame loading). Nightshift was checked on home and pricing and sales page and docs index and a docs article and support.

**Not covered by a style yet.** The logo and the Certified seals and banner images (colours are in the image files), the illustrations drawn by `btv-pictures.js`, the editor palette in `theme.json`, and the plain error page in `inc/die.php` (inline CSS). In Nightshift the logo wordmark is dark on dark, so it needs a light logo version before that style is used.

**Live.** Not released. The route is a copy of the theme files (CSS and PHP, no database change) through the live repo and `deploy.sh`.

## 13. Email styles (9 December 2026, local only, not live)

**What it is.** Each style has one fixed CSS file for emails in `site/btv-sync/templates/email-styles/`, named like the site style (`pleasant-pink.css`, `nightshift.css`). Fixed values only, because email apps do not read CSS variables. The site's style files keep their variables and are unchanged by this.

**How it works.** The three layouts (`email.html` for FluentCRM, `wp-email.html` for WordPress's own emails and the two subscription link emails, `cart-email.html` for FluentCart and the Fluent Forms summary) hold no colours. Each has its own structural style block and a `{{style_css}}` block. When an email is sent, `btv_email_finish()` in `includes/runtime.php` reads `btv_style` (the same option as the site; a style with no email file uses Pleasant Pink), puts that file into `{{style_css}}`, fills `{{c.name}}` placeholders (Outlook `bgcolor` attributes) and writes every rule inline with the inliner FluentCRM ships. The style blocks stay for phone sizes and dark mode. Smart codes such as `{{contact.first_name}}` and `##crm.unsubscribe_url##` are protected during inlining.

**Palette.** The `.bv-c-*` rules at the top of each email style name the colours. The plugin uses them when it recolours the light colours that FluentCart and Fluent Forms write into their emails.

**Checked.** The four sample emails (FluentCRM, WordPress plain, subscription link, FluentCart) are pixel-identical to before in light and in device dark mode, with one deliberate change: the button text in the subscription emails now stays white in dark mode (it turned pink before). Without the style block (as some apps show it) the emails now keep their colours and fonts. Nightshift renders dark with a white logo strip.

**Notes.** Emails already sent keep their look. The email bodies in `Emails/build` hold no colours, so nothing in the FluentCRM database needs changing. Only the FluentCRM and WordPress layouts follow the reader's dark mode; the FluentCart layout stays light in Pleasant Pink.

**Live.** Not released. The route is a copy of the plugin files (no database change).

## 14. Styles released to live (9 December 2026)

Sections 12 and 13 plus the tagline colours (home tagline and marquee and floating button and footer, footer now "Build it. Share it. Sell it." centred under the logo) are live. Live repo commit `6ecfe16`, deployed with `--pages=home`. Backups: `/home/btrvers/backups/pre-styles-20261209.sql` (database) and `pre-styles-files-20261209.tgz` (the theme and plugin folders as they were). Live uses Pleasant Pink (the option is unset, so the default applies). Checked: home, pricing, FAQ, Bot Market, help, sales page and login load with the style; a test email render on live inlines the style and keeps smart codes. The two local-only tools in `bin/` and `emails.json` were not copied.

**Email logo per style (9 December 2026, local).** A style can have its own email logo next to its CSS, named `<style>-logo.png` (PNG only, since most email apps do not show SVG). `nightshift-logo.png` is a 600 pixel copy of the official light logo, so Nightshift emails have a dark header. Pleasant Pink keeps the logo chosen in the media library. Local email goes to Mailpit (http://localhost:8025). Live since 9 December 2026 (live repo `1502da9`, backups `pre-emaillogo-20261209.sql` and `pre-emaillogo-files-20261209.tgz`).

**Sales page 004 (10 December 2026, local and live).** `site/btv-theme/pages/getbotterverse-004-customer-reach.html`, copied to `getbotterverse.html`, built from `Designs-WP/Pages/sales-page-v6.html` (FOUNDER50 to December 11). Uses the existing `.v3` styles. `sales-page-v7.html` is the design for 12 December to 1 January (FOUNDER40) and is not built yet. `botterversewp` commit `2585c84`, deployed with `--pages=getbotterverse` (live page 540). Database backup: `/home/btrvers/backups/pre-sales-004-20261210.sql`. Checked: 200, seven main buttons, both bots, styles load. `publish-to-repo.py` also wanted to add the BD1 to BD6 broadcast emails to `emails.json`. That change was left out of the commit.

**Help pages live (10 December 2026).** `custom-gpt-retired` (live page 566) and `gemini-gems-to-skills` (live page 567), both on the `page-landing` template and in the `$restyled` list in `inc/assets.php` so `btv-pages.css` loads. Dates use the US style (December 11, December 17). `botterversewp` commit `0414050`. Database backup `/home/btrvers/backups/pre-help-pages-20261210.sql`. Checked: 200, headings and eyebrows styled. Not done: Yoast titles and descriptions, menu or footer links. The `emails.json` BD1 to BD6 change was again left out of the commit.

**Help pages Yoast fields (10 December 2026, local and live).** Title, description and focus keyword set by a one-off PHP script (post meta `_yoast_wpseo_title`, `_yoast_wpseo_metadesc`, `_yoast_wpseo_focuskw`). No other page on either site has these fields set. Titles: "Custom GPT retired? What to do now - Botterverse" and "Gemini Gems become skills: what to check - Botterverse". Live backup `/home/btrvers/backups/pre-help-yoast-20261210.sql`.

**SEO, share images and llms.txt (10 December 2026, local and live).** Data in `tools/seo.json`, applied by `tools/apply-seo.php` (run locally with `--wp` and `--host`; on live it was sent to `/tmp` through `tools/live-ssh.sh` with `--json`). Sets the Yoast title, description and focus keyword on the main pages, noindex on feedback, cart, checkout, order-review, receipt and account (they left the sitemap), the default share image and per-page images (sales page, Founders, both help pages) and the llms.txt page list (manual mode). Images are built by `tools/make-share-images.py` (Chrome headless, card HTML in `Designs-WP/Share`) into `btv-theme/assets/img/share`. `inc/seo.php` now fills llms.txt link descriptions from the Yoast description. The old live llms.txt (from 29 October, with the old name and empty links) was not Yoast's by its hash check, so it was moved aside to `~/backups/llms-pre-seo-20261210.txt` and Yoast rebuilt it. Local llms.txt links stay empty because the local site discourages search engines (no canonical). `botterversewp` commit `25f8e6c`. Live backup `/home/btrvers/backups/pre-seo-20261210.sql`. The site tagline ("Your One Stop Shop for creating and selling your AI Bots.") still heads llms.txt and was not changed. On 12 December nothing here needs changing: the Founders title, description and image have no percentage or date.

## Novice Botter at $37 and the checkout fee (11 December 2026)

- The owner set Novice Botter to $37 a month and $370 a year in FluentCart, local and live. The Lab is being changed by the app agent.
- Home, pricing, getbotterverse (v6), founders, affiliates and the prepared getbotterverse-005 and founders-002 files now show $37. Founders 50% is $18.50 and Founders 40% is $22.20. Affiliate commission on Novice is $18.50 then $7.40.
- "Selling fee" is now "checkout fee" everywhere on the site. It includes card fees and refunds. Apprentice Botter can't take payments.
- botterversewp commit 997fb08 deployed. Live backup: ~/backups/pre-novice37-20261211.sql.
- Sales page v8 design: Designs-WP/Pages/sales-page-v8.html (three ways to charge, the own-AI-account comparison, one bill, new FAQs and the Gems fix). Not installed on the site.

## After-deadline switch live (12 December 2026)

- Owner expired FOUNDER50 and activated FOUNDER40 on live. Sales page v8 (theme file getbotterverse-006-v8.html), the FOUNDER40 Founders page, the table CSS, the FOUNDER40 banner (Advanced Ads id 575, published by hand because deploy --publish would also publish new automations) and the reworded FB1, FB2, FND2-01 and FND2-02 emails went live. botterversewp commit 210c526. Backup: ~/backups/pre-founder40-20261211.sql.
- The old banner (id 278) is a draft. Campaigns FB1 and FB2 are drafts and nothing has been sent. BD1 to BD6 stay local only and are obsolete.
- Source files for the reworded emails: Emails/build/broadcast-founders.md and seq-founders-page.md. golive-dec12-sales-page.md is superseded by this.

**12 December, sales page tweaks live:** feature headings now use the Lab's labels, wording tweaks, GPT export zip import mentioned, fixed column widths for two tables (`btv-sales.css`). Repo commit 173daac. Backup `~/backups/pre-salestweaks-20261212.sql`.
