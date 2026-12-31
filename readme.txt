=== Leitvia ===
Contributors: contexlabs
Requires at least: 7.1
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.2.81
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, news, e-commerce, one-column, block-patterns, block-styles, custom-colors, custom-logo, custom-menu, editor-style, featured-images, full-site-editing, full-width-template, sticky-post, style-variations, template-editing, translation-ready, threaded-comments, wide-blocks

Accessible block theme for full site editing: 118 patterns, WooCommerce templates, tested against WCAG 2.2 AA, no external requests.

== Description ==

Leitvia is an accessible block theme for full site editing, built on semantic design tokens. 118 patterns, 23 templates and 6 style variations cover blogs, magazines, company sites and WooCommerce shops. Built to meet WCAG 2.2 AA, and it loads nothing from other servers: fonts and images ship with the theme. Patterns use roles instead of fixed values, so editors and AI agents can change the whole design without breaking layout or contrast.

What you get with the theme alone, without any plugin:

* 110 block patterns in nine areas: hero, content, teaser, proof, call to action, offer, header, footer and page sections. Every pattern passes the same contrast and keyboard tests, and the color pairs of every style variation are tested as well.
* 23 templates, among them a landing page without title, a docs page, an article page, a page in easy language (Leichte Sprache) and the templates WooCommerce needs for shop, product, cart, checkout and order confirmation.
* 6 style variations (Warm editorial, Swiss editorial and Corporate, each light and dark), 3 color palettes and 2 font pairings. Fonts ship with the theme as WOFF2 files.
* Accessibility built in: skip link, landmarks, one h1 per page, submenus on click and keyboard, a focus ring that stays visible on every background, and a pattern for the accessibility statement.
* Privacy by default: no Google Fonts, no CDN, no Gravatar, no cookies set by the theme.
* Motion tokens in theme.json (durations, distances, stagger step, hover lift and scale): a style variation or child theme changes the motion of the whole site there. Linked cards in a grid rise 2 px on hover and keyboard focus, never with reduced motion.
* A design contract for AI agents (leitvia-contract.json and design.md), so agents use the roles of the theme instead of guessing colors and sizes.

