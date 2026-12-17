# Change Log
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased]

## [4.0.0] - 2026-12-17

### Breaking changes

- Drop support for Nextcloud 32 [#110](https://github.com/nextcloud/integration_tmdb/pull/110) @lukasdotcom

### Added

- Log admin and user API key changes to the admin audit log [#111](https://github.com/nextcloud/integration_tmdb/pull/111) @AndyScherzinger

### Changed

- Add support for Nextcloud 36, update npm and composer dependencies, and update CI workflows [#110](https://github.com/nextcloud/integration_tmdb/pull/110) @lukasdotcom
- Add release relay CI job [#106](https://github.com/nextcloud/integration_tmdb/pull/106) @AndyScherzinger

## 3.2.0 – 2026-07-15

### Changed

- Bump max NC version to 35
- Update npm packages
- Update composer packages

## 3.1.0 – 2026-04-13

### Changed

- Bump max NC version to 34
- Modernize settings design
- Lazy load app config values
- Update npm packages
- Update composer packages

## 3.0.1 – 2025-12-04

### Changed

- Update npm packages
- Migrate to Vue 3 and @nextcloud/vue 9
- Bump max NC version to 33
- Remove ellipses
- Update license

## 3.0.0 – 2025-09-01

### Changed

- Drop support for NC < 32
- Add psalm matrix checks

## 2.2.0 – 2025-08-29

### Added

- search providers marked as external sources

### Changed

- npm packages updated
- max NC version bumped to 32
- CSP Nonce updated
- change icons to outlined versions

## 2.1.0 – 2024-10-23

### Fixed

- Fixed sensitive config storage

## 2.0.0 – 2024-09-11

### Changed

- Remove default API key
- Bump max NC version to 31
- Drop NC 26 support
- Ask password confirmation when setting sensitive setting values
- Update NPM pkgs

## 1.0.4 – 2024-04-04

### Changed

- update npm pkgs
- bump max nc version to 30
- add static analysis checks
- add code style checks

## 1.0.2 – 2023-11-02

Maintenance update

### Changed

- Updated npm packages
- Updated l10n (localization)

## 1.0.2 – 2023-03-14

### Changed

* lazy load reference stuff
* add NC 27 compat
* persons -> people

## 1.0.0 – 2022-12-19

### Added

* the app
