# Leitvia design guide

This guide explains the design system of the Leitvia theme for AI agents and developers. The binding data lives in `leitvia-contract.json` next to this file: roles, contrast pairs, patterns with composition metadata, page frames, block styles, templates and variations. When this guide and the contract disagree, the contract wins.

## Brand stance

Leitvia is warm, editorial and calm. Pages read like a well edited magazine: generous white space, serif headings, few colors, one clear action per screen. The default style is Warm Editorial Light (paper tone, Newsreader for text and headings, its display cut for large headings, Inter Tight for buttons and labels). Variations change values, never slugs, so everything below holds for every style.

- Say less, show structure. Prefer one strong section over three weak ones.
- Contrast comes from scale, tone and rhythm, not from more colors or effects.
- Sharp edges by default. Radius tokens only where the role table allows them. Two exceptions for content boxes: the group style Tip (pattern `content-author-tip`) is a soft `surface-alt` panel with the radius `m` and no frame, so a recurring tip in the voice of the author reads warmer than a notice; the author box below a single post (`hidden-page-post-author`) is the same calm panel, without avatar.
- Primary buttons are ink rectangles with a 2 px radius; the accent stays for links, eyebrows and hover. Buttons never become pills.
- One small-text voice: eyebrows, badges, footer heads and table heads share the `ui` font in caps at 12 px. Hierarchy comes from color and space, not weight.
- No gradients, no emojis, no decorative borders on the left edge of boxes.
- No text shadows and no background images on text blocks (headings, paragraphs, lists, quotes, buttons, titles). The theme switches both off, also the text shadow that WordPress 7.2 adds to headings and paragraphs. Background images stay on Group and Cover, where the Cover overlay keeps text readable.

## Roles

Use role presets only. Never write hex values, px values, custom CSS or `!important`.

| Color role | Purpose |
| --- | --- |
| `surface` | Page background and default section background |
| `surface-alt` | Tinted sections, cards and bands |
| `ink` | Text, headings and primary buttons; background of dark bands through the Inverse block style |
| `ink-muted` | Lead paragraphs, captions, dates and meta lines |
| `accent` | Links, eyebrows, hover states, at most one accent band per page; buttons take it only on `ink` and inverse bands |
| `on-accent` | Text and icons on `accent` only |
| `stroke` | Rules, borders, dividers; eyebrow text on `ink` backgrounds |
| `focus` | Keyboard focus outline, never decoration |
| `success`, `warning`, `danger` | Status text and icons, always together with words |

Optional color roles (`optionalRoles` in the contract) exist only in a token set, never in the palette of the theme or a style variation. A set that leaves one out gets the role it falls back to, so every older set looks as before.

| Optional role | Falls back to | Use |
| --- | --- | --- |
| `button` | `ink` | Fill and border of the primary button on light surfaces |
| `on-button` | `surface` | Label on `button` |
| `band` | `ink` | Background of dark bands (Inverse block style) in a light palette, apart from the text color |
| `band-button` | `accent` | Fill and border of the primary button on dark bands |
| `on-band-button` | `on-accent` | Label on `band-button` |
| `band-accent` | `surface` | Accent text (`textColor` accent, eyebrows, marks) on dark bands and dark pages, for a brand color that passes on dark grounds only |
| `highlight` | `accent` | Decoration in a brand color without text contrast (a bright yellow on paper): the accent of two-tone icons, the border of `card-accent`, the underline of the paragraph style `highlight`; never text, ground or link color |
| `button-hover` | `accent` | Fill and border of the primary button on hover, for a set whose `button` is accent already |
| `on-button-hover` | `on-accent` | Label on `button-hover` |

The optional group `fontWeight` of a token set sets weights the theme otherwise takes from itself or its style variation: `heading` for every heading (300 for light, large headings), `heading-s` for h3 and card titles (600 under light headings), `eyebrow` for the block style Eyebrow (700). Numbers from 100 to 900; Leitvia Studio writes them as `settings.custom.fontWeight`.

