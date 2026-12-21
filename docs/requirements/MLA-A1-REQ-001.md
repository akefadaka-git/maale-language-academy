# Maale Language Academy
## A1 — Requirements and Curriculum Baseline

| Field | Value |
|---|---|
| Document ID | MLA-A1-REQ-001 |
| Version | 1.0 |
| Date | 2026-12-21 |
| Status | **APPROVED — OWNER AUTHORIZATION RECORDED** |
| Repository | https://github.com/akefadaka-git/maale-language-academy |
| Scope | Product requirements, curriculum baseline, assessment and certificate policy |

## 1. Approval record

The owner explicitly approved all outstanding A1 proposals as written on 2026-12-21, including the six-level curriculum, assessment thresholds and progression approach, certificate policy, and specialist-review governance.

This approval closes the A1 requirements and curriculum baseline. It authorizes the next lifecycle phase, **A2 read-only architecture planning and reconciliation only**.

It does **not** authorize implementation, repository scaffolding beyond this approved requirements document, dependency installation, code changes, database creation or migration, merge, release, production changes, or deployment. Any such work requires separate explicit authorization.

## 2. Product identity and purpose

- **Product name:** Maale Language Academy
- **Short name:** Maale Academy
- **Purpose:** Provide free, structured, self-paced education that develops Maale reading, writing, speaking, listening, and comprehension skills from beginner literacy through advanced proficiency.
- **Platforms:** Android and responsive Web.
- **Audience:** Everyone.
- **Teaching and interface languages:** Maale, Amharic, and English.
- **Delivery model:** Self-paced learning.
- **Cost:** Learning and Academy-issued certificates are completely free. No paid tier or required purchase is part of the approved product model.
- **Architecture boundary:** Standalone product, independent of Maale Bible.

**Tagline:** Learn Maale. Read, Write, Speak, and Grow.

## 3. Product principles

1. **Language integrity:** Do not invent Maale characters, spelling rules, pronunciations, vocabulary, grammar, or example texts. Language content must be validated by qualified Maale language specialists before publication.
2. **Learner progression:** Present a coherent sequence from foundational literacy to independent language use.
3. **Self-paced access:** Learners can study at their own pace without requiring scheduled teacher-led classes.
4. **Offline-first operation:** Core learning activities should remain usable without continuous connectivity; synchronization should resume safely when connectivity returns.
5. **Equitable access:** Keep learning, assessments, and certificates free; minimize bandwidth, storage, and device-resource demands.
6. **Transparent achievement:** Explain assessment criteria and certificate meaning. Academy certificates attest only to achievement under this Academy's curriculum.
7. **Privacy and safeguarding:** Protect learner data, provide age-appropriate safeguards, and apply least-privilege access.
8. **Traceability:** Version curriculum and published content; retain auditable records of assessment and certificate decisions.

## 4. Approved curriculum structure

The Academy curriculum consists of six progressive levels:

| Level | Name | Learning outcomes |
|---|---|---|
| 1 | Literacy Readiness | Recognize approved characters and sounds; distinguish forms; begin controlled handwriting and sound-symbol association. |
| 2 | Basic Literacy | Form and read approved syllables and words; develop spelling foundations and basic reading fluency. |
| 3 | Elementary Literacy | Read and construct simple sentences; expand vocabulary; understand short, controlled passages. |
| 4 | Intermediate Literacy | Read paragraphs and everyday texts; demonstrate comprehension; communicate using connected sentences. |
| 5 | Advanced Literacy | Read longer texts; apply validated grammar and spelling conventions; produce organized written compositions. |
| 6 | Maale Proficiency | Demonstrate independent reading, writing, comprehension, and applied language competence across appropriate contexts. |

### 4.1 Learning dimensions

Instruction and assessment should address the following dimensions, with level-appropriate expectations:

- Reading and written-form recognition.
- Writing, handwriting, and spelling.
- Listening and pronunciation.
- Vocabulary development.
- Grammar and sentence structure.
- Reading and listening comprehension.
- Written communication and composition.

Reading and writing must be assessed both separately and together where appropriate. Listening and pronunciation must not be treated as proven solely by text-only exercises; suitable audio or human-reviewed alternatives are required.

### 4.2 Lesson structure

A typical learning unit may include:
1. Learning objectives and prerequisites.
2. Specialist-validated explanation and examples.
3. Guided practice.
4. Independent exercises.
5. Feedback and review.
6. A unit checkpoint or assessment.

