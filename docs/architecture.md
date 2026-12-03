# Disaster Recovery: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.6.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-disaster-recovery
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-disaster-recovery ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** Recovery plans, drill records and failover orchestration.

**Does not own:**

- Restore authority and the money gate (Core, D31 C4)

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).
