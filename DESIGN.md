---
name: MeetAlert
description: Personal meeting agenda with an alarm that rings, set as an office agenda book.
colors:
  cover: "#5c2234"
  cover-2: "#873b50"
  on-cover: "#ffe9ee"
  on-cover-2: "#f3c3cf"
  stitch: "rgba(255, 216, 225, 0.38)"
  ground: "#f3dfe4"
  paper: "#fff5f6"
  sheet: "#fffafb"
  rule: "#f0d5dc"
  rule-strong: "#e3b6c2"
  control-line: "#a8707f"
  margin: "#cf8296"
  tab-back: "#ecd3da"
  ink: "#2b1d22"
  ink-2: "#5e3d48"
  ink-3: "#7c5562"
  accent: "#873b50"
  accent-hover: "#74304a"
  accent-press: "#5c2234"
  on-accent: "#ffffff"
  tint: "#ffd8e1"
  tint-2: "#fde6ec"
  danger: "#a32435"
  done: "#7c5562"
typography:
  display:
    fontFamily: "system-ui, -apple-system, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif"
    fontSize: "44px"
    fontWeight: 750
    lineHeight: 1
    letterSpacing: "-0.03em"
    fontFeature: "\"tnum\""
  headline:
    fontFamily: "system-ui, -apple-system, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif"
    fontSize: "26px"
    fontWeight: 750
    lineHeight: 1.2
    letterSpacing: "-0.02em"
  title:
    fontFamily: "system-ui, -apple-system, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif"
    fontSize: "18px"
    fontWeight: 700
    lineHeight: 1.3
  body:
    fontFamily: "system-ui, -apple-system, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "system-ui, -apple-system, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif"
    fontSize: "14px"
    fontWeight: 700
    lineHeight: 1.5
  meta:
    fontFamily: "system-ui, -apple-system, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif"
    fontSize: "13px"
    fontWeight: 600
    lineHeight: 1.4
rounded:
  sheet: "4px"
  tab: "8px"
  entry: "10px"
  control: "10px"
  float: "14px"
  pill: "999px"
spacing:
  page-x-sm: "16px"
  page-x-lg: "40px"
  sheet-pad-sm: "20px"
  sheet-pad-lg: "26px 28px"
  form-gap: "20px"
  hour: "56px"
  rail: "248px"
  tabbar: "68px"
components:
  button-primary:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.on-accent}"
    rounded: "{rounded.control}"
    padding: "0 18px"
    height: "44px"
  button-primary-hover:
    backgroundColor: "{colors.accent-hover}"
  button-primary-active:
    backgroundColor: "{colors.accent-press}"
  button-quiet:
    backgroundColor: "transparent"
    textColor: "{colors.accent}"
    rounded: "{rounded.control}"
    padding: "0 18px"
    height: "44px"
  button-quiet-hover:
    backgroundColor: "{colors.tint-2}"
    textColor: "{colors.accent-hover}"
  button-danger:
    backgroundColor: "transparent"
    textColor: "{colors.danger}"
    rounded: "{rounded.control}"
    padding: "0 18px"
    height: "44px"
  button-danger-hover:
    backgroundColor: "{colors.danger}"
    textColor: "{colors.on-accent}"
  input:
    backgroundColor: "#ffffff"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    padding: "10px 12px"
    height: "46px"
  chip:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.ink-2}"
    rounded: "{rounded.pill}"
    padding: "0 16px"
    height: "40px"
  chip-selected:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.on-accent}"
  sheet:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sheet}"
    padding: "{spacing.sheet-pad-sm}"
  entry:
    backgroundColor: "{colors.tint}"
    textColor: "{colors.ink}"
    rounded: "{rounded.entry}"
    padding: "8px 12px"
    height: "44px"
  weektab:
    backgroundColor: "{colors.tab-back}"
    textColor: "{colors.ink-2}"
    height: "58px"
  weektab-selected:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.accent}"
  rail-link:
    backgroundColor: "transparent"
    textColor: "{colors.on-cover-2}"
    rounded: "{rounded.control}"
    padding: "0 14px"
    height: "44px"
  rail-link-active:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.cover}"
  tab-write:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.on-accent}"
    size: "52px"
  ringing-banner:
    backgroundColor: "{colors.cover}"
    textColor: "{colors.on-cover}"
    rounded: "{rounded.float}"
    padding: "16px 16px 16px 18px"
---

# Design System: MeetAlert

## Overview

**Creative North Star: "Buku Agenda Kantor"**

