# Design

<!-- impeccable:design-schema 1 -->

## World

Heritage private banking — "engraved correspondence". Ivory laid-paper ground, deep navy ink, gold foil accents, serif display type paired with an institutional American grotesque, hairline double-rules, and a ford-arch/keystone mark. The mood is a letterhead from a bank that has existed for a century: formal, engraved, unhurried. Dark surfaces are deep navy, never green.

## Color

Site tokens live in `resources/css/site.css` `:root` (plain CSS vars, not Tailwind theme):

- `--primary` `#1d3a6b` — navy ink: buttons, links, accents, icon-wraps
- `--primary-hover` `#152c52`, `--primary-bright` `#2e5288` (glows, footer rules)
- `--secondary` `#d8b96a` — light gold for text/icons on dark surfaces
- `--gold` `#a8832f`, `--gold-deep` `#7a5c1c` — foil accents: hairline rules, eyebrows, keystone, hover states
- `--bg` `#f7f3ea` ivory paper, `--bg-alt` `#eee8d9` alternating band
- `--bg-dark` `#0e1a33`, `--bg-dark-2` `#142343` — topbar, dark sections, footer, phone mockup
- `--text` `#1c2740` navy-black ink, `--text-muted` `#4f5a75`, `--text-light` `#828aa0`
- `--border` `#d8cfba` warm hairline, `--overlay` navy hero scrim

Tailwind `@theme` tokens in `resources/css/app.css` (`night-*`, `gold-*`, `coal-*`, `ivory`, `mist-*`) drive the member dashboard, transactions, and admin console. `night-*`/`coal-*` resolve to navy; `gold-*` resolves to actual gold.

## Type

- **Fraunces** (serif display) for headings, numerals of consequence, the wordmark — self-hosted via bunny through `@viteFonts` in all layouts. `--serif` aliases it.
- **Libre Franklin** (institutional grotesque) for body, UI, microcopy. `--sans` aliases it.
- Headings: serif, weight 500–600, `text-wrap: balance` — deliberately not heavy; the engraving metaphor means hairline confidence, not boldness.
- Eyebrow labels: uppercase grotesque, wide tracking, gold-deep color, flanked by hairline rules — reads as a plate legend.
- Numbers of consequence (`.stat-num`, account rates): serif at large sizes — engraved figures, not data-font digits.
- Buttons/nav links: uppercase, weight 600–700, tight letter-spacing.

## Layout & composition

- `.site-container` max-width 1200px, `.site-container-narrow` 880px; sections `.section` 70px / `.section-sm` 48px.
- Surfaces: `.section-alt` (warm ivory band), `.section-dark` (deep navy), `.section-image` (photo + navy gradient overlay, fixed attachment on desktop).
- Page headers: `.page-hero` photo banner + `.breadcrumb`.
- Homepage flow: hero slideshow → welcome split (image + offset stat card) → stats strip on photo → 6 image service cards → promise split with check-list → dark photo benefits cards → 3 account cards → dark loan cards → app showcase with phone mockup → testimonials → news → CTA strip.
- Cards: `.card` (paper-white, warm hairline border, gold-then-navy double rule on the top edge that scales in on hover, translateY lift). `.service-card` adds rotating icon-wrap. `.image-card` is a full-bleed photo card. `.media-card` is image-top article card.
- `.check-list`: navy square check bullets. `.process`/`.process-num`: numbered step circles. `.stats-row`/`.stat`: bordered stat strip with count-up serif `.stat-num`.
- `.choice-card`/`.choice-box`/`.choice-tick`: box-style radio/checkbox selectors (register account type, transaction forms).
- `.cta-strip`: navy gradient pre-footer band, opt-in via `@section('cta-strip')` in the layout.
- Hero decoration: engraved multi-stroke ford-arch SVG (replacing the old rotating diamond) — the signature motif, echoing the mark.

## Chrome

- `.topbar`: dark navy bar with support email/phone/hours (from `setting()`), member sign-in/dashboard link.
- `.navbar`: sticky paper-white, uppercase `.nav-link` items with scaleX underline hover, `.nav-cta` solid navy button, `.mobile-toggle` hamburger → `.nav-links.open` dropdown (max-height transition) containing links + locale/currency selects.
- `.footer`: dark navy 4-column (brand, quick links, services, contact info from settings) + bottom bar.

## Motion

- Hero: 3-image slideshow, 7s crossfade + Ken Burns, dot controls, pauses on hover/focus/hidden tab.
- Scroll reveal: `.reveal`/`.reveal-left`/`.reveal-right`/`.reveal-zoom` + `.stagger` on `.lgrid` children, IntersectionObserver-driven, `.stat-num` count-up.
- Parallax: subtle `background-position` shift on `.page-hero`/`.section-image` (desktop only).
- Motion is deliberate and slow — correspondence, not feed. `prefers-reduced-motion` disables reveals, Ken Burns, float, smooth scroll.

## Assets

- Photography: `public/images/` — hero x3, about, why-us, team x3, avatars x3, news x3 (local).
- Mark: ford-arch outline (three nested arch strokes) with a gold keystone at its crown; serif wordmark "Cresthaven" + tracked "BANK".
- Icons: Font Awesome 6.5.2 CDN (`<i class="fas fa-*">`) on the public layout only.

## Accessibility floor

- Skip link; `aria-expanded`/`aria-controls` on mobile toggle; labeled slideshow dots; `:focus-visible` outline; labeled form fields; `prefers-reduced-motion` respected; alt text on content images. Navy-on-ivory and gold-on-navy pairings hold AA contrast at their used sizes.
