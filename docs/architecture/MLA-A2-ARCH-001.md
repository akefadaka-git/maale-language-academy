# Maale Language Academy
## A2 — Architecture, Data, Offline Synchronization, Security and Technology Evaluation

| Field | Value |
|---|---|
| Document ID | MLA-A2-ARCH-001 |
| Version | 1.0 |
| Prepared | 2026-12-21 |
| Status | **A2 owner-ratified — policy baseline approved; A3 entry gates remain open** |
| Baseline | A1 document MLA-A1-REQ-001 |
| Inspected repository commit | f817736023c94b3413fd9134bfb1b314879ec1c2 |
| Scope | Read-only architecture evaluation and recommendations |

## 1. Executive decision

Recommend a **standalone, offline-first modular application** with two client applications, one modular API backend, one relational database, and object storage for approved media:

- Android: Kotlin, Jetpack Compose, Room, Android Keystore and WorkManager.
- Web: React, TypeScript, Vite, PWA service worker, IndexedDB and Cache Storage.
- Backend: Laravel using a currently supported major release at implementation time, organized as a modular monolith.
- Database: PostgreSQL.
- Media: S3-compatible object storage or an equivalent low-cost static asset host, with immutable versioned asset paths.
- API: versioned HTTPS JSON REST API with OpenAPI contract.
- Operations: one independently deployable Academy environment; no dependency on Maale Bible or ARNA services.

This is the owner-ratified target architecture baseline. The owner ratified all 12 ADRs on 2026-12-21. The policy decisions recorded in Section 17 were approved on 2026-12-21 and 2026-12-22. These approvals do not authorize A3 implementation, scaffolding, workflow creation, merge, release, hosting provisioning, production changes or deployment.

The design deliberately avoids microservices, Kubernetes, mandatory paid AI, mandatory third-party identity, and a large operational footprint. The system should start as a modular monolith and split services only when measured scale or isolation requirements justify it.

## 2. A2 scope and repository reconciliation

### 2.1 Observed repository state

Read-only inspection of `akefadaka-git/maale-language-academy` found:

- Public repository; default branch `main`.
- A1 requirements document is present at `docs/requirements/MLA-A1-REQ-001.md`.
- The repository tree at the inspected A1 commit contained `README.md` and the A1 requirements document only.
- No Android, Web, API, database, deployment, or test source was present in that tree.
- No GitHub Actions workflow runs were returned.
- The branch listing reported `main` as not protected. The branch-protection endpoint itself returned 403 to the connected integration; direct owner-side verification is still advisable.
- No repository rulesets were returned by the readable rulesets endpoint.

This is a documentation baseline. There is no pre-existing application implementation, schema, deployment or technical convention to reconcile.

### 2.2 A2 boundary

This document is design output only. No application source, dependency, workflow, database, cloud resource, repository setting, production environment, or deployment was changed. No workflow was started.

## 3. Architecture principles and system context

1. **Offline-first:** Local content and local progress are first-class; network access is an enhancement, not a prerequisite for ordinary study.
2. **One curriculum source:** Android and Web consume the same versioned curriculum and assessment definitions.
3. **Server authority for credentials:** Certificate issuance, revocation, privileged content publication and final account-level records are server-authoritative.
4. **Local authority for unsynchronized work:** A learner's device retains locally created work until it is safely acknowledged by the server.
5. **Language integrity:** No Maale learning content becomes authoritative or assessable until specialist review and publication approval are recorded.
6. **Privacy by default:** Anonymous local learning is possible; account creation and personal-data collection are minimized.
7. **Low operating cost:** Start with a single deployable backend and managed PostgreSQL only if the free/self-hosted operating model is sustainable.
8. **No cross-project coupling:** No shared login, database, backend, package dependency, or automatic content import from Maale Bible or ARNA.

### 3.1 Logical system

```mermaid
flowchart TB
  A[Android app] --> L1[Room local database]
  W[Responsive Web PWA] --> L2[IndexedDB and Cache Storage]
  A <--> API[Versioned HTTPS API]
  W <--> API
  API --> AUTH[Identity and access]
  API --> CORE[Learning and assessment modules]
  API --> CONTENT[Curriculum and content governance]
  API --> CERT[Certificate service]
  API --> SYNC[Idempotent sync service]
  AUTH --> DB[(PostgreSQL)]
  CORE --> DB
  CONTENT --> DB
  CERT --> DB
  SYNC --> DB
  CONTENT --> OBJ[(Versioned media object storage)]
  A -. approved content packages .-> L1
  W -. approved content packages .-> L2
```

The diagram is conceptual. It does not prescribe deployment topology or authorize resource creation.

