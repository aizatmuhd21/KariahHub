# KariahHub Mobile — Blue & Purple
A mobile-first, static HTML/CSS/JavaScript prototype with Admin and Member portals. Demo data only; no authentication, backend, database or actual payment. Data is saved in browser LocalStorage, with a new storage key (previous prototype data is not migrated). Never enter real personal data. 

## GitHub Pages
Extract the archive and upload all files to the root of the main branch, preserving the existing `.github/workflows/static.yml` if using the existing GitHub Actions Pages workflow. Remove the previous prototype's unused files and do not publish SQL files or PHP configuration. The repository owner can configure Settings > Pages > GitHub Actions. Alternatively use Deploy from a branch > main > / (root) if the Actions workflow is not used. Open the published URL when deployment succeeds.

Open index.html for a local preview. For reliable shared browser storage use a local static HTTP server or GitHub Pages. Reset demo data by clearing the `kariahhub-mobile-v2` LocalStorage key. All screens use hash navigation, so no server routing is needed.

Theme: original blue-purple gradient; mobile layout and demo storage key unchanged.

## V3 demo
Preserves existing v2 LocalStorage records and adds claims, announcements and named dependants. The RM50 annual fee is a fictional demo amount. Payment methods are simulated (no bank links, real QR, or card details). Claim eligibility and amounts are illustrative; admin enters a demo award and payout is limited to the demo ledger balance. No login or backend; only use fictional personal data. To deploy, upload index.html, app.js, style.css and README.md at the repository root, leaving .github intact.

## V4 — Refined portal
Polished mobile and desktop UI, more concise labels, same functional modules and local storage key. A compact test-environment disclosure remains visible; checkout requires acknowledgement that no money is charged and receipts are clearly marked simulated. The website is not production-ready: no authentication, real payment processing, secure database, or shared records. Only fictional information is permitted. Replace the existing root files on GitHub, preserving `.github`.

## V5 — Portal perkhidmatan
Redesigned landing, admin overview, member home and checkout. Retains previous LocalStorage key and workflows. Payment choices are illustrative; no payment provider is connected. Upload all root files to GitHub Pages; do not upload the enclosing folder. Use fictional information only; portal access is not real authentication.

KariahHub Professional Edition V5
