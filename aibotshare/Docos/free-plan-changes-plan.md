# Plan: Apprentice Botter becomes a free plan

Written 12 December 2026. Updated with your decisions and the app agent's answers. Applied on local on 13 December, except where "Still to do" says otherwise. Nothing has gone to live.

## The free plan

| Item | What it includes |
|---|---|
| Price | $0, bought through FluentCart, no card |
| Bots | 1, built or bought |
| Credits | 300, granted once when the email address is confirmed. They never expire |
| Models | Everyday models |
| Safety scans | 5 per month |
| Sharing | Share link and embed with the powered-by tag |
| Also | Data export, buying on the Bot Market, buying Botter Booster Packs |
| Not included | Embed only, paywall, integrations, analytics, bot styles, the two bonuses |
| Affiliates | Not included. Members may apply and staff approve each application. Payouts aren't available in every country, including the EU |
| Cancelling | Ends at once. The credits stay. It can be chosen again with no second grant |

## Wording rules

- "300 credits", never "per month" and never "to start".
- "About 44 messages", never "per month".
- "Every paid plan" for monthly credits, the 30-day money-back guarantee and the Founders discount.
- "Free plan" and "no card needed". There's still no free trial of the paid plans.

## Decisions (agreed)

- The main buttons stay on paid plans, with "Or start free, no card needed" underneath.
- One free option only, with no annual version.

## What the app sends

Tag names are set against each hook under CRM Integration in the Back Office. These are the suggested names.

| When | Tags removed | Tags added |
|---|---|---|
| Free plan starts, once the email address is confirmed | Cancelled, Plan Ended, the three plan ending tags | Apprentice Botter |
| Member cancels the free plan | Apprentice Botter | Cancelled, Plan Ended |
| Upgrade, for example to Novice Botter | Apprentice Botter | Upgraded From Apprentice, Novice Botter |

- The app never applies "Customer".
- Choosing the free plan again sends the same tags, without a second grant of credits.
- Plan Ended isn't added if staff, a ban or account closure ends the plan.
- The app change and the website changes go live together.

## Step 1: FluentCart

- Done on local: the annual variation is deleted, variation 19 "Apprentice Botter" is $0 and the upgrade paths are changed.
- The Apprentice annual buttons on local still point at variation 20, so they're broken until step 3.
- Test a $0 checkout on local: no card asked for, the order completes and the app gives the plan.
- Check whether a $0 order starts the "subscription activated" event. The welcome emails depend on it.
- Repeat the changes on live in step 8.

## Step 2: CRM tags and automations

| Change | Detail |
|---|---|
| New tag "Free Member" | Add to `tags.json`. Added by the FluentCRM integration on each free FluentCart product |
| "Customer" | Added by the integration on each paid product instead of by "A0 Welcome" |
| Removing "Free Member" | Have each paid product's integration remove it, if it offers that. If not, an automation removes it when "Customer" is added |
| "A0 Welcome" | Remove its step that adds "Customer". It still removes "Lead". It already runs only once per contact |
| "O06 Winback" and "O15-4 Plan Ended" | End without sending if the contact has "Free Member" and not "Customer" |
| Founders emails (FB1 and FB2) | Add free members to the audience. They're due to go to "Lead" only |

The winback and plan ended emails can't be reused for free members. They say bots stay paused until a plan is bought, ask whether the plan cost too much and say unused credits are reset.

The app keeps applying "Apprentice Botter" and "Upgraded From Apprentice", so the upgrade sequences need no change.

## Step 3: Website pages

| Page | Changes |
|---|---|
| Sales page | Hero and sign-off guarantee lines. "Who pays for the chats" credits wording. "Running a shop" table and the "build and test for free" paragraph. "Every plan also includes" credits bullet. Bonus note about "$5 Apprentice Botter". Price table row. "There's no free plan and no free trial". Founders "every plan" lines. Guarantee and cancel paragraphs. FAQ answers on a free plan, running costs, API keys and selling on "$5" |
| Pricing | Price card shows Free with no annual price. Comparison table. Button goes to variation 19. Credits sentence |
| Home | Price card and comparison table as above. Guarantee lines |
| FAQ | "Is there a free plan?" becomes yes. Credits wording |
| Affiliates | Remove the Apprentice commission row. Keep the apply link |
| Founders | "All qualify" sentence, commission row and coupon answer |
| Custom GPT retired and Gemini Gems to skills | "Every plan has a 30-day money-back guarantee" |
| Banner | "40% off every plan" in `banners.json` |

