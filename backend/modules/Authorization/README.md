# Authorization module

The module provides database-backed roles, permissions, role grants, and route middleware.

- Permissions are explicit capability keys; routes require the narrowest applicable key.
- Role grants are additive. Revoked user-role assignments do not authorize requests.
- No account receives a role implicitly. Account provisioning must explicitly assign the learner role or another approved role.
- The authorization seeder is idempotent and establishes the initial least-privilege role catalog.
- Content review and publication are separate capabilities and roles.
- Role grant mutation is deliberately not exposed through a public endpoint in this increment; it requires a separately authorized and audited provisioning workflow.