| Other roles | Slugs | Use |
| --- | --- | --- |
| Font size | `meta`, `body`, `lead`, `heading-s`, `heading-m`, `heading-l`, `display` | `display` once per screen; h2 is `heading-m` or `heading-l`, except in `content-statement`, where the one sentence is the section |
| Font family | `body`, `heading`, `mono`, `ui`, `accent` | `heading` also for large figures; `ui` for buttons, navigation, eyebrows, badges, meta lines, form fields and shop controls. Token sets without `ui` use `body`. `accent` is the display face of the brand for short lines (an eyebrow, a claim, "Since 1975"), never running text; without it a token set uses `heading` |
| Spacing | `xxs`, `xs`, `s`, `m`, `l`, `xl`, `xxl`, `xxxl` | Section padding follows density: `xxl` airy, `xl` regular, `l` dense |
| Radius | `none`, `s`, `m`, `l`, `pill`, `media` | `none` for content boxes and badges, `s` (2 px) for buttons and fields, `pill` only for round portraits and switches; `media` is the corner of every photo (one of `none`, `s`, `m`, `l`, default `none`), applied by the theme through the preset `--wp--preset--border-radius--media`, never per image. Cut-out illustrations take the image style Illustration |
| Shadow | `subtle`, `raised` | Rare; `raised` for floating elements only |

## Combination rules

Only the pairs listed in `pairs` are tested for WCAG 2.2 AA in every variation. Stay inside them:

- Text on `surface` or `surface-alt`: `ink`, `ink-muted`, `accent`.
- Text on `accent`: `on-accent` only. Buttons on accent use the outline style.
- Text on `ink`: `surface`, with `stroke` for small eyebrows.
- `success`, `warning`, `danger` only on `surface`.
- A token set with optional roles is also tested against `optionalPairs`: the pairs that name one of the roles it carries, with every role it leaves out on its fallback. The hover of a button is `button-hover` with `on-button-hover`, `accent` with `on-accent` without them.
- Never put `ink-muted` or `accent` text on `ink` or `accent`.
- The focus ring is a double ring (`focus` outline, `surface` inner ring), so it stays visible on every background. Do not override it.

## Width and edge

Every page has one left edge and one text width. `layout` in the contract holds the rule, the lint (`template-left-edge`) and the end-to-end test check it.

- The left edge is the wide edge (`wideSize`, 80rem). The root padding is `max(spacing m, (100vw - wideSize) / 2)`, so the padding of the page lands on it, and every template lays out `main` and the post content as constrained with `justifyContent` left.
- Breadcrumbs, title, excerpt, byline and running text start on that edge and are at most `contentSize` (37rem) wide, 60 to 75 characters a line. Only `page-easy-language` narrows the text to 34rem, on the same edge.
- `wide` and `full` only on purpose: `wide` for media, card and product grids, tables and a sidebar beside the content (`page-docs`, `archive-product`), `full` for colour bands and edge-to-edge images.
- Centered text only inside a band whose whole content is centered, such as `hero-centered` or `cta-newsletter`, never for the running text of a page.
- Width comes from layout settings (constrained, `justifyContent` left, `align` wide or full), never from a custom `max-width` or margin on a block. A band that narrows its text with `contentSize` (changelog, price list, quote, posts list) keeps `justifyContent` left.

## Composition rules

Every pattern carries `composition` metadata: `tone` (dominant background), `density`, `layout`, `weight`, `role` in the narrative and `width`. The `compositionRules` section turns the rhythm into machine-checkable rules. The Leitvia monorepo holds a reference checker that Studio uses; it is not shipped with the theme, so agents apply the rules below directly.

1. Never two adjacent sections with the same `layout` and the same `tone`.
2. After at most three sections comes a break: tone `image`, `accent` or `ink`, layout `full-bleed`, or `leitvia/content-quote`.
3. At least two sections between two `accent` sections, and at most one `accent` band per page. A second band takes the Inverse style or `surface-alt`. In Swiss Editorial Dark, `content-statement` and `cta-banner` use the Inverse style, so the coral stays a signal.
4. Density alternates: never three `airy`, `regular` or `dense` sections in a row.
5. A hero only as the first section, and only one per page.
6. Vary section spacing on purpose with the `l`, `xl` and `xxl` presets, never with random values. Every pattern already pads itself by its density (`sectionPadding` in the contract: `xxl` for airy, `xl` for regular, `l` for dense; the one-line trust strip uses `m`), so a page that follows rule 4 gets its rhythm without changes. Change a section's padding only to tighten a page on purpose, and only to another of these presets.

Header, footer and hidden page patterns have role `frame` and are ignored by the checks.

