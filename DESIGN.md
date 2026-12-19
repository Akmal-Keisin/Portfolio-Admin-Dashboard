# Akmal Keisin admin dashboard

The dashboard follows the Original Terracotta kit. The public portfolio and this app deploy separately. Each ships its own fonts and marks, so neither needs access to the sibling brand-kit directory at runtime.

## Visual system

- `resources/css/app.css` maps the kit to Tailwind and shadcn-vue roles. The canvas is warm ivory and the sidebar, editor panels and tables use porcelain. Dark mode uses charcoal and a raised brown surface.
- Use `text-brand` for display type, `text-primary` for links, and `bg-primary text-primary-foreground` for actions. Burnt orange is for icons and markers. Keep destructive controls visibly distinct.
- Use Source Serif 4 for page and section titles, Inter for the interface and JetBrains Mono for metadata. The Latin variable fonts live in `resources/fonts/brand`, with their OFL notices under `public/brand`.
- `AppLogoIcon.vue` switches between the kit's SVG monogram and the same paths from the dark logo. Keep the mark at least 32 pixels wide and preserve its transparent gap.
- The favicon and touch icon use the supplied exports. The sign-in form uses the monogram and name.

## Layout and behavior

- The sidebar groups workspace, publishing and library routes. It collapses to icons on desktop and opens as a sheet on mobile. The header keeps the breadcrumb and public portfolio link accessible.
- `ViewDashboardController` supplies total articles, total projects, unread inbox count, the six most recent edits and the five latest inbox messages. Each recent item links to its editor or message. The inbox overview excludes archived messages, email addresses and message bodies.
- `ContentList.vue` handles the heading, create link, search, empty state and pagination. Pass a paginated Laravel resource with one data array plus links and meta. Messages supply their own filters.
- Keep large tables scrollable inside their panels. Keep form controls and footers usable at phone widths. The appearance setting supports light, dark and system preferences.

## Verification

Run `npm run types:check`, `npm run lint:check` and `npm run build`. Run `php artisan test` against an isolated testing database. Check the login page, both sidebar states, empty and populated lists, project form, and appearance setting in the browser.

See README.md for deployment and API_DOCUMENTATION.md for the public API.
