# Owner-requested travel article removals

Removed the following five articles in English, Albanian and German: 15 WordPress posts in total. The two Hamburg articles were removed on December 6–7, 2026; the three Vienna museum articles were removed on December 7. All were moved to recoverable WordPress Trash, with the site's 30-day retention period measured from each removal.

| Article | English ID | Albanian ID | German ID |
| --- | --- | --- | --- |
| Welcome to Hamburg | 3323 | 3324 | 3325 |
| Goodbye Berlin, moin Hamburg | 3319 | 3320 | 3321 |
| At the museum with a friend | 3220 | 3221 | 3222 |
| Ernst Fuchs Museum, part III | 3232 | 3233 | 3234 |
| Ernst Fuchs Museum, part II | 3238 | 3239 | 3240 |

Each former URL returns a direct HTTP 301 to `https://www.valonasani.com/`, as requested by the owner. The exact paths are recorded in [the removal manifest](travel-content-cleanup-20261207.json). The two installed Apache blocks are preserved in [retired-travel-articles.htaccess](../hosting/railway/retired-travel-articles.htaccess). They match only GET and HEAD requests to those paths, allow a trailing slash, and discard the query string.

## Production state and deployment

The removals are live WordPress database changes. The redirect blocks are already installed before the existing rules in the persistent WordPress root, `/data/.valon-state-v1/wordpress/.htaccess`. The repository root `.htaccess` belongs to the theme workspace and is a different file.

This commit records the completed production change. A theme update or runtime restart preserves the database and persistent root configuration. It does not replay removals or install this fragment automatically. When reconstructing the root configuration, preserve each named block exactly once, outside and before the WordPress rewrite section. Do not replace the complete root `.htaccess` with this fragment.

## Preserved content and verification

The other seven articles from the second audit remain published, including the Albanian and German versions of the confidence article. Ernst Fuchs Museum, part I remains published in all three languages (IDs 3241, 3242 and 3243). No media attachments were deleted.

The Vienna removal compared all 1,027 unselected post/page database records before and after the operation; every record was unchanged. The existing `.htaccess` contents were preserved byte for byte after the new managed block. Private before-images of the selected posts, metadata and taxonomy IDs were saved before removal.

All 31 Vienna public checks passed: the nine removed URLs, six slash/query variants, twelve preserved article URLs, the homepage, both English Hamburg redirects and a nonmatching URL. The earlier Hamburg checks verified all six removed URLs, all six slashless variants, a query-string variant, the three homepages, About and a nonmatching URL. A final read-only capture reconfirmed all 15 target posts are in Trash and all twelve protected article editions remain published.

## Recovery

Restore a selected post from WordPress Trash within its retention period, or use its private before-image if needed. Remove only the matching redirect alternative when republishing that URL. Preserve the other retirements and any subsequent server rules. For the Vienna changes, private recovery data is outside the webroot at `/data/.valon-vienna-museum-20261207`; the earlier Hamburg redirect backup is at `/data/.valon-hamburg-redirects-20261207`. The private backups are not included in Git.