A page has at most 12 sections (`maxSections`). Each finding costs points: a page starts at 100 and loses the points `scoring` names for the rule, down to 0 (a second hero or a hero on a template that shows the title 20, an unknown pattern 25, a repeat, a missing break, accents too close or too many sections 10, a density run 5). Leitvia Studio publishes an agent's page on its own only from 80 points; below that the change waits for a person. Both worked examples below score 100.

`width` describes the content: `full` for full-bleed layouts, covers and full-aligned columns; `reading` when nothing is wide-aligned and the content is at most 48rem wide; `wide` otherwise.

Tell a story, not a list: hook, context, proof, detail, offer, close. Pick for each step the pattern whose `role` fits, then check the order against the rules.

### Expressive layouts

Pages should read like a designed magazine, not like stacked slices of equal weight. These patterns bring the variety; every one of them carries full composition metadata, so the rules above can place them.

| Pattern | Tone, layout, density | Use |
| --- | --- | --- |
| `content-asymmetric` | surface, asymmetric, regular | Two thirds text, a portrait image set lower beside it |
| `content-overlap` | surface, overlap, regular | Text card whose lower padding overlaps a wide image; text never sits on the picture |
| `content-break-image` | image, full-bleed, airy | Edge-to-edge image break with one short statement |
| `content-statement` | accent, asymmetric, airy | One sentence in `display` size on the accent color |
| `teaser-editorial-grid` | surface, grid, regular | Lead story on two thirds, four more posts beside it |
| `teaser-front-page` | surface, asymmetric, dense | Newspaper front: the sticky lead wide, headlines in brief and three more stories beside it |
| `content-media-pair` | surface-alt, asymmetric, airy | Two images of different size, offset, with captions |
| `content-photo-collage` | surface, split, regular | Three to five photos set off and overlapping a little (gallery style Collage) beside a short text; for people, trips and groups, alternating sides with Media right |
| `hero-overlap` | surface, overlap, regular | Opening photo on two thirds, the card with the h1 reaching into it from the right |
| `hero-teaser-trio` | surface, grid, regular | Opening with three tall picture teasers instead of one message |

Offsets and overlaps come only from spacing presets (a top margin of `xxl`, or a negative top margin of `xl` written as `calc(var(--wp--preset--spacing--xl) * -1)`), never from fixed values. Keep the DOM order the reading order: the text comes first, the image follows.

Leitvia Studio adds patterns with its own blocks (bento grid, reveal, highlight format, pricing, comparison table, feature group). The contract lists them under `studioPatterns` with the same metadata; their slugs start with `leitvia-studio/`. Use them only when Leitvia Studio is active. The theme's own patterns never contain Studio blocks, so the theme stays complete without the plugin. Starting patterns of Studio for a template part area are not listed: `leitvia-studio/header-announcement` puts the announcement bar as a band over the full width above `leitvia/header-default`; pick it for the header in the Site Editor. For a news site, `leitvia/header-masthead` sets a wide logo centered above the navigation like the masthead of a daily, and `leitvia-studio/content-timeline` tells the background of a story as dated entries.

Shop patterns (`leitvia/shop-*`, inserter category Shop) carry `requires: [ "woocommerce" ]` and exist only while WooCommerce runs: product hero, benefits bar, category tiles, new arrivals, bestsellers and trust badges. A shop home page on `page-landing` reads well as `leitvia/shop-product-hero` > `leitvia/shop-usp-bar` > `leitvia/shop-category-tiles` > `leitvia/shop-new-arrivals` > `leitvia/shop-bestsellers` > `leitvia/proof-trust-strip`. `leitvia/shop-legal-info` (tax and shipping note, unit price, delivery time) also needs Germanized; the single product template already shows it below the price. `leitvia/shop-legal-guarantee` holds the EU notice on the legal guarantee from Germanized (block `woocommerce-germanized/product-legal-guarantee`) and sits below the add to cart form; it shows only while the notice is switched on in Germanized. The theme renders that notice everywhere Germanized prints it (product, cart, checkout, shortcode, footer) as a details block with a text summary, the label image and a link to europa.eu, and moves Germanized's footer location inside the footer landmark. Name payment methods as text, never as logos of other brands.

### Example: home page

`leitvia/hero-split-image` > `leitvia/proof-logos` > `leitvia/teaser-services` > `leitvia/proof-testimonial` > `leitvia/content-text-media` > `leitvia/content-stats` > `leitvia/teaser-posts-list` > `leitvia/cta-banner`

