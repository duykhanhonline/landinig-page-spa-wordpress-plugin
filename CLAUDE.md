# Feature: Spa Landing Page

## Overview
A single WordPress landing page for a spa/wellness business. Layout and visual design
are inspired those references links

Reference: 
https://promo.nespas.com/hot-tubs
https://promo.churchbrothersfamilyfunstore.com/
https://promo.zenoutdoor.com/hot-tubs 
(structure/layout/visual-style
reference only — do not copy actual content, images, or code from it)

> Placement: if this feature lives in its own theme/plugin folder, drop this file there
> so Claude Code auto-loads it when working in that folder. Otherwise, add
> `@docs/landing-page/CLAUDE.md` to the root CLAUDE.md so it's always loaded.

## Workflow
- Work step by step. Complete one step, then stop and wait for confirmation before
  moving to the next. Do not batch multiple steps or create files without confirming
  first.

## Page Type
- Implement as a WordPress **Page**, not a Post (no blog chronology/archive behavior).
- Full-width custom page template — no sidebar, minimal header chrome.
- No booking/reservation functionality anywhere on the page (see Out of Scope).

## Page Sections (top to bottom)
1. Hero — headline, subheadline, background image. No booking CTA.
2. Services teaser — grid of services with short description (ACF repeater).
3. Testimonials — client quotes (ACF repeater).
4. Treatment highlight banners — 2–3 featured treatments with image + link.
5. Photo gallery — masonry/grid layout (ACF gallery field).
6. Packages & Pricing — pricing cards (see Custom Post Type below).
7. Special offer banner — single promotional callout.
8. Working hours — pulled from ACF Options Page.
9. Latest blog posts — teaser of 3 most recent standard posts.
10. Newsletter signup.
11. Footer — contact info, quick links, social icons, working hours.

## Custom Post Type: `spa_package`
Used for the Packages & Pricing section (e.g. "Comfort Relax", "Premium Spa").

Fields (ACF or meta box):
- `title` — post title (e.g. "Comfort Relax")
- `price` — number (e.g. 90)
- `billing_label` — text (e.g. "per day")
- `features` — repeater/list of short strings
- `is_popular` — boolean, drives a "POPULAR" badge
- `cta_text` / `cta_link` — button label + URL (no booking-system integration)
- `order` — number, or use `menu_order` for manual sorting

## ACF Fields
- **Options Page — Site Settings**: single global options page holding:
  - `working_hours` — repeater with `day`, `open_time`, `close_time`
  - `contact_email` — email field
  - `contact_phone` — text field
  - `contact_address` — text/textarea field
  Global/site-wide, not a CPT (singleton data, no individual permalinks needed).
  Used in the Footer and anywhere else contact info/hours are displayed.
- **Page-level repeater — Services**: `name`, `description`, `price_from`, `icon`.
- **Page-level repeater — Testimonials**: `quote`, `client_name`.
- **Gallery field — Photo Gallery**: standard ACF image gallery.

## Content Rules
- **No booking functionality**: do not add reservation forms, booking calendars, or
  CTAs wired to a booking system. CTA buttons may link to a contact/packages page only.
- **Visual style may closely follow the reference**: color palette, typography
  pairing, spacing/whitespace rhythm, and general layout style may closely mirror
  the Reina demo for visual parity.
- **No copied assets or code**: do not reuse their actual image files, icon files,
  fonts, or extract/copy their CSS or markup. Recreate the look with our own
  original CSS and stock/AI-generated imagery — build it ourselves, don't lift
  their files. For imagery, default to royalty-free stock photography
  (Unsplash/Pexels/Pixabay) unless AI-generated images are explicitly requested.

## Out of Scope
- Booking/reservation system and related calendars
- Full blog templates (teaser only, links out to standard blog)
- Shop/e-commerce functionality
- Instagram feed integration (skip unless requested later)