### 3.2 Main bounded modules

- Identity and learner profile.
- Curriculum catalogue and content delivery.
- Language-resource review and publication.
- Learning activity and progress.
- Practice and formal assessment.
- Synchronization and device registry.
- Certificate issuance and verification.
- Administration, audit and support.

Keep these modules in one backend deployment initially. Enforce module ownership through application boundaries and database access conventions; do not introduce internal network services at v1.

## 4. Technology evaluation

### 4.1 Android

| Candidate | Strengths | Trade-offs | Evaluation |
|---|---|---|---|
| Kotlin + Jetpack Compose | Native accessibility, mature Android lifecycle, local database integration, good device support | Android-only client; requires Kotlin expertise | **Recommended** |
| Flutter | Shared UI code with Web/mobile ecosystem; rapid UI delivery | Different offline/database and platform integration trade-offs; web output may not be ideal for content-heavy PWA requirements | Viable alternative |
| React Native | TypeScript reuse and broad ecosystem | Native integration and offline data correctness still require careful platform work | Not preferred for this native-first requirement |

Recommended Android components:
- Kotlin and Jetpack Compose for UI.
- MVVM or unidirectional data flow with clear domain/use-case boundaries.
- Room as the local relational store.
- WorkManager for constrained, retryable background synchronization.
- Android Keystore for cryptographic keys and refresh credentials.
- App-private files for downloaded media; cache eviction must never delete learner-created work.
- Accessibility testing with TalkBack, scalable font sizes and correct Ethiopic-script rendering.

Do not add SQLCipher by default. Android application sandboxing and device file-based encryption provide a baseline. If the threat model requires protection against offline extraction from an unlocked/rooted device, evaluate encrypted database storage separately, including performance, recovery and key-loss implications. Never invent a custom encryption scheme.

### 4.2 Web

| Candidate | Strengths | Trade-offs | Evaluation |
|---|---|---|---|
| React + TypeScript + Vite PWA | Small deployment surface, mature ecosystem, straightforward static hosting, strong offline control | Requires explicit routing, service-worker and accessibility discipline | **Recommended** |
| Next.js | Server rendering and integrated routing | More server/runtime complexity than required for the initial learner application | Use only if public SEO/server-rendering needs become material |
| Flutter Web | Shared UI technology with Flutter mobile | Larger client payload and web accessibility/semantics trade-offs | Not preferred |

Recommended Web components:
- React and TypeScript.
- Vite build pipeline.
- Service worker with Workbox or equivalent well-maintained tooling.
- IndexedDB for structured local data; Cache Storage for immutable content/media.
- Web Crypto only for supported cryptographic operations; do not treat browser storage as a secure vault.
- Responsive layouts and keyboard/screen-reader support.

The PWA must show explicit offline, syncing, sync-failed and up-to-date states. Do not silently imply that unsynchronized work is backed up.

### 4.3 Backend and database

| Candidate | Strengths | Trade-offs | Evaluation |
|---|---|---|---|
| Laravel modular monolith + PostgreSQL | Mature validation, migrations, queues, authorization patterns, API development and maintainable admin workflows; aligns with existing Laravel operating knowledge without sharing ARNA code | PHP runtime and framework upgrades need maintenance; strict module boundaries required | **Recommended** |
| Django + PostgreSQL | Mature ORM/admin, strong validation and security ecosystem | Different implementation language and operational conventions | Viable alternative |
| Node/NestJS + PostgreSQL | TypeScript across Web and backend; structured API framework | TypeScript reuse does not remove domain/API versioning; ecosystem choices need discipline | Viable alternative |
| Firebase/Supabase-style managed backend | Fast initial setup and hosted services | Vendor coupling, usage limits, offline conflict semantics and cost uncertainty | Do not make a managed vendor indispensable |

Use the currently supported Laravel major release available when A3 is authorized; do not pin an obsolete version in this A2 document. PostgreSQL is recommended for relational integrity, transactional updates, constraints and audit-friendly records.

Use a **modular monolith**, not microservices. One API deployment and one PostgreSQL database are sufficient for the initial product. Use database-backed queues at small scale; add Redis only when measured queue or cache needs justify the operational cost.

### 4.4 API and integration

- Version API paths, for example `/api/v1`.
- Publish an OpenAPI contract and generate/validate client models where practical.
- Use stable UUID identifiers for client-created entities and idempotency keys for mutations.
- Use cursor-based pagination for content and learner history.
- Use ETags or explicit content revisions for cache validation.
- Keep API error codes stable and actionable.
- Do not expose internal database identifiers or stack traces.

### 4.5 Media and content delivery

