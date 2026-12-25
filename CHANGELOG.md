# Changelog

## 0.1.1 - 2026-12-25

This changes by itself with the update:

- **Events that wait are no failed task each minute.** While My Beast took no events - it was away, the secret was
  wrong, or the plan had ended -, the scheduler's `audit:ship` ended with an error every minute, and Laravel reported
  each as an exception: up to 1,440 a day in your log and your error tracker, with a warning beside each. Nothing is
  lost meanwhile: the events wait in your outbox, and the next minute tries again. Now the scheduler's run
  (`audit:ship --scheduled`) ends well. The log says that events wait when it begins, when the reason changes and once
  an hour; once an event has waited for an hour, your app's error handling hears of it instead, once an hour: an
  `EventsWait` that says how many wait, since when and why.
  - Whoever watches that run's exit code hears of it by that exception now. Run by hand, `audit:ship` ends with exit
    code 1 as before.
  - If you put `audit:ship` on your schedule yourself (`ship.schedule` is `false`), add `--scheduled` to your line.
- **A killed run holds its place for ten minutes, not for a day.** After a run was killed (out of memory, a reboot),
  Laravel's scheduler left `audit:ship` out for 24 hours. Nothing was sent meanwhile, and nothing said so.

## 0.1.0 - 2026-11-01

The first release.
