# KariahHub V6 — Selangor
Responsive static prototype of a multi-mosque khairat kematian platform. No server, database, real authentication, money transfer or official affiliation. All mosque examples and fee amounts are illustrative. Do not enter real personal information.

## Demo flows
- Register a mosque, then Log masuk as admin@example.test > approve the application. The approved mosque appears in its district's directory.
- Register a member under an approved mosque: district and mosque, personal and residential details, dependents and next of kin, review and submit.
- Log masuk using the mosque email > review and approve the membership application. Initial invoice equals registration plus annual fee.
- Log masuk using the registered member email > simulate payment; membership becomes active. View receipt and member services.
- Submit death assistance request, then approve and record disbursement in the same mosque's admin portal. Funds are calculated from simulated records; enough recorded funds must exist.
- Pentadbir > Kariah > Edit tetapan: set the mosque's registration fee, annual fee, reference benefit and conditions. Existing invoices are not recalculated.

All nine Selangor districts are selectable. Only registered/approved example mosques appear. Separate browser-local data for each mosque is a UI simulation, not secure multi-tenant access control. V6 uses a new LocalStorage key `kariahhub-selangor-v6`; older version records are not migrated. Clearing that key resets sample data. No official mosque directory or identity verification is integrated.

## Deploy to GitHub Pages
Extract and upload the contents (index.html, app.js, style.css, README.md and optional .nojekyll) to the repository root on main. Replace matching files, keep `.github/workflows/static.yml`. The Pages workflow must deploy successfully. Versioned CSS/JS URLs help avoid stale assets. No other files are required.

Tested in Chromium with injected HTML/CSS/JS and simulated browser storage: registration, approval, initial payment/receipt, claim approval/disbursement, separation of mosque views, mosque application/approval, fee settings. This is not a production security test or a live deployment test.

## V7 Minimal Edition
Simplified landing page: one login button, one membership registration button, and a secondary mosque registration link. Removed the homepage membership explainer and redundant dashboard shortcuts; all portal navigation and workflows remain available. The mosque directory is available from membership registration. V6 LocalStorage key retained so existing V6 test records remain available in the same browser.

## V8 — Refined Edition
New editorial visual identity in muted violet and warm gold, consistent service pages, accessible form controls and a restrained landing page. Registration retains entered values on Back, provides a fuller review and separates registration and annual fees. Pending applicants see a status timeline and payment only after approval. Member payments use one action per invoice, separate unpaid and paid records, and distinguish initial fees from renewals. Membership, mosque and claim decisions are reached from their details. Contact and next-of-kin details can be edited. The V6/V7 storage key is retained; no live data migration is needed on the same browser.

Verification: node --check passed. Chromium with injected assets and simulated storage passed registration/back, approval, first payment/receipt, claim approval/disbursement, mosque separation, mosque application/approval and fee settings. All 11 admin/member navigation screens were checked for horizontal overflow at 320, 390, 768 and 1440 pixels; no browser JavaScript errors were captured. No live deployment, real payment, accessibility audit or production authentication/security validation has been performed. The review process and example fees are proposed for the prototype, not confirmed policies of individual mosques.

## V9 — Simple sign-in
One sign-in form, no profile, district, mosque or role picker. Default member email and sample password are prefilled on first visit; the last email is remembered for this tab. The account email determines the appropriate portal. Sample member names are fictional. All accounts use the public sample password `Kariah123` including newly registered members and approved mosque accounts.

| Role | Sample email |
|---|---|
| Member (Bangi) | ahli1@example.test |
| Member (Petaling) | ahli2@example.test |
| Mosque administrator (Bangi) | masjid1@example.test |
| Mosque administrator (Petaling) | masjid2@example.test |
| Platform administrator | admin@example.test |

This is only a simulated login. It does not protect data or prevent direct hash navigation. Do not enter real credentials or personal information. V6–V8 browser data is retained; only unmodified seed names are replaced. No real payment is made.