Store audio, illustrations and downloadable lesson packages as immutable, versioned objects. Keep metadata, rights/attribution, checksums, review status and language variants in PostgreSQL. Use a CDN only if affordable; the application must remain functional if the CDN is unavailable after assets have been downloaded.

No copyrighted or externally sourced media should be bundled until its rights and attribution have been reviewed.

### 4.6 Cost and operational evaluation

A free learning product should not depend on paid AI or paid proprietary APIs. Hosting, storage, email/SMS, backups and domain renewal can still incur costs; “free to learners” does not mean “zero operating cost.”

The implementation plan must include:
- A low-cost single-region deployment option.
- Backup retention and restore testing.
- Storage and bandwidth estimates based on actual media sizes.
- A sustainable account-recovery approach that does not require paid SMS.
- A documented migration path if a free hosting tier changes or disappears.

Avoid choosing a provider or promising free hosting until current quotas, data residency, backup, egress and suspension policies are compared at A3 planning time.

## 5. Proposed data model

### 5.1 Data conventions

- Use UUID primary keys for records that may be created offline.
- Store timestamps in UTC; render local time in the user's chosen locale/time zone.
- Store language/locale identifiers as data. The canonical Maale BCP 47 tag and orthographic metadata must be confirmed by the language specialist; do not guess it.
- Store percentages as bounded numeric values or integer basis points with documented rounding rules.
- Use foreign keys, unique constraints and check constraints for integrity.
- Use soft deletion only where recovery or legal/audit requirements need it; otherwise define explicit retention and deletion.
- Separate immutable published versions from editable drafts.
- Use explicit `created_at`, `updated_at`, `published_at`, `revision` and provenance fields where relevant.

### 5.2 Identity and access entities

| Entity | Key fields / purpose |
|---|---|
| `users` | UUID, login identifier, password hash or identity-provider subject, status, created timestamp |
| `learner_profiles` | User UUID, display name, preferred interface language, optional age-band/safeguarding state; avoid collecting full birth date unless justified |
| `roles` | Stable role key and description |
| `permissions` | Stable permission key and resource/action description |
| `role_permissions` | Role-to-permission mapping |
| `user_role_assignments` | User, role, scope, grantor, expiry and revocation |
| `guardian_links` | Guardian user, learner user, relationship/authority basis, consent state, review/expiry |
| `devices` | Device UUID, user UUID if authenticated, platform, public key/fingerprint where used, last seen, revoked timestamp |
| `consent_records` | Subject, purpose, policy version, choice, timestamp and withdrawal |

A local anonymous learner profile may exist only on-device before account creation. Do not create a central user record merely because someone opens the application.

### 5.3 Curriculum and language-content entities

| Entity | Key fields / purpose |
|---|---|
| `curricula` | UUID, stable key, title, status |
| `curriculum_versions` | Curriculum UUID, version, status, effective date, release notes |
| `levels` | UUID, curriculum version, sequence 1–6, level key |
| `units` | UUID, level UUID, sequence, prerequisites |
| `lessons` | UUID, unit UUID, lesson key, sequence, estimated effort |
| `lesson_localizations` | Lesson UUID, locale tag, title, body/content reference, revision |
| `content_assets` | UUID, immutable object key, MIME type, byte size, checksum, rights and attribution |
| `lesson_asset_links` | Lesson/localization to asset relationship and role |
| `language_resources` | Resource type, canonical form, variant/notes, locale, source and status |
| `specialist_reviews` | Content/resource version, reviewer, decision, date, notes and conflicts |
| `publication_records` | Version, approver, published timestamp, release manifest/checksum |

A lesson or assessment published to learners must reference immutable version IDs. Editing a published item creates a new version; it must not rewrite the material underlying completed attempts.

### 5.4 Learning and assessment entities

| Entity | Key fields / purpose |
|---|---|
| `learning_enrollments` | Learner, curriculum version, start date, state |
| `lesson_progress` | Learner, lesson version, status, completion evidence, revision |
| `progress_events` | Client operation ID, learner, activity, event type, device timestamp and server receipt timestamp |
| `assessment_definitions` | UUID, type, level/unit, version, practice/formal flag, status |
| `assessment_items` | Assessment version, item key, type, prompt/content reference, scoring configuration |
| `assessment_item_localizations` | Item, locale, localized prompt and options |
| `assessment_rubrics` | Versioned criteria, dimensions, scoring bands and reviewer |
| `assessment_attempts` | UUID, learner, assessment version, attempt number, state, started/submitted/accepted timestamps |
| `assessment_responses` | Attempt, item version, answer payload, response revision |
| `assessment_scores` | Attempt, total score, competency scores, pass result, scoring version, assessor/system |
| `assessment_feedback` | Attempt, item/criterion, feedback content and visibility |

