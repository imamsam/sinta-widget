# SINTA Journal Widget for OJS 3.x

`SintaWidget` is a journal-scoped OJS 3.x Block Plugin. Add it through the
native sidebar manager; it uses an accreditation or compact visual treatment
compatible with SYNTARIZ but does not require the theme to be active.

## Compatibility

The package includes two adapters for different OJS 3.x architectures:

- **OJS 3.0–3.3:** legacy Block Plugin, legacy settings form, and `locale.xml`
  catalogues (`en_US` and `id_ID`).
- **OJS 3.4–3.5:** namespaced Block Plugin/settings form and PO catalogues
  (`en` and `id`).

This prevents older OJS releases from displaying untranslated keys such as
`##plugins.block.sintaWidget.displayName##`. No SINTA request is made while
the plugin is registered, listed, configured, or enabled on any version.

OJS 3.1.1 and 3.3 have been tried during development. The other versions,
including 3.0 and 3.4–3.5, still need installation, settings, and frontend
testing before compatibility can be guaranteed.

## Features

- Fetches journal profiles from the third-party Anycast SINTA API; no API key
  was required when tested. This service is not presented as an official SINTA API.
- Stores the SINTA Journal ID and cache duration per journal.
- Caches data locally in OJS's `cache/sintaWidget/` directory.
- Falls back to the most recent cached data if the API is unavailable.
- Displays SINTA rank, Google Citations, H-Index, Impact, P-ISSN, and E-ISSN
  only when the API supplies each metric. The tested response did not include H-Index.
- Includes four journal-configurable frontend layouts: **Accreditation card**,
  **Compact card**, **Horizontal accreditation card**, and **Vertical accreditation card**. The accreditation rank
  panel automatically changes color for S1 through S6.
- Uses safe HTTP handling: HTTPS only, no redirects, a response-size limit,
  short timeouts, and defensive parsing.
- Makes no API request during plugin discovery, enablement, settings, or
  Plugin Management. A request is possible only when the enabled block is
  rendered on the public frontend without a valid cache.

## Installation and use

1. Copy this folder to `plugins/blocks/sintaWidget/`.
2. In OJS, open **Settings > Website > Plugins > Blocks** and enable
   **SINTA Journal Widget**.
3. Choose **Settings**, enter the numeric SINTA Journal ID, select the cache
   duration, and choose the widget template.
4. Open **Settings > Website > Appearance > Setup > Sidebar**.
5. Move **SINTA Journal Widget** to the preferred sidebar position.

For the profile URL

`https://sinta.kemdiktisaintek.go.id/journals/profile/292`

enter `292` as the SINTA Journal ID.

### After upgrading an existing installation

Clear OJS data/template caches, then disable and enable the plugin once. This
lets OJS 3.0–3.3 load the added XML locale catalogues. Do not delete the
plugin's `cache/sintaWidget/` directory unless a refresh of the saved SINTA
profile is desired.

## Notes

The third-party API may change or become unavailable. If no valid profile is
returned, the last usable cache is shown; when no cache exists,
the widget shows a small unavailable notice. A missing or invalid SINTA ID
hides the block and cannot affect Plugin Management or other OJS pages.

Recommended cache duration: 6-24 hours. After a failed request, retries are
limited to once every 15 minutes when the cache directory is writable. The
API receives the requested SINTA ID and the OJS server's IP address. Its
rate limits, availability, and terms should be checked with the provider.

## Manual registration

If a copied plugin is not detected automatically, run this command from the
OJS root before enabling it:

`php lib/pkp/tools/installPluginVersion.php plugins/blocks/sintaWidget/version.xml`

## Tests

From the OJS root, run `php plugins/blocks/sintaWidget/tests/api.php` to test
API data mapping and cache fallback, and `php plugins/blocks/sintaWidget/tests/templates.php`
to render each widget layout using OJS's installed Smarty library.

## License

No software license has been selected for this repository. Contact the owner
about reuse or redistribution. The SINTA logo and the third-party Anycast API
may also have separate usage terms.
