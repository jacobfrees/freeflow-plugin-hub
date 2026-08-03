=== FreeFlow Plugin Hub ===
Contributors: jacobfrees
Tags: plugin-manager, plugin-distribution, updates, downloads
Requires at least: 5.8
Tested up to: 6.6
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later

The distribution brain for Jacob Frees' free WordPress plugins: a public plugin page, per-plugin landing pages, ZIP downloads, an optional email-capture gate, and a private update channel.

== Description ==

FreeFlow Plugin Hub turns your site into a plugin storefront and distribution channel. Each free plugin stays its OWN independent plugin (like FreeFlow Reviews). The Hub connects them: it lists them, hosts their ZIPs, and serves updates.

Features:

* Custom post type `ffhub_plugin` - one entry per distributed plugin
* Public plugin grid - `[freeflow_plugins]`
* Per-plugin landing pages at `/plugins/<slug>/` (automatic template)
* Signed ZIP download endpoint with a per-plugin download counter
* Optional email-capture gate (collect an email before the link)
* Private update channel - `/ ?ffhub_upd=<slug>` returns standard WordPress update JSON, so installed FreeFlow plugins auto-update from your site
* Admin columns for slug / version / downloads

== How a free plugin gets updates from the hub ==

The free plugin includes a small update-check that queries
`https://your-site.com/?ffhub_upd=<plugin-slug>` and injects the result into the
WordPress update transient. Bump the plugin version + upload the new ZIP in the
hub, and every install updates itself.

== Installation ==

1. Upload the ZIP via Plugins > Add New, or drop `freeflow-plugin-hub` in `/wp-content/plugins/` and activate.
2. Put `[freeflow_plugins]` on a page and give it the slug you want (or leave the CPT permalinks under `/plugins/`).
3. Add a FreeFlow Plugin post for each plugin you distribute (see the Settings page for the step-by-step).
4. Optionally turn on the email gate in Settings.

== Changelog ==

= 1.0.0 =
* Initial release.
