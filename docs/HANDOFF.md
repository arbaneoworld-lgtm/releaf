# Handoff — Andhra Pradesh bioseptic landing page (v0.1.0)

Status: **first working version, not published.** Built and tested on a local
WordPress 6.9 install (Twenty Twenty-Five theme, SQLite). It has **not** been
installed on releaf.in or its staging site, because no WordPress access was
available from this build environment.

## 1. Existing WordPress stack detected

`REQUIRES DEVELOPER VERIFICATION` for all of: theme / child theme, page builder,
SEO plugin, form plugin, analytics (GA4/GTM), CRM connection. The live site
(releaf.in) could not be inspected from the build environment.

How the build fits any stack:

- Delivered as a small plugin (`releaf-ap-landing`) with a `[releaf_ap_landing]`
  shortcode — works in Gutenberg (Shortcode block), Elementor (Shortcode widget)
  and classic editors.
- CSS/JS load **only** on the landing page and are namespaced under `.releaf-ap`.
  No global CSS, no new fonts (inherits the theme font), no frameworks, no
  animation plugins.
- Analytics: fires events through the site's existing `gtag` or GTM `dataLayer`
  if present; installs nothing.
- SEO title/description/canonical are **not** printed by the plugin, so they
  can't duplicate the SEO plugin's tags. Set them in the SEO plugin (values in §5).

## 2. Page / staging URL

On activation the plugin creates **one draft page** with slug
`bioseptic-tanks-andhra-pradesh` (title "Bio Septic Tanks in Andhra Pradesh"),
only if no page with that slug exists in any status. Re-activation never
duplicates (tested). It is never auto-published.

Proposed live URL: `https://releaf.in/bioseptic-tanks-andhra-pradesh/`.
Check for an older equivalent page before activating; if one exists, add the
shortcode to it instead and keep its URL (map any 301s for approval).

## 3. Sections implemented (approved copy, in order)

1. Breadcrumb — Home › Bio Septic Tanks › Andhra Pradesh
2. Hero — eyebrow, the single H1, lead paragraph, "Request project quote" (anchor
   to `#quote`), "WhatsApp Re-Leaf" (prefilled, no personal data), "Call
   +91 8075954048", audience strip, hero illustration
3. Quotation form (right column on desktop, after the illustration on mobile) —
   all listed fields, capacity fine print, consent checkbox, hidden attribution
4. Project applications — 4 cards (2×2 desktop, stacked mobile)
5. Technical context — both paragraphs, STP notice, "What the technical team
   needs" sidebar, internal links (shown only once URLs are set), optional
   approved proof photo
6. Regional enquiries — five focus areas, "Enquire from your location"
7. How it works — 4 steps
8. Technical FAQs — 6 native `<details>` panels, answers in the HTML
9. Final CTA — "Get a quote"
10. Mobile sticky bar — Get quote | Call | WhatsApp; hides while the form is on
    screen or any field is focused

Single H1: on block themes the theme's own page-title H1 is suppressed on this
page only. On classic themes choose the page template
**"Re-Leaf landing (full width)"** (set automatically on the created draft).

## 4. Assets

The visual-pack ZIPs named in the brief were **not supplied**, so new original
SVGs were drawn in the same restrained style and with the brief's file names:

`assets/img/releaf-andhra-pradesh-project-hero.svg`, `ap-residential-projects.svg`,
`ap-hospitality-projects.svg`, `ap-institutional-projects.svg`,
`ap-commercial-projects.svg`, `ap-site-plan.svg`, `eco-line-motif.svg`.

They are concept illustrations only (generic tank, no chambers, no capacities,
no text). They ship inside the plugin folder, so no SVG upload to the media
library is needed. If the original visual pack is supplied, drop files with the
same names into `assets/img/` (sanitise first).

**No product/installation photograph is shown** — none was supplied. Add a real,
approved photo via Settings → Re-Leaf AP Landing → media ID + truthful caption.

## 5. SEO values (set in the SEO plugin)