| # | Pattern | Tone, layout, density | Why here |
| --- | --- | --- | --- |
| 1 | `hero-split-image` | surface, split, regular | Hook with a picture |
| 2 | `proof-logos` | surface-alt, list, airy | Quiet pause, early trust |
| 3 | `teaser-services` | surface-alt, grid, regular | Context: what is on offer |
| 4 | `proof-testimonial` | accent, asymmetric, airy | Break after three sections |
| 5 | `content-text-media` | surface, split, regular | How the work is done |
| 6 | `content-stats` | surface, grid, airy | Proof in figures |
| 7 | `teaser-posts-list` | surface, list, dense | Fresh writing, text first |
| 8 | `cta-banner` | accent, asymmetric, airy | Close; four sections after the first accent |

### Example: service page

`leitvia/hero-centered` > `leitvia/proof-trust-strip` > `leitvia/content-text-media` > `leitvia/content-steps` > `leitvia/content-quote` > `leitvia/offer-pricing-3` > `leitvia/content-faq` > `leitvia/cta-contact`

| # | Pattern | Tone, layout, density | Why here |
| --- | --- | --- | --- |
| 1 | `hero-centered` | surface, centered, airy | One clear promise |
| 2 | `proof-trust-strip` | ink, list, dense | Answers doubts at once, counts as a break |
| 3 | `content-text-media` | surface, split, regular | What the service is |
| 4 | `content-steps` | surface, grid, regular | How it works |
| 5 | `content-quote` | surface-alt, centered, airy | A client voice as the break |
| 6 | `offer-pricing-3` | surface-alt, grid, dense | Offer |
| 7 | `content-faq` | surface, asymmetric, dense | Remaining questions |
| 8 | `cta-contact` | surface-alt, asymmetric, regular | Close with direct contact |

Both examples are stored in the contract under `examples` and satisfy every rule above.

## Pattern selection by page type

The `pageFrames` section names the slots of each page type (`intro`, `toc`, `actions`, `content`, `context`) and the pattern roles allowed in them. Slots are unordered and may repeat: the narrative order decides the sequence, the slots only say which roles belong on that page type.

| Page type | Template | Typical patterns |
| --- | --- | --- |
| Home | `page-landing` | Hero (split image, centered, overlap or three teasers), `proof-logos` or `proof-trust-strip`, `teaser-services`, a proof pattern, `teaser-posts-grid` or `teaser-posts-list`, `cta-banner` |
| Service | `page-landing` | `hero-centered`, `hero-split-image` or, without a photo, `hero-text`, `content-answer-facts`, `content-text-media`, `content-steps`, `content-feature-grid`, `proof-testimonials-grid` or `content-quote`, `offer-pricing-3` or `content-price-list`, `content-faq`, `teaser-services` for related services, `cta-contact` |
| Hub (overview of a topic) | `page-landing` | A hero, `content-answer-facts`, `offer-pricing-3`, `teaser-icon-tiles` or `teaser-services` with a tile for every page of the topic, `content-steps`, `content-faq`, `cta-contact` |
| Audience (one group of people) | `page-landing` | A hero, `content-text-media` or `content-two-columns` for their situation, `teaser-services` with the services that fit, `content-steps` for the collaboration, `content-faq`, `cta-contact` or `cta-banner` |
| Product | `page-landing` | `content-feature-catalog`, `content-compare-two`, `content-comparison`, `offer-pricing-3`, `content-changelog`, `content-downloads` |
| Blog | `home`, `archive`, `author`, `single` | No patterns of your own: the templates carry the overview as a grid of post cards (one link per card, the first post across the grid as lead story) with category chips and pagination, category and author archives in the same grid, and the post page with author box, previous and next post and related posts as cards. A posts page set in the reading settings gives the overview its h1 |
| Article | `single` | Core blocks in reading width; `content-quote`, `content-stats` or `content-steps` inside long reads; `cta-newsletter` at the end |
| About | `page-landing` | `hero-editorial`, `content-two-columns`, `content-stats`, `proof-team`, `content-quote`, `cta-contact` |
| Contact | `page` | `cta-contact`, `content-faq`, a form plugin block in a plain section |
| Tool (calculator, form, statistic, map of a plugin) | `page` | A short lead, `content-tool` with the shortcode or block of the plugin at wide width, `content-faq`, related pages |
| Documentation home | `page-landing` | `hero-search`, `content-feature-grid` or `content-steps`, `content-changelog`, `content-downloads`, `content-faq`, `cta-contact` |
| Series or catalog entry | `page-landing` | `hero-editorial` as the head with name and purpose, the content of the entry, `content-pager` at the end; the overview lists every entry with `content-feature-catalog` |

