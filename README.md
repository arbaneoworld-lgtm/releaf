# Re-Leaf — Andhra Pradesh bioseptic tank landing page

A project-enquiry landing page for **large-capacity bioseptic tank** projects in
Andhra Pradesh, built to sit **inside the existing releaf.in WordPress site**
(as the brief requires), not as a separate website.

| Folder | What it is |
|---|---|
| `wp-plugin/releaf-ap-landing/` | The WordPress plugin: page, secure enquiry form, private lead storage, admin settings |
| `preview/` | Static review copy of the page — open `preview/index.html` in a browser. Form is disabled there. Not for publishing. |
| `docs/HANDOFF.md` | What's done, test results, client verification list, rollback |
| `docs/CRM-INTEGRATION.md` | How to connect leads to Re-Leaf's CRM |
| `tools/` | `build-preview.php` (regenerates the preview from the plugin template), `package.sh` (builds the upload zip) |

## Install on staging

1. Run `tools/package.sh` (or zip the `wp-plugin/releaf-ap-landing` folder).
2. WordPress admin → Plugins → Add New → Upload → activate.
   A **draft** page `bioseptic-tanks-andhra-pradesh` is created (only if none exists).
3. Settings → **Re-Leaf AP Landing**: confirm phone/WhatsApp, add privacy policy,
   product and Bio STP URLs, notification email.
4. Set the title and meta description in the SEO plugin (values in `docs/HANDOFF.md`).
5. Preview the draft, send a test enquiry, check **AP Enquiries** in wp-admin.

Keep "Staging noindex" ticked and the page unpublished until approved.

## Development

```bash
php tools/build-preview.php   # rebuild preview/ after editing the template, CSS or JS
cd preview && python3 -m http.server 8000
```
