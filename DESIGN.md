---
name: Pura Vida Prepping
description: Construction elevation sheets for jungle-ready power — graphite on blueprint paper, canopy green brand, orange stamp CTAs.
colors:
  paper: "#E6E1D6"
  paper-deep: "#D9D2C4"
  ink: "#1C2420"
  ink-soft: "#3D4741"
  rule: "#8A8378"
  rule-soft: "rgba(28, 36, 32, 0.18)"
  canopy: "#2F5D4A"
  canopy-deep: "#1F3F33"
  stamp: "#C45C26"
  stamp-deep: "#A34A1C"
  white: "#F7F4EE"
  ink-warm: "#F0A060"
typography:
  display:
    fontFamily: "Bricolage Grotesque, Arial Narrow, sans-serif"
    fontSize: "clamp(1.85rem, 4vw, 3rem)"
    fontWeight: 700
    lineHeight: 0.98
    letterSpacing: "-0.03em"
  plate:
    fontFamily: "Barlow Condensed, Bricolage Grotesque, sans-serif"
    fontSize: "clamp(2.1rem, 4.5vw, 3.35rem)"
    fontWeight: 800
    lineHeight: 0.92
    letterSpacing: "-0.01em"
  title:
    fontFamily: "Bricolage Grotesque, Arial Narrow, sans-serif"
    fontSize: "1.45rem"
    fontWeight: 700
    lineHeight: 0.98
    letterSpacing: "-0.02em"
  body:
    fontFamily: "Atkinson Hyperlegible, Georgia, serif"
    fontSize: "1.0625rem"
    fontWeight: 400
    lineHeight: 1.6
  label:
    fontFamily: "Bricolage Grotesque, Arial Narrow, sans-serif"
    fontSize: "0.72rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0.08em"
rounded:
  none: "0"
spacing:
  xs: "0.35rem"
  sm: "0.75rem"
  md: "1.25rem"
  lg: "1.5rem"
  xl: "2.25rem"
  section: "clamp(3.5rem, 8vw, 6.5rem)"
  gutter: "2rem"
  max: "72rem"
components:
  button-primary:
    backgroundColor: "{colors.stamp}"
    textColor: "{colors.white}"
    rounded: "{rounded.none}"
    padding: "0.7rem 1.25rem"
    height: "2.85rem"
    typography: "{typography.label}"
  button-primary-hover:
    backgroundColor: "{colors.stamp-deep}"
    textColor: "{colors.white}"
  button-ghost:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "0.7rem 1.25rem"
    height: "2.85rem"
  button-ghost-hover:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
  button-canopy:
    backgroundColor: "{colors.canopy}"
    textColor: "{colors.white}"
    rounded: "{rounded.none}"
    padding: "0.7rem 1.25rem"
    height: "2.85rem"
  button-canopy-hover:
    backgroundColor: "{colors.canopy-deep}"
    textColor: "{colors.white}"
  input-field:
    backgroundColor: "{colors.white}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "0.75rem 0.85rem"
  package-sheet:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
  title-plate:
    backgroundColor: "rgba(230, 225, 214, 0.94)"
    textColor: "{colors.canopy-deep}"
    rounded: "{rounded.none}"
    padding: "1.15rem 1.2rem 1.25rem"
    width: "22rem"
---

# Design System: Pura Vida Prepping

## Overview

**Creative North Star: "Construction Elevation Sheets"**

The site reads as a field construction set: blueprint paper, graphite ink, hairline rules, double-ruled title blocks, and elevation drawings. Power for hill builds is specified like a sheet, not sold as solar lifestyle. Atmosphere comes from paper grain, ruled lanes, and schedule typography—not cards, glow, or tropical marketing gloss.

Density is deliberate and document-like. Sections are sheets separated by soft rules; content sits in schedule grids and title plates. Accent color is scarce: canopy green marks brand and schedule labels; orange stamp ink marks the primary call to action.

