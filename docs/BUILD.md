# Source and build notes

Indie Empire PHP, CSS and project JavaScript are shipped directly as editable files. No project compilation step is required. Project source repository: https://github.com/villainmediagroupllc/indie-empire .

## jsQR 1.4.0
- Exact corresponding upstream source: https://github.com/cozmo/jsQR/tree/49a9633931fb8030ac2fc9cecc121d6e5a19f9a3
- Official npm tarball: https://registry.npmjs.org/jsqr/-/jsqr-1.4.0.tgz
- The official registry records commit `49a9633931fb8030ac2fc9cecc121d6e5a19f9a3` as gitHead. The tarball matched both the registry SHA-1 and SHA-512 integrity values; all 16 package files match the pinned source archive. The shipped JavaScript and license are byte-identical to both.
- Upstream editable TypeScript and webpack configuration are available at the pinned revision. To build upstream in an isolated development environment, obtain that source revision, consult package.json and use npm install followed by npm run build as documented upstream. There is no historical lockfile in the retrieved revision; newer dependency resolution may produce different output. A fresh build has not been reproduced. Build dependencies are not required on WordPress hosting.
- See docs/RELEASE-VERIFICATION.md and docs/THIRD-PARTY-NOTICES.md for the verified evidence and licensing.

## Release packaging
Update the main version header, version constant and readme stable tag for versioned code changes. Recalculate SHA-256 for all distributed paths in integrity-manifest.json, excluding the manifest itself. Lint PHP with php -l and check JavaScript syntax with node --check. ZIP the indie-empire directory, preserving its slug. Run all Plugin Check categories and staging acceptance tests. Do not include credentials, node_modules or test customer data. Confirm repository visibility and source availability before initial directory submission.