## Step 4: Search descriptions

These are stored in WordPress and also feed `llms.txt`.

- **Home:** "Plans from $5 per month" is now wrong.
- **Pricing:** say that two months free applies to paid annual plans.

## Step 5: Emails

| Emails | Change |
|---|---|
| S01, C1, O01-03, O03-05, O04-02 | Monthly credits apply to paid plans only |
| O01-05, O03-07 | Plan advice should say Apprentice Botter is free |
| FB1, FB2, FND1, FND2-01 | "Every plan" becomes "every paid plan" |
| S30-A | Read through for anything that assumes a payment |
| E39 receipt | Check that it reads sensibly for a $0 order |

Edit the markdown sources in `Emails/build` as well as `emails.json`.

## Step 6: Help articles and elsewhere

- Help articles to change: Signing Up, Plans, What Credits Are and What Is Botterverse.
- Check: Change Plan, the cancelling article, Terms and the refund policy.
- Member's Guide bonus: it describes every plan as paid.
- FAQ bot in the Lab: update what it has been told.
- Marketing notes (`botterverse-brief.md` and `dashboard-fields.md`).

## Step 7: Test on local

1. New visitor chooses the free plan: no card, account created, 300 credits after confirming the email.
2. The contact has "Free Member" and "Apprentice Botter" but not "Customer".
3. The welcome email arrives in Mailpit.
4. Upgrade to Novice Botter: "Customer" added, "Free Member" removed, upgrade emails start.
5. Cancel a free plan: no winback or plan ended email. Choose it again: no second welcome.
6. Buy a Botter Booster Pack on the free plan.

## Step 8: Go live

1. Wait until the app change is on live.
2. Back up the live database.
3. Change FluentCart and the product integrations on live.
4. Deploy the pages, then sync the emails, automations, tags and banner.
5. Publish the help articles and search descriptions.
6. Place one free order on live and check the tags and the welcome email.

## Local results, 13 December

- A free order goes through without a card. The contact has "Free Member" and "Welcome Active" but not "Customer". The welcome email, receipt and app purchase email arrive.
- Adding "Cancelled" and "Plan Ended" to that contact sent no winback or plan ended email. This imitated the app's tags rather than cancelling in the Lab.
- Free orders ask for no billing address and name no payment method on the receipt page or receipt email. The code is in `btv-sync/includes/runtime.php`. The customer area hasn't been checked.
- The cart tagging rules are set by `tools/free-plan-feeds.php`. Run it on live in step 8.
- The checkout can't be tested in the built-in browser, which blocks its requests. Use Chrome.

## Still to do

- Test in the Lab: confirm the email for the 300 credits, upgrade, cancel, choose free again and buy a Botter Booster Pack.
- Help articles: the app's source files still say there's no free plan. Once the app agent updates them, build and apply them.
- Terms, refund policy, Member's Guide, FAQ bot and marketing notes.
- Ask the app agent: the purchase email says "Thanks for your purchase" and mentions changing a card.

## Released to live, 14 December

- Deploy repo commit `fa01386`. Database backup `~/backups/pre-freeplan-20261214.sql`.
- The owner made the FluentCart changes. Then `tools/free-plan-feeds.php`, eight pages, the sync without `--publish`, eight help articles, `seo.json` and `llms.txt`.
- `tools/build-docs.py` now handles a link to a heading in the same article.
- Checked: pages return 200 with no $5, the free checkout asks for no address and no payment method. No order has been placed on live.
- Left: the test order, the Member's Guide, the Founders share image and the FAQ bot.