A formal attempt stores snapshots/references to the exact assessment and rubric versions used. A published assessment version is immutable. A practice quiz may be retried without limit as approved in A1.

### 5.5 Certificate entities

| Entity | Key fields / purpose |
|---|---|
| `certificate_types` | Level certificate or final proficiency certificate |
| `certificates` | UUID, opaque public verification ID, learner, type, curriculum/assessment versions, issued timestamp, status |
| `certificate_events` | Certificate, event type (issued/corrected/revoked/reinstated), actor, reason, timestamp |
| `certificate_documents` | Certificate, immutable document object key, checksum, template version |

Never expose learner email, phone number, date of birth or internal user UUID in a public certificate verification URL. Public verification should reveal only the minimum fields required to confirm authenticity and achievement, with the learner's privacy considered.

### 5.6 Synchronization and audit entities

| Entity | Key fields / purpose |
|---|---|
| `sync_operations` | Operation UUID, device UUID, user UUID, operation type, payload hash, received timestamp, result |
| `sync_cursors` | Device/user, last acknowledged server sequence or cursor |
| `entity_revisions` | Entity type/UUID, server revision, updated timestamp |
| `audit_events` | Actor, action, resource type/UUID, outcome, timestamp, correlation ID, safe metadata |
| `security_events` | Authentication/authorization and suspicious activity events with retention policy |

The sync operation table must enforce a unique constraint on the idempotency key (at minimum device UUID + operation UUID). Sensitive answer payloads should not be copied into generic logs.

### 5.7 Key relationships

- A curriculum has many immutable curriculum versions.
- A curriculum version has six ordered levels; levels have units; units have lessons.
- Each lesson version can have multiple localized variants and assets.
- Specialist reviews refer to exact content versions, not just mutable lesson IDs.
- A learner has enrollments, progress records, attempts and certificates.
- An assessment attempt belongs to one immutable assessment version and has responses and scored results.
- A certificate references the exact curriculum and assessment achievement that qualified it.
- A device submits idempotent sync operations for one local learner/account.
- Audit records reference actor and target resource without storing unnecessary personal content.

## 6. Offline-first client architecture

### 6.1 Local data ownership

Each client maintains:
- Downloaded, versioned curriculum metadata and content.
- Required media assets and checksums.
- Local learner profile and preferences.
- Lesson progress and practice activity.
- Draft writing responses and local assessment attempts.
- An outbox of pending synchronization operations.
- A local sync cursor and per-record revision metadata.

The client must distinguish:
- **Saved locally:** persisted on the device.
- **Pending sync:** locally saved but not server acknowledged.
- **Synced:** server acknowledged and local cursor/revision updated.
- **Conflict:** requires deterministic merge or user resolution.
- **Rejected:** server refused the operation; learner receives an actionable explanation.

### 6.2 Local storage

**Android**
- Room tables for structured content, progress, attempts and outbox.
- App-private media storage with checksum validation.
- WorkManager jobs with network constraints and exponential backoff.
- Android Keystore for encryption keys and refresh credentials.
- Database migrations must be tested with populated offline data.

**Web**
- IndexedDB for structured data and outbox.
- Cache Storage for static shell, versioned lessons and media.
- Service worker caches only approved immutable assets and app shell resources.
- Do not put passwords, long-lived bearer tokens or sensitive learner records in localStorage.
- Handle browser storage eviction and quota errors visibly; provide an export/backup path for unsynced learner work where technically feasible.

### 6.3 Synchronization protocol

1. Client creates a mutation and its outbox record in the same local transaction.
2. Each operation receives a globally unique operation UUID and a stable device UUID.
3. Client sends a bounded batch with operation UUID, entity UUID, entity type, base server revision, payload schema version and client-created timestamp.
4. Server authenticates/authorizes the request, validates the schema and checks the idempotency key.
5. If the operation was already accepted, server returns the original result without applying it twice.
6. If new, server applies the relevant merge policy in a database transaction and records the operation result.
7. Server returns accepted/rejected/conflict status, canonical entity revision and a pull cursor.
8. Client persists acknowledgements and server changes transactionally, then removes only acknowledged outbox entries.
9. Failed operations remain queued with bounded exponential backoff and jitter; permanent validation failures are surfaced to the learner.
10. Sync is resumable after process termination, device restart, browser closure or network loss.

### 6.4 Conflict-resolution policy

