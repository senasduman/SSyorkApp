# README visual assets

Two images are produced for the README. Neither exists yet. This file is the brief, the placement record and the checklist, so the work survives a context switch.

| Asset | File | Size | Status |
| --- | --- | --- | --- |
| Before / after comparison | `docs/once-sonra.webp` | 2400 × 1200 (2:1) | **Done** — option A |
| Technical architecture map | `docs/architecture.webp` | 2400 × 900 (wide) | **Done** — layout 1 |
| Hero banner | `docs/hero.png` | 2400 × 900 | Not briefed yet |

README placement, top to bottom: identity (hero) → experience (video) → evidence (comparison). The comparison sits **below** the video on purpose: above it, the video would read as the old product.

---

## Asset 1 — before / after

**Purpose.** The README already links a video of the current build. This image must not repeat the video; it must prove, in one frame, how the design moved from a generic interface to this one.

**Format.** Wide, 2:1 preferred, 16:9 acceptable. Two equal panels. A single vertical divider in the middle, drawn as one of: a paper fold crease, a thin ink line, or a ticket perforation.

**Labels.** Exactly two, both lowercase Turkish: `önce` (left), `sonra` (right). No other text anywhere — no headings, no paragraphs, no button labels, no interface microcopy, no dates, no version numbers, no `VS`, no ratings, no badges.

**Readability.** The difference must survive a 400 px wide README on a phone. Compare silhouettes, colour temperature and density, not detail.

### Panel A — before

Generic, polished, reads as an AI product: cold purple-blue gradient, glassmorphism cards, over-rounded corners, neon accents, symmetric dashboard, stock icons, uniform gutters. Intentionally soulless and template-like.

### Panel B — after

The same product today: editorial, tactile, culturally referential. Risograph print feel, paper grain, ink texture, record label and cassette J-card motifs, liner-note blocks, ticket stub, licence certificate. Earth-toned limited palette (paper, ink, rust, mustard, moss, clay). Asymmetric but balanced grid, slightly imperfect alignment, hand-set typography. Both product layers should be legible: a calm listening surface plus a curatorial purchase and licensing area.

### Critical constraint

Both panels must show **the same screen of the same product**. If the panels show different screens, the before/after claim collapses. The right panel must be warmer, less saturated and more handmade; the left stays colder and more polished, so the difference reads at a glance.

### Candidate compositions

| Option | Screen compared | Divider | Palette balance | Rationale |
| --- | --- | --- | --- | --- |
| A | Album page — cover, tracklist and the “back of the cover” storefront | Paper fold crease with a printed shadow | 50 / 50 | The album page is the only screen where listening and commerce meet, so one comparison shows both product layers. |
| B | Listening home — editorial “record of the day” | Single ink rule with registration marks | 50 / 50 | The home screen is the first impression, so the typographic and palette shift reads fastest at small width. |
| C | Licence checkout plus certificate stub | Ticket perforation | 40 / 60 | Strongest proof of the document layer, weakest proof of the listening layer. |

**Decision:** **A** (approved). Produced as `docs/once-sonra.webp`, 2400 × 1200, 137 KB.

Implementation notes for the produced image:

- The screen is cropped to its upper band (sleeve, title, liner note, tracklist, storefront plate) so the comparison reads at 400 px. Cropping is what keeps the type legible without adding copy.
- Only two words are added anywhere: `önce` and `sonra`. Interface chrome in the left panel is reduced to icons, skeleton bars and KPI blocks, so no button labels or microcopy appear. The right panel carries only album content: title, byline, liner note, track names, credits and the storefront plate.
- The fold is a 1 px rule with a 14 px shadow bleed on each side, drawn over both panels rather than inside either.

### Negatives

