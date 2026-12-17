---
version: alpha
name: Toko Murah Baja — SPK Restok TOPSIS
description: Internal steel-inventory and TOPSIS restock priority workbench for Toko Murah Baja (Cianjur), modeled after galvanized mill tags and warehouse ledger sheets.
colors:
  ground: "#F4F4F2"
  surface: "#FFFFFF"
  ink: "#141413"
  muted: "#52525B"
  signal: "#175CD3"
  alert: "#B42318"
  safe: "#166534"
typography:
  display:
    fontFamily: "IBM Plex Sans"
    fontSize: "1.125rem"
    fontWeight: "700"
    letterSpacing: "-0.015em"
  body:
    fontFamily: "IBM Plex Sans"
    fontSize: "0.875rem"
    lineHeight: "1.5"
  mono:
    fontFamily: "IBM Plex Mono"
rounded:
  sm: "4px"
  md: "6px"
spacing:
  sm: "8px"
  md: "16px"
  lg: "24px"
components:
  button-primary:
    backgroundColor: "{colors.signal}"
    textColor: "{colors.surface}"
    rounded: "{rounded.sm}"
    padding: "8px 14px"
---

## Overview

Toko Murah Baja in Cianjur sells rebar, light steel framing, hollow sections, and roofing. Admin staff and Kepala Toko open this application to track stock movement and run TOPSIS calculations that rank which steel items must be reordered first.

The visual language comes directly from steel warehouse artifacts: galvanized zinc gray paper (`#F4F4F2`), crisp `1px` ledger rules (`#D4D4D8`), carbon ink (`#141413`), cobalt engineering ink (`#175CD3`) for active controls and SPK computation, and oxide red (`#B42318`) strictly for low-stock and urgent restock priorities.

## Colors

- **Ground (`#F4F4F2`):** Cool neutral zinc sheet; avoids warm cream, navy-slate, and dark-mode templates.
- **Surface (`#FFFFFF`):** Ledger sheets, tables, and forms sit cleanly on `#F4F4F2` with `1px` `#D4D4D8` rules.
- **Ink (`#141413`):** High-contrast carbon ink (~15.5:1 on white).
- **Muted (`#52525B`):** Secondary labels and metadata (~7.0:1 on white, passing WCAG AA).
- **Signal (`#175CD3`):** Primary actions, active navigation rail, and SPK calculation controls.
- **Alert (`#B42318`) & Safe (`#166534`):** Two distinct functional hues for urgent restock / stock-out warnings versus healthy stock / stock-in entries.

## Typography

`IBM Plex Sans` serves headings, navigation, controls, and prose in sentence case. `IBM Plex Mono` is used strictly for tabular codes (`kode_barang`, `no_nota`) and numeric TOPSIS matrices (`tabular-nums`).

## Layout

Fixed `232px` light left rail on `#FFFFFF` with `1px` right border (`#D4D4D8`) and active `2px` `#175CD3` left indicator; full-bleed fluid work area (`px-5 py-5`) without arbitrary centered `max-w-7xl` wrappers. Summary metrics sit inside a unified multi-cell ledger bar (`divide-x`) rather than four detached KPI cards.

## Elevation & Depth

Flat `1px` structural borders (`#D4D4D8`) across tables, strips, and forms; zero drop shadows on resting containers.

## Shapes

Crisp industrial radii: `4px` (`rounded`) on buttons, inputs, and status badges; `6px` (`rounded-md`) on outer ledger panels.

## Components

Every page reuses `layouts/app.blade.php` verbatim (light rail, `48px` top header bar, unified flash alerts, sharp ledger tables, and right-column entry forms).

## Do's and Don'ts

- Do keep all buttons, links, and inputs equipped with visible `:focus-visible` outlines (`2px solid #175CD3`).
- Do write all labels and headers in plain Indonesian sentence case.
- Don't use: `SD1` cream+terracotta, `SD4` all-caps tracked eyebrows or middle-dot joins, `SD8` emerald fallback, `SD9` dark slate (`slate-900`), `A5` detached 4-KPI-card rows, `K2` `rounded-2xl shadow-lg` cards, or `F2` section-banner comments.
