# freeflow-plugin-hub

WordPress plugin distribution hub: plugins grid, per-plugin landing pages, signed ZIP downloads, and a self-hosted update channel.

**License:** GNU GPL v2 or later. Free, open source, no subscription, no lock-in — your data stays on your own WordPress site.

## Install

1. Download the latest `freeflow-plugin-hub.zip` from [jacobfrees.com/plugins/freeflow-plugin-hub/](https://jacobfrees.com/plugins/freeflow-plugin-hub/).
2. In WordPress admin go to **Plugins → Add New → Upload Plugin**, upload the zip, then **Install Now** and **Activate**.

## Auto-updates

Plugins distributed here can self-update from [jacobfrees.com](https://jacobfrees.com) over the FreeFlow Plugin Hub update channel.

## Development

- Main plugin file: `freeflow-plugin-hub.php` (folder `freeflow-plugin-hub`).
- Build a distributable zip from the repo root:

```bash
zip -r freeflow-plugin-hub.zip . -x "*.git*"
```

## Contributing

Open source, GPL-2.0. Feel free to fork, patch, and open a PR.
