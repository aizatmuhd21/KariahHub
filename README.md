# KariahHub V6 — Selangor
Responsive static prototype of a multi-mosque khairat kematian platform. No server, database, real authentication, money transfer or official affiliation. All mosque examples and fee amounts are illustrative. Do not enter real personal information.

## Demo flows
- Register a mosque, then Log masuk > Pengurusan platform > approve the application. The approved mosque appears in its district's directory.
- Register a member under an approved mosque: district and mosque, personal and residential details, dependents and next of kin, review and submit.
- Log masuk > Pentadbir masjid > select the same mosque > review and approve the membership application. Initial invoice equals registration plus annual fee.
- Log masuk > Ahli khairat > select the same mosque and member profile > simulate payment; membership becomes active. View receipt and member services.
- Submit death assistance request, then approve and record disbursement in the same mosque's admin portal. Funds are calculated from simulated records; enough recorded funds must exist.
- Pentadbir > Kariah > Edit tetapan: set the mosque's registration fee, annual fee, reference benefit and conditions. Existing invoices are not recalculated.

All nine Selangor districts are selectable. Only registered/approved example mosques appear. Separate browser-local data for each mosque is a UI simulation, not secure multi-tenant access control. V6 uses a new LocalStorage key `kariahhub-selangor-v6`; older version records are not migrated. Clearing that key resets sample data. No official mosque directory or identity verification is integrated.

## Deploy to GitHub Pages
Extract and upload the contents (index.html, app.js, style.css, README.md and optional .nojekyll) to the repository root on main. Replace matching files, keep `.github/workflows/static.yml`. The Pages workflow must deploy successfully. Versioned CSS/JS URLs help avoid stale assets. No other files are required.

Tested in Chromium with injected HTML/CSS/JS and simulated browser storage: registration, approval, initial payment/receipt, claim approval/disbursement, separation of mosque views, mosque application/approval, fee settings. This is not a production security test or a live deployment test.
