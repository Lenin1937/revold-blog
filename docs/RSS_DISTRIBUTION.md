# Public RSS distribution (no registration where possible)

Feeds:

- https://blog.revold.us/feed/
- https://blog.revold.us/feed/gn/
- https://blog.revold.us/category/finance/feed/
- https://blog.revold.us/category/us-immigration-project/feed/gn
- https://blog.revold.us/category/developing-programming/feed/

## Completed without signup

1. **WebSub / PubSubHubbub** — hub `https://pubsubhubbub.appspot.com/` (HTTP 204 on publish). MU plugin `56-revold-websub-hub.php`.  
2. **Ping-o-Matic** — blog + RSS pinged.  
3. **OPML** — `opml/revold-blog-public.opml`.  
4. **RSSAmp** — feeds crawled and listed (e.g. https://rssamp.com/blog-revold-us-2).  
5. **iHeartRSS** — listed in public OPML after homepage link-back (`57-revold-iheartrss-badge.php`).  
6. **indieblog.page** / **blogosphere.app** — submitted for manual review.  

## Reader deep-links

- Feedly / Inoreader / NewsBlur — see [README](../README.md).
- Official publication: https://blog.revold.us/
- About Us: [ABOUT.md](../ABOUT.md)
- Official backlinks: [BACKLINKS.md](../BACKLINKS.md)

## Known limits

| Target | Note |
|--------|------|
| rssfriends.com | Public API is **read-only**; listing needs a magic-link account |
| rss.mobi | Discover works; publish may rate-limit or 500 — retry later |
| ooh.directory / minifeed | Captcha / Turnstile blocks automation |
| feedbagel.com | Paid listing |
| Several modern dirs | Require publisher accounts + ownership proof |

## Directory research list

See [`RSS_50_SERVICES.md`](RSS_50_SERVICES.md) for a curated set of up to 50 distribution targets (A/B/C priority).