**Key Characteristics:**
- Blueprint paper field (`#E6E1D6`) with tiled paper grain
- Graphite ink + hairline rules; square corners everywhere
- Canopy green for brand and schedule labels; orange stamp for primary CTAs
- Bricolage Grotesque + Barlow Condensed (plate) over Atkinson Hyperlegible body
- Elevation-field hero: full-bleed drawing + double-ruled title plate only

## Colors

Paper, graphite, canopy, and stamp ink—roles stay fixed so the sheet never drifts into generic solar UI.

### Primary
- **Stamp Orange** (`#C45C26`): Primary CTA fill and price emphasis. Deepens to `#A34A1C` on hover. Rarity is the point—use for action, not decoration.

### Secondary
- **Canopy Green** (`#2F5D4A`): Brand plate title, schedule labels, figcaptions, form labels. Deep `#1F3F33` for brand display and link defaults.

### Neutral
- **Blueprint Paper** (`#E6E1D6`): Page ground; paired with paper-grain texture.
- **Paper Deep** (`#D9D2C4`): Band sections, package heads, media wells.
- **Graphite Ink** (`#1C2420`): Body text, hard rules, ink band/footer grounds.
- **Ink Soft** (`#3D4741`): Secondary copy and inactive nav.
- **Rule / Rule Soft** (`#8A8378` / `rgba(28,36,32,0.18)`): Hairline structure and section dividers.
- **Sheet White** (`#F7F4EE`): Button/label text on dark fills; input fills; ink-band text.
- **Ink Warm** (`#F0A060`): Hover accent on ink-band brand rows and footer links only.

### Named Rules
**The Stamp Scarcity Rule.** Orange stamp ink is for CTAs and price signals. Do not flood backgrounds or icons with stamp orange.

**The Paper Field Rule.** The page ground is blueprint paper with grain. Flat pure white or purple/indigo gradients are off-world.

## Typography

**Display Font:** Bricolage Grotesque (Arial Narrow fallback)
**Plate Font:** Barlow Condensed (hero title plate only)
**Body Font:** Atkinson Hyperlegible (Georgia fallback)

**Character:** Condensed construction display meets highly legible body copy—spec sheet authority without brochure serif romance.

### Hierarchy
- **Plate** (800, `clamp(2.1rem, 4.5vw, 3.35rem)`, 0.92): Hero brand on the title plate; uppercase Barlow Condensed in canopy-deep.
- **Display / Section** (700, `clamp(1.85rem, 4vw, 3rem)`, 0.98): Section titles; uppercase; max ~16ch.
- **Page Hero** (700, `clamp(2.2rem, 6vw, 3.75rem)`): Inner-page H1; uppercase; max ~14ch.
- **Title** (700, ~1.25–1.45rem): Spec-lane and package names; uppercase.
- **Body** (400, 1.0625rem / 1.6): Atkinson; paragraphs max ~68ch; leads ~1.1rem in ink-soft.
- **Label** (700, 0.72–0.82rem, tracking 0.08–0.14em, uppercase): Nav, figcaptions, package codes, form labels, contact smalls.

### Named Rules
**The Plate Exception Rule.** Barlow Condensed is reserved for the hero title plate brand lockup. Everywhere else, Bricolage carries display.

**The Schedule Label Rule.** Tiny uppercase canopy labels (codes, figcaptions, form labels) belong to the sheet schedule—not marketing eyebrows on hero media.

## Layout

Content width is `min(100% - 2rem, 72rem)`. Section vertical rhythm is `clamp(3.5rem, 8vw, 6.5rem)` with soft rule bottoms. Front hero is `100svh` full-bleed elevation field; title plate anchors top-right on desktop and docks bottom on ≤900px.

Recurring grids: proof split (~1.05 / 0.95), three-column ruled spec lanes / brand schedule, two-column packages, contact ~1.1 / 0.9, footer 1.4 / 1 / 1. Below 900px all collapse to one column; mobile nav becomes a paper drawer under the sticky/absolute header (`3.25rem` tall).