[Leitvia Studio](https://wordpress.org/plugins/leitvia-studio/) is an optional companion plugin from the plugin directory. The theme does not need it: all templates, patterns and style variations work without it. Studio adds token sets you can switch and edit, patterns that animate once as they come into view, and abilities for AI agents.

== Installation ==

1. In your WordPress admin, go to Appearance, Themes and click "Add New Theme".
2. Search for "Leitvia", or click "Upload Theme" and choose the zip file of the theme.
3. Click "Install Now", then "Activate".
4. Go to Appearance, Editor to set up your site with the Site Editor, the style variations and the block patterns.
5. Optional: install Leitvia Studio from Plugins, Add New Plugin for switchable token sets and the abilities for AI agents.

== AI agents ==

Leitvia supports the standards WordPress sets for AI agents and will keep supporting them: the skills of WordPress/agent-skills (https://github.com/WordPress/agent-skills), the Abilities API and the MCP Adapter. The developer guide at https://leitvia.com/docs/developers/ shows how theme, Leitvia Studio and the agent skills work together.

The design contract leitvia-contract.json and the guide design.md ship with the theme; agents read them before they write. Leitvia uses its own role presets and switches the core presets off. Agents that learned block markup on default themes write core slugs, so the theme keeps the common ones as aliases of a role (assets/css/core-presets.css, listed as coreAliases in the contract), and Leitvia Studio rewrites them to the role when it saves content:

* Colors: base is surface, contrast is ink, primary is accent, secondary is ink-muted, tertiary is surface-alt.
* Spacing: 20, 30, 40, 50, 60, 70 and 80 are xs, s, m, l, xl, xxl and xxxl.
* Font sizes: small is meta, medium is body, large is lead, x-large is heading-m, xx-large is display.
* Font families: monospace is mono, system-sans-serif is ui. Shadows: natural is subtle, deep is raised.

Any other slug is no preset of the theme and renders nothing; Studio rejects it and names the roles to use. Further rules for agents:

* Accent boxes use the group styles Tip and Note (is-style-tip, is-style-note), never a border on the left edge.
* Corners use the radius presets, never px. The theme has no duotone and no gradients; for text on an image use a Cover with dimRatio and the Inverse style (is-style-inverse).
* Eyebrows, badges and tiles are block styles (is-style-eyebrow, is-style-badge, is-style-tile), not sizes and colors set by hand.
* Never reset the global styles: with Leitvia Studio the active token set lives there and overrides every style variation.
* On a site, work through the abilities of Leitvia Studio (leitvia/get-contract, leitvia/compose-page, leitvia/create-pattern) instead of writing theme files.
* New patterns and presets for the theme itself need an entry in the contract; design.md has the checklist.
* Patterns, templates and template parts kept as files go into the child theme Leitvia Child (https://github.com/cmsadmins/leitvia-child), which survives updates of this theme. Blocks of your own go into a plugin, built from Leitvia Block Starter (https://github.com/cmsadmins/leitvia-block-starter), never into a theme.

== Accessibility ==

Leitvia is built to meet WCAG 2.2 level AA and the web requirements of BITV 2.0 / EN 301 549 (chapter 9, WCAG 2.1 AA), and it follows the accessibility requirements of WordPress.org for themes:

* Skip link to the main content as the first focusable element, landmarks for header, navigation, main content and footer, one h1 per page and no skipped heading levels.
* Every function works with the keyboard. Submenus open on click, Enter or Space, never on hover alone, report their state with aria-expanded and close with Escape, returning focus to their button. The mobile menu is a modal dialog that keeps focus inside until it is closed.
* A double focus ring (outline plus an inner ring) reaches at least 3:1 on every background in every style variation, and stays visible in Windows high contrast mode.
* Text and interface colors reach at least 4.5:1 (text) and 3:1 (controls, icons, form fields) in every style variation and color preset.
* Links in running text are underlined. Accordions use the native details element, so their state is announced by screen readers.
* Content reflows at 320 CSS pixels, text can be enlarged to 200 % and text spacing can be increased without loss. Animations stop when the operating system asks for reduced motion.
* Form fields in search and comments have visible labels, required fields are marked and personal data fields declare their purpose (autocomplete).
* A pattern "Accessibility statement" gives site owners a template with the details BITV 2.0 asks public bodies for. A service under the European Accessibility Act needs further details, such as a description of the service.
* The page template "Page in easy language" sets pages in easy language (Leichte Sprache) in a narrower column with larger text, line height 1.6, left aligned and without hyphenation.

These properties are checked by an automated test suite (axe-core and a BITV 2.0 suite with keyboard, layout, contrast and form tests) on every template and pattern in the default style and on the templates in a dark style variation; the color pairs of every style variation are tested as well. Automated tests do not replace a test by people: screen reader tests by people are still open, and the accessibility of a site also depends on its content and plugins. Report accessibility problems at https://leitvia.com.

== WooCommerce ==

Leitvia supports WooCommerce with block templates, template parts, patterns and styles for the WooCommerce blocks. WooCommerce itself is not required: without it the theme works completely, its standard templates and parts contain no WooCommerce block and the shop patterns are not offered.

* Templates for the shop page, product categories, tags, attributes and brands (these use the shop template), product search results, single products, cart, checkout and order confirmation. The My account page is created by WooCommerce; the theme styles its login, registration and account forms.
* Template parts "Shop header" with product search, customer account and mini cart, and for the checkout a header with logo and a link back to the cart and a minimal footer, without the main navigation.
* Shop patterns in the category "Shop": shop hero with product, category tiles, new arrivals, bestsellers, a benefits bar, trust badges and "Legal price information". The last one shows the tax note, shipping costs, unit price and delivery time from the blocks of Germanized, is offered only while Germanized is active and is already part of the single product template. "Legal guarantee notice" shows the EU notice on the legal guarantee from Germanized below the add to cart form, as a disclosure with a text summary, the label and a link to europa.eu; the theme renders the notice this way in cart and checkout as well.
* Styles for prices, sale badge, ratings, product tabs, cart, checkout, notices and mini cart come from the same design tokens as the rest of the theme, in every style variation. They load only on pages that use the blocks.
* Plugins that hook into the classic WooCommerce templates keep working: the templates are built like the block templates of WooCommerce, so the classic product, shop and account hooks fire, and the product page uses the classic product tabs and add to cart form.
* Cart and checkout work with the keyboard, keep the double focus ring, reach WCAG 2.2 AA contrast for prices, fields and error messages and reflow at 320 CSS pixels.

The theme adds no shop functions of its own: no shortcodes, no template overrides in a woocommerce folder and no JavaScript. Cart, checkout and payment are WooCommerce blocks.

== Gravity Forms ==

Leitvia styles Gravity Forms in both of its form themes, Orbital and Gravity Forms 2.5. The plugin is not required: without it the theme loads none of this.

* Fields, labels, buttons, steps and error messages take the design tokens of the theme in every style variation, on light sections as well as on dark and inverse ones. Next and submit look like the buttons of the theme, back and save like an outline button.
* Fields and buttons keep the double focus ring and reach WCAG 2.2 AA contrast.
* Colors picked in the form block of Gravity Forms do not apply, the style variation of the site decides. This also holds for the look of image choice fields set in the block, which keep the default of Gravity Forms.
* The stylesheet ships with the theme and loads only on pages with a form.

== Polylang ==

Leitvia works with Polylang for multilingual sites. Polylang translates posts and pages, but its free version does not translate template parts. While a visitor views a language other than the default language, the theme shows the template part with the language code appended to its slug in place of the original, if it exists: header-de for header, footer-fr for footer. Create these parts in the Site Editor. Without Polylang or without such a part nothing changes. The language switcher blocks of Polylang take the link, navigation and focus styles of the theme.

== Privacy ==

Leitvia itself makes no external requests and sets no cookies. Fonts, images and styles ship with the theme, and templates and patterns show no avatars, because WordPress loads them from Gravatar, a third-party service; author pages identify the author by name and biography. WordPress core, plugins and embedded content can still send requests or set cookies.

WooCommerce loads nothing from other hosts on the front end of a new shop, but its feature "Order attribution" is on by default and sets cookies (sbjs_*) on every page view, before a visitor does anything. Switch it off under WooCommerce, Settings, Advanced, Features unless your consent solution covers it; the cart cookies then only appear once a visitor adds a product to the cart. Usage tracking and marketplace suggestions in the admin can be switched off under WooCommerce, Settings, Advanced as well. Product reviews show avatars through WordPress; without a plugin for local profile pictures they come from Gravatar while "Show Avatars" under Settings, Discussion is on.

== Support ==

Leitvia is developed and maintained by CMS ADMINS, https://cms-admins.de. Ask questions in the support forum of the theme on WordPress.org or write to support@cms-admins.de. Report accessibility barriers to the same address; we answer within five working days.

== Legal ==

Leitvia is a product of CMS ADMINS, a brand of Patrick Schlesinger, Parkstraße 19, 80339 München, Germany. Contact: support@cms-admins.de.

Disclaimer: Leitvia is free software under the GNU GPL, version 2 or later. It is provided as is, without any warranty, to the extent permitted by applicable law; see sections 11 and 12 of the GPL. You are responsible for checking that your site meets the legal requirements that apply to it, such as accessibility, privacy and imprint duties; Leitvia helps with these but does not replace that check.

* Imprint: https://leitvia.com/legal-notice/ (German original: https://leitvia.com/de/impressum/)
* Privacy policy: https://leitvia.com/privacy-policy/

== Frequently Asked Questions ==

= Is Leitvia free? =

Yes. Leitvia is free software under the GPL, version 2 or later, and stays free on WordPress.org. The companion plugin Leitvia Studio is free as well.

= Do I need Leitvia Studio? =

No. Every template, pattern and style variation works with the theme alone. Leitvia Studio adds token sets you can switch and edit, patterns that animate once as they come into view, a consent dialog and the abilities AI agents use to build pages.

= Does Leitvia need WooCommerce? =

No. Without WooCommerce the theme offers no shop template and no shop pattern, and its standard templates contain no WooCommerce block. Once WooCommerce is active, the shop, product, cart, checkout and order confirmation templates and the shop patterns appear.

= Does the theme load anything from other servers? =

No. Fonts, images, icons and styles ship with the theme, and the theme sets no cookies. WordPress core, plugins and embedded content can still send requests, see the section Privacy.

= Is Leitvia accessible? =

Leitvia is built to meet WCAG 2.2 level AA and BITV 2.0. Every template and pattern is tested with axe-core and a keyboard, layout, contrast and form suite in the default style, the templates also in a dark style variation, and the color pairs of every style variation are tested as well. The accessibility of a site also depends on its content and plugins, so check your own pages as well.

= Which WordPress and PHP versions does Leitvia need? =

WordPress 7.1 or later and PHP 8.2 or later.

= How do I change colors and fonts? =

In the Site Editor under Styles. Pick one of the 6 style variations, one of the 3 color palettes or one of the 2 font pairings. All patterns follow, because they use color and size roles instead of fixed values.

= Can AI agents build pages with Leitvia? =

Yes. The theme ships its design contract for agents, and Leitvia Studio gives agents abilities over its own MCP server, the REST API of the Abilities API and the default server of the MCP Adapter. The section AI agents below lists the rules.

== Changelog ==

= 1.2.81 =
* New: A site chooses what its posts show: the byline beside the text or under the title, a photo of the author from the media library, the number of comments, and whether update date, excerpt, tags and the links to the previous and next post appear. The same goes for excerpt, date and Continue reading on the cards of a list. Without a choice everything looks as before.
* New: The search lists its results as cards with images, if the site wants that.
* New: A category page can open with a lead post above the list, and its chips can name only the subcategories of the category.
* New: Two empty template parts, Before the post text and Category intro, take a note, a disclosure or rows of posts without a changed template. A row hides with its heading while it has no posts.
* New: The filter leitvia_post_label puts a text such as Advertisement before the title of a post, in every list and once on the post itself.

= 1.2.80 =
* Fix: On the login page of WordPress a second button, such as the one for a sign-in with another account, has a border of its own on a transparent ground, so it no longer competes with the main button.

= 1.2.79 =
* Fix: The links in the category and tag line of a post are at least 24 px high as a target.
* Fix: In a comparison table that scrolls sideways, a link with the focus no longer hides behind the first column, and the action bar on phones leaves room for the button of the table of contents.
* Change: The accessibility statement pattern offers the standard it was assessed against as a choice in square brackets and no longer says that it holds every detail the European Accessibility Act asks for. Pages made from the old pattern keep their text, so check that sentence.
* Change: On phones the keyboard follows the visible order of the header, in browsers that know reading-flow.
* Change: readme.txt and accessibility.txt say what the automated tests cover and that screen reader tests by people are still open.

= 1.2.78 =
* Change: A card without a heading of its own, such as a logo card, names the alt text of its logo in its short call for screen readers, so the cards of a row no longer share one link name.
* Change: The hero with a dark panel names its light variant: the block style Card on the panel gives a light field for a code example, a note or a search.
* Change: The focus ring shows for the keyboard only, and the sidebar of a post is a region that scrolls.
* Change: Logos stand at one height in a vertical stack too and no longer grow on hover; row lists take more than one paragraph per row.
* Fix: Breadcrumb links are at least 24 × 24 px as a target, also with a short name such as "API".
* Change: On phones the buttons of a call to action start in line with its text, and the header of the shop is more compact.
* Change: Phone numbers stay in one piece at the end of a line, and a legal page keeps its colored sections inside the text column.
* Fix: A page without a table of contents leaves no empty column, and an empty field leaves no gap in a row.

= 1.2.77 =
* New: Patterns for product and plugin sites: row lists with shared columns, key figures beside the heading, logo cards, a hero with key figures or with a dark panel, a dark CTA banner, an app page, a page frame for the output of a plugin and an action bar that stays on phones.
* New: The footer mega takes five link columns and a column of logos, and the color role accent-soft sets quiet highlights.
* New: Default styles for the forms of Ultimate Member and for the login page of WordPress.
* Change: Logos of a grid stand at one height, an image with only a height loads lazily, and status colors on dark bands follow their role.
* Fix: The menu overlay on phones lists its links above the footer again, and link lists in the footer keep their targets at least 24 px apart.

= 1.2.76 =
* Fix: On the dark page templates a hero image in the style Inverse keeps light text on a dark ground.
* Fix: A long site title in the header wraps on narrow screens.

= 1.2.75 =
* New: The font role accent sets short lines in the script of the brand; the block styles arch for images and chip for buttons.
* New: Four patterns: centered hero image, pictogram tiles, a pair of media with a list, and answers with fact cards.
* New: The gallery collage takes two photos, also as one large and one small; the styles stacked for columns and unframed for cells of a grid.
* Change: A grid with lines and fewer than four cells fills the row, and an arch is upright on phones.
* Change: In the menu overlay the header buttons stand on the ground of the menu, and legal pages start level with their table of contents.

= 1.2.74 =
* New: The category archive is a topic hub with an optional offer.
* Fix: Tables no longer break words in the middle under WordPress 7.2.
* Fix: Query loops carry no outer margin, which core/query does not support.
* Fix: Cards and buttons follow the roles of the bands, and four cards fit in one row.
* Fix: Images and links from agent edits stay under WordPress 7.2; the role highlight is part of the contract.
* Change: Tested up to WordPress 7.2.

= 1.2.73 =
* Change: functions.php is split into files under inc/ (blocks, integrations, performance, styles); hooks, priorities and output stay the same.
* Change: Rules of group styles and theme classes load only when the class is on the page, about 9 KB less inline CSS per page. The limit for inline CSS stays at 160 KB, measured against 60 and 40 KB, which made the largest contentful paint slower.
* Change: Block styles that only apply with cover, buttons or the page title load with that block, not with every group.
* Change: The Getting started note closes for good, also with its close button, and names Leitvia Pro in one link only.
* New: The footer credit is a paragraph named Theme credit; delete it in the Site Editor or return false from the filter `leitvia_theme_credit`.
* Fix: A date format with `--` no longer breaks the block comments of byline and post aside; it is masked as core does.
* Fix: Patterns address readers with du in German, and strings, patterns and translations carry no middle dot and no dashes as separators.
* Change: Maker, support, account and product addresses come from inc/brand.php (filter `leitvia_brand`).
* Fix: Rules of a style variation written in shorthand stay global, and template parts are searched after all filters.

= 1.2.72 =
* New: Patterns content-term-chips (the terms of a taxonomy as chips, also for taxonomies of own content types), proof-team-bio, proof-logos-tiers, content-price-list-services, content-feature-tabs-program, content-changelog-labels, hero-centered-soon, hero-cover-image-facts and hero-split-image-facts. Contract 1.13.22.
* Change: The header never wraps: a navigation whose items no longer fit in one line shows the menu button instead. Panels of the mega menu share one structure, a card is as high as its content.
* Fix: In the menu overlay the row with the close button stays at the top, and in low windows (phone in landscape, 400 % zoom) the footer of the overlay stands at the end of the list instead of covering links.
* Fix: Large headings in columns hyphenate by language from 12 letters and no longer break inside a word without a hyphen.
* Fix: Page patterns work when the theme functions are not loaded, for example while another theme is active.
* Change: The page Getting started names the twelve industry kits of Leitvia Pro.

= 1.2.71 =
* New: A notice on the dashboard and the page Appearance > Getting started lead to the setup assistant of the free plugin Leitvia Studio. The notice can be hidden for good.

= 1.2.70 =
* Fix: Row headers of a table (th with scope row) sit left-aligned at the top of their value; below 600 px a table with row headers takes the automatic layout, so the header column is as narrow as its longest word and the value gets the rest. Long compound words in a row header hyphenate on a phone. Tables without row headers are unchanged.
* Fix: The button from the header is centered in the open mobile menu, like the service bar.

= 1.2.69 =
* Fix: The button that enlarges an image in the lightbox has a name for screen readers before its script loads and without JavaScript (WCAG 4.1.2).
* Change: The filters leitvia_post_aside, leitvia_post_aside_end, leitvia_post_end and leitvia_editorial_url and the action leitvia_footer_end are documented with their parameters, so the hook reference lists them.

= 1.2.68 =
* New: Motion tokens in settings.custom.motion of theme.json: duration, way and stagger step of the effects on scroll, lift and scale of the hover. A style variation or a child theme changes the motion of the whole site there.
* Change: Every pattern checked against the skill. content-video shows the video in the wide width, content-quote names its source in two lines, proof-testimonial shows a portrait, cta-newsletter ends on a privacy sentence instead of a note for editors, card and post grids move one after another and take the hover of Leitvia Studio.
* Change: Shorter descriptions of the headers, footers, menus and shop patterns, and clearer advice for agents on when to use each pattern and its neighbor.
* Removed: Patterns teaser-posts-badge (use teaser-posts-grid with the style Badge on the categories), content-video-wide (use content-video) and navigation-overlay-fill (use navigation-overlay-dark with the colors accent and on-accent). Pages built from them keep their blocks.

= 1.2.67 =
* New: Image style Screen frames a screenshot like a browser window, with a bar of three dots above it, a hairline, the media radius and a raised shadow. For screens of a website, an admin area or an app, never for photos.
* New: Pattern content-feature-tabs shows a product screen by screen: four tabs of the core Tabs block, each with a heading, two sentences and a link next to a screenshot in the style Screen. Without JavaScript the panels stand one below the other.
* New: Pattern header-search-cta, a header with a search button that opens the field below the row, and a button for the main action.
* New: Pattern navigation-overlay-dark, the phone menu across the whole screen on ink with text in surface. The navigation style Normal case keeps the items of the open menu in normal case; capitals stay the default, so existing sites look the same.
* New: Pattern content-notice, a paragraph in a group with the style Note, Warning, Success or Tip.
* New: Every teaser ends with a call to action. Post cards in query loops end with core/read-more, static cards with a link in the text (class leitvia-card-cta), and the calls of one row line up at the bottom. Post cards and related posts keep the title as the one link over the whole card, the call at the foot is a hint. A card call of up to three words gets the heading of its card as hidden text for screen readers.
* New: The featured image stands at the top, after the first block of the content in text width, or not at all: featured_image and page_featured_image in leitvia_post_details, the filter leitvia_featured_image_place for single posts. A page or post leaves the featured image out when its content starts with the same image.
* New: Paragraph style Label, the voice of an eyebrow without capitals and letter spacing. hero-text, hero-centered, hero-editorial and the fact labels of content-answer-facts use it; the style Eyebrow keeps its capitals.
* New: The teaser-posts patterns show a sentence when the list is empty (core/query-no-results), and a section with such a sentence stays on the page instead of being hidden. A button bound to leitvia/query-archive takes its own address when the query has no term; filter leitvia_query_archive_url for other targets.
* New: Block style Logos (is-style-logos) gives the logo images of a group one height from the font size of the group instead of a width per image, smaller on phones and white on dark bands; the logo group of proof-logos uses it.
* New: The template page-article has a sidebar like single, with the table of contents beside the text on large screens.
* Change: header-two-rows keeps logo, site title, search button and menu button on one sticky line below 1024 px. The search field opens below the line, and five menu items no longer break the bar.
* Change: A mega menu with five columns or more shows three and two columns between 782 and 1200 px, with the card in the free cell of the second row, so it fits 1024 x 768 without scrolling.
* Change: The announcement bar (leitvia/announcement-bar) as the first block of the header scrolls away on a phone like the service bar. Only the row with logo and menu button sticks, and focus in the bar brings it back.
* Change: content-answer-facts with five or six facts breaks into 3 + 2 or 2 x 3 instead of 4 + 1.
* Change: Images aligned left or right no longer float below 480 px. They stand on their own line, at most as wide as the column, also in older markup with div.wp-block-image.
* Change: The menu patterns navigation-overlay-panel, navigation-overlay-fill and navigation-overlay-dark align items, submenus and the mega menu to the left on a phone; the arrow of the mega menu has the size of a submenu arrow.
* Change: A first section in full width directly below the title loses its top padding, so the text follows the h1 at block spacing instead of about 140 px lower. Bands with their own ground and dark pages keep it.
* Change: Pages style faster. No :has() sits above selectors without a class any more, which made Chromium restyle the whole page on every change; on a phone the front page needs 716 ms for styles instead of 1,208 ms.
* Fix: The search button beside the header action and in the two-row header keeps its 48 px when open; the search field below covers neither the button nor the row.
* Fix: The search field no longer animates with reduced motion or motion off. Core gave it a transition without a property, so everything moved when it opened.
* Fix: A grid inside a grid stays a grid, only cards stack for their call to action. The lead post of the posts page keeps text and link centered beside the image.
* Change: The theme CSS stays under 71 KB as shipped (70 KB before), and up to 160 KB of block stylesheets are printed inside the document.

= 1.2.66 =
* New: Patterns teaser-posts-trio (three tall image teasers with a button to the archive) and teaser-posts-row (a compact row of four cards with a link to all). Filter the query by a category or tag, and the button leads to the archive of that term through the new binding source leitvia/query-archive, else to the posts page.
* New: Pattern header-two-rows: logo and search on the ground of the page, below them the menu as a dark bar at full width. Only the bar sticks, the first row scrolls away and comes back with the focus.
* New: Dark header. A group of a header part on ink shows text and menu in surface, the current item and hover underlined in band-accent, submenus in the colors of the page.
* New: The single template reads date labels, the heading and source of related posts (categories, primary category or tags) and the aspect ratio of the featured image from the filter leitvia_post_details. The primary category of Yoast SEO or Rank Math is respected. Two empty template parts, post-after-content and post-aside, take blocks after the text and at the end of the right column.
* Change: Archive titles show the name of the term without a prefix such as "Category:". An h1 in a term description becomes an h2, so the archive keeps one h1.
* Change: header-search and header-masthead keep the search in the row beside the menu. From 600 to 1023 px the menu items move behind the menu button, below 600 px the search takes the second row; the logo keeps its size next to a long site title.
* Fix: The category chips show the twelve largest categories in archives too, and also on a static front page without a posts page.
* Change: header-two-rows on phones: logo, site title (one step smaller, wraps to two lines), a search button and the menu button share one line, which sticks; the button opens the search field below the line, with the focus in it and Escape to close. From 600 px a narrow search field of 16rem stands right of logo and title.
* New: The featured image on the page of its own post or page shows the caption of the image in the media library as figcaption, such as a photo credit; cards of query loops stay without.
* Change: h1 and h2 hyphenate only words from 16 letters with 7 on each side, so a title such as "Ausstellungen" stays whole on a phone; smaller headings and cards keep their limits.
* Fix: leitvia-narrow-only and leitvia-wide-only hide a navigation block too; the flex layout of core won before.
* Change: The theme CSS stays under 68 KB as shipped (63 KB before).

= 1.2.65 =
* New: Patterns header-grid and footer-grid, a header and a footer in cells with 1 px lines at full width, stacked on phones (the footer two by two), and the menu overlays navigation-overlay-panel and navigation-overlay-fill.
* New: Templates page-dark and page-landing-dark: on a light palette the page swaps its roles to a dark ground with a light logo. Template page-legal for legal texts: a large h1, the contents in a column beside a reading column of 46rem.
* New: Optional color role band-accent (checked against band and ink), the group style full-height, the heading style display-xl and the column style media-fill, where an image fills its cell over the section padding.
* Change: Columns are size containers. Headings in display and display-xl take at most an eighth of their column and never break inside a word, long words hyphenate by the language of the page; on narrow windows display and heading-l stay below 12.5vw. Addresses in links break at @, / and the dot without a hyphen.
* Change: Stylesheets the theme prints inline go out without comments and runs of white space, about 26 KB less per page. The theme CSS stays under 63 KB as shipped (54 KB before).
* Fix: On dark pages a block on a surface-extra color takes the roles of the light page back (text, links, surfaces, logo), and the dimmed ground behind a menu panel takes the dark ground of the page.
* The FAQ names the own MCP server of Leitvia Studio.

= 1.2.64 =
* New: header-utility puts the service bar right-aligned at the width of the header, its links underlined only on hover and focus; the paragraph style Highlight marks one link, such as an emergency line, bold and underlined in the accent. In the open menu on a phone the header button and the service bar stay at the bottom.
* New: The stages of the theme carry a measured first-screen model (docs.firstScreen in the contract), so Leitvia Studio can tell whether the main button really ends below the first screen.
* Change: The theme CSS stays under 54 KB as shipped (53 KB before).

= 1.2.63 =
* New: Stages with an h1 (every hero of the theme and Leitvia Pro) scale their spacing and the size of the heading with the height of the window, so the main button stays in the first screen at 1440 x 900 and 390 x 844, also with breadcrumbs.
* Fix: header-utility works with the block style overlay-header: the service bar keeps its dark ground, the row with logo and menu lies clear over the cover.

= 1.2.62 =
* New: Pattern hero-text, a page intro without an image at the wide left edge with eyebrow, heading, lead text and two buttons, for subpages, services and products without a photo of their own.
* Fix: Related news follows the topic of the page again. Its query sits inside the group of the pattern, and a query inside another block got its marks too late, so every page listed the latest posts; the related posts below a post take their categories the same way.
* Fix: Fluent Booking: the chosen duration keeps surface text on its ink fill, also in dark palettes; the card and the durations take the radius of the tokens instead of the rounding of the plugin; the title of the event is an h2, so the page keeps its one h1.

= 1.2.61 =
* New: Calendars of Fluent Booking follow the design tokens: the card and its buttons like the theme buttons, the days in the accent pair, fields with a 3:1 border, the focus ring of the theme and the title of the appointment in the size of a card title. The stylesheet loads only on pages with a calendar, and the dark mode of the plugin follows the token set of the site.
* New: Filter leitvia_related_fallback: when no post shares a topic with the page, Related news lists the posts a plugin names for it (Leitvia Studio names the posts about the page) before it falls back to the latest posts.
* Change: The contract tells agents how hero-split-image takes a landscape photo (aspectRatio 3/2 or 16/9 with scale cover on its image).

= 1.2.60 =
* Fix: Options of a select keep the surface and text colours of the style, so an open list stays readable on dark sections (contrast at least 4.5:1). New file elements.css, appended to the global styles.
* Fix: Element buttons with the outline style (is-style-outline without a button block) show as outline, also on ink and inverse sections.
* Fix: Both columns of the post template with sidebar may shrink below their content; a wide table scrolls in its own area instead of the page at 390 px.
* Installation from WordPress.org in the readme of the theme and the agent skills.

= 1.2.59 =
* Shop templates (shop, product, product search results, cart, checkout, order confirmation) are offered only while WooCommerce is active, like the shop patterns. Without WooCommerce they no longer appear as custom templates with blocks that are not registered.
* Sample links and buttons in the patterns have no address instead of "#": the editor asks for the target, and a new site no longer prints links that jump to the top of the page. Leitvia Studio and Leitvia Pro recognize these sample links when a recipe or kit sets the real targets.
* New screenshot from a landing page built with the patterns of the theme.
* New description, frequently asked questions and the tags full-width-template, sticky-post, template-editing and wide-blocks.

= 1.2.58 =
* Every footer pattern ends its menu with a Cookie settings link. A plugin answers the filter leitvia_consent_link with the address and attributes of the link; Leitvia Studio opens a dialog with the consent settings, or a note when the site uses no service that needs consent. Without an answer the link is left out.
* New pattern Related news: a heading above the three latest posts on the topic of the current page, from the categories and tags the page names (filter leitvia_related_terms), else the latest posts; without another post it renders nothing.
* A single post shows its text at reading width with a sidebar on the right from 64rem, sticky while the text scrolls: what plugins add (filters leitvia_post_aside and leitvia_post_aside_end, such as a table of contents or the service of the post), then the author with labelled publish and update dates and the category. At the end of a post plugins add blocks through leitvia_post_end. On phones the byline stays under the title, and a sidebar with nothing to show leaves no gap above the text.
* The lead under the title of a post shows only with at most two sentences and when the text does not repeat it.
* Related news, related posts and the list of latest posts keep sticky posts in date order, so they show the number of posts they promise.
* Contract 1.13.19: token iconStroke (1 to 3, default 2) for the line width of icons.
* The theme CSS stays under 53 KB as shipped (51 KB before).

= 1.2.57 =
* The header stays at the top of the screen by default, on every screen, also on sites whose header part is saved. The new block style Header scrolls with the page on the outermost group of the header part switches it off; Sticky header on large screens and on small screens keep it at one width. The safeguards stay: in low or narrow windows, at 200 % zoom, with enlarged text and in print the header scrolls away, and focused elements stop below it.
* New block style Larger on large screens for the site logo: the width of the block applies from 1024 px up, smaller screens show the logo at 70 %, so a logo with a line of small text stays readable on desktops and fits beside the menu button on phones.
* New block styles for a sober company site: Card and Card with accent border on a group (tinted ground, fine border, square corners, buttons at the foot of a row), Capitals on the navigation (main menu in capitals, 13 px), and Header over the stage on the header group: over a full-width cover that opens the page the header is transparent in the text color of dark stages and takes its ground once the page moves.
* The hover of the primary button takes the optional roles button-hover and on-button-hover of a token set, for sets whose button is accent; also the shop buttons. The eyebrow takes its weight from fontWeight.eyebrow of a token set (Leitvia Studio).
* The copyright line of the footers shows a first year and a holder when a plugin hands them over (filter leitvia_copyright, with Leitvia Studio from the organization details): © 2009-2026 Holder.
* Every heading level follows the weights of a token set: heading for h1, h2, h4, h5 and h6, heading-s for h3.
* New pattern Answer and key facts: a question, its answer in one or two sentences and four short facts with a date line, quotable for readers and search engines.
* In narrow cards an icon beside the title goes above it, and the citation in a card keeps the size of the text.
* The theme CSS stays under 51 KB as shipped (47 KB before).
* Contract 1.13.18: block styles scrolling-header, large-on-desktop, card, card-accent, overlay-header and uppercase, sticky-header as the default; optional roles button-hover and on-button-hover; optional weights heading, heading-s and eyebrow; eyebrow and copyright line described; page frames hub and audience with required sections, service with recommended ones, section kinds and the pattern fields provides and continues.

* Landing pages show the breadcrumbs below the header, also over the cover below a header over the stage.
* Inverse bands of dark palettes keep accent prices, check marks and eyebrows in the accent colour.
* The text section and the video section start at the left edge of the sections around them; the text section is airy, the answer with key facts dense, so a page varies its density.
* The FAQ with structured data counts as a FAQ section of a page frame.
* New template Article page (page-article): a guide or long read under a page address laid out like a post, with breadcrumbs, title, excerpt, byline, featured image, author box and comments.
* The posts page and the author archive show the breadcrumbs above their title, as the other archives do.
* Comparison tables align only columns of figures and prices to the end; columns of words stay at the start.
= 1.2.56 =
* Two patterns for drawings that only decorate: Text with illustration sets a small drawing beside a text and shows it whole, Ornament divider centers one small motif between two sections. Both keep the alt text empty.
* The team pattern ends with a line and a link below the cards, for the way on to the story of the business.
* Seven patterns: Text section, Text beside figures, Service cards with pictogram, Contact buttons, Line divider, Text beside video and Wide video with transcript.
* A token set may add the optional color roles of the contract, such as button and on-button; a set without them keeps the look of the fallback role, and the contrast check covers the new pairs.
* Captions of a gallery stand below the photo in the text color of the section instead of over the image. The collage keeps the overlay.
* Headings hyphenate by the language of the page, words from 12 letters with at least 5 on each side. Soft hyphens set by hand stay out of the document title, feeds and breadcrumbs.
* A submenu that opens on click lists the parent page as its first entry, also in the page list.
* The default footer holds the site title, the copyright line, a link to the theme and the legal links the site has (privacy policy, and imprint and accessibility statement by their usual slugs), never a sample link. The checkout footer and the sidebar no longer carry dead links or a sample sentence, and the blog heading shows a lead only when the posts page has an excerpt.
* Figures in a grid follow the width of their cell; a value with a word no longer breaks inside the word.
* On phones a cropped image at the top of a card is at most 10rem high.
* The theme CSS stays under 47 KB as shipped (46 KB before).

= 1.2.55 =
* Pages show their comments and the comment form the way posts do; the directory requires it and the template had no comments block.
* A classic post split with the nextpage tag lists its parts and links them; core appends the page links only for the page break block.
* From the fourth level on, a submenu opens inside its parent panel instead of beside it, so a menu ten levels deep never leaves the screen.
* A captioned image with a pixel width stays on a phone screen; core capped it at the content size, which is wider than the screen.
* The password form of a protected post sets the label above a 48 px field, the button beside it.
* Comments are set apart from each other, replies as well.
* The category chips above the posts keep the twelve categories with the most posts and the current one on a site with more.
* Cards in archives and in the related posts name one category, like the line above a post title; a post in sixty categories printed sixty links.
* A sticky post is marked "Featured" on the first page of the posts index.
* The theme CSS stays under 46 KB as shipped (45 KB before).

= 1.2.54 =
* Classic content, as in the Theme Unit Test Data: images, captions (wp-caption) and iframes take the column as their limit, alignleft and alignright float with the text, caption text is set in meta size and muted, and a classic pre wraps like the plain code block. Required classes of the theme review: wp-caption, wp-caption-text, gallery-caption, alignleft, alignright, aligncenter.
* One h1 per page: once a template has printed the post title, an h1 in the post content or in a comment becomes an h2 that keeps the h1 size. Templates without a post title, such as landing pages, leave the content alone.
* A post without a title gets "(Untitled)" as its title on the front end, so its heading, its links and the document title are never empty.
* A centered block in the post content keeps the column as its limit, so a classic caption with a pixel width no longer scrolls the page sideways.
* New run npm run test:tut for the Theme Unit Test Data, the content of the WordPress.org reviewers, before every upload.
* The theme CSS stays under 45 KB as shipped (44 KB before).

= 1.2.53 =
* Dropdown: a third level opens beside the panel of its parent with the tops aligned, outside its padding, instead of over its entries; in a right-justified menu it opens to the left, as core does.
* The theme CSS stays under 44 KB as shipped (43 KB before).

= 1.2.52 =
* Navigation: a submenu link in the dropdown differs from a menu item, smaller, regular weight and muted until hovered or current. In the overlay the levels read apart: menu items in the heading font, submenu links in the UI font at body size as a tight group, a third level in meta size and muted. Thank you to Fahim Murshed of the WordPress.org theme review team for the finding.

= 1.2.51 =
* Pagination under the query loops of the blog, archive, author, search and shop templates: the page numbers are 44 px targets set apart by a gap, the current page sits on the alternate surface, previous and next carry arrows. Thank you to Fahim Murshed of the WordPress.org theme review team for spotting it.
* A centered block in the post content (a button, an image, an embed with the alignment Center) keeps the left edge of the text column and centers inside it; before, core moved it to the middle of the full column, to the right of the text.
* The theme CSS stays under 43 KB as shipped (42 KB before).

= 1.2.50 =
* Two full-width bands with a ground of their own (a background color or gradient, the style Inverse, a cover) touch on every page template, not only on landing pages, so a dark band followed by a band on surface-alt leaves no strip of page background between them. Other blocks keep the block gap.
* The theme CSS stays under 42 KB as shipped (41 KB before).

= 1.2.49 =
* Gravity Forms takes the design tokens of the theme in both of its form themes, Orbital and Gravity Forms 2.5, in every style variation, on light sections as well as on dark and inverse bands: fields, labels, buttons, steps and error messages. Next and submit look like the buttons of the theme, back and save like an outline button, the active step has a second ring, and fields and buttons keep the double focus ring. The stylesheet (6.9 KB) loads only on pages with a form.
* The theme turns off the styles Gravity Forms prints for each form (styles set to false on gform_pre_render), so the style variation of the site decides. Colors picked in the form block of Gravity Forms no longer apply, and image choice fields keep the default look of Gravity Forms instead of the one picked in the block.
* An inverse cover keeps its overlay at 70 % or more, so white text stays readable on a light photo.
* Hover stays visible on dark, accent and inverse bands in every palette: on an inverse band a button turns into an outline in the band color, on an accent band a fill button takes the on-accent pair. Element buttons of forms and the buttons of Gravity Forms follow the same rules.
* New patterns Photo gallery (content-gallery), eight photos in an even 4:3 grid that open whole in the lightbox, and Process steps with images (content-steps-images), four numbered steps with a small image each.
* Paragraph style Claim for one motto in the large italic of the heading font, sized between lead and h2, with the color of the band. Quote style Compact sets a longer quote one size step smaller.
* Header with service bar (header-utility): below 600 px the bar keeps one line with the phone link, the whole bar repeats at the end of the menu, and the menu button is 44 × 44 px.
* The style Inverse wins over the surface ground of a stage pattern, on the page and in the editor, and a card on an inverse band takes the ink color.
* Grids of four columns wrap four, two, one instead of three and one. In full-width columns (cta-split) the text column stays on the content edge, also with Media right.
* Dark bands (service bar, Inverse, Ink, Accent): the focus ring of a link takes the text color of the band, and eyebrows, accent and muted text take the band color, so every pair passes WCAG 2.2 AA.
* One motion per site: every pattern fades in instead of rising, striking effects use mask only, and no pattern sets a strength of its own, so the duration comes from the site setting.
* The theme CSS stays under 41 KB as shipped, the stylesheet of Gravity Forms at 6.9 KB.
* Contract 1.13.17: styles Claim and Compact, patterns content-gallery and content-steps-images, rules for full-width columns and grids of four, new description of header-utility.

= 1.2.48 =
* The tag accessibility-ready is removed at the request of the WordPress.org theme review, so the theme can be listed before the separate accessibility review of the directory. Nothing in the theme changes: it is still tested with axe (WCAG 2.2 AA) and the BITV 2.0 suite, and accessibility.txt stays in the theme.

= 1.2.47 =
* Changes from the WordPress.org theme review: the readme has an Installation section, the theme ships languages/leitvia.pot for translators, and the license is declared as GPL-2.0-or-later in style.css and readme.
* The theme declares WooCommerce support with add_theme_support( 'woocommerce' ) and registers its icon collection and block bindings only when WordPress provides these functions, so an older WordPress loads the theme without an error.

= 1.2.46 =
* Tables in the comparison style fit a phone: below 600 px the gap between columns is 16 px instead of 48 and the minimum widths of the cells are smaller, so four columns fit 390 px without scrolling in their figure (the pricing table of leitvia.com scrolled 53 px). Only a word that cannot break still scrolls under the fixed first column.
* The readme names Leitvia Studio as an optional companion plugin from the plugin directory: the theme works without it, Studio adds token sets, patterns that animate once as they come into view and abilities for AI agents. A path with a placeholder in the font credits is set as code, so the directory shows it in full.

= 1.2.45 =
* Tables in the comparison style wrap long text between words, so a column of descriptions fits a narrow screen; a figure and its unit stay on one line.
* The readme names the official WordPress agent skills the theme supports, the child theme and the block starter, and links the developer guide.

= 1.2.44 =
* Patterns written with the WordPress agent skills keep their look: the preset names of WordPress core (colors base, contrast, primary, secondary and tertiary, spacing 20 to 80, font sizes small to xx-large, shadows natural and deep, font families monospace and system-sans-serif) point to the roles of the theme. The aliases cost 2.9 KB of CSS as shipped; the theme stays under its budget of 40 KB.
* Teaser patterns with a query loop leave out their heading as well when there are no posts to show, instead of a heading above an empty grid.
* design.md and this readme explain to AI agents how the core preset names map to the roles, which block styles replace accent borders, rounded corners, duotone and gradients, and why the global styles of a site with a token set are never reset.
* Contract 1.13.16: coreAliases, the core preset names and the role each one points to.

= 1.2.43 =
* Titles in query loops (posts index, archives, author pages, related posts and the query patterns) follow the width of their post: heading sizes shrink to keep about 22 characters a line, down to 1.125rem, and long words hyphenate in post grids. A 48 px title in a 384 px column held 12 characters of a German compound before.
* The lead story of the posts index stands beside its image from 64rem, three fifths to two fifths, and its title follows the width of the text column.
* A group in the Inverse style without padding of its own gets the padding of tinted groups, so its text no longer touches the edge.

= 1.2.42 =
* Long words, code names and addresses (a hook, a class name, a URL) break inside their box at 320 px instead of widening the page: in terms, captions, the summary of details, form labels, the post navigation, headings, post titles, buttons and tabs, also in cards and flex rows. A word breaks only where it does not fit at all. Tables keep whole words in their cells and scroll inside their figure.
* The CSS budget of the theme is 40 KB as shipped (33 KB before).

= 1.2.41 =
* A full-width block that cannot reach the edge of the window, in a column, details, media and text, the inner container of a cover, tabs, a card of a query loop or the description tab of a product, takes the normal edge as its padding instead of the padding of the whole window, so its text no longer breaks after every word on wide screens. Full-width blocks right in the content keep the full bleed.
* The CSS budget of the theme is 33 KB as shipped (32 KB before), for this rule.

= 1.2.40 =
* Add to cart form: labels and values of the variations wrap between words and break a word only where it does not fit at all, so a label such as "Varianten" stays whole next to a select that fills its cell.

= 1.2.39 =
* Product page: upsells stand as a grid of product cards like the related products (four columns, two on phones, eight at most), in the order of the upsell list and before the related products; the classic upsell list of WooCommerce leaves where the grid stands.
* The box of the product template shows the short description with its formatting (lists stay lists) and nothing when there is none, never the start of the description.
* Add to cart form: a variation select with a long value fills its cell and shortens the shown value instead of pushing the form past the screen; labels and values of the variations wrap.

= 1.2.38 =
* Tile titles (group style Tile) follow the width of the tile: in a grid the tile is a container and the size heading-s shrinks down to 1rem, so a long title takes at most two lines in narrow tiles.
* Titles of tiles, post cards and product cards hyphenate long words by the language of the page (at least 4 letters on each side) and break a word only where no hyphen fits. Large titles keep hyphenating only at soft hyphens, pages in easy language keep words whole.
* Product grid blocks of WooCommerce (Hand-picked Products, Newest Products, Products by Category and the other grids) show two products side by side up to 600 px with a smaller title, from tablet width the columns set in the block. Own stylesheet woocommerce--product-grid.css, loaded only with these blocks.

= 1.2.37 =
* In a text column wider than 48rem (a token set with a wide size.content) an image directly in the post content without an alignment and without a width stays at 40rem instead of filling the column; in narrower columns nothing changes. Wide and full images keep their width.
* The image style Illustration stays at most 20rem wide in any column (custom property --leitvia-illustration-max), unless the image is wide or full.
* The CSS budget of the theme is 32 KB as shipped (31 KB before), for these two rules.

= 1.2.36 =
* Below a single post, the rule, the author box, the post navigation, the related posts and the comments stand at the wide width of the bands, from the same left edge. The author box is a calm tinted panel, the related posts stand in three columns from tablet width.
* An image block with a height but no aspect ratio keeps the proportions of its file instead of being stretched; with an aspect ratio it stays cropped.
* Submenus opened on hover no longer close while the pointer moves from the link into them. Padding, minimum width and two columns from six entries apply on hover and focus as well.
* New pattern Photo collage with the gallery style Collage: three to five photos set off against each other and overlapping a little from tablet width, two offset columns on phones. Six photos and more stand in two columns.
* WooCommerce 11.1 to 11.2.2: the mini cart no longer loads its module on the cart and checkout pages, where it asked the store API in a loop.
* Contract 1.13.15: pattern content-photo-collage, gallery style collage, the end of a single post in the purpose of the template single.

= 1.2.35 =
* The icon of a tile lines up with its title. Centred and end-aligned tiles and icons deeper inside a tile keep their place.
* The CSS budget of the theme is 31 KB as shipped (30 KB before), for the line-up of tile icons.
* Contract 1.13.14: the template archive-product names taxonomy-product_cat and taxonomy-product_tag for categories and tags laid out apart from the shop page.

= 1.2.34 =
* Posts in parts (page break block) end with a navigation "Part 2 of 3" that lists every part by its first heading, marks the current one and links to the next and previous part.
* New token role radius.media: photos, featured images, covers, product images and their hover zoom take one corner from the token set (none, small, medium or large). New image style Illustration for cut-out images without corner and shadow.
* Author tip with a larger round portrait in an accent ring, a heart before the eyebrow, the tip in the heading serif and the name in italics, on a soft panel. Tip and name carry pattern overrides, so a synced author tip has its own text in every place.
* New pattern Icon tiles and group style Tile: four tiles with an icon and a linked title, each tile one link with the focus ring on the tile.
* Groups with a background color and no padding of their own get padding all round, also inside other groups.
* Links on extra surfaces where the accent color falls below 4.5:1 turn ink; Leitvia Studio marks these blocks.
* Images in the lightbox can be zoomed with two fingers on phones (WCAG 1.4.4).
* Related products below a product show image, title and price without a second buy button.
* One focus ring rule for all elements in assets/css/focus.css instead of a copy per block.
* Contract 1.13.13: role radius.media, image style illustration, group style tile, pattern teaser-icon-tiles, new description of the author tip.

= 1.2.33 =
* Posts take the full width like pages: wide and full-width blocks in the text reach as far as on a page, the running text keeps the reading width, and header, featured image, byline and author tip line up on the left.
* The category line above the title of a post names only the main category (the primary category of Yoast SEO, otherwise the first one).
* The lead under the title of a post appears only when the post has an excerpt of its own, no longer as the start of the text.
* The add-to-cart buttons in product lists have an accessible name that begins with their visible text, also after a product was added (WCAG 2.5.3).

= 1.2.32 =
* New group style Tip for a tip in the voice of the author, set apart from the running text like the other notice styles, in the accent color.
* New pattern Author tip: a round portrait, a short tip as a quote and the name. Saved once as a synced pattern with a real portrait, it repeats every three to five sections of a long guide.
* Contract 1.13.12: group style tip and pattern content-author-tip.

= 1.2.31 =
* Paragraphs, lists and table cells hyphenate in the language of the page, so a word breaks at a syllable with a hyphen before it breaks anywhere. Paragraphs and lists do so for words of ten letters or more. Pages in easy language and headings stay as they are.
* A full-width band as the last section meets the footer on every template with this content area, without a strip of page background.

= 1.2.30 =
* The main button of Header with button, Header with service bar and Header with centered logo stays reachable at every width: below 1024 px the menu items collapse behind the menu button and the button keeps its place, below 600 px it moves to the end of the menu. Its page no longer has to be in the navigation.
* Long words in paragraphs and lists break inside narrow tiles and columns instead of running over the edge. Headings keep manual hyphenation.
* Empty archives and searches say No results found. German defaults of system texts use neither du nor Sie.
* Breadcrumb links are at least 24 px high (WCAG 2.5.8).
* German variants such as de_DE_formal, de_AT and de_CH use the German translation of the zip.
* Contract 1.13.11: header button, new description of the no results message.

= 1.2.29 =
* Outline buttons take the text color of their band, so they stay visible on dark bands, inverse groups and covers. Buttons of forms and blocks on dark bands fill with the accent.
* The template part post-closing is a landmark once it has content, also without a wrapper while it is empty.
* The blog overview shows the featured image and content of the posts page below its title and excerpt.
* A dark band that closes a page and Footer mega are kept apart by a hairline.
* The pattern Team sets portraits and names on one line, without the offset of the second column.
* Contract 1.13.10: new pattern Counted key figures of Leitvia Studio.

= 1.2.28 =
* Every query in the patterns has its own queryId, so Query filter and Load more also work on pages written through abilities.
* Templates and patterns are translated on German sites: the theme loads the languages folder of its zip, a language pack in WP_LANG_DIR wins. Texts like Published, By, About the author, the 404 page and Back to top were English on other sites.
* New template part post-closing between the content and the footer of single posts, for one closing section under every post. While it is empty it renders nothing, also no wrapper.
* Accessibility: a page list in the navigation, which is what the header of a site without a menu shows, no longer leaves a list directly inside a list.
* New block style On dark band for the site logo: it draws a transparent logo in white, Footer mega uses it.
* Contract 1.13.9: two overlap patterns name illustrations and diagrams under avoidWhen, because the card covers them and the slot crops them.

= 1.2.27 =
* The button font is preloaded again, in its weight: it also sets navigation and interface text, where a late swap moved the page (CLS 0.33 on one demo with Theme 1.2.26).

= 1.2.26 =
* Faster first paint on phones: up to 150 KB of stylesheets are printed inside the document instead of linked, smallest first, also those of plugins with files on this site, such as WooCommerce. Pages without WooCommerce no longer have a render-blocking stylesheet.
* Only the body and heading fonts are preloaded, each in the weight it uses (the button font came back in 1.2.27).

= 1.2.25 =
* New --leitvia-sticky-offset on html: what really covers the top of the screen right now, the admin bar plus the sticky header only while it sticks (not while a tall header scrolls away, at 200 % zoom or at the other width). Everything else that sticks can sit below it.
* The block option Position: Sticky of a group now stops below the sticky header and keeps its own top value.
* The order summary of the WooCommerce checkout stops below the sticky header and the admin bar instead of behind them.

= 1.2.24 =
* Mild hover as a theme standard: a card (a group with a background or a border in a grid or a column that holds a link) lifts 2px with the raised shadow, and the image of a linked image, a card or a post card scales to 1.03 inside its frame, within 200 ms. Keyboard focus shows the same state (WCAG 2.4.7). Only for pointers that can hover and without reduced motion, never with Motion off of Leitvia Studio, and nothing is shown only on hover.
* With Leitvia Studio 1.3.23 the patterns use the new effects once as they come into view: the images of Text and media and Asymmetric are revealed from the inside, the image of Overlap and the heading of Statement wipe up, the cover of Break image moves its background a little while the page scrolls; cards, columns, steps, stats, team, services, shop trust badges and post lists appear one after another, prices rise, testimonials fade in. The first screen and content needed right away (price lists, FAQ, downloads, navigation) stay still.

= 1.2.23 =
* Optional sticky header: the block styles Sticky header, Sticky header on large screens and Sticky header on small screens on the outermost group of the header part keep the header at the top while the page scrolls, pure CSS and off by default. It scrolls away in windows lower than 500 px or not wider than 320 px, at 200 % zoom, with enlarged text and in print, and focused elements and jump targets stop below it (WCAG 2.4.11).
* Contract 1.13.8: the block styles sticky-header, sticky-header-desktop and sticky-header-mobile.
* With Leitvia Studio the patterns animate once as they come into view: the cards of Three cards, Posts grid, the shop categories and the product grids of New arrivals and Bestsellers one after another, the two columns of Editorial grid one after another, Steps, Quote and Testimonial fade in. Nothing in the first screen is hidden, and without JavaScript or with reduced motion everything shows at once.

= 1.2.22 =
* Only the first image of a post or page loads at once, with high priority; every later one loads lazily. WordPress keeps the first three eager, which took bandwidth from the largest image on phones.
* Contract 1.13.7: the Leitvia Studio patterns FAQ with structured data, Benefits with icons and Share at the end of a post.

= 1.2.21 =
* The text of the lightbox buttons Close, Previous and Next takes the text colour of the dialog. On dark palettes it was black on a dark background.

= 1.2.20 =
* Images in posts and galleries open in the lightbox of WordPress ("Enlarge on click") unless they link somewhere: a dialog with a close button, Escape and the focus back on the image afterwards. In a gallery the previous and next buttons and the arrow keys slide through its images.
* The lightbox buttons show their text next to the icon. Gallery images open uncropped. Decorative images (empty alt text) and images inside blocks of a plugin, such as a slider, get no lightbox.

= 1.2.19 =
* The byline of a single post (author, dates, reading time) has the wide width and stays on one line on desktop; title, excerpt and text keep the reading width.
* Post titles in card grids take the heading colour instead of the link colour; the underline on hover stays.
* A captioned table no longer gets role="region", which ARIA in HTML does not allow on a figure with a figcaption. The caption names it, the table stays keyboard scrollable.
* Fonts installed through the Font Library are preloaded when a theme preset such as body names them ("Inter, sans-serif"), so text does not shift when the font arrives.

= 1.2.18 =
* The Breadcrumbs block names a posts page and a category of the same name (News and News) only once.

= 1.2.17 =
* The posts index is a grid of cards with the newest or sticky post as a wide lead story, category chips above it and pagination at /page/2/.
* Archives, author pages and related posts use the same card: 16:9 image, category, title, excerpt and date, with one link per card.
* Post titles and headings no longer hyphenate automatically.
* The author box links the editorial page when Leitvia Studio names one (filter leitvia_editorial_url).
* Contract 1.13.6: purposes of the blog templates, patterns post card and category chips, block style chips of the categories block.

= 1.2.16 =
* Inline code in paragraphs and lists breaks inside narrow columns instead of scrolling the page at 320 px.

= 1.2.15 =
* Contract 1.13.5: spotlight patterns name the limit of their points.

= 1.2.14 =
* The theme ships patterns/dates.json with the date each pattern was added and last changed, so the Pattern Lab of Leitvia Studio can list the newest first.

= 1.2.13 =
* The first item of the Breadcrumbs block leads to the start page of the current language with Polylang as well; 1.2.12 compared it with a start page Polylang had already translated.

= 1.2.12 =
* New pattern Previous and next: links to the previous and the next page of a series and back to its overview, for guides, case studies and catalog entries. Design contract 1.13.4.
* On a site in several languages the first item of the Breadcrumbs block leads to the start page of the current language (Polylang, WPML).

= 1.2.11 =
* The description and the readme describe the theme on its own, without recommending plugins or paid add-ons.
* The readme quotes the copyright lines of the bundled fonts from their OFL.txt files and lists the origin of every image, logo and icon.
* The licence text is LICENSE.txt.
* The pattern Footer mega names no translation plugin in its description. Design contract 1.13.3.
* The fonts of the active style are preloaded through WordPress (filter wp_preload_resources) instead of link tags the theme prints itself; the files and the order stay the same.
* Right-to-left languages: content that templates and patterns align to the start edge sits on the right, as it should, instead of on the left (core writes the left alignment as a physical margin).
* Table style Comparison: the first column stays in place while a wide table scrolls sideways, for example under 200 % text zoom, so every row keeps its label and the table shows that it scrolls (WCAG 1.4.4, 1.4.10).

= 1.2.10 =
* Long words no longer push a page sideways on phones: headings and post titles wrap a word that is longer than the line, and German headings hyphenate (WCAG 1.4.10 Reflow). Pages in easy language keep words whole.

= 1.2.9 =
* New pattern Video with transcript: a video with poster and caption, followed by a folded transcript with the text of every scene.
* Videos: while a control of a video has focus, the video shows the focus ring of the theme. The browser draws the controls itself, out of reach for theme CSS.

= 1.2.8 =
* Readable type on phones: small meta text is 14 px instead of 13 px, and headings no longer force the finest optical size of a variable font, whose hairlines break up on small screens.

= 1.2.7 =
* Documentation pages: full-width sections in the content column line up with the page title instead of sitting indented by the page padding.
* CSS ships without comments; the code is unchanged and readable.

= 1.2.6 =
* Pattern "Price list": the source line names a sample price list instead of the theme.

= 1.2.5 =
* Inverse in dark style variations: the band keeps its dark surface and gets a hairline in the stroke color, so it stands apart from the page. Design contract 1.13.2.
* Footer mega and the second card of Compare two use the Inverse style instead of a fixed ink surface, so they stay dark in dark style variations; the social logos of the footer take the text color of the band.

= 1.2.4 =
* Hero with card over image: the card reaches into the image again and fills the row on wide screens; in 1.2.3 a core rule for columns with a fixed width kept it at its own width beside the image.

= 1.2.3 =
* New header patterns: Header with button (header-cta) with the main navigation and one button for the main action, Header with service bar (header-utility) with opening hours and phone number in a slim bar above, and Header with centered logo (header-split) with the navigation on the left and the logo exactly in the middle.
* New hero patterns: Hero with card over image (hero-overlap), a large photo with the text card reaching into it, and Hero with three teasers (hero-teaser-trio), three tall picture teasers as the entry of a home page.
* New block styles: Overlap for Columns, Header split for Group and Header action for Buttons, which hides the header button below 1024 px. Design contract 1.13.1.

= 1.2.2 =
* Right-to-left: the sale badge on product images sits at the inline start and the product attribute table pads at the inline end, so both mirror in right-to-left languages.

= 1.2.1 =
* A search placed in the page content, such as the pattern Hero with search, replaces the search of the header on that page, so the front page of a help center shows one search field instead of two.

= 1.2.0 =
* The EU notice on the legal guarantee of Germanized is a disclosure with a text summary, the label at 20rem and a text link to europa.eu, in every variant and place: product block, cart, checkout, the shortcode and the footer. No popover, no link to "#".
* New pattern Legal guarantee notice (shop-legal-guarantee), placed in the single product template below the add to cart form. It registers only with Germanized and shows only while the notice is switched on there.
* The footer location of Germanized sits inside the footer landmark, through the new action leitvia_footer_end that other plugins can use as well.
* Theme contract 1.13.0.

= 1.1.0 =
* The theme description and the readme name the free plugin Leitvia Studio and what it adds.
* New patterns: Downloads (content-downloads) in the new list style Download, one text link per file with format and size; Masthead (header-masthead) for a newspaper; Hero with search (hero-search) for documentation and help centers; Front page (teaser-front-page) with the sticky lead story and headlines in brief.
* Blog: lists of posts get a continue reading link that names the post for screen readers, the blog heading takes title and excerpt of the posts page, and single posts get an author box without avatar, a post navigation that says previous or next article and up to three related posts from the same categories.
* Shop category tiles show the image of the category through the new binding source leitvia/term-image, with width and height set on render; a category without an image keeps name and description.
* Clear on a variable product is a button instead of a link to "#", so screen readers announce an action and Space presses it.
* Button labels wrap between words, the headings of the shop USP bar are level 2.

= 1.0.2 =
* accessibility.txt describes how the theme is tested for accessibility, its screen reader text class and where to report problems, in the format WordPress.org asks of themes.
* The screenshot shows the current look with Newsreader headings.
* Copyright notices for Newsreader and IBM Plex Mono under Resources.

= 1.0.1 =
* Fonts that a plugin adds to a token set are preloaded like the fonts of the theme.

= 1.0.0 =
* First public release.
* Polylang support: in a language other than the default one, a template part named after the original plus the language code (for example header-de) takes the place of the original.
* The copyright year in the footer patterns comes from the block binding source leitvia/site-meta, so a footer saved in the Site Editor still shows the current year.
* The mobile menu of every header is the new template part "Navigation overlay" (area navigation-overlay, WordPress 7.1), editable in the Site Editor.
* Every search form is a named search landmark (Site search, Search products, Search documentation, Search this site), so several searches on one page can be told apart.
* Text shadows stay off, including the defaults WordPress 7.2 brings for headings and paragraphs, and text blocks offer no background image, so text keeps its contrast.
* Contract 1.9.0 and 1.10.0: template part navigation-overlay, notes on search names and the copyright binding, rule for text over images.
* One left edge and one text width on every page: breadcrumbs, title and text start at the wide edge on all templates, in every style variation, instead of centered on some pages and left on others. Card grids on archives use the wide width; the changelog, price list, quote and posts list bands keep their narrower text on the same edge. Contract 1.10.0 describes the rule under layout.
* On narrow screens the cart keeps the focused element clear of the checkout button WooCommerce pins to the bottom of the viewport (WCAG 2.4.11).
* The Germanized price note in the mini cart ("incl. VAT") uses ink-muted like the other Germanized notes (4.5:1 instead of 4.19:1).
* With Germanized the product table in the checkout summary sits on the page surface instead of its fixed light grey, so dark styles keep their contrast (1.07:1 before in corporate-dark).
* Pattern images reserve their space while they load: images from the theme get their width and height on render, so the page does not shift. This includes images saved with a path from the site root.
* The body and heading fonts of the active style are preloaded from the theme, so text above the fold does not jump when the web font arrives.
* Process steps show four across or two by two, never three and a lone fourth.
* Key figures, Services, Team and the link columns of Footer mega show four across or two by two as well, never three and a lone fourth.
* Posts with category badges and Posts grid show exactly the number of posts they promise: a sticky post keeps its place by date instead of adding a lone extra card.
* On pages built from full-width sections, breadcrumbs, page title and intro start at the wide edge of the sections.
* Post titles fill the line instead of breaking at half the column width.
* Calmer, more refined look: primary buttons are ink rectangles 48 px high in Inter Tight, headings use the display cut of Newsreader instead of Fraunces, eyebrows, badges and footer heads share one small caps voice, and the footer reads like a quiet register without rules between links.
* New font role ui (contract 1.6.0) for buttons, navigation and labels in every style variation; token sets without it fall back to the body font.
* WooCommerce support: block templates for shop, product archives, product search, single product, cart, checkout and order confirmation, a shop header with search, account and mini cart, a checkout header and footer, seven shop patterns including legal price information with Germanized, and compatibility with the classic WooCommerce hooks. The theme runs fully without WooCommerce. The tag e-commerce replaces portfolio.
* Shop: product cards on one left edge with outline buttons, a refined sale badge, readable struck prices, quiet product tabs, a two column checkout with the order summary on a tinted panel and a minimal checkout footer, a cleaner mini cart and account forms.
* Contract 1.7.0: composition rules gain a section limit and scoring weights, so agents and Leitvia Studio rate a page the same way.

== Copyright ==

Leitvia WordPress Theme, (C) 2026 Patrick Schlesinger, CMS ADMINS.
Leitvia is distributed under the terms of the GNU GPL.

== Resources ==

Resources used by the theme are listed here.

= Fonts =

Bundled locally (latin and latin-ext subsets, WOFF2), all licensed under the SIL Open Font License 1.1. The license text with the copyright line below sits next to each font in `assets/fonts/{font}/OFL.txt`. Files were obtained from Google Fonts (https://fonts.google.com), source repository https://github.com/google/fonts.

* Newsreader (with the optical size axis): Copyright 2020 The Newsreader Project Authors (http://github.com/productiontype/Newsreader). License: SIL Open Font License 1.1, assets/fonts/newsreader/OFL.txt.
* Inter Tight (upright and italic, weight axis): Copyright 2022 The Inter Project Authors (https://github.com/rsms/inter-tight). License: SIL Open Font License 1.1, assets/fonts/inter-tight/OFL.txt.
* IBM Plex Sans (upright and italic, weight axis): Copyright © 2017 IBM Corp. with Reserved Font Name "Plex". Source: https://github.com/IBM/plex. License: SIL Open Font License 1.1, assets/fonts/ibm-plex-sans/OFL.txt.
* IBM Plex Mono: Copyright © 2017 IBM Corp. with Reserved Font Name "Plex". Source: https://github.com/IBM/plex. License: SIL Open Font License 1.1, assets/fonts/ibm-plex-mono/OFL.txt.

= Images and logos =

All files in assets/images were created by Patrick Schlesinger, CMS ADMINS, for this theme and are licensed under GPLv2 or later:

* landscape.webp, portrait.webp, square.webp, detail.webp: placeholder illustrations for the patterns, drawn as vector graphics and exported as WebP.
* logo-1.svg to logo-5.svg: logos of fictional companies (Tervane, Kolmar Works, Brinnel and Co, Halvera, Marlow Fenn) for the pattern "Logos"; any resemblance to real brands is unintended.

= Icons =

* assets/icons/heart.svg, the heart before the eyebrow of the pattern "Author tip": the icon heart of Lucide 1.60.0 (https://lucide.dev), Copyright (c) Lucide Contributors 2022, parts Copyright (c) 2013-2022 Cole Bemis (Feather). License: ISC License, https://lucide.dev/license.
* The download icon of the list style "Download" (assets/css/blocks/core--list.css, an inline SVG used as a CSS mask) was drawn for this theme by Patrick Schlesinger, CMS ADMINS, and is licensed under GPLv2 or later.

= Screenshot =

screenshot.png shows the theme with its own demo content and the images from assets/images, created by Patrick Schlesinger, CMS ADMINS, licensed under GPLv2 or later.