A frame may also name `requires` and `recommends`: kinds of `sectionKinds` (answer, facts, packages, tiles, steps, faq, related, tool) or roles (hook, context, close) the page needs or should have. A pattern names the kinds it fills in `provides`; `content-answer-facts` fills answer and facts. The check counts them only when the page names its frame (Leitvia Studio stores it when it composes the page): a missing required kind costs 10 points (`missingSection`), a missing recommended one is a finding without points (`recommendedSection`). Hub, topic (a place or a topic without offers: no packages, no steps), audience and tool (the section `content-tool`) require their kinds; service only recommends answer, facts, faq and related, so service pages built before keep their score. A pattern may name in `continues` the patterns it continues as one section, such as price cards after the row of their parts; next to one of them it repeats nothing.

Before using a pattern read its `useWhen` and `docs.avoidWhen`. Respect `docs.contentLength` (characters of the main heading and of each supporting text) so layouts do not break. `images` lists every image slot with aspect ratio, display width and the pixel size to deliver.

## Blocks and block styles

Style core blocks with the theme block styles before reaching for classes, colors or custom CSS. `blockStyles` in the contract lists each style with its block, its purpose and the context it is made for; set it as `is-style-<name>` in `className`, for example `is-style-eyebrow` on a paragraph above a section heading. A style outside its context, such as a second Inverse band nested in the first, breaks the composition and the contrast pairs.

Logo row: `is-style-logos` on the group that holds logo images gives them one height (2em of the font size of the group, 1.5em on phones; the font size is the step) and draws them in white on inverse and ink bands; the logo group of `proof-logos` has it, so an Image block with alt and link replaces an icon there.

Cards: `is-style-card` on a group gives the tinted surface, a fine border, square corners and padding all round; `is-style-card-accent` draws the border in accent for the one card of a row that stands out. In a vertical layout the last Buttons block of a card sits at its foot, so the buttons of a row line up. The eyebrow is set in capitals by CSS, so type it in normal case; it also serves price hints and the heads of footer columns. `is-style-label` is the same voice without capitals and letter spacing, its size and color from the block: the line above a page title and the labels of facts use it. `is-style-uppercase` on the main navigation sets its items in capitals, 13 px, weight 600.

With Leitvia Studio active, `GET /wp-json/leitvia-studio/v1/blocks` returns every block of Studio and its add-ons: name, description, allowed parents and children, supports, the attributes as JSON schema and usage rules (`useWhen`, `avoidWhen`, `a11y`). Core blocks that Studio changes, such as Code, Embed and Tabs, are listed there with the change. Read the catalog before building a section from blocks, and prefer a pattern when one fits.

## Agents with the WordPress skills

Agents that learned block markup on default themes write core preset slugs such as `base`, spacing `50` or `large`. Leitvia has its own roles and switches the core presets off. `coreAliases` in the contract maps each common core slug to its role: the theme keeps the alias as a CSS variable and class (`assets/css/core-presets.css`), and Leitvia Studio rewrites it to the role when it saves content. Write the role; the alias is only a safety net. Any other slug is no preset here and renders nothing, so text in `ink` on an unknown background stays ink on ink. Studio rejects such slugs (token lint `no-unknown-preset`) and names the roles to use instead.

| Kind | Core slug | Leitvia role |
| --- | --- | --- |
| Color | `base`, `contrast`, `primary`, `secondary`, `tertiary` | `surface`, `ink`, `accent`, `ink-muted`, `surface-alt` |
| Spacing | `20`, `30`, `40`, `50`, `60`, `70`, `80` | `xs`, `s`, `m`, `l`, `xl`, `xxl`, `xxxl` |
| Font size | `small`, `medium`, `large`, `x-large`, `xx-large` | `meta`, `body`, `lead`, `heading-m`, `display` |
| Font family | `monospace`, `system-sans-serif` | `mono`, `ui` |
| Shadow | `natural`, `deep` | `subtle`, `raised` |

What the general skills suggest and what Leitvia does instead:

