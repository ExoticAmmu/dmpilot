---
name: Warm Editorial Automation
colors:
  surface: '#f9f9ff'
  surface-dim: '#d9d9e0'
  surface-bright: '#f9f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f3fa'
  surface-container: '#ededf4'
  surface-container-high: '#e8e7ef'
  surface-container-highest: '#e2e2e9'
  on-surface: '#1a1b21'
  on-surface-variant: '#484556'
  inverse-surface: '#2e3036'
  inverse-on-surface: '#f0f0f7'
  outline: '#797588'
  outline-variant: '#c9c4d9'
  surface-tint: '#5d36ef'
  primary: '#5427e6'
  on-primary: '#ffffff'
  primary-container: '#6d4aff'
  on-primary-container: '#f4eeff'
  inverse-primary: '#c9bfff'
  secondary: '#ae3029'
  on-secondary: '#ffffff'
  secondary-container: '#fc695c'
  on-secondary-container: '#690005'
  tertiary: '#555364'
  on-tertiary: '#ffffff'
  tertiary-container: '#6d6b7d'
  on-tertiary-container: '#f2eeff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e5deff'
  primary-fixed-dim: '#c9bfff'
  on-primary-fixed: '#1b0063'
  on-primary-fixed-variant: '#4500d8'
  secondary-fixed: '#ffdad6'
  secondary-fixed-dim: '#ffb4ab'
  on-secondary-fixed: '#410002'
  on-secondary-fixed-variant: '#8c1715'
  tertiary-fixed: '#e4e0f5'
  tertiary-fixed-dim: '#c7c4d8'
  on-tertiary-fixed: '#1b1a29'
  on-tertiary-fixed-variant: '#464555'
  background: '#f9f9ff'
  on-background: '#1a1b21'
  surface-variant: '#e2e2e9'
typography:
  display:
    fontFamily: Plus Jakarta Sans
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 48px
    letterSpacing: -0.025em
  headline-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 26px
    fontWeight: '700'
    lineHeight: 34px
    letterSpacing: -0.015em
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.015em
  headline-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
    letterSpacing: -0.01em
  title-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '600'
    lineHeight: 24px
    letterSpacing: -0.005em
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 18px
  label-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 11px
    fontWeight: '500'
    lineHeight: 14px
    letterSpacing: 0.025em
  metric-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 28px
    fontWeight: '700'
    lineHeight: 32px
    letterSpacing: -0.02em
  metric-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 20px
    fontWeight: '700'
    lineHeight: 26px
    letterSpacing: -0.01em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1.5rem
  gutter-sm: 1rem
  margin: 2rem
  margin-sm: 1rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2.5rem
---

## Brand & Style

The design system is built for an Instagram DM automation SaaS that bridges creator culture and enterprise-grade messaging infrastructure. The aesthetic departs from cold, mechanical developer tooling in favor of a warm, refined creative workspace. It feels calm, precise, and distinctly non-spammy—evoking the craft of a considered publishing suite rather than a chaotic marketing bot engine.

Visual principles:
- **Calm Utility:** Generous negative space, warm undertones, and structured content layouts minimize automation anxiety.
- **Micro-Precision:** Fine structural borders and distinct surface steps replace heavy dropshadows, grounding the interface in a disciplined, editorial grid.
- **Expressive Focus:** High-chroma electric violet anchors primary platform interactions, while warm coral draws strategic attention to high-value triggers and campaign activations.

## Colors

The palette leverages nuanced organic neutrals paired with a decisive electric violet core and energetic coral accents. The primary light mode relies on a subtle limestone background warmth (`#FBF9F6`) to prevent clinical white eye strain during extended workflow-building sessions.

### Light Mode Scale
- **Canvas / Background:** `#FBF9F6`
- **Surface Layer 1 (Cards, Modals):** `#FFFFFF`
- **Surface Layer 2 (Inputs, Badges, Hover States):** `#F4F1EC`
- **Border Default:** `#E8E3DB`
- **Text Primary:** `#16181D`
- **Text Secondary / Muted:** `#6B6F7A`

### Dark Mode Scale
- **Canvas / Background:** `#0F1115`
- **Surface Layer 1:** `#171A21`
- **Surface Layer 2:** `#1F232C`
- **Border Default:** `#2A2F3A`
- **Text Primary:** `#ECEEF2`
- **Text Secondary / Muted:** `#9AA0AD`

### Brand & Interactive Tokens
- **Brand Primary:** `#6D4AFF` (Actionable elements, active flows, primary toggles)
- **Brand Hover / Active:** `#5B3CE0`
- **Brand Subtle:** `#EDE9FE` (Selected states, badges, highlight fills; `#231F3D` in dark mode)
- **Marketing Accent:** `#FF6B5E` (Conversion alerts, limited triggers, hero callouts)

### Feedback & Operational Tokens
- **Success:** `#16A34A` (Active automations, live webhook connections)
- **Warning:** `#D97706` (Rate-limit thresholds, token expirations)
- **Danger:** `#DC2626` (Disconnected Meta accounts, broken nodes, deletion)
- **Info:** `#2563EB` (System notices, Instagram API advisories)

## Typography

Plus Jakarta Sans is utilized across the entirety of the platform. Its geometric underpinning and contemporary proportions offer pristine legibility in density-heavy flow builders and analytics dashboards.