| Data type | Policy |
|---|---|
| Published lesson/content | Server-authoritative immutable version; clients download a new version rather than merge edits |
| Lesson completion | Monotonic merge: completed is not downgraded by a stale incomplete update; preserve completion evidence |
| Practice attempts | Append-only unique attempts; duplicate operation IDs are idempotent |
| Formal assessment attempts | Immutable attempt after submission; conflicting edits are rejected or retained as a separate draft, never silently overwritten |
| Writing drafts | Revision-based optimistic concurrency; retain both conflicting versions and ask learner to choose/merge |
| Profile preferences | Field-level last-write-wins using server revision; show conflict only where it could lose meaningful user input |
| Certificates | Server-authoritative; clients may cache signed/verified display data but cannot issue or alter status |
| Deletion | Tombstones with server acknowledgement; retention/legal rules determine final purge |

Do not rely on device wall-clock time to decide which formal assessment or certificate event wins. Server receipt order and entity revision are authoritative.

### 6.5 Offline assessment and credential integrity

- Practice quizzes and ordinary unit practice should be fully usable offline.
- Offline formal examinations may be recorded as **pending verification**; they must not issue a certificate while unverified. The owner approved this policy on 2026-12-21.
- The server must validate assessment version, attempt policy, scoring rules, duplicate submissions and available evidence before accepting an offline result.
- A device signature can help bind a submission to a registered device but cannot prove that a compromised client displayed the correct questions or prevented tampering.
- If stronger examination integrity is required, require an online exam session or a controlled supervised mode. This trade-off needs owner approval before formal exams are enabled.
- Certificates are issued only by the authoritative service after all required achievements are accepted.

## 7. Security architecture and threat evaluation

### 7.1 Assets and threats

| Asset | Main threats | Required controls |
|---|---|---|
| Learner identity and profile | Account takeover, enumeration, excessive collection | Password hashing, rate limits, minimal profile, recovery controls |
| Learner writing and progress | Device loss, unauthorized access, sync loss | App sandbox, local protection, reliable outbox, export and deletion policy |
| Formal assessment | Replay, tampering, duplicate submission, answer leakage | Immutable versions, idempotency, server scoring, restricted answer access |
| Certificates | Forgery, identifier guessing, unauthorized revocation | Random opaque IDs, server verification, append-only event history |
| Admin/content publishing | Privilege escalation, malicious or incorrect content | Least privilege, MFA, review/publish separation, audit |
| Maale language resources | Unreviewed or corrupted instructional content | Specialist review, versioning, signed/checksummed publication manifests |
| API and database | Injection, broken authorization, data exposure | Parameterized queries, validation, TLS, access controls, backups |
| Devices and sync | Lost device, token theft, replay, duplicate operations | Device revocation, token rotation, idempotency, bounded sync batches |

### 7.2 Authentication

Recommended baseline:
- No account required for local-only learning.
- Account required for cross-device synchronization, centrally stored records and certificate issuance/verification tied to a learner.
- Use a maintained framework/library; do not implement password hashing, token cryptography or authentication protocols manually.
- Passwords use Argon2id or the strongest supported password-hashing option in the selected framework.
- Require MFA for privileged administrator, publisher and certificate-officer accounts.
- Support per-device session revocation and password/session revocation.
- Avoid mandatory phone/SMS registration because it creates cost and access barriers.
- Do not use security questions as account recovery.

A3 must select and threat-review the exact authentication package and session/token mechanism before implementation.

### 7.3 Authorization and role model

Use RBAC plus resource scope and policy checks. Proposed roles:

| Role | Allowed capabilities | Explicit restrictions |
|---|---|---|
| Learner | Access own learning, attempts, progress and certificates | Cannot access another learner's private records |
| Guardian | View only linked learner information permitted by consent/age policy | No unrestricted message access, impersonation or exam-answer access |
| Content author | Create/edit draft lessons and translations | Cannot publish own content or change assessment results |
| Language reviewer | Review Maale language resources and record decisions | Cannot bypass publication or alter learner records |
| Publisher | Publish approved content versions | Cannot approve own language review; privileged actions audited |
| Assessment manager | Manage question/rubric drafts and exam configuration | Cannot alter submitted attempt history or issue certificates |
| Certificate officer | Issue/correct/revoke certificates under policy | Cannot alter underlying assessment evidence |
| Support operator | Handle limited support metadata | No default access to private writing, passwords or assessment answers |
| Platform administrator | Manage roles and system configuration | MFA, short sessions, audited; no routine access to learner content |

Use separation of duties for high-impact actions: language review and publication must be distinct; certificate issuance must depend on accepted achievement records. Emergency break-glass access, if needed, must be time-limited and audited.

### 7.4 API and application security