- Accent box: no border on the left edge. Use the group style Tip (`is-style-tip`) for a tip in the voice of the author and Note (`is-style-note`) for a neutral hint.
- Corners: the radius presets (`var:preset|border-radius|s`), never a value in px. Content boxes keep `none`.
- No duotone and no gradient: the theme defines neither. For text on an image use a Cover with `dimRatio` and the Inverse style (`is-style-inverse`), not a gradient overlay.
- Eyebrow, badge, claim and tile: the block styles `is-style-eyebrow`, `is-style-badge` and `is-style-claim` on a paragraph, `is-style-tile` on a group, not a font size, color and border set by hand.
- Global styles: never reset them. With Leitvia Studio the active token set lives in the global styles of the site and overrides every style variation; a reset deletes the design of the site. Change the design with `leitvia/set-variation` or the token set abilities.
- On a site work through the abilities of Leitvia Studio (`leitvia/get-contract`, `leitvia/get-tokens`, `leitvia/compose-page`, `leitvia/create-pattern`, `leitvia/update-template-part`), not through files. Theme files are replaced by every update; content written through the abilities passes the checks and stays.

### Checklist for new patterns and presets

For changes to the theme itself. The tests fail until every point holds.

1. A pattern file in `patterns/` with Title, Slug (`leitvia/<area>-<name>`, the file name), Categories, Description and Keywords.
2. An entry in `patterns` of `leitvia-contract.json` with the same slug, title and description, word for word, plus area, `useWhen` and composition metadata.
3. Role presets only: no hex, px, `!important` or core slug. Section padding follows the density of the pattern.
4. A new preset goes into `theme.json` and into `roles` of the contract with a purpose, in the same order, and its slug never mixes digits and letters. A core slug that should keep working goes into `coreAliases`; the theme CSS for it is generated from there.
5. Change the contract version: minor for additions, patch for descriptions.

## Tone of voice

- Calm, precise, friendly. Write like a senior editor, not like an advert.
- Short sentences. One idea per paragraph. Concrete numbers instead of adjectives.
- Headings state a claim or a benefit in plain words, no puns, no exclamation marks.
- Buttons and links say where they lead ("Book an introductory call", "Read the case study on the rail help centre"), never "Click here" or "Read more".
- Never invent clients, quotes, figures or awards. Leave a placeholder for the site owner instead.

## Accessibility

Leitvia targets WCAG 2.2 AA and BITV 2.0. Agents must keep it that way:

- Exactly one h1 per page. Hero patterns hold it; every other pattern starts at h2. Templates with a title (`page`, `single`) already have the h1, so do not add a hero there.
- Headings follow the outline, never chosen for size. Use the font size roles to change size.
- Images: meaningful alt text, or empty alt when the image is decorative or the same information follows as text. An image with empty alt carries `metadata.leitviaDecorative: true` on its block, so checks know it is decorative on purpose; the hero covers of the theme patterns have it.
- Never convey meaning by color alone. Badges, recommended plans and status messages carry words.
- Link and button texts make sense out of context.
- Keep the contrast pairs above; never place text straight on an image. It sits on the overlay of `hero-cover-image` or in a box with a pair from `pairs`, such as a Group with `surface` background and `ink` text inside a Cover.
- Dark bands use the Inverse block style (`is-style-inverse` on a Group or Cover), not an `ink` background: it is `ink` (or the optional role `band` of a token set) with `surface` text in light palettes and `surface-alt` with `ink` text in dark ones, checked by `inversePairs` in the contract. Links inside take the band text color and stay underlined. On a Cover leave the overlay color unset, the style sets it.
- Client logos are Icon blocks from the `leitvia` icon collection and take the text color. Give each one the company name as its label.
- Every Search block is a search landmark named after its label. Give each search on a page its own label: the theme uses Site search (header), Search products (shop header), Search documentation (documentation sidebar) and Search this site (404). Searches in templates keep the default name Search.
- On sites with more than a few pages use `header-search`, so every page can be found by search as well as by navigation (WCAG 2.4.5).
- Files to download sit in a list, one text link per file that names the file, its format and its size ("Price list 2026 (PDF, 180 KB)"), as in `content-downloads` with the Download list style. Never an icon as the only link; the file mark of the style is decorative.
- Tables keep their caption; wide tables and terminal code become focusable scroll regions automatically.
- Pages in easy language (Leichte Sprache) are normal pages on the template `page-easy-language`; the template sets size, width and spacing. Write them by the rules of easy language: short sentences, one thought per sentence, common words, explain every unavoidable term, active voice, no abbreviations, numbers as digits. Headings and lists help more than long paragraphs. Leitvia Studio links the page and its original (setting in the page sidebar, block "Easy language switch").
- Respect reduced motion. The few theme transitions (color 150 ms, the mild hover 200 ms) switch off under `prefers-reduced-motion` and with Motion off (`leitvia-motion-off` on `html` or `body`, set by the accessibility bar and the Studio setting). Mild hover: a card (a group with a background or a border in a grid or a column that holds a link) lifts 2px with the `raised` shadow, images in cards and linked images scale to 1.03 inside their frame, only for pointers that hover, and keyboard focus on the link gets the same state. Nothing is shown only on hover. Effects on scroll come from Leitvia Studio (`leitviaAnimation`), never from theme CSS.
- Buttons are 48 px high, the place order button 52 px, shop icons have 44 px targets. Caps labels at 12 px only for eyebrows and badges, never for running text or links. Footer link lists in a navigation drop the underline at rest; running text keeps it.

