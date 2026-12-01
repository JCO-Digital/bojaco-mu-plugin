# Changelog

## 1.5.0 (2026-12-01)

#### Features

- keep non-production sites out of search engines (7c886c0)

### 1.4.2 (2026-11-20)

#### Bug Fixes

- security: disable reset button only after the form has rendered (a9eb5ac)

### 1.4.1 (2026-11-20)

#### Bug Fixes

- security: raise password reset proof-of-work difficulty (5759abd)

## 1.4.0 (2026-11-20)

#### Features

- security: add password reset protection module (6a6be23)
- security: add disable password reset module (743e483)
- security: add login rate limit module (04d4bc6)

#### Documentation

- readme: update foonver config filename in project tree (3550f30)
- readme: document all modules (b0c8431)

#### Maintenance

- config: rename foonver.toml to .foonver.toml (683e410)

## 1.3.0 (2026-10-08)

#### Features

- file-mods: allow file mods for @jco.fi admins (e47d36c)

## v1.2.0 (2026-08-11)

#### Features

- staging: allow bypass via query parameter and cookie (ae8507a)

### v1.1.1 (2026-08-11)

#### Bug Fixes

- core: defer module loading and apply coding standards (6bd9e58)

## v1.1.0 (2026-08-06)

#### Features

- Add staging force login module (c444869)

### v1.0.4 (2026-04-28)

#### Bug Fixes

- api: allow CORS OPTIONS requests and add coding standards config (799f447)

### v1.0.3 (2026-04-28)

#### Bug Fixes

- api: restrict user endpoints via rest_pre_dispatch (69d5555)

### v1.0.2 (2026-04-28)

#### Maintenance

- config: enable version synchronization for index.php (063d66f)
- version: bump plugin version to 1.0.1 (693bef7)

### v1.0.1 (2026-04-28)

#### Bug Fixes

- config: replace const with define for constant declaration (7a6c2ff)
- mu-plugin: correct misspelled constant BOJACO_MU_PLUGIN_DISABLED_MODULES (a2ffcea)

## v1.0.0 (2026-04-22)

#### Features

- index: allow disabling modules via filter and skip loading rest-api (853cb3d)
- project: update README and disable unauthenticated users REST API endpoint (0b210e4)
- plugin: add initial MU plugin, composer, Makefile, and merge tool (01e6077)

#### Continuous Integration

- release: update release workflow and Makefile build target (c1c7ee4)
- github: add release workflow to build binaries and publish artifacts on tag push (fa755f6)

#### Maintenance

- plugin: bump plugin version to 1.0.0 (dddca8f)
- release: remove composer.json, add foonver.toml and version.txt, update release workflow (9f04147)
- modules: rename rest-api module to user-rest-api and update loader (b69934a)

#### Misc

- Unset all /wp/v2/users endpoints (9134d41)
- first commit (afe4add)
