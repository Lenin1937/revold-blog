# Google News magnet (post–Publisher Center RSS)

Source of truth: [Google News transitions to automatically-generated publication pages](https://support.google.com/news/publisher-center/answer/15898024) (updated Mar 2025).

## What Google changed

- Publication pages in Google News are **auto-generated**.
- Google News **no longer uses RSS / web locations submitted in Publisher Center**.
- Eligibility is unchanged: content that follows Google News policies is **automatically considered**.
- Ranking signals called out by Google: **relevance, prominence, authoritativeness, freshness, location, language**.
- Branding in News follows Search: **favicon** + **site name** (not PC logo tiles).

RSS directories, WebSub, and OPML still help *other* readers — they are **not** the Google News magnet anymore.

## What actually attracts the algorithm

| Lever | How we run it |
|-------|----------------|
| Freshness | Publish timely **News** / **Tracker** pieces inside the 48h window; they enter `/gn_sitemap.xml/` + `/feed/gn/` |
| NewsArticle | Editorial type `news` or `tracker` → schema `NewsArticle` (guides stay `explainer` → `Article`) |
| Authoritativeness | Visible byline **Roman Kravchina**, indexable [About the Author](https://blog.revold.us/about-this-author/), Organization/publisher consistent as **Revold Blog** |
| Site name | Homepage `WebSite.name` = `Revold Blog` (+ alternates) via MU-58 |
| Favicon | Stable same-host 192×192 PNG preferred in `<head>` via MU-58 |
| Crawl | `robots.txt` advertises `gn_sitemap.xml/`; feeds `index,follow` (MU-55) |
| Push | WebSub on publish (MU-56); IndexNow plugin; Google sitemap ping for news types (MU-58) |

## Editorial rule (non-negotiable)

- **Breaking / dated reporting** → Editorial Type = `News` (or `Tracker` for living stories).
- **Evergreen “What is…” guides** → `Explainer` / `Tutorial` / `Analysis` — good for Search, weak as a News magnet if overused in the news sitemap.
- Do **not** relabel guides as `News` just to force NewsArticle — that fights Google’s quality systems.

## Status (as of December 16, 2026)

In place:

- MU-58 discovery magnet (site name, favicon, NewsArticle enrich)
- MU-59 org sameAs + homepage news `<link rel="related">`
- `/gn_sitemap.xml/` and `/feed/gn/` now accept **only `news` + `tracker`** (explainers removed from the News magnet)
- News articles published on that date:
  - [OCC Charter Tracker Delta: Robinhood…](https://blog.revold.us/occ-charter-tracker-delta-robinhood-national-trust-bank-pending/)
  - [After the December FOMC…](https://blog.revold.us/after-december-fomc-january-2027-meeting-dates-fed-calendar/)

Cadence rule remains: keep adding real `news` inside the 48h window.

## Operator checklist (each news day)

1. Write a timely story with a clear dateline / event hook.  
2. Set Editorial Type = **News**.  
3. Confirm it appears in `https://blog.revold.us/gn_sitemap.xml/` within minutes.  
4. Confirm article JSON-LD `@type` = `NewsArticle`.  
5. In Search Console: URL Inspection → Request indexing on the URL + homepage (when branding changes).  
6. Keep publishing rhythm (Google cites freshness explicitly).

## MU plugins involved (included in this repository)

- `35` editorial type · `51` schema dedupe
- `55` feed allow-index · `56` WebSub · `58` discovery magnet (site name, favicon, NewsArticle enrich, sitemap ping) · `59` organization links and homepage news hints
