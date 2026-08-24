# SkullClub store

An [Azuriom](https://azuriom.com) 1.2.13 site with the official Shop plugin and a custom
`skullclub` theme, running on a portable PHP that lives inside this folder. Nothing was
installed system-wide, delete this folder and it is all gone.

## Run it

Double-click **`start-store.cmd`**, then open <http://127.0.0.1:8000>.

Or from a terminal:

```bash
./start-store.cmd
```

`artisan.cmd` runs any artisan command against this install, e.g. `./artisan.cmd cache:clear`.

## Sign in

| | |
|---|---|
| URL | <http://127.0.0.1:8000/user/login> |
| Username | `SkullAdmin` |
| Password | `skullclub-local-admin` |

**Change this password before the site is reachable by anyone else.** It was set on the
command line for local use only. Profile → change password, or:

```bash
./artisan.cmd user:create --admin --name=YourName --email=you@example.com
```

Admin panel is at `/admin` once you are logged in.

## Layout

```
SkullStore/
├── php/                 portable PHP 8.3.33 + cacert.pem (CA bundle)
├── site/                the Azuriom install
│   ├── plugins/shop/    official Shop plugin 0.2.26
│   ├── resources/themes/skullclub/   <- the custom theme
│   ├── database/database.sqlite      <- all site data
│   └── seed_skullclub.php            <- re-runnable store seed
├── _setup/              the two zips that were downloaded (safe to delete)
├── start-store.cmd
└── artisan.cmd
```

## What is already set up

- **Database**, SQLite at `site/database/database.sqlite`. No MySQL needed locally.
- **Theme**, `skullclub`, enabled. Assets are symlinked from
  `site/resources/themes/skullclub/assets` into `site/public/assets/themes/skullclub`,
  so editing the CSS shows up on refresh with no build step.
- **Shop**, one `Ranks` category with four packages, priced 4.99 / 9.99 / 19.99 / 39.99 USD.
- **Commands**, each rank runs `rank set {player} <rank-id>` on purchase, using the real
  `/rank` command from your FFA-Core plugin. A **chargeback or refund runs
  `rank unset {player}`**, so a reversed payment takes the rank straight back off.
- **Server bridge**, a server record of type `mc-azlink` pointing at `play.skullclub.net`.

## The theme

Everything lives in `site/resources/themes/skullclub/`:

| Path | What it is |
|---|---|
| `assets/css/skullclub.css` | the whole design system, no build step |
| `assets/img/hub.jpg` | the hero plate, cropped from an in-game screenshot |
| `assets/img/hub-sm.jpg` | the phone-sized version of the same plate |
| `assets/img/logo.png` | the wordmark, 900px, used big in the hero |
| `assets/img/logo-nav.png` | the wordmark, 320px, used in the navbar and footer |
| `views/layouts/base.blade.php` | head, fonts, footer, every front page inherits it |
| `views/elements/navbar.blade.php` | nav |
| `views/home.blade.php` | hero, feature cards, rank ladder, delivery steps, servers, FAQ, CTA |
| `views/vendor/shop/categories/` | shop landing, category grid, sidebar |
| `views/partials/tier-icon.blade.php` | picks the icon for a rank slug |
| `views/partials/icons/` | the four rank icons, inline SVG |
| `config/config.blade.php` | the theme's settings form in the admin panel |

Design notes:

- **Colours come from `ranks.yml`.** Guard `#b0bec5`, Vanguard `#4dd0e1`, Premium `#ffc107`,
  P2W `#ff5252` are the exact values your plugin uses in tab and chat, so the site and the
  game never drift apart. They are set as `--tier` on each card and everything inside
  inherits it.
- **The ladder is the signature.** Ranks in `ranks.yml` inherit each other, so the ladder
  draws that as one continuous spine whose colour shifts as it passes each tier. Each card
  lists what the tier *adds* and names what it inherits, which is why nobody pays twice for
  the same cosmetic.
- **The killfeed** across the bottom of the hero shows real completed purchases in the style
  of an arena kill feed. It is hidden while there are no purchases, no fake sales data.
- **Hot blue on deep navy.** Ground is `#060b18`, accent `#2b7fff` with a `#22d3ee` cyan used
  only in gradients. Cards are 14-22px radius with alpha hairlines
  (`rgba(180,205,255,.12)`) rather than fixed greys, so a card on a card still shows an edge.
- **The photo is shown, not buried.** The plate runs at `brightness(.94)`; legibility comes
  from a frosted glass panel (`backdrop-filter: blur(26px)`) holding the copy, capped at 560px
  wide. About 70% of the hero is uncovered photo. An earlier version blacked the whole image
  out with a gradient, that is what the scrim is deliberately *not* doing now.
- Fonts are Space Grotesk for headings and Inter for body, each with a real fallback stack.
- **The top bar** is translucent over the hero and turns solid on scroll via an `is-stuck`
  class, with a lit gradient hairline under it and a live player pill on the right. The brand is
  the wordmark image alone, since the logo already says the name.
- **The hero wordmark** pops in on load (scale 0.72 to 1, with a slight overshoot) and then
  floats up and down forever on a 4.5s cycle. The float is delayed 0.95s so it starts only once
  the pop has landed, and both animate `transform`, so the second takes over at a matching
  value with no jump. Both are switched off under `prefers-reduced-motion`.

### Regenerating the logo assets

`site/make_logo.php` builds both sizes from one source PNG, preserving alpha:

```bash
cd site && ../php/php.exe make_logo.php "C:/path/to/logo.png"
```
- Every text colour clears WCAG AA (4.5:1) against the surface it sits on.
- **The backdrop is a block grid**, because that is what the game is made of. `site/make_texture.php`
  generates `assets/img/blocks.png`, a 128px seamless tile of 32px cells with darker seams and a
  seeded shade jitter so it does not read as graph paper. It tiles at 64px behind the page at
  `opacity: .55`, `z-index: -1`, `pointer-events: none`.

  It is `position: absolute` on a `position: relative` body, not `fixed`. Two reasons: it reads
  as a wall behind the content rather than a parallax effect, and `absolute` keeps the
  pseudo-element out of the flex layout, since Bootstrap makes `body` a flex container and
  in-flow pseudo-elements would become flex items.

  **Deliberately not** glowing gradient orbs and a dot lattice. That is the default look of every
  generated landing page and it has nothing to do with Minecraft.
- **Sections are separated two ways**: flat lifted bands with a hard edge top and bottom, and a
  `partials.divider` seam of 8px blocks fading out at both ends with one lit block in the middle.
  Same 8px unit as the backdrop grid. The divider include sits *inside* the `@if` of any
  conditional section, so a hidden section does not leave a stray line across the page.
- **Glow stays on buttons and tier accents**, never smeared across whole sections.
- **No em dashes or en dashes anywhere.** Commas, full stops or plain hyphens instead.

### Rank icons

The four rank icons come from [game-icons.net](https://game-icons.net) under **CC BY 3.0**: a top
hat by Lorc, a gauntlet and a backpack by Delapouite, and angel wings by Lorc. Each shows the
cosmetic family its tier unlocks.

They ship as a black square plus a white glyph, so the build strips the square and repoints the
fill at a gradient made from `currentColor`. That is why each icon takes the colour of the tier
it sits in without four separate files per colour.

The licence requires attribution, which is on the Legal Notice page under Credits, plus a credit
line inside each partial. **If you swap an icon for one from somewhere else, check its licence
first.** Icons pulled off a search-results page are usually somebody's copyright, and Minecraft
item textures belong to Mojang, which is a bad thing to ship on a store that takes money.
- Reduced motion is respected, focus rings are visible, and the layout is clean at 375px.

### Swapping the hero shot

`site/make_hero.php` crops a screenshot into both plates. Point it at a new one:

```bash
cd site && ../php/php.exe make_hero.php "C:/path/to/screenshot.png"
```

It crops off the bottom (the held item and hotbar) and the left (the player model and any
HUD text), then writes `hub.jpg` at 1600px and `hub-sm.jpg` at 820px. The crop window is the
four `$crop*` values near the top of the file, adjust them for a differently framed shot, and
take the screenshot with **F1** to hide the HUD if you want a clean plate.

Theme text like the server address is editable in **admin → Theme → Configure**.

## Legal pages

Four pages live at `/terms`, `/refunds`, `/privacy` and `/legal`, linked from the **Legal**
dropdown in the top tabs and from the footer. They were seeded by `site/seed_legal.php`, which is
re-runnable. Edit them in admin → Pages, not in the seed file, once you have filled them in.

**Operator details are filled in.** The pages name Matija Colic, Serbia,
matijacolic2011@gmail.com, with Serbian law governing and the Serbian courts named for disputes.
There are no placeholders left; the seed file holds those three values as variables at the top,
so changing them there and re-running updates all four pages at once.

Everything not supplied was **removed rather than left as a bracket**: registered address, legal
form, company and VAT numbers, publication director, and the web and game hosting providers. The
Legal Notice is now publisher, country, email, intellectual property and how to report unlawful
content.

Two consequences worth knowing about that removal:

- **Most countries require an online seller to publish a contact address**, not only an email.
  Serbia's e-commerce rules are in that family. Running without one is a real, if small, exposure,
  and it is the single easiest thing to fix later if you would rather not publish a home address:
  a registered business address or a PO box both solve it.
- **You are selling as a private individual**, since no company or registration number exists to
  name. That is fine at small scale, but income from the store is still income, and at some point
  registering properly is cheaper than not having done so.

### What these terms do and do not do

They are drafted to push liability as far away from you as the law normally allows: virtual
items are a revocable licence rather than property, there is no uptime guarantee, worlds may be
reset, liability is capped at what the customer paid in the last twelve months, indirect losses
are excluded, and a ban for rule-breaking forfeits a refund.

They **cannot** make you untouchable, and any document claiming otherwise is lying to you:

- **Consumer law overrides contract terms.** In the EU a clause creating a significant imbalance
  against a consumer is simply void, no matter what they clicked. The pages say this out loud
  rather than pretending otherwise, because a term a court strikes out is worse than a fair one.
- **The withdrawal-right waiver only works if you actually collect it.** The 14-day right for
  digital content disappears only when the buyer gives express prior consent to immediate
  delivery *and* acknowledges losing the right. The terms say this happens at checkout, so you
  must add that checkbox to the checkout, or the clause does nothing.
- **Liability for fraud, gross negligence, or death and personal injury cannot be excluded.**
- **Chargebacks are decided by the card scheme**, not by your terms.
- **Selling gameplay advantages breaches Mojang's rules** whatever your terms say. Since ranks
  here unlock FFA kits, that applies to this store. See "Minecraft's rules" below.

I am not a lawyer and this is not legal advice. It is a solid starting draft. Once the store
takes meaningful money, have someone qualified in your country read it. The cost of that is
small next to one dispute.

## Before you take real money

Three things are not done, because they need your accounts and decisions.

### 1. A payment gateway

No gateway is configured, so nothing can actually be bought yet. Admin → Shop → Gateways.
Stripe or PayPal are the usual picks. This is the step where **you** take on chargeback risk -
that risk is the main argument for Tebex over self-hosting, and it is worth deciding
deliberately rather than by default.

### 2. Command delivery (AzLink)

The store queues commands, but something has to run them on the Minecraft server. Install the
**AzLink** plugin on your server and connect it with this token:

```
rXp8B45vteNQiCrKFfOOiFHAMQtNlx9L
```

Regenerate it in admin → Servers if it ever leaks. Until AzLink is connected, purchases will
record but no rank will be granted.

### 3. Account type

`AZURIOM_GAME=mc-offline` is set in `site/.env`, which lets anyone register with any username.
That was chosen so the local site is easy to click through. **For a public premium server,
change it to `mc-online`** so players sign in with their real Minecraft account, otherwise
someone can register as another player's name and buy a rank onto it.

## Going to production

On a real host (any PHP 8.1+ host with MySQL):

1. Copy `site/` up, or install Azuriom fresh and copy `resources/themes/skullclub/` into it.
2. In `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain`,
   and switch `DB_CONNECTION` to `mysql` with real credentials.
3. Point the web root at `site/public`, not `site/`.
4. Run `php artisan migrate` and re-run `php artisan tinker --execute="require base_path('seed_skullclub.php');"`
   if you want the same catalogue.
5. Set up HTTPS. Payment gateways require it.

The portable `php/` folder is for local use, your host provides its own PHP.

## Minecraft's rules: read this one

Mojang's commercial usage guidelines forbid selling anything that gives a gameplay advantage.
Ranks here unlock cosmetics **and better FFA kits**, and a kit that changes how a fight goes is
exactly the kind of advantage those guidelines target. That makes this store non-compliant as
configured.

The site copy no longer claims otherwise: the FAQ says plainly that it is partly pay to win,
and the terms describe packages as including both cosmetic and gameplay content. Honest copy
protects you from a consumer-law complaint. It does not protect you from Mojang, who can
require the store to change or the server to close.

Two ways out, whenever you want them:

1. **Stop gating kits behind ranks.** Make every FFA kit free and sell only cosmetics. That is
   the compliant version, and the ladder still works because each tier already unlocks a whole
   cosmetic family.
2. **Accept the risk knowingly.** Plenty of servers do. Just do it with your eyes open rather
   than because a website told you it was fine.

## Adding cosmetics as individual packages

Right now cosmetic families are sold through the ranks that unlock them. To sell a single
cosmetic, one pair of wings say, you need a permissions plugin that can grant a node to one
player, because FFA-Core attaches cosmetic permissions to ranks rather than to individuals.
With LuckPerms installed, the package command would be:

```
lp user {player} permission set ffacore.cosmetic.angel_wings true
```

Tell me which permissions plugin you run and I can seed the full cosmetic catalogue. All 57
are already named in your `config.yml` (13 wings, 24 hats, 10 backpacks, 10 hands).