## Logo on dark bands

WordPress keeps one site logo. On an Inverse band give the Site Logo block the block style On dark band (`is-style-on-dark`): it draws a dark logo with a transparent background in white, as the pattern Footer mega does. A logo with its own light version in several colors goes in as an Image block with that file, linked to the start page, in place of the Site Logo block.

The header patterns size the logo for a square mark (width 40). A logo wider than tall at a width up to 48 px takes that width as its height instead, at most six times as wide, so a wordmark shows 40 px high and not 40 px wide; a larger width stays as set. When the logo is a wordmark that holds the name, give the Site Title block beside it the block style Only without a logo (`is-style-without-logo`): it renders only while the site has no logo, and the link of the logo keeps the name as its alt text.

A logo with a line of small text (a name with a subline) gets the block style Larger on large screens (`is-style-large-on-desktop`): the width of the block is its size from 1024 px up, about 1.4 times the width that fits a phone, and smaller screens show it at 70 %. With On dark band both classes go on the block.

## Template parts

The optional part `post-closing` sits between the main area and the footer of the template `single`. It ships empty and then renders nothing; with content it is a complementary landmark (`aside`). A closing section for every post, such as a call to action, goes there once instead of into each post: `leitvia/update-template-part` with `part` `post-closing` and `content` set to the markup of a pattern from `leitvia/get-pattern`; full-width bands stay full width. It does not appear on pages or entries of the content model.

Three more parts of `single` take blocks for every post and ship empty: `post-before-content` between the featured image and the text, `post-after-content` right after the text and `post-aside` at the end of the sidebar. Which parts a post, the post card, the search and the category pages show is one setting: `leitvia/set-post-details` of Leitvia Studio, or the filter `leitvia_post_details` (keys and values in `inc/post-details.php`). Use it before you save a copy of a template, which no update of the theme reaches. The photo of an author comes from the media library, never from Gravatar. A post with a label, such as Advertisement for a paid one, shows it as plain text before its title in lists and at the top of its page (filter `leitvia_post_label`).

The template `category` is the hub of a topic: the description of the category (`leitvia/update-term`) stands under the title as intro in the size `lead`. The setting `category_lead` puts the newest post with a term, such as a format, above the list as one large card on the first page. The optional part `category-intro` below it, empty by default and on the first page only, takes rows of the topic: a group with the class `leitvia-hide-empty` around a heading and a query with the namespace `leitvia/topic`, which lists only posts of the category on screen and its subcategories; a row without posts is left out with its heading. The optional part `category-offer` sits between the main area and the footer there, empty by default like `post-closing`: an offer card or a call to action under every topic, written once with `leitvia/update-template-part`. A topic with an offer or layout of its own gets the template `category-<slug>` through `leitvia/update-template`, the content of `category` plus its section.