The exact lesson sequence, content inventory, and language-specific instructional materials are subject to specialist validation and A2 content/data design.

## 5. Languages and content governance

- Maale is the target language being taught.
- Amharic and English are approved support/interface languages.
- The existing Maale writing system and spelling conventions are the starting point, but their instructional representation must be confirmed through specialist review.
- A named, qualified Maale language/Ethiopic-script specialist or review panel must validate alphabet/character inventory, orthography, spelling, pronunciation, vocabulary, grammar, and sample texts before those materials are published as authoritative lessons.
- Record reviewer identity or role, review date, content version, decisions, and unresolved disagreements.
- Where accepted usage varies, document the variation and the editorial decision rather than silently presenting one disputed form as universal.
- Do not automatically import Maale Bible text or assume the Bible project is the Academy's definitive grammar or orthography authority.
- Any future reuse of Maale Bible material requires separate source-level review, rights verification, and required attribution. The Academy remains operationally and editorially independent.

## 6. Assessment and progression policy

### 6.1 Assessment types

The assessment system includes:
- Lesson-level practice exercises.
- Practice quizzes.
- Unit assessments.
- Level examinations.
- Writing assignments and writing assessment.
- Final proficiency assessment.

Assessments must align with stated learning outcomes. Questions and scoring rubrics must be reviewed for language correctness, accessibility, fairness, and level appropriateness.

### 6.2 Approved thresholds

- **Level examinations:** minimum passing score of **70%**.
- **Final proficiency assessment:** minimum passing score of **75%**.

The final proficiency assessment must evaluate the relevant integrated language competencies, while retaining separately visible reading and writing results. A single aggregate score must not conceal a material weakness in a required competency; the detailed competency rubric and any minimum sub-scores are to be specified during curriculum and assessment design before examinations are published.

### 6.3 Attempts and retakes

- Practice quizzes may be attempted an unlimited number of times.
- Formal examination retake rules, including waiting periods, attempt limits, and whether prior results remain visible, are to be finalized in the A2/A3 policy design before formal exams are enabled.
- Learners must receive understandable feedback and know whether an activity is practice or a formal assessment.

### 6.4 Progression

Progress is recorded by learner, curriculum version, level, unit, and assessment. A learner advances after satisfying the applicable level requirements and passing the level examination at 70% or above. Final proficiency is awarded only after meeting the final assessment requirements, including the 75% threshold and the approved competency rubric.

## 7. Certificates

The Academy will provide:
- A certificate for each of the six completed levels.
- A final Maale Proficiency certificate after successful completion of the final proficiency requirements.

All certificates are free.

A certificate record should include:
- Learner identity as appropriate to the privacy model.
- Certificate type and achieved level.
- Unique certificate identifier.
- Issue date.
- Curriculum and assessment version.
- Result or achievement status.
- Academy identity and authorized issuing mark/signature.
- QR code or equivalent means of online/offline verification where technically feasible.

The system must support certificate verification and controlled correction or revocation. Corrections and revocations must preserve an audit trail and must not silently erase the original issuance event.

**Recognition statement:** An Academy certificate confirms that the learner met the Academy's published curriculum and assessment requirements. It must not claim government accreditation, formal equivalency, or recognition by an external institution unless that recognition is separately obtained and documented.

## 8. Learner experience and functional requirements

### 8.1 Learning

- Browse the six levels and their units.
- Open lessons in Maale, Amharic, and English where validated translations are available.
- Complete reading, writing, vocabulary, grammar, listening, and comprehension activities.
- Access pronunciation/audio materials where available and approved.
- Save learning progress locally and synchronize safely when online.
- Resume learning after closing or restarting the application.

### 8.2 Assessment

- Deliver exercises, quizzes, unit assessments, level examinations, and final assessment.
- Distinguish practice from formal assessment.
- Apply the approved passing thresholds.
- Record attempts, scores, rubric outcomes, and feedback.
- Preserve assessment provenance, including assessment and curriculum versions.

### 8.3 Learner account and progress

- Provide learner profile, settings, progress summary, learning history, and certificate access.
- Support local-first use and a safe account/synchronization model to be designed in A2.
- Collect only data necessary for learning, safeguarding, assessment, and certificate verification.

### 8.4 Administration and content quality

