# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.2.1] - 07.12.2026

### Fixed

- Escape now closes the remote signing dialog while a text field has focus
- Local signing comment ("locally signed") is now translated into the file owner's language instead of the server default
- No more "unsupported webhook payload" warning in the log for every local signing webhook

## [2.2.0] - 07.12.2026

### Added

- Support for Nextcloud 35 (supported range: Nextcloud 33–35)
- PHPUnit workflow in CI; unit tests run standalone (no Nextcloud server needed)

### Changed

- Updated npm dependencies (`@nextcloud/vue` 9.15, `@nextcloud/dialogs` 8, `@nextcloud/files` 4.1, `vue` 3.5.47, TypeScript 6.0)
- Migrated to ESLint 10 flat config (`@nextcloud/eslint-config` 9)
- Updated Composer dependencies (`nextcloud/ocp` stable35, PHPUnit 12, `nextcloud/coding-standard` 1.5)
- vite stays on 7.x (`@nextcloud/vite-config` 3 is beta only); psalm stays on 6.x

## [2.1.0] - 22.04.2026

### Added

- Notification language selector in remote signing dialog (auto-detects user's Nextcloud locale; supports German, English, French)
- Optional email customization fields in remote signing dialog (subject, greeting text, signature text)
- Webhook reachability hint in admin settings (signoSign/Universal server must reach Nextcloud)

### Changed

- Remote signing API call now passes `locale`, `mailSubject`, `mailMessage`, and `mailSignatureText` to signoSign/Universal
- Default URL pre-filled with `https://universal.signosign.com/` when no URL is stored

## [2.0.0] - 20.04.2026

### Added

- Support for Nextcloud 33 and 34

### Changed

- Updated `@nextcloud/files` to v4.0.0 — migrated file actions to the new context-based API (`ActionContext`, `INode`)

### Removed

- Support for Nextcloud 32

## [1.0.0] - 17.04.2026

### Added

- First release
- Admin settings for connection (URL, username, password) and signature field configuration
- Connection test button with detailed error display
- Automatic webhook URL configuration in signoSign/Universal
- Comment templates for send, signed, and rejected events (with `@userid@`, `@mailto@`, `@reason@` placeholders)
- Configurable file tags for send, signed, and rejected states (mutually exclusive, auto-cleanup on state transition)
- User preference to choose between local and remote signing as default file action
- "Sign file" file action for local signing workflow
- "Send file for signing" file action for remote signing workflow (email recipient, auth type, password/TAN)
- Webhook processing for signed and rejected files (downloads signed PDF, overwrites Nextcloud file)
- Unit tests
