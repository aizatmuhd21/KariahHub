# KariahHub Mobile — Blue & Purple
A mobile-first, static HTML/CSS/JavaScript prototype with Admin and Member portals. Demo data only; no authentication, backend, database or actual payment. Data is saved in browser LocalStorage, with a new storage key (previous prototype data is not migrated). Never enter real personal data. 

## GitHub Pages
Extract the archive and upload all files to the root of the main branch, preserving the existing `.github/workflows/static.yml` if using the existing GitHub Actions Pages workflow. Remove the previous prototype's unused files and do not publish SQL files or PHP configuration. The repository owner can configure Settings > Pages > GitHub Actions. Alternatively use Deploy from a branch > main > / (root) if the Actions workflow is not used. Open the published URL when deployment succeeds.

Open index.html for a local preview. For reliable shared browser storage use a local static HTTP server or GitHub Pages. Reset demo data by clearing the `kariahhub-mobile-v2` LocalStorage key. All screens use hash navigation, so no server routing is needed.

Theme: original blue-purple gradient; mobile layout and demo storage key unchanged.
