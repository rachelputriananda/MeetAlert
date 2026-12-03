# Product

<!-- impeccable:product-schema 1 -->

## Platform

web (Laravel Blade, installable PWA)

## Users
Office staff (internal Zafi team) who each keep their own meeting and activity schedule. They open MeetAlert on
phones (installed PWA) and laptops about equally, usually to add a meeting quickly, check what is coming up, or
silence/snooze an alarm that is ringing.

## Product Purpose
MeetAlert makes sure nobody misses a meeting: record a meeting once, get a push notification and an audible alarm at
the chosen time before it starts. Success = the alarm reaches the person and they can act on it in one tap.

## Operating Context
- Personal schedule per account (meetings are filtered by `created_by`); no sharing between users.
- Reminders are processed every minute (`meetings:send-reminders`) and delivered through Web Push; open pages also
  poll `/notifications/check-alarm` every 3 seconds and play `/alarm2.mp3`.
- Alarms can be stopped ("matikan") or snoozed ("tunda").
- Optional Google Calendar sync per user; "Ekspor ke kalender HP" downloads an .ics file.

## Capabilities and Constraints
- Pages: login (`/`), register, dashboard calendar (`/dashboard`), meeting list/create/edit/detail (`/meetings`),
  notifications & alarm sound settings (`/notifications`), offline page (`/offline.html`).
- Meeting fields: title, agenda (optional), date, start time, repeat (sekali/harian/mingguan), reminder before
  (0, 10, 60, 1440, 2880 minutes), status (completed via "tandai selesai").
- All UI copy is Indonesian. Views are standalone Blade files with inline CSS (no build step, no Vite assets).
- iOS push only works after "Add to Home Screen" (iOS 16.4+).

## Brand Commitments
- Name: MeetAlert. Logo: calendar + bell app icon (`public/icons/icon-512.png`).
- Colour: maroon `#873b50` with light pink (`#fff5f6`) must stay (owner, 2026-12-03). Everything else is open.

## Evidence on Hand
No testimonials, customers, or metrics. Do not invent any.

## Product Principles
1. The alarm is the product: ringing state, stop and snooze must be unmistakable and reachable in one tap.
2. Next meeting first: what is coming up beats everything else on every screen.
3. Same quality on phone and laptop; thumb-reachable actions on phone.
4. Fast to enter: adding a meeting should take seconds.