- Title: `Bio Septic Tanks in Andhra Pradesh | Project Quotes | Re-Leaf`
- Meta description: `Bioseptic tank enquiries for apartments, hotels, hospitals and projects across Andhra Pradesh. Share location, capacity and timeline to request a Re-Leaf quote.`
- H1: `Bioseptic tank solutions for Andhra Pradesh’s next big project.`
- Canonical: `https://releaf.in/bioseptic-tanks-andhra-pradesh/` once approved live
- Breadcrumb: visible; `BreadcrumbList` schema left to the SEO plugin so graphs
  aren't duplicated. No FAQPage, Product, LocalBusiness, review or offer schema.
- Indexability: the plugin forces `noindex, nofollow` on this page while the
  **Staging noindex** setting is on (default). Untick at go-live.
- Internal links: "Explore Re-Leaf Bio Septic Tank product range" and "View Bio
  STP options" render only after their real URLs are entered in settings.

## 6. Form → lead pipeline

Tested end-to-end on local WordPress (headless Chrome, 390px):

| Check | Result |
|---|---|
| Empty submit | 6 inline errors, focus moved to first field, status announced |
| Valid submit | HTTP 201, lead stored, success message, `generate_lead` fired once |
| Attribution | utm_source/medium/campaign, gclid, landing URL stored |
| `target_state` tampered to "Telangana" | stored as Andhra Pradesh (server-side) |
| Bad nonce / forged timestamp / honeypot | rejected (403/400), no lead |
| Under 3 s | rejected; front end retries once automatically |
| 6th submit in an hour | 429 rate-limited |
| Indian numbers `098765 43210`, `+91 98480 12345` | normalised to +91… |
| Email notification | attempted; **failed locally** (no mail server) — lead still stored and marked `mail_status=failed` |
| `click_to_call`, `whatsapp_click` | fired, no personal data |

Security: WordPress nonce (fetched fresh so page caching keeps working), signed
time-trap, honeypot, per-IP-hash rate limit, server-side validation and
sanitisation, escaped output, admin-only lead access, CSV export with
formula-injection guard. No keys in JavaScript. No PII sent to analytics.

**Not yet connected to Re-Leaf's CRM** — see `CRM-INTEGRATION.md`. Leave the
page unpublished until a real test lead arrives where sales expects it.

## 7. QA

Local WordPress, Twenty Twenty-Five, headless Chrome:

- 360 / 390 / 430 / 1280 / 1440 px: no horizontal overflow; no interactive
  element under 40px tall (form controls/buttons are 48px).
- Keyboard focus visible; labels tied to inputs; errors linked with
  `aria-describedby`; `prefers-reduced-motion` turns off all motion.
- Not done: Safari / real iPhone, Lighthouse or field Core Web Vitals, testing
  inside the real Re-Leaf theme. No performance scores are claimed.

## 8. Client verification list

- [ ] Sales number: brief says **+91 8075954048**; a copy of the current
      releaf.in home page shows **+91 9746427901**. Confirm which to use (phone + WhatsApp).
- [ ] Privacy policy URL (consent link is hidden until set).
- [ ] Bio Septic Tank product page URL and Bio STP page URL.
- [ ] Capacities/models Re-Leaf can actually supply for 10,000–30,000 L.
- [ ] Real, approved product/installation photo + truthful caption.
- [ ] Andhra Pradesh delivery/installation scope wording.
- [ ] Which CRM / form backend receives leads; notification email address.
- [ ] Existing GA4/GTM setup (events use whichever is present).
- [ ] Any older AP page/URL to preserve or redirect.

## 9. Files / settings changed

Only the plugin folder `wp-content/plugins/releaf-ap-landing/`, plus:
one draft page, the option `releaf_ap_settings`, the option `releaf_ap_page_id`,
and private `releaf_ap_lead` posts. Nothing in the theme is touched.

Rollback: deactivate the plugin (page shows the raw shortcode text, so also set
the page back to draft) and delete the plugin folder.

## 10. Approval gate

Do not publish. Next steps: install on staging, fill in settings, connect CRM,
send a test lead, then review with Arbaneo before starting Telangana.
