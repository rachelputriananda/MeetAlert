---
version: 1
slug: "resources-views-dashboard-blade-php"
primary_target: "resources/views/dashboard.blade.php"
related_targets: ["resources/views/login.blade.php","resources/views/register.blade.php","resources/views/meetings/index.blade.php","resources/views/meetings/create.blade.php","resources/views/meetings/edit.blade.php","resources/views/meetings/show.blade.php","resources/views/notifications/index.blade.php","public/offline.html"]
---

# Surface brief: MeetAlert app (all pages)

Scope: login, register, dashboard (Hari ini + kalender), meetings index/create/edit/show, notifications, offline. Mode: Operate.
Audience: internal office staff, phone (installed PWA) and laptop equally. Job: add a meeting fast, see what is next, stop or snooze a ringing alarm in one tap.
Constraints: Indonesian copy; brand maroon #873b50 + light pink #fff5f6 and the calendar-bell logo stay; Blade views with inline/static CSS, no build step; all existing JS behaviour (alarm polling, push subscribe, Google sync, .ics export) preserved.

## Direction contract

THESIS: The office agenda book. Each day is one ruled page with hours in the left margin and meetings written on their line; refuses the category default of floating white cards on a tinted background.
OWN-WORLD: Pink paper ground #fff5f6 with faint pink hour rules and one maroon margin rule; maroon leather cover (#5c2234 to #873b50) as the app frame (desktop rail, mobile top bar); maroon ribbon bookmark marks "now"; date index tabs on the page edge; ink #2b1d22; tabular figures everywhere a time appears; one system sans.
STORY: Open the book, see today's page and the next meeting at the ribbon, write a new entry, get rung when it is time, stop or snooze it.
FIRST VIEWPORT: Dashboard. Desktop: maroon cover rail left (logo, nav, Tulis agenda). Page: date heading plus week tab strip, a "Berikutnya" line at the ribbon (time large, title, countdown), the ruled day page spanning the day's entries and the current hour, entries at their hour, month grid on the right page. Mobile: cover bar on top, week tabs, ribbon line, ruled day page, bottom tab bar with central add.
FORM: Buku Agenda Kantor, list position 1 (picked by user over assigned 6), seed key 2b066ca0. Raises kept: visible cell grid for month, isolated delete.
FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