### Named Rules
**The First Viewport Rule.** Home first viewport holds only the elevation field, sheet border, and double-ruled title plate (brand + Energy Freedom stamp). No stats, cards, or secondary marketing in that frame.

## Elevation & Depth

Depth is ruled, not shadowed. Structure comes from 1px ink/rule borders, dashed package rows, and double-rule frames (1px ink + 3px paper gap + 1px ink) on the hero border and title plate. No ambient drop shadows; soft paper translucency appears only on the header (`rgba(230,225,214,0.82)` + 6px blur) and title plate fill.

### Shadow Vocabulary
- **Double rule frame** (`box-shadow: 0 0 0 3px paper, 0 0 0 4px ink` or inset equivalent): Sheet edge and title plate only.
- **No lift shadows:** Buttons may translate `-1px` on hover; they do not cast shadows.

### Named Rules
**The Ruled Depth Rule.** Prefer hairline borders and double-rule frames over soft drop shadows. If a surface needs separation, add a rule—not a card shadow.

## Shapes

All interactive and structural corners are square (`border-radius: 0`). Geometry is orthogonal: ruled columns, rectangular media wells, square stamp buttons, canopy corner crosses and mid-edge ticks on the title plate. No pills, chips, or rounded cards.

### Named Rules
**The Square Sheet Rule.** Radius stays at 0. Rounded-full controls and soft card radii break the elevation-sheet world.

## Components

### Buttons
Stamp-language squares: display face, uppercase, 1.5px border, min-height 2.85rem, padding `0.7rem 1.25rem`.
- **Primary (stamp):** Stamp fill + white text; hover stamp-deep; focus-visible 2px ink outline offset 3px.
- **Ghost:** Transparent with ink border; hover fills ink / paper text.
- **Canopy:** Canopy fill; hover canopy-deep—secondary emphasis beside stamp.

### Stamp CTA
Image stamp (Energy Freedom) up to ~16rem wide; hover rotates `-1.5deg` and scales `1.02`. Hero plate’s primary conversion control.

### Title Plate
Double-ruled paper plate (`~22rem`, translucent paper fill) with canopy corner crosses and tick marks. Contains only brand plate title + stamp CTA.

### Spec Lanes / Brand Schedule
Ruled columns sharing top/side hairlines—not cards. Stamp-colored uppercase text links in lanes; brand rows on ink band use white type with ink-warm hover.

### Package Sheets
Ink-bordered paper sheets with paper-deep heads, stamp prices, dashed component rows, and canopy uppercase codes (INV, PV, BAT…).

### Inputs / Fields
Square white fields, 1px rule border, canopy uppercase labels. Focus: 2px stamp outline offset 1px.

### Navigation
Uppercase Bricolage labels in ink-soft; active/hover ink. Dropdowns are ruled paper panels (1px rule). ≤900px: square ink-border toggle; fixed paper panel under header.

### Media Wells
1px rule frame; optional figcaption bar with uppercase canopy schedule text. Photo treatment may use slight contrast/desaturate (`contrast(1.05) saturate(0.85)`).

## Do's and Don'ts

### Do:
- **Do** keep the home first viewport to elevation field + title plate (brand + stamp) only.
- **Do** separate content with hairline rules and schedule grids instead of card stacks.
- **Do** use stamp orange for primary action and package price; canopy for brand and schedule labels.
- **Do** set body in Atkinson at ~1.0625rem / 1.6 with ~68ch measure; display in Bricolage uppercase.
- **Do** honor `prefers-reduced-motion` by disabling reveal/settle animations.

### Don't:
- **Don't** introduce border-radius, soft card shadows, or pill CTAs.
- **Don't** put detached badges, promo chips, or eyebrow kickers on hero media.
- **Don't** replace paper+grain with flat white, purple gradients, or generic “solar vibe” stock hero treatments.
- **Don't** use Barlow Condensed outside the hero title plate.
- **Don't** invent testimonials, prices, or ratings—commercial facts stay as published.