AI gradient, purple blue gradient, glassmorphism, neon glow, 3D blob, generic SaaS dashboard, over-rounded cards, stock icons, gradient text, sparkles, device mockup stack, app store screenshot, glossy surfaces, overpolished, template look, `VS` badge, star ratings, long paragraphs of text, illegible small text, cluttered collage, mismatched unrelated screens.

### Delivery

- Master PNG at 2× plus WebP under 300 KB.
- Neutral ground — not pure white, not pure black — so it holds on both GitHub themes.
- Alt text: `Before / after: a generic gradient-and-glass interface beside the editorial, tactile design used today`
- Embed at `width="100%"`.

---

## Asset 2 — technical architecture map

**Purpose.** One wide image showing four horizontal layers with the domain core visually dominant.

**Labels — use only these twelve.**

`UI Layer` · `Client State` · `Typed Contract` · `Realtime Events` · `Catalog` · `Playback` · `Commerce` · `Licensing` · `Payout Ledger` · `PostgreSQL` · `Object Storage` · `Event Log`

No other words, no captions, no legend text.

**Layers, top to bottom.**

1. Client — `UI Layer`, `Client State`
2. API Contract — `Typed Contract`, `Realtime Events`
3. Domain Core — `Catalog`, `Playback`, `Commerce`, `Licensing`, `Payout Ledger`
4. Persistence — `PostgreSQL`, `Object Storage`, `Event Log`

**Arrows.** Top to bottom only. Exactly one dashed arrow for realtime, running from `Event Log` back up to `Realtime Events` and on to the client, indicating a derived, non-authoritative channel.

**Style.** Editorial technical drawing: ink black plus one accent (rust or mustard), thin 1 px rules, visible paper grain, hand-drawn line feel, no fills except the single accent. Typographic, not illustrative.

**Negatives.** Gradients, glassmorphism, neon, 3D isometric boxes, cloud provider logos, stock technology icons, sparkles, decorative arrows, drop shadows, rounded-corner card stacks.

### Candidate layouts

| Option | Grouping and routing | Rationale |
| --- | --- | --- |
| 1 | Four full-width strata; domain core tallest with its five modules in one row; realtime arrow sweeps up the right margin | Literal request flow, and core dominance is expressed as area rather than as an effect. |
| 2 | Central wide column for the domain core, client and persistence as flanking rows, contract as a thin membrane between them | Reads as “the core is the product”; risks looking like a hub-and-spoke rather than a stack. |
| 3 | Layers as columns flowing left to right, realtime returning along the bottom | Good for very wide banners, but breaks the top-to-bottom reading the brief requires. |

**Decision:** **1** (approved). Produced as `docs/architecture.webp`, 2400 × 900, 120 KB.

Implementation notes for the produced image:

- The four bands are separated by spacing only; no layer titles are added, because the label set is fixed at twelve.
- Core dominance is carried by area (84 px boxes against 46 px), a 2 px outline and a paper fill, not by colour or glow.
- The single accent is rust, used for the dashed feedback path and for the margin mark beside `Domain Core`. Both mean one thing: derived, not authoritative.
- Path routing: `Event Log` → right margin → up through `Realtime Events` → left into `Client State`, one polyline with one arrowhead.
- Rules are drawn with an SVG turbulence displacement so lines read as ink rather than as a vector render; boxes stay square so the diagram still scans as technical.

### Delivery

- Master at 2× plus WebP under 300 KB, neutral ground for both GitHub themes.
- Alt text: `Layered architecture: client, API contract, domain core, persistence, with a dashed realtime feedback path`
- Embed at `width="100%"`.

---

## Checklist

- [x] Approve composition A, B or C for the comparison image → **A**
- [x] Approve layout 1, 2 or 3 for the architecture map → **1**
- [x] Produce `docs/once-sonra.webp` and enable the block in `README.md`
- [x] Produce `docs/architecture.webp`
- [ ] Brief and produce the hero banner `docs/hero.png`
- [ ] Replace the placeholder paths in the README section “Where to look first” once module boundaries are split into packages