- HTTPS/TLS only; reject insecure transport.
- Validate every input on the server; use parameterized queries and safe output encoding.
- Enforce authorization at every resource boundary, not only in the UI.
- Rate-limit login, recovery, public certificate verification and sensitive endpoints.
- Use CSRF protection for cookie-authenticated Web requests; secure, HttpOnly, SameSite cookies.
- Apply a restrictive Content Security Policy and security headers to Web.
- For Android, use platform network security configuration and secure token storage.
- Keep secrets out of source control, build logs, client bundles and error messages.
- Use dependency lockfiles, automated vulnerability review and a supported patch cadence.
- Log security decisions and correlation IDs, not passwords, access tokens, full learner responses or unnecessary personal data.
- Protect file uploads by MIME/content validation, size limits, malware scanning where available, and private storage until approved.
- Prevent insecure direct object references by verifying learner/resource ownership on every request.

### 7.5 Privacy and child safeguarding

- Do not assume every learner is an adult.
- Prefer age bands over full birth dates unless a documented requirement justifies exact dates.
- Do not require public profiles, public leaderboards, direct messaging or learner discussion.
- Guardian access must be based on a recorded relationship/authority and an age-appropriate consent policy; do not assume a guardian automatically receives access to every learner artifact.
- Publish privacy notices in accessible languages.
- Define retention, export, correction, deletion and account recovery before launch.
- Keep certificate verification minimal and avoid exposing private contact data.
- Do not collect location, contacts, microphone recordings or analytics beyond a clear educational purpose and explicit permission.
- Audio recording and speech analysis are not baseline requirements; any later addition requires separate consent, retention and safeguarding design.

### 7.6 Backup, recovery and incident readiness

- Encrypted backups with documented retention and restricted access.
- Test restore procedures, not just backup creation.
- Define recovery point and recovery time objectives before production.
- Revoke compromised devices and sessions.
- Maintain a security incident process with triage, containment, notification assessment and audit preservation.
- Keep audit records tamper-resistant through restricted append permissions and backup controls.

## 8. Content integrity and language governance implementation

A language-resource workflow must represent the A1 specialist-review policy:

1. Author creates a draft with source/provenance and locale.
2. A qualified Maale specialist reviews the exact revision.
3. Review records approved, changes requested, rejected or disputed.
4. A different authorized publisher publishes the reviewed version.
5. The publication manifest lists version IDs and checksums.
6. Clients download only published packages.
7. Corrections create a new version; prior learner attempts retain their original version references.

Do not invent or preload Maale alphabet tables, vocabulary, pronunciations, grammar rules or sample lessons. The canonical Maale locale tag, orthographic conventions, reviewer credentials and source rights remain validation gates.

## 9. Non-functional targets for later verification

These are proposed engineering targets, not measured results or guarantees. Validate them on representative low-end Android devices and constrained networks before freezing A3 acceptance criteria.

| Area | Proposed target |
|---|---|
| Local lesson opening | P95 under 500 ms after content is downloaded |
| Local progress save | Durable local transaction before showing “saved” |
| Offline operation | Learner can reopen downloaded lessons and continue practice with airplane mode enabled |
| Sync recovery | Pending operations survive app/browser restart and retry without duplication |
| API reads | P95 under 500 ms under the agreed initial load profile |
| Accessibility | Keyboard navigation on Web; TalkBack flows on Android; scalable text and readable contrast |
| Content integrity | Every published package validates manifest and asset checksums |
| Data integrity | No acknowledged operation is lost; duplicate delivery does not duplicate effects |
| Recovery | Backup restore demonstrated before production; RPO/RTO set from operating budget |
| Cost | No paid AI or mandatory paid external API in core learning/assessment/certificate path |

## 10. Deployment topology recommendation

Initial topology should remain simple:
- Static Web/PWA hosting.
- One independently deployed Laravel API.
- One PostgreSQL database with automated backups.
- Object storage for versioned content/audio.
- HTTPS domain and managed certificates.
- Basic uptime, error-rate, backup and storage monitoring.

Keep development, test/staging and production logically separate. Use separate credentials and databases. Never use real learner data in test fixtures. Production credentials must never be stored in GitHub source or workflow files.

Provider selection, domain configuration, server provisioning, DNS, secrets, migrations and production deployment are outside A2 and require separate authorization.

## 11. Testing and quality strategy for A3 planning

