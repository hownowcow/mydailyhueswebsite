## CI and deployment costs

- Run affected checks locally while developing. Before pushing a completed batch, run the project's local validation suite and record any unavailable checks. Never bypass required CI, security, database, browser or release checks.
- Group related work into reviewable pushes. Avoid empty pushes, repeated remote builds and duplicate preview deployments. Diagnose failures locally before retrying. After two failed attempts at the same check, stop remote retries until the cause is addressed.
- Use standard Linux runners where supported. Cancel superseded tests per pull request, never interrupt releases or migrations. Default new test jobs to 15 minutes, cache locked dependencies and retain disposable diagnostics for three days. Keep release evidence under its existing retention policy.
- Reuse staging. Request a dedicated preview only when needed using preview/<topic> where supported. Production releases, paid upgrades, larger runners and spending limit increases require explicit owner approval.
- If a budget blocks CI, report the blocked check and keep the release gated. Never evade quotas by moving runs to another account.
