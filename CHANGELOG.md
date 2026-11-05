# Changelog

This package continues `moselwal/ai-workflows` (last release 0.7.13) as
`koh/ai-workflows` with a fresh history. Releases from 0.8.0 on are listed here.

## [0.8.9](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.8...v0.8.9) (2026-11-05)

### :bug: Fixes

* **security:** AUD-027 F03 — carry the agent's answer into the ai_task step's output ([babb3da](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/babb3daf50a90d0a30e2bff349549ed46b098042))

## [0.8.8](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.7...v0.8.8) (2026-11-05)

### :bug: Fixes

* **security:** AUD-027 F02 — do not follow webhook redirects past the address check ([2ac383c](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/2ac383c0601b9020b2ec5011d4ec0806e3337876))

## [0.8.7](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.6...v0.8.7) (2026-11-05)

### :bug: Fixes

* **deps:** update dependency symfony/yaml to ^7.4.23 [security] ([4de30ba](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/4de30baf93f7bc6b66c95ab7ac6663c8975bc75b))

## [0.8.6](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.5...v0.8.6) (2026-11-05)

### :bug: Fixes

* **test:** make test:infection start under PHPUnit 13 ([0e38523](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/0e385235d022ed373ac98ce3d0a45ff1b1cfafd2))
* **security:** AUD-027 F01 — resolve the workflow name against the discovered set ([a524694](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/a524694cc19c64f70a24112136f9d2a706f480a9))

### :repeat: Chores

* **repo-templates:** sync ([b83bd47](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/b83bd47aa2e3b201ed896a0ad23ecc0cbfd234cc))
* **repo-templates:** sync ([8f01123](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/8f011230d693bd7fabc3ed93d90b37b2cda3150f))
* **repo-templates:** sync ([cf0896b](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/cf0896b3dd25afdc37729afd186304f29328cc5a))

## [0.8.5](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.4...v0.8.5) (2026-10-29)

### :bug: Fixes

* **deps:** update dependency symfony/yaml to ^7.4.22 ([c5dacac](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/c5dacac815c17f352a3fc247cec2c2ccb7aa0aee))

### :repeat: Chores

* **deps:** update dependency davidanson/markdownlint-cli2 to v0.24.0 ([0d95331](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/0d95331cc8b03275ab43f733152ff285357b3582))
* **repo-templates:** sync ([b2f181b](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/b2f181bd9a067f03829ab25bd1ddf07e05e8b312))

## [0.8.4](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.3...v0.8.4) (2026-10-18)

### :bug: Fixes

* admit PHP 8.3 and test the floor on it ([becfd48](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/becfd48caadfa10ae24b9c489f98524de516fd2f))

## [0.8.3](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.2...v0.8.3) (2026-10-16)

### :repeat: Continuous Integrations

* drop the TER publish, Packagist is enough ([f297878](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/f297878b5393d99f2febdb5320011afec4216990))
* publish releases to the TYPO3 Extension Repository ([e8eb352](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/e8eb352cc24d0ebefbf18554212147348d9007a0))

### :repeat: Chores

* **repo-templates:** sync ([70da61a](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/70da61af65b2c2160be00be06d33b511db4fd4bf))

## [0.8.2](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.1...v0.8.2) (2026-10-14)

### :bug: Fixes

* **deps:** update dependency symfony/yaml to ^7.4.21 ([247dcdc](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/247dcdcba74c65c5869c65c6a252c887c8fe745c))

## [0.8.1](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/compare/v0.8.0...v0.8.1) (2026-10-14)

### :repeat: Chores

* **repo-templates:** sync ([c7148c4](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/c7148c407508237b8d8f5cfa3c5868440bc8db5f))

## [0.8.0] (2026-10-13)

### :boom: BREAKING CHANGES

* continue moselwal/ai-workflows as koh/ai-workflows

### :sparkles: Features

* continue moselwal/ai-workflows as koh/ai-workflows ([27a8ee2](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/27a8ee27030aa82d6dcc0b10cb860f0da5d40379))

### :bug: Fixes

* **dashboard:** do not reuse $step across the two step loops ([2146498](https://git.ole-hartwig.eu/ai-ready-platform/platform/ai-workflows/commit/21464981ef309176d72018b2a4fb64aaaab2a4f2))

