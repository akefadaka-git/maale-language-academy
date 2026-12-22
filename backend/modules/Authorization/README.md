# Authorization module

The module provides database-backed roles, permissions, role grants, revocation, protected API policies and audit events.

## Administrative provisioning

- Role grants and revocations require Sanctum authentication and the explicit `authorization.roles.assign` permission.
- API changes require a reason (10–500 characters), are transactionally committed with an audit event, and record actor, target, role, assignment ID, timestamp, request ID, hashed IP and hashed user-agent.
- An administrator cannot change their own assignments through the API.
- Duplicate active grants and revocations without an active grant return conflict responses.
- The `academy_admin` role cannot be granted or revoked through the API. The first administrator is created only through the one-time console command `php artisan academy:authorization:bootstrap-admin <user-uuid> --confirm`. It refuses to run if an active administrator already exists and records a console-bootstrap audit event.
- Audit records are written in the same database transaction as the assignment change. A failed write rolls back both.
- The API does not expose permission or role-definition mutation. Built-in catalog changes remain code-reviewed and seeded.

## Operational requirements

Run the authorization catalog seeder before the bootstrap command. Protect console access as a privileged operational capability, retain database audit records, and restrict direct database mutation. This bootstrap command must be run only by an authorized operator after verifying the target account out-of-band.
