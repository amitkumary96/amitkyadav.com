# D2.1 content contract

The Amit Editorial plugin defines metadata and topic taxonomy for core WordPress posts. Section names map to the existing engineer, poet, story and life category slugs. Topics are independent of the section and have no rewrite rules. Core posts keep title, body, excerpt, authorship, thumbnail, dates, status and slug. About remains a WordPress page. Contact belongs in the future theme footer.

The selected section must match exactly one registered section category when backfilling an article. Unclassified legacy entries require editorial review. General WordPress posts without an Astro path are left alone. The plugin reserves typed fields for language variants, translation review, sources, media, chapters and homepage data. These fields stay out of public REST, including their revision copies. Editor UI, translation relationships, section enforcement at publishing time and frontend routes belong to later work.

## Local metadata backfill

From a local WordPress root with a loopback database and the plugin files installed, run:

```sh
php -d display_errors=0 /path/to/tools/backfill-content.php plan > reviewed.json
php -d display_errors=0 /path/to/tools/backfill-content.php apply reviewed.json
```

Set WP_ENVIRONMENT_TYPE to local in the isolated copy. The manifest links each legacy path to the existing post and featured attachment IDs. Review conflict entries before applying. The command refuses duplicate paths, ambiguous categories, bad languages and stale manifests. It only adds new metadata, leaves existing source values intact and resumes a partial write when the existing values match. Generate a fresh manifest to verify a rerun reports already_applied. Keep manifests private if they identify unpublished content.

Run one writer at a time on the isolated copy. Original Astro import, URL rewrites, attachment reimport and release approval are separate concerns. The script itself cannot run on a hosted environment. PHP diagnostics should remain enabled in stderr or a local log while stdout contains the JSON plan.
