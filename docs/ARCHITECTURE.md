# Architecture (public overview)

```text
Readers / News aggregators
        │
        ▼
  HTTPS  blog.revold.us
        │
        ├─ HTML (Astra theme + Yoast SEO)
        ├─ /feed/  /feed/gn/  category feeds
        ├─ news sitemap (GN Publisher)
        └─ /.well-known/*  (agent discovery; auth required for mutating MCP)
        │
        ▼
  WordPress  (MU plugins in this repo)
        │
        ├─ Schema graph dedupe (Yoast owns JSON-LD)
        ├─ Feed indexability + WebSub hub ping
        ├─ Commercial content excluded from GN channels
        └─ Secrets loaded from private files outside the web root (not in git)
```

## Design choices

1. **One SEO stack** — Yoast for schema/meta; competing schema printers disabled via MU plugins.  
2. **News-ready feeds** — content feeds advertise `index,follow`; comment feeds stay noindex.  
3. **Push, don’t only pull** — WebSub hub link + non-blocking publish ping to Google’s public hub.  
4. **Editorial vs commercial** — Commercial Board stays out of Google News channels.  
5. **No secrets in code** — API material lives in private filesystem paths with restricted modes; this repo never ships them.

## Related public surface

| Resource | URL |
|----------|-----|
| Homepage | https://blog.revold.us/ |
| RSS | https://blog.revold.us/feed/ |
| GN feed | https://blog.revold.us/feed/gn/ |
| RSSAmp listing | https://rssamp.com/blog-revold-us-2 |
