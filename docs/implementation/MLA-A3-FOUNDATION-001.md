# Maale Language Academy
## A3 — Implementation Foundation Record

| Field | Value |
|---|---|
| Document ID | MLA-A3-FOUNDATION-001 |
| Version | 1.0 |
| Date | 2026-12-22 |
| Status | **Implementation authorized; foundation in progress** |
| Base commit | d1f875f6f0fbf9b28a39260b8ddb555bc6ca69e0 |
| Working branch | feat/a3-foundation |

## 1. Owner authorization

On 2026-12-22, the owner explicitly authorized A3 implementation, limited to work on a draft pull request. The authorization does not include merge, release, paid-service provisioning, production changes, or deployment.

## 2. Ratified foundation

Implementation must follow:
- A1 requirements: six progressive literacy levels; Maale, Amharic and English learning/interface support; free self-paced education; offline-first learning.
- A2 ADRs 01–12: Kotlin/Compose Android; React/TypeScript/Vite PWA Web; Laravel modular monolith; PostgreSQL; Room and IndexedDB/Cache Storage; versioned REST/OpenAPI; idempotent synchronization; server-issued certificates; fine-grained RBAC/MFA/separation of duties; no public profiles, direct messages or leaderboards; no mandatory paid AI/service; independent Academy data and backend.
- Approved policies: formal exam attempt/retake limits; child/guardian privacy baseline; hosting/storage/recovery baseline; certificate identity and minimal public verification; learner writing retention and no AI training use.

## 3. Language integrity boundary

The owner confirmed readiness to proceed with A3 on 2026-12-22. This is an implementation authorization and does not create linguistic evidence or substitute for specialist review of individual language resources.

The implementation must:
- Keep Maale language metadata explicitly unresolved where no validated value has been supplied.
- Never fabricate a BCP 47 tag, character inventory, orthography, spelling, pronunciation, vocabulary, grammar, translations, sample lessons or assessment answers.
- Support draft, review, approval and publication states with provenance and version history.
- Prevent unreviewed or disputed Maale content from publication and formal assessment.
- Accept consolidated specialist feedback relayed by the owner; specialists do not need GitHub or programming skills.

The language-content publication gate remains enforced throughout implementation. Platform architecture, empty content structures and non-linguistic engineering work may proceed.

## 4. Foundation scope

This first increment establishes:
1. A versioned API contract.
2. A versioned curriculum-package schema with explicit language metadata.
3. Automated contract integrity checks using the standard Python library.
4. A repeatable CI workflow for pull requests and pushes to the working branch.
5. This authorization and implementation-boundary record.

Subsequent increments will implement the Web, Android and API applications against the ratified contracts, with tests for offline persistence, synchronization, authorization, assessments, certificates and retention.

## 5. Non-negotiable controls

- Keep all work on the draft PR branch; do not commit to main.
- Do not merge, release, provision hosting, run migrations against production, or deploy.
- Do not introduce paid AI or mandatory paid third-party dependencies.
- Do not add Maale Bible or ARNA runtime dependencies.
- Do not publish unvalidated language content.
- Formal exams remain unavailable until language-reviewed rubrics and competency thresholds are approved.
- Offline formal attempts remain pending server verification; certificates are server-issued only.
- Learner writing must not be used to train AI models.
- Keep CI sequential: inspect queued/running runs before starting a run; run one necessary validation at a time and inspect exact-SHA evidence before another.

## 6. Acceptance for this increment

- OpenAPI and curriculum schema are valid JSON.
- Contract invariants are checked automatically.
- CI runs only for the working branch and pull requests.
- The draft PR clearly states scope, non-goals and remaining validation gates.
- No merge or deployment occurs under this authorization.

---

*End of MLA-A3-FOUNDATION-001.*
