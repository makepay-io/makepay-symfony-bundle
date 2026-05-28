# Security Policy

## Reporting a Vulnerability

Please report suspected vulnerabilities privately through GitHub security
advisories for this repository.

Do not open public issues for credential exposure, webhook verification bypass,
request replay, or payment reconciliation concerns.

## Security Notes

- Store MakePay key secrets in Symfony secrets, environment variables, or a
  managed secret store.
- Never expose MakePay key secrets to Twig templates, JavaScript, or logs.
- Verify `X-MakePay-Signature` before changing order, invoice, subscription, or
  entitlement state.
- Treat webhook listeners as idempotent and persist processed event IDs.
