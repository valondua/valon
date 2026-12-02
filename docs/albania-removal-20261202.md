# Albania investigation removal — 2 December 2026

Owner requested removal of `https://www.valonasani.com/albania/`.

- Remove the investigation link from site navigation and the homepage feature.
- Move published or scheduled pages using either investigation template to draft on the first request after deployment. Keep content, IDs, hierarchy, translations and private submissions intact.
- Return HTTP 410 with `noindex` for `/albania/`, `/sq/shqiperia/`, their descendants and the legacy `/albania-protests-investigation/` route. Close both public submission actions with HTTP 410; retain the owner-only inbox.
- Refresh page caches after retirement. Drafts disappear from public WordPress queries, REST listings and sitemaps.

The public REST inventory before deployment contained 24 matching pages: 5557, 5727–5749. Other pages, including Kthehu and the Sami Frashëri library, are outside the template and URL matches.

Validation before deployment: PHP 8.3 lint of all three changed PHP files; focused checks for route boundaries, retained former statuses, retry after a failed page update, one-time completion, unchanged content fields and disabled submission actions.

Recovery: revert the removal code before restoring a page's status from its `_valon_albania_status_before_retirement` metadata. The completion flag is `valon_albania_retired_20261202`. No page content or submission record is deleted by this change. Clear page caches after any restoration.
