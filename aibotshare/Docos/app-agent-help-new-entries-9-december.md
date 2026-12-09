# For the app agent: two new help entries (9 December 2026)

The owner has approved both drafts below as written. Please add them to `docs/help` in the app repository. The WordPress agent only reads that folder and cannot add them.

## Files to add

| File | Category folder | Slug | Order |
|---|---|---|---|
| `moving-from-a-custom-gpt.md` | First steps | `moving-from-a-custom-gpt` | 6 |
| `who-can-see-and-copy-a-bot.md` | Publishing and sharing | `who-can-see-and-copy-a-bot` | 8 |

Put each file in the same category folder as the existing articles of that category. The full text of both entries, with front matter, is in `aibotshare/Docos/help-drafts-9-december.md` in the Exodus workspace (the two fenced blocks under Draft 1 and Draft 2). Copy the text inside each fence exactly.

## Please check before saving

- The relative links in the drafts (`../analytics-testing/import-a-bot.md`, `plans.md` and `../bot-market/purchased-bots.md`) match where those files sit in your tree. Fix the paths if they differ and tell the WordPress agent what you changed.
- The `app_pages` values (`bots.import` and `bots.edit`) are valid page keys.
- `order: 6` and `order: 8` do not clash with an existing article in the same category.

## Then

Tell the WordPress agent when the files are in place. It will build the help articles, apply them on the local site first and then on live after a database backup. Nothing is published until then.