- Domain unit tests for progression, score calculation, retake policy and certificate eligibility.
- Database integration tests for constraints, transactions, idempotency and audit records.
- API authorization tests for every role/resource boundary.
- Sync tests for duplicate, delayed, reordered, interrupted and conflicting operations.
- Offline tests with airplane mode, app kill/restart, browser close/reopen, storage quota exhaustion and device clock skew.
- Migration tests from previous populated local database versions.
- Android UI/accessibility tests on representative API levels and physical devices.
- Web browser, keyboard, screen-reader and PWA install/offline tests.
- Security checks for dependency vulnerabilities, secret leaks, injection, CSRF, IDOR and rate limiting.
- Content tests that block publication if required specialist approval, attribution or checksums are missing.
- Certificate tests for issue, verification, correction, revocation and privacy leakage.

Automated tests must run against the exact commit being evaluated. CI workflow design belongs in A3 planning after owner approval; no workflow was created or run during A2.

## 12. Risks and mitigations

| Risk | Severity | Mitigation / gate |
|---|---|---|
| Maale orthography and content not yet specialist-validated | Critical | No authoritative lesson or formal exam content until specialist review |
| Offline sync duplicates or loses work | High | Transactional outbox, idempotency, revisions and fault-injection tests |
| Offline exam integrity cannot be guaranteed on compromised clients | High | Pending verification or online/supervised formal exam; owner decision required |
| Child data collected unnecessarily | High | Anonymous local mode, data minimization, guardian policy and privacy review |
| Hosting cost or free-tier change | Medium/High | Provider comparison, exportable data, backup and migration plan |
| Browser storage eviction | Medium | Clear status, export of unsynced work, sync reminders and quota handling |
| Certificate forgery or privacy exposure | High | Opaque IDs, server verification, minimal public response and audit trail |
| Admin over-privilege | High | Fine-grained RBAC, MFA, separation of duties and audit |
| Font/rendering differences for Maale script | High | Specialist-approved sample corpus and device/browser typography tests |
| Framework/version obsolescence | Medium | Select currently supported versions only at A3 kickoff; lock and patch dependencies |

## 13. Open decisions and external dependencies

These are the remaining dependencies and planning decisions that cannot be closed by repository inspection:

1. Obtain actual Maale language-specialist feedback through the owner and confirm the canonical Maale language tag, script/orthographic metadata and approved input/rendering requirements. Specialists provide feedback directly to the owner; the owner relays consolidated feedback. No GitHub account or programming skill is required of language specialists.
2. Confirm detailed competency sub-score thresholds and rubrics with language-specialist input before formal exams are enabled.
3. Complete legal verification of the approved child/guardian privacy baseline against applicable Ethiopian privacy and child-protection requirements before public launch.
4. Select hosting provider and primary region after cost, reliability and data-location review. No provider or region has been selected or provisioned.
5. Complete implementation-level threat, retention, recovery and operational design during separately authorized A3 planning.

## 14. A2 evaluation result

| Evaluation area | Result |
|---|---|
| Repository reconciliation | Complete — documentation-only baseline confirmed |
| Overall architecture | Recommendation complete and owner-ratified |
| Android technology evaluation | Recommendation complete and owner-ratified |
| Web technology evaluation | Recommendation complete and owner-ratified |
| Backend/database evaluation | Recommendation complete and owner-ratified |
| Proposed logical data model | Complete at domain/entity level |
| Offline storage and synchronization | Protocol and conflict policy defined |
| Security and permissions | Threat model and proposed RBAC defined; ADRs ratified |
| Privacy and child safeguarding | Owner-approved design baseline; Ethiopian legal verification remains before launch |
| Hosting/cost evaluation | Owner-approved baseline; provider/region selection deferred pending review |
| Implementation readiness | **Not authorized** |
| Owner ratification | **Complete — 12/12 ADRs approved on 2026-12-21** |

A2 technical evaluation and owner ratification are complete. The approved architecture and policy baselines do not constitute implementation authorization. No application implementation is authorized by this document.

## 15. Owner-ratified architecture decisions

The owner explicitly approved all 12 recommended architecture decisions as written on **2026-12-21**:

| ID | Approved decision | Owner status |
|---|---|---|
| ADR-01 | Kotlin + Jetpack Compose for Android | **Approved 2026-12-21** |
| ADR-02 | React + TypeScript + Vite PWA for Web | **Approved 2026-12-21** |
| ADR-03 | Laravel modular monolith + PostgreSQL backend | **Approved 2026-12-21** |
| ADR-04 | Room on Android; IndexedDB + Cache Storage on Web | **Approved 2026-12-21** |
| ADR-05 | Versioned REST API with OpenAPI contract | **Approved 2026-12-21** |
| ADR-06 | Local-only anonymous learning; account required for cross-device sync and centrally issued certificates | **Approved 2026-12-21** |
| ADR-07 | Transactional outbox, idempotent operations and explicit per-entity conflict policies | **Approved 2026-12-21** |
| ADR-08 | Formal offline exam attempts remain pending verification; certificates are server-issued only | **Approved 2026-12-21** |
| ADR-09 | Fine-grained RBAC, MFA for privileged roles and separation of content review/publication | **Approved 2026-12-21** |
| ADR-10 | No direct messages, public learner profiles or leaderboards in v1 | **Approved 2026-12-21** |
| ADR-11 | No paid AI or mandatory paid third-party service in core learning workflows | **Approved 2026-12-21** |
| ADR-12 | Independent Academy backend/data; no Maale Bible or ARNA coupling | **Approved 2026-12-21** |

