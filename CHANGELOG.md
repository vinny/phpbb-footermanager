# Changelog

All notable changes to the Footer Manager extension will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.2] - 2026-12-25

### Added
- PHPStan and TwigCS static analysis job in the GitHub Actions CI workflow.

### Fixed
- Removed `revert_schema()` from the `v101_schema` migration so deleting extension data succeeds with long blocks on PostgreSQL and MySQL.
- Give `auto` columns the full row width when explicit widths already fill all 12 tracks (in both footer rendering and ACP preview).
- Use a dedicated `footermanager` mode in `generate_text_for_storage()` so board posting limits (minimum characters, max links) do not break footer blocks.
- Moved the ACP block preview outside the `<form>` element so HTML blocks containing `<form>` tags do not break submitting, and display the preview fallback when the target column is disabled.
- Included the Bots group in the block visibility options so blocks hidden from guests can also be hidden from bots.
- Skipped deleted column IDs when saving reordered blocks to prevent blocks from becoming orphaned.

### Changed
- Removed the unused `core.user_setup` language-loading hook and unused parameters from `listener::is_item_hidden()`.

## [1.0.1] - 2026-12-11

### Added
- Community translations for German (`de`) and Spanish (`es`).
- phpBB Customisation Database `version-check` metadata in `composer.json`.
- Automated GitHub Actions release workflow to package and publish releases on version bumps.

### Fixed
- Hide blocks whenever a user belongs to any selected group instead of skipping users with extra groups, and stopped caching user group memberships for an hour.
- Prevented HTML entity decoding of column titles in the block form dropdown.
- Added 255-character length validation for column titles before saving.
- Added a v1.0.1 database migration to change `block_content` from `TEXT_UNI` to `MTEXT_UNI` for PostgreSQL compatibility with longer HTML blocks.

### Changed
- Renamed the ACP delete AJAX callback from `row_delete` to `vfm_row_delete` to avoid overriding phpBB's core callback.
- Batched column and block reorder SQL updates into single `CASE` queries.
- Removed the unused `S_VINNY_FOOTERMANAGER_VISIBLE` template variable.
- Expanded single-line CSS rules in ACP and frontend stylesheets.
- Linked the latest GitHub release in the README installation instructions.

## [1.0.0] - 2026-11-20

### Added
- Initial release of Footer Manager extension for phpBB.
- Multi-column footer layout supporting up to 8 responsive columns.
- Custom footer block system with support for rich text, BBCode parsing, and raw HTML.
- Per-block user group visibility settings to display or hide content from specific groups.
- Drag-and-drop column and block reordering in the ACP powered by Sortable.js with real-time animated feedback icons (`fa-check` / `fa-times`) and asynchronous order saving without page reloads.
- Interactive live footer preview in the ACP that updates in real time and only renders active columns.
- Dedicated ACP controller service (`vinny\footermanager\controller\acp_controller`) with constructor dependency injection.
- Dedicated caching layer to retrieve footer data with minimal database queries.
- Clean integration with phpBB prosilver via the `overall_footer_copyright_prepend` template event.
- Subtle divider line matching prosilver's style guidelines and full Right-to-Left (RTL) language support.
- Complete English (`en`) and Brazilian Portuguese (`pt_br`) language packs.
- Automated test suites including PHPUnit unit and functional tests, database schema checks, language parity tests, ESLint, and Stylelint.

### Security
- Strict form keys and CSRF link hash verification for all ACP administrative actions.
- Safe DOM handling in the ACP to prevent DOM-based XSS vulnerabilities.

[Unreleased]: https://github.com/vinny/phpbb-footermanager/compare/v1.0.2...HEAD
[1.0.2]: https://github.com/vinny/phpbb-footermanager/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/vinny/phpbb-footermanager/compare/1.0.0...v1.0.1
[1.0.0]: https://github.com/vinny/phpbb-footermanager/releases/tag/1.0.0
