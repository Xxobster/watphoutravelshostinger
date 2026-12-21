# Project State

**This file is a pointer.** The living state is maintained in:

→ **[docs/project_memory/CURRENT_STATE.md](docs/project_memory/CURRENT_STATE.md)**

Also see:

- [docs/project_memory/TASKS.md](docs/project_memory/TASKS.md) — backlog
- [docs/project_memory/DECISIONS.md](docs/project_memory/DECISIONS.md) — architectural decisions
- [docs/project_memory/TEST_LOG.md](docs/project_memory/TEST_LOG.md) — test results

## SEO quick wins (2026-12-21, theme 2.7.5, core 1.11.5), NOT deployed

Branch `seo-quick-wins-2026-12`: one canonical tag, short titles and meta descriptions for tour and duration pages (`data/seo_short_meta.json`), `TouristDestination` schema, reviewer photo alt text. New FR/TH title and description lines need customer review before deploy. Open: `/duration/*` archives duplicate the listing pages (recommended: canonical to the listing page). PHP lint not run (no PHP on the PC).