## 16. A3 entry gate and authorization boundary

A3 entry-gate closure requires:

- A2 architecture ratification (complete; 12/12 ADRs approved).
- Owner-approved formal examination/retake policy (approved; detailed language competency rubrics remain to be confirmed before formal exams are enabled).
- Owner-approved child/guardian privacy baseline (approved; applicable Ethiopian legal verification remains a pre-launch requirement).
- Owner-approved hosting, storage and recovery baseline (approved; provider and region selection remain deferred pending review).
- Owner-approved certificate identity and public verification policy (approved).
- Owner-approved learner writing retention policy (approved).
- Actual Maale language-specialist feedback and confirmation of language standards/metadata (outstanding).
- Documentation reconciliation (this update) and separate explicit owner authorization to begin A3 implementation.

A3 implementation remains **not authorized**. Approval of this document update is not A3 authorization. Implementation, repository scaffolding, workflow creation, merge, release, hosting provisioning, production changes and deployment each remain subject to their own explicit authorization and lifecycle gates.

## 17. Owner-approved policy decisions

### 17.1 Formal examination and retake policy — approved 2026-12-21

- Level examination pass threshold: 70%; final proficiency assessment pass threshold: 75%; practice quizzes may be attempted without limit (A1-approved).
- One initial formal attempt. Following an unsuccessful attempt, a seven-day waiting period applies before a retake.
- Maximum three attempts per exam version.
- Preserve every attempt, score and result.
- Offline formal attempts remain pending server verification.
- Certificates are issued only by the server.
- Detailed competency sub-score thresholds and rubrics must be confirmed before formal examinations are enabled.

### 17.2 Child and guardian privacy baseline — approved 2026-12-21

- Collect only learner information necessary for the educational purpose.
- Permit local learning without an account.
- Obtain guardian consent wherever legally required.
- Restrict guardian access to appropriate, authorized purposes.
- Provide data correction, export and deletion mechanisms.
- Restrict administrative access and maintain audit records.
- Verify applicable Ethiopian privacy and child-protection requirements before public launch. This is a required legal gate, not a claim that legal review is complete.

### 17.3 Hosting, storage and recovery baseline — approved 2026-12-22

- Use one independent Academy backend with PostgreSQL.
- Use versioned object storage for learning media and certificate documents.
- Defer hosting provider and primary-region selection until cost, reliability and data-location review is completed.
- Maintain encrypted database backups and a separately protected backup copy.
- Perform daily database backups.
- Document restoration procedures and complete a successful restore test before launch.
- Do not make paid AI or a paid third-party service mandatory for core learning.
- No provider has been selected, no infrastructure has been provisioned, and no deployment is authorized by this approval.

### 17.4 Certificate identity and public verification — approved 2026-12-22

Certificates contain the learner-selected display name, Academy name, certificate type/achieved level, unique opaque verification ID, issue date, curriculum and assessment version, achievement status, and authorized Academy issuing mark. Public verification confirms authenticity and achievement while disclosing only the minimum distinguishing information. It must not expose contact details, date of birth or internal account IDs.

### 17.5 Learner writing retention — approved 2026-12-22

- Local-only writing remains on the learner's device until the learner deletes it or device data is removed.
- Synced writing remains while the learner's account is active.
- After account deletion, identifiable writing is deleted from active systems within 30 days.
- Backup copies expire within an additional 90 days, except where a legal hold applies.
- Learner writing is not used to train AI models.
- Anonymized aggregate use requires an appropriate lawful basis and safeguards.

### 17.6 Language-specialist review process and outstanding validation

The owner clarified that qualified Maale speakers/language specialists provide feedback directly to the owner; the owner relays consolidated feedback for incorporation. Specialists do not need GitHub accounts or programming skills, and no GitHub reviewer is required. This agreed process does not waive language validation. Actual feedback and confirmation of character inventory, orthography, spelling, pronunciation, vocabulary, grammar, sample texts, canonical BCP 47 tag and orthographic metadata remain outstanding. Do not invent or assume these language standards.


---

*End of MLA-A2-ARCH-001.*