Pick the header by what visitors need first: `header-default` for most sites, `header-cta` when one action such as booking matters on every page, `header-utility` when opening hours and a phone number belong on every page, `header-split` when the logo should lead in the middle, `header-centered` or `header-masthead` for publications, `header-search` when visitors search as often as they browse, `header-search-cta` when they search and one action matters on every page (a search button with a magnifier that opens the field below it, then the button), `header-two-rows` for portals and magazines whose menu needs a row of its own (logo and search on the page ground, the menu in a dark bar below; only the bar sticks). Any group of a header part may stand on ink for a dark header (`backgroundColor` `ink` through the edits of `leitvia/update-template-part`): text and menu links turn surface, the current page and hover are underlined in band-accent, submenus keep the page colors. With a search beside the menu (`header-search`, `header-masthead`) the row never breaks before the search: the menu items wrap inside the menu, between 600 and 1023 px they go behind the menu button, and below 600 px logo and menu button share the first line and the search takes the second. The button of `header-cta`, `header-search-cta`, `header-utility` and `header-split` (block style Header action) stays reachable at every width: below 1024 px the menu items collapse behind the menu button, below 600 px the button moves to the end of the menu by itself. The service bar of `header-utility` (group class `leitvia-service-bar`) keeps one line below 600 px: it shows only the first entry of its right group, so put the phone number there, and repeats in full at the end of the menu. Keep the class when the bar is rewritten for a site; without it the bar wraps to several lines on phones.

The header stays at the top of the screen by default, on every screen. The block style of the outermost group of the header part (named Header) changes that: Header scrolls with the page (`is-style-scrolling-header`) switches it off, Sticky header on large screens (`is-style-sticky-header-desktop`, from 600 px) or Sticky header on small screens (`is-style-sticky-header-mobile`, below 600 px) keeps it at one width only, Sticky header (`is-style-sticky-header`) is the default. Pure CSS: the template part element sticks with everything in it, below the admin bar, and html gets a scroll padding of the header height so focused elements and jump targets stop below it (WCAG 2.4.11). It never sticks in windows lower than 500 px or not wider than 320 px (200 % zoom, phones held sideways), with text enlarged on the page or in print. The padding covers the theme header patterns (`--leitvia-sticky-header-height`); a much taller custom header sets that property higher. Whatever else sticks sits below `--leitvia-sticky-offset`, which html holds at the admin bar plus the header only while the header really sticks. For headers with several rows prefer the desktop style; a header that should stay in the flow takes the scrolling style.

Header over the stage (`is-style-overlay-header`, a second style class on the same group): on a page whose main area opens with a full-width cover, the header lies over the cover without its ground and line, in the text color of dark stages (white as on core covers, `ink` of a dark token set through `--wp--custom--on-stage`), and takes them back once the page has moved by 4rem. It needs scroll-driven animations and Leitvia Studio, which measures the header; elsewhere the header keeps its ground. Give such covers a dark dimming of 60 % or more, and a dark logo the style On dark band.

Every header pattern opens the template part `navigation-overlay` as its mobile menu: a close button and the navigation as a vertical list on the `surface` background. Edit it in the Site Editor like header and footer. Its navigation shows the site's menu by default; when the header navigation is set to a specific menu, set the same menu in the overlay. The copyright line of every footer pattern is bound to the source `leitvia/site-meta` (key `copyright`) and always shows the current year, also after the footer is saved in the Site Editor. Keep the binding instead of typing a year. With Leitvia Studio the first year and the holder come from `copyright_since` and `copyright_holder` of `leitvia/set-organization` (filter `leitvia_copyright`), so the line reads © 2009-2026 Holder on every footer.

## Known limitations

- In dark palettes the Inverse band uses `surface-alt`, which sits only about 1.1 to 1.2:1 apart from the page. The band reads as a quiet tint there, not as a strong break.
- An `ink` background set by hand still inverts in dark palettes (`ink` is light there). Use the Inverse style for bands that must stay dark.
- Inter Tight and IBM Plex Sans (Swiss and Corporate typography) ship without real italics; browsers synthesize them. Avoid italic headings in those styles.
- The mobile overlay of the core navigation shows all submenus open, Escape needs a second press after a submenu toggle, and the hover mode has no pointer bridge. Content stays fully reachable; a dedicated menu block will fix these in a later phase.

## Decisions

Design decisions with dates and the full specification are kept in the Leitvia monorepo, not in this theme. In short: no front page template (static home pages use `page` or `page-landing`), submenus open on click, wide tables and terminal code are focusable scroll regions, colors are roles that variations refill, never new slugs. Change the contract version with every change to `leitvia-contract.json`: major for removed or renamed roles and patterns, minor for additions, patch for descriptions.