MeetAlert is an office agenda book. A maroon leather cover frames the app (the desktop rail, the mobile top bar, the ringing banner, the open cover on login), and inside it lie pink paper pages: each day is one ruled page with the hours written in a left margin and every meeting written on its own hour line. The book refuses the category default of floating white cards on a tinted background; pages are flat paper sheets on an older pink ground, held by a thin rule, never lifted by a shadow.

The system is light only. The book is a pink paper agenda used in daytime office light, and the brand commitment (maroon #873b50 with light pink #fff5f6) belongs on paper, not inverted onto a dark screen. Density is calm Operate density: one system sans, tabular figures wherever a time or date appears, 44px touch targets everywhere, Indonesian copy throughout with no em dashes.

Book devices carry the information rather than decorate it: a ribbon bookmark hangs from the page's top edge at the next meeting, date index tabs sit on the top edge of the day page as the week strip, a maroon margin rule separates hours and dates from content, and a fold line divides the desktop spread into two pages.

**Key Characteristics:**
- Maroon leather cover frame, pink paper pages, older pink ground behind them.
- Flat paper: 1px rule border, 4px corner, no card shadow.
- Ribbon bookmark marks the next meeting; index tabs mark the days of the week.
- One system sans with tabular figures for every time and date.
- One repeating motion only: the bell swings while an alarm rings.
- Light theme only.

## Colors

A two-material palette: deep maroon leather for the frame and action, pink paper and pink rules for everything written on.

### Primary
- **Ribbon Maroon** (accent, #873b50): the brand maroon. Primary buttons, selected chips and segments, the ribbon bookmark, the "now" line, today markers, the selected month cell, the central add button, focus rings (as cover-2). Hover deepens to Pressed Wine (accent-hover), press to Leather Maroon.
- **Leather Maroon** (cover, #5c2234): the cover. Desktop rail, mobile top bar, ringing banner, login cover panel, and the ink colour of large times (next-meeting time, entry times, ledger day numbers).
- **Cover Blush** (on-cover / on-cover-2): text and icons on the leather; the brighter one for the brand and active text, the softer one for inactive rail links and secondary copy. Stitch (a translucent blush) outlines ghost buttons on leather.

### Secondary
- **Entry Pink** (tint): the fill of a meeting written on its hour line, the selected tab's icon pill, the text selection.
- **Blush Wash** (tint-2): hover wash on quiet buttons, menu items, month cells, chosen alarm sound, and the info flash.

### Neutral
- **Agenda Pink Paper** (paper, #fff5f6): every page and sheet; the brand's light pink. Also the active rail link, so the current section reads as a page pulled from the cover.
- **Aged Ground** (ground, #f3dfe4): the body ground the pages lie on. Older and darker than the paper so sheets read without shadows.
- **Loose Leaf** (sheet): surfaces that float or dock above the page: account menu, mobile tab bar, filter chips, skip link.
- **Back Tab** (tab-back): unselected week index tabs, a shade behind the paper.
- **Hour Rule** (rule) and **Page Edge** (rule-strong): rule is the faint hour line, row divider and inner grid; rule-strong is the sheet border, tab outlines, quiet-button outline, the spread fold.
- **Margin Rule** (margin, #cf8296): the 1.5px vertical line between hours or dates and content; also the input hover border.
- **Control Line** (control-line, #a8707f): border of inputs, selects, segments and chips. Chosen for at least 3:1 non-text contrast against both white fields and paper.
- **Ink, Ink 2, Ink 3**: body text, secondary text, and tertiary labels (hour labels, counts, hints). Done items fade to ink-3.
- **Danger** (#a32435): delete, overdue tags, field errors.

### Named Rules
**The Two Materials Rule.** Every surface is either leather (cover family) or paper (paper, sheet, ground). No third material, no gradients, no glass.

**The Brand Pair Rule.** Maroon #873b50 and pink #fff5f6 stay; they are an owner commitment, not a palette choice to revisit.

**The 3:1 Control Rule.** Any border that alone identifies an interactive control uses control-line, never rule or rule-strong.

## Typography

**Display Font:** system-ui (with -apple-system, Segoe UI, Roboto, Helvetica Neue, Arial)
**Body Font:** the same stack
**Label/Mono Font:** the same stack, with `font-variant-numeric: tabular-nums` (the `.num` helper) on figures

**Character:** One plain system sans, written heavy (650 to 750) for times and titles and regular for notes, like a well-kept agenda in a confident hand. It is the Operate choice: native on every device, no build step, no web font download.

### Hierarchy
- **Display** (750, 44px, line-height 1, -0.03em): the meeting time on the detail page. The next-meeting time at the ribbon uses the same voice at 34px (30px under 420px).
- **Headline** (750, 26px, 30px from 1024px, -0.02em): page titles and the entry heading; login and register titles at 28px.
- **Title** (700, 18px, 1.3): section titles, next-meeting title, ledger titles (17px), day page title (20px, 750).
- **Body** (400, 16px, 1.5): running text and inputs (16px so mobile browsers never zoom). Notes cap at 65ch.
- **Label** (700, 14px): field labels, fact terms, filter chips (650).
- **Meta** (600, 12 to 13px): hour labels, entry meta, tab labels, weekday headers, counts.

### Named Rules
**The Tabular Time Rule.** Every time, date number and count is set in tabular figures so columns of hours and days align.

**The One Hand Rule.** One system sans for everything; hierarchy comes from size and weight, not a second family.

## Layout

The app is a book: a leather cover on the left (desktop, 248px rail from 1024px) or on top (mobile sticky top bar, 60px), with the page content beside or beneath it in a column up to 1180px wide. Page padding is 20px 16px on phones and 34px 40px on desktop; phones reserve the bottom for the 68px tab bar plus safe area.

The dashboard is a two-page spread on one sheet: day page left (1.45fr) and month page right (minmax 300px, 1fr), divided by a rule-strong fold with a soft inset crease. Below 1024px the month page folds under the day page behind a toggle. The week index tabs sit above the sheet's top edge, overlapping it by 1px, covering 59% of the width on desktop so they stay over the day page.

The day page is a column of hour rows, each at least 56px, with a 64px hour column bounded by the margin rule. The activity list is a ledger: a 64px date column (46px on phones) behind the same margin rule, then the entry body. Forms use a 20px grid gap and pair fields in two columns from 640px. On phones, form actions stick above the tab bar and stretch to equal widths.

Breakpoints in use: 420px (smaller ribbon time), 640px (padding and two-column forms), 900px (login split, notification settings in two columns), 1024px (rail and spread).

## Elevation & Depth

Paper is flat. Sheets carry no shadow; they separate from the ground by tone (paper on aged ground) and a 1px rule-strong border. Depth appears only where something genuinely floats above the book, and on the one fold line of the open spread.

### Shadow Vocabulary
- **Float** (`box-shadow: 0 12px 32px rgba(92, 34, 52, 0.22)`): the account menu and the ringing banner, the two things that sit over the page.
- **Add Button Lift** (`box-shadow: 0 6px 16px rgba(135, 59, 80, 0.32)`): the central add button in the mobile tab bar only.
- **Fold Crease** (`box-shadow: inset 6px 0 10px -8px rgba(92, 34, 52, 0.25)`): the desktop spread's right page, reading as the binding.
- **Focus Glow** (`box-shadow: 0 0 0 3px rgba(135, 59, 80, 0.22)`): inputs on focus.

### Named Rules
**The Flat Paper Rule.** A sheet never gets a drop shadow. If a page needs to stand out, change the ground or the rule, not the elevation.

## Shapes

Paper is nearly square (4px). Controls are softer (10px) because they are things held, not pages. Index tabs round only their top corners (8px 8px 0 0). Floating leather (menu, ringing banner) uses 14px. Filter chips and the tab-bar icon pill are full pills; the central add button is a 16px-rounded square. Two cut shapes belong to the book: the ribbon, an 18px band with a swallowtail notch cut by clip-path, and the "now" line's round 12px dot. Out-of-month calendar cells are hatched with a faint 45° rule pattern.

## Components

### Buttons
Firm and plain, like a stamp on paper.
- **Shape:** 10px radius, 44px minimum height (40px small), 600 weight at 15px, icon gap 8px.
- **Primary:** ribbon maroon fill, white text; hover pressed wine, press leather maroon; press nudges 1px down.
- **Quiet:** transparent with a rule-strong outline and maroon text; blush wash on hover.
- **Danger:** transparent with danger text and a pale red outline; fills danger red with white text on hover or focus. Always set apart from other actions (pushed to the far end of the row on desktop, its own full-width row on phones) and confirmed before it submits. On phone ledger rows it collapses to a 40px icon with a hidden label.
- **Icon:** 44px square, ink-2, blush wash on hover.
- **On leather:** light (on-cover fill, cover text) and ghost (stitch outline).
- **Focus:** 3px cover-2 outline, 2px offset; on leather the outline turns on-cover.

### Chips
- **Style:** filter chips are 40px pills on loose-leaf paper with a control-line border and ink-2 text at 14px/650.
- **State:** hover shifts border and text to maroon; selected is a solid maroon pill with white text. On phones the row scrolls sideways instead of wrapping.

### Cards / Containers
- **Corner Style:** 4px.
- **Background:** agenda pink paper.
- **Shadow Strategy:** none (see The Flat Paper Rule).
- **Border:** 1px rule-strong.
- **Internal Padding:** 20px, 26px 28px from 640px. Inner divisions are hour rules, not nested cards.

### Inputs / Fields
- **Style:** white field, 1px control-line border, 10px radius, 46px minimum height, 16px text; textarea from 110px, select with an inline maroon caret.
- **Focus:** border turns maroon with a 3px translucent maroon glow; hover border goes margin pink.
- **Error:** danger border plus a danger message with a warning icon under the field.
- **Segments:** radio choices as 44px bordered tiles; checked is solid maroon.

### Navigation
- **Desktop rail:** leather cover, brand at top, "Tulis agenda" as a blush-filled first link, then Hari ini, Kegiatan, Alarm & notifikasi. The current link is a paper-filled tile with leather text.
- **Mobile:** leather top bar; bottom tab bar of five on loose-leaf paper: Hari ini, Kegiatan, a central maroon add button, Alarm, and Profil (with a Google Calendar status dot). Active tab: maroon text with an entry-pink pill behind the icon.
- **Profil (`/profil`):** identity, Google Calendar status pill (green `--ok` #2f7a4f = connected, red `--danger` = not connected, always with the word beside the colour, checked live and cached 10 minutes), device permissions, sign-out. The desktop rail foot shows the same status under the user's name.
- **Open-app dialog (`#welcome`, native `<dialog>`):** first open per user offers Google Calendar once; every app open asks for missing permissions (Notifikasi HP, Suara alarm) until granted or dismissed for the session. Not shown on Profil and Alarm, which hold the same controls.
- **Icons:** Phosphor 2.1.1 regular, inlined as SVG paths, 20px by default (22px in the tab bar).

### Ribbon "Berikutnya"
A maroon ribbon bookmark hangs from the top edge of the day page, 22px in, running past the bottom of its row with a notched tail. Beside it: the next meeting's time large in leather maroon, the countdown in maroon, the title and meta. It marks the next meeting, nothing else.

### Week Index Tabs
Seven date tabs on the page's top edge. Unselected tabs sit 5px lower in the back-tab shade; hover lifts them 3px. The selected tab takes the page's own paper and drops its bottom border so it opens into the page. Today is marked in maroon; a meeting count sits under the date.

### Day Page and Entries
Hour rows ruled in hour-rule pink with the hour in the margin. A meeting is an entry-pink block on its hour line (10px radius, 44px minimum), time in leather maroon. A completed meeting becomes a dashed rule-strong outline with its title struck through. The "now" line is a 2px maroon rule with a dot and a small time flag.

### Month Page
A visible 7-column cell grid ruled in hour-rule pink. Today is circled in maroon; the selected day is filled maroon with white figures; days outside the month are hatched.

### Ringing Banner
The alarm, on every app page: a leather banner fixed at the top (up to 560px), bell tile left, title and message, then "Matikan" (light) and "Tunda" (ghost) at equal width. It drops in once, and its bell swings on a 1.2s loop for as long as it rings; focus moves to the stop button when it appears.

## Do's and Don'ts

### Do:
- **Do** lay every page on agenda pink paper over the aged ground with a 1px rule-strong border and 4px corners.
- **Do** set every time, date and count in tabular figures.
- **Do** use the ribbon only for the next meeting and the index tabs only for days.
- **Do** keep the bell swing as the only repeating motion, and only while an alarm rings; honour `prefers-reduced-motion` (all transitions and animations collapse).
- **Do** border every input, select, segment and chip with control-line (#a8707f) for 3:1 non-text contrast.
- **Do** isolate delete from the other actions and confirm it.
- **Do** keep touch targets at 44px or more and thumb actions in the bottom tab bar on phones.
- **Do** write all copy in Indonesian, without em dashes.

### Don't:
- **Don't** give a sheet a drop shadow or float white cards on the ground.
- **Don't** add a dark theme; the book is read in daytime office light.
- **Don't** replace maroon #873b50 or pink #fff5f6.
- **Don't** add a second typeface or a web font without a deliberate system change (see open items).
- **Don't** add looping or ambient animation beyond the ringing bell.
- **Don't** use rule or rule-strong as the only border of an interactive control.

### Open items (not yet decided)
- A self-hosted numeral face for times and dates.
- A month thumb-index on the page edge.