Key rules:
- **Tabular Figures:** Always apply `font-variant-numeric: tabular-nums;` (OpenType feature `"tnum" 1`) to analytics panels, reply volume counts, latency metrics, and currency units (INR/USD) to eliminate layout jitter.
- **Letter Spacing:** Maintain tight, negative tracking on displays and headlines down to 20px (`-0.025em` to `-0.01em`) to create a cohesive editorial hierarchy.
- **Labels:** Micro labels and metadata leverage small sizes with slightly positive tracking (`0.02em`) and medium/semibold weights to ensure rapid visual parsing.

## Layout & Spacing

The layout model combines a fixed sidebar navigation structure with a fluid canvas and an adaptable 12-column grid for dashboards, logs, and settings. 

### Breakpoint Structure
- **Mobile (< 768px):** Collapsed navigation (slide-out drawer or bottom navigation bar), single-column full-width flow, outer margin `1rem` (`16px`), gutter `1rem` (`16px`).
- **Tablet (768px – 1024px):** Compact icon sidebar (64px width), 8-column layout, outer margin `1.5rem` (`24px`), gutter `1.25rem` (`20px`).
- **Desktop (> 1024px):** Persistent sidebar (240px width), fluid content panel capped at 1600px maximum inner width, 12-column sub-grid, outer canvas margin `2rem` (`32px`), gutter `1.5rem` (`24px`).

### Node-Based Automation Canvas
The visual automation builder uses an infinite fluid canvas with an 8px base dot-grid pattern. Nodes snap to an 8px grid increment, with a standard connector clearance of `space-xl` (`40px`) between parent triggers and downstream actions.

## Elevation & Depth

Visual hierarchy is conveyed through structural micro-borders, subtle tonal stacking, and low-contrast surface differentiation rather than heavy blur shadows.

- **Zero-Shadow Philosophy:** Primary cards, table headers, forms, and panels sit flat with a crisp `1px solid` border (`#E8E3DB` light / `#2A2F3A` dark).
- **Tonal Stacking:** Surfaces step visually upward through color value:
  - Base canvas: `#FBF9F6`
  - Grouping panels / node cards: `#FFFFFF`
  - Nested response blocks / preview chips: `#F4F1EC`
- **Floating Overlays (Dropdowns, Popovers, Modals):** Elevation is communicated using a sharp boundary border paired with an ambient, low-contrast shadow tinted to the neutral tone: `0px 8px 24px -4px rgba(22, 24, 29, 0.08)`. In dark mode, this is supported by a brighter top border line to simulate top-down ambient light.

## Shapes

The design system employs a calculated geometry with differentiated corner radii based on component scale:

- **Cards & Nodes:** `12px` (`0.75rem`) border radius, ensuring a clean container silhouette for multi-step DM automations.
- **Controls & Form Fields:** `10px` (`0.625rem`) border radius for buttons, text inputs, selects, and textareas, creating an ergonomic and modern interactive target.
- **Badges, Tags & Status Pills:** `9999px` full round pill radius.
- **Nested Inner Items:** Inner blocks nested within a 12px card scale down to `8px` (`0.5rem`) to maintain harmonious concentric curvature.

## Components

### Buttons
- **Primary:** Filled `#6D4AFF` with white text, 10px radius, height 40px (padding: `0 16px`). Hover: `#5B3CE0`. Active: scale transform `0.99`.
- **Secondary / Ghost:** Transparent background with `1px solid #E8E3DB` (dark: `#2A2F3A`) border, `#16181D` text. Hover: surface `#F4F1EC`.
- **Accent CTA:** Filled `#FF6B5E` with white text, reserved strictly for marketing banners and trigger upgrades.
- **Icon Buttons:** Fixed 36x36px or 40x40px with Lucide icons sized at 18px with a clean 1.75px stroke width.

### Input Fields & Controls
- **Inputs & Selects:** Height 40px, 10px radius, background `#FFFFFF` (dark: `#171A21`), `1px solid #E8E3DB`. Font size 14px. Focus state: `1px solid #6D4AFF` with a subtle outline ring `0 0 0 3px rgba(109, 74, 255, 0.15)`.
- **Checkboxes & Radios:** 18x18px size, 4px radius for checkboxes, 50% for radios. Checked state fills `#6D4AFF` with a crisp white tick/dot.

### Cards & Workflow Nodes
- **Standard Card:** Background `#FFFFFF` (dark: `#171A21`), `1px solid #E8E3DB` border, 12px radius, `1.25rem` padding.
- **Automation Node Card:** Includes a color-coded top hairline (2px) or icon badge identifying the node type (e.g., Violet for Trigger, Coral for Filter, Green for Action). 
- **Port Connectors:** 12px circular anchors centered on node edges with a 2px solid border matching the canvas background.

### Chips & Badges
- **Status Pills:** 9999px pill radius, height 24px, padding `0 10px`. 
- **Active Automation:** Background `#DCFCE7`, text `#15803D` (dark: background `rgba(22, 163, 74, 0.15)`, text `#4ADE80`).
- **Keyword Trigger Pill:** Background `#EDE9FE`, text `#5B3CE0` with a remove cross icon on hover.

### Instagram Mobile Simulator Preview
A dedicated live-preview component simulating the Instagram Direct inbox. Framed inside an authentic mobile screen boundary (320px width, 28px top safe zone), featuring realistic conversation speech bubbles: `#F4F1EC` for incoming visitor inquiries and `#6D4AFF` for the automated system replies.