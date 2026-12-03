# silokit/module-disaster-recovery: Disaster Recovery

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `disaster-recovery` (`$kit->extension('disaster-recovery')`) |
| **Composer** | `silokit/module-disaster-recovery` |
| **Platform** | Infrastructure Platform |
| **Scheduled** | Gate 5 ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-disaster-recovery`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.6; this module approved by the BDFL on 3 Dec 2026 ([D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37)) |

## 1. Purpose

Coordinate disaster-recovery planning, readiness and drills, with separate recovery plans for the control plane (Hub) and the data plane (Silos).

## 2. What this module must achieve

- Recovery plans and runbooks
- Dependency and recovery-order modelling
- RPO/RTO targets and evidence
- Recovery orchestration and approval
- Failover and failback workflows
- Recovery drills and results
- Control-plane and data-plane coordination

## 3. Scope and ownership

Recovery plans, drill records and failover orchestration.

## 4. Non-responsibilities

- Restore authority and the money gate (Core, D31 C4)

## 5. Consumers

Operators, `silokit/cloud`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('disaster-recovery')`), and `silokit module install disaster-recovery` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- `module-backup`, `module-infrastructure`
- Core `Restorer`

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `disaster-recovery.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `DisasterRecoveryExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `recovery.drill_completed`, `recovery.failover_started`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Recovery of the control plane never assumes the failed server or its local keys are available. Failover is an approved, audited change.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Plans and drill results, stored somewhere that survives the failure they plan for. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Drills meet RPO/RTO targets; recovery order respects dependencies.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/DisasterRecovery/DisasterRecoveryExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §10.6.
2. Write the control-plane recovery plan format
3. Run a drill against a test deployment
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- RPO/RTO targets after production (FAKA’s 15 min / 4 h apply only before, D31 C7)
- Every interface below is proposed until it is approved in `Silokit/contracts`.
