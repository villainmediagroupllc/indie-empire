# Current release verification — 1.4.1

Updated December 17, 2026.

## Runtime acceptance
The owner reported all 1.4.1 regression checks passing, with zero Plugin Check errors and zero warnings, after earlier LocalWP and VMG staging validations. These are owner-reported results, not a new independent runtime test. The first public submission candidate changes documentation and the integrity manifest only. PHP, CSS, JavaScript, translation and license files are unchanged from the owner-tested archive. Public logged-out desktop and mobile playback were accepted; seamless cross-page playback in authenticated administrator sessions remains a deferred enhancement. A comprehensive independent security audit or universal compatibility certification has not been performed.

## Upstream provenance
- Package: jsqr 1.4.0, Apache-2.0.
- Independent official registry retrieval: https://registry.npmjs.org/jsqr/-/jsqr-1.4.0.tgz
- Registry SHA-1: `8efb8d0a7cc6863cb6d95116b9069123ce9eb2d1`
- Registry SHA-512: `sha512-dxLob7q65Xg2DvstYkRpkYtmKm2sPJ9oFhrhmudT1dZvNFFTlroai3AWSpLey/w5vMcLBXRgOJsbXpdN9HzU/A==`
- Tarball SHA-256: `b5299b37917a1fe7a8cab9dd5cc6b8accf82663add80abe5bf7761a921cc6602`
- Registry gitHead: `49a9633931fb8030ac2fc9cecc121d6e5a19f9a3`
- Source: https://github.com/cozmo/jsQR/tree/49a9633931fb8030ac2fc9cecc121d6e5a19f9a3
- Pinned archive retrieved from: https://codeload.github.com/cozmo/jsQR/zip/49a9633931fb8030ac2fc9cecc121d6e5a19f9a3
- Retrieved source archive SHA-256: `b3d5bb27f2598bab52a489936be587126da5002123da2a7d1bdf259531e65aec`
- The independently downloaded tarball matched registry SHA-1 and SHA-512, each of the 16 package files matched the pinned source archive, and the bundled JavaScript and license both matched. No build reproduction performed; source contains TypeScript and build configuration.
- JS SHA-256: `bc40c8a15196236b2314db0856f72ca0b49980cd5413b8c852a7349f5fee0859`
- License SHA-256: `c6596eb7be8581c18be736c846fb9173b69eccf6ef94c5135893ec56bd92ba08`

## Maintainer and distribution
- Owner-confirmed WordPress.org account: villainmediagroup
- Owner-confirmed monitored private security reporting address: villainmediagroupllc@gmail.com
- Project development repository: https://github.com/villainmediagroupllc/indie-empire
- Before the initial WordPress.org submission, publish the matching source, confirm the repository is publicly accessible, and re-run the final Plugin Check and smoke acceptance on the updated archive. WordPress.org approval/publication is not represented as complete here.

### Historical documents
Earlier development reviews, worklogs and acceptance checklists describe their respective snapshots, not the state of the current release. Their previously open jsQR source provenance and security contact sourcing items are resolved above; directory review and final acceptance of the changed documentation remain open. Other limitations and historical review gaps are not implied to be closed, and previous testing does not certify every configuration.