The system may provide controlled administrative functions for:
- User and role administration.
- Curriculum and lesson authoring, review, versioning, and publication.
- Question-bank and rubric management.
- Assessment configuration.
- Certificate issuance, verification, correction, and revocation.
- Announcements and learner support.
- Audit records and operational reporting.

Potential roles are learner, teacher/content reviewer, parent/guardian, and administrator. Self-paced learning does not require teacher-led classes. Reviewer and guardian capabilities must be purpose-limited and subject to least privilege and safeguarding requirements. Final permissions and role boundaries are an A2 deliverable.

### 8.5 Communication

Provide a support/help channel and controlled announcements/notifications. Public discussion, direct messaging, or learner-to-learner social features are not required by this baseline and must not be introduced without a separate moderation, privacy, and child-safeguarding design.

## 9. Non-functional requirements

- **Platforms:** Android and responsive Web.
- **Offline-first:** Core lessons, exercises, and progress capture should work offline after the necessary content is available locally.
- **Synchronization:** Conflict-aware, retry-safe synchronization; no silent loss or duplication of learner progress or assessment records.
- **Security:** Secure authentication where accounts are used, role-based authorization, secure local storage for sensitive data, protected transport, and auditable privileged actions.
- **Privacy:** Data minimization, clear retention rules, learner data export/correction/deletion policy, and child-safeguarding controls appropriate to the audience.
- **Performance:** Optimize for low bandwidth, constrained storage, and modest Android devices.
- **Accessibility:** Readable typography, scalable text, adequate contrast, accessible navigation, and alternatives for audio-dependent activities where feasible.
- **Reliability:** Backup and recovery strategy for server-side records and safe local data handling.
- **Content integrity:** Versioned, reviewable, attributable content with publication controls.
- **Maintainability:** Modular architecture, documented interfaces, automated tests, and reproducible builds.
- **Cost:** Core learning, assessment, and certificate workflows must not depend on paid AI services. AI is not a baseline requirement.

## 10. Standalone product boundary

Maale Language Academy is a distinct product with its own:
- Product identity and user experience.
- Android and Web applications.
- Curriculum, lessons, learning resources, and editorial governance.
- User/account and permission model.
- Learner progress and assessment records.
- Certificate issuance and verification.
- Administrative functions and backend services.

It is independent of Maale Bible. Future sharing of approved language resources may be considered only through an explicit, reviewed interface and appropriate rights/attribution checks. No automatic data, account, code, or content dependency is approved.

## 11. Quality and release gates for educational content

Before a lesson, assessment, or reference resource is published:
1. Its learning objective and target level are documented.
2. Maale language content is reviewed by a qualified specialist.
3. Supporting Amharic and English text is checked for meaning and instructional consistency.
4. Examples, audio, answer keys, and scoring rubrics are checked.
5. Accessibility and offline behavior are reviewed.
6. The approved content version and reviewer decision are recorded.

Unreviewed or disputed language content must remain unpublished or be clearly marked as provisional and excluded from formal assessment.

## 12. A1 acceptance checklist

| Acceptance item | Status |
|---|---|
| Product name, purpose, platforms, audience, languages, and free-access model | Approved |
| Standalone relationship to Maale Bible | Approved |
| Six-level curriculum | Approved |
| Learning dimensions and self-paced model | Approved |
| Assessment types and 70% / 75% thresholds | Approved |
| Separate reading and writing assessment | Approved |
| Unlimited practice quiz attempts; formal retake rules deferred for specification | Approved |
| Level and proficiency certificate policy | Approved |
| Specialist-review and content-governance requirements | Approved |
| Functional and non-functional baseline | Approved |
| Owner approval | **Approved 2026-12-21** |

## 13. A2 entry authorization and limits

A1 is closed. The next phase is A2: read-only architecture planning and reconciliation.

A2 may inspect the repository and relevant existing materials, evaluate architecture and technology options, identify security/privacy/offline-sync requirements, draft data models and permission matrices, and document risks and recommendations.

A2 must not modify application source, create production resources, run migrations, provision infrastructure, change settings, merge, release, or deploy. Any proposed implementation plan remains subject to separate owner authorization.

## 14. Owner approval

**Decision:** Approved as written.

**Approval date:** 2026-12-21

**Approval scope:** A1 requirements and curriculum baseline, including all outstanding proposals identified for owner approval.

**Next authorized phase:** A2 read-only architecture planning and reconciliation only.

---

*End of MLA-A1-REQ-001.*
