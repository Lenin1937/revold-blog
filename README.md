<p align="center">
  <img src="assets/logo/logo-horizontal-800.png" alt="REVOLD Blog" width="420" />
</p>

# REVOLD Blog

**Public engineering showcase** for [blog.revold.us](https://blog.revold.us/) — a WordPress news/editorial site covering finance, coding, immigration, and future tech.

This repository publishes **safe, reusable product work**: must-use plugins, feed distribution notes, and brand assets. It deliberately **excludes** credentials, private infrastructure, logs, and anything that could help compromise the live site.

| | |
|---|---|
| **Site** | https://blog.revold.us/ |
| **Main RSS** | https://blog.revold.us/feed/ |
| **Google News feed** | https://blog.revold.us/feed/gn/ |
| **OPML** | [`opml/revold-blog-public.opml`](opml/revold-blog-public.opml) |
| **Org** | [AIR RISE INC](https://airriseinc.com/) · REVOLD network |

## Product

REVOLD Blog is an English-first editorial publication with:

- Category and Google News–oriented RSS/Atom feeds  
- Schema.org Article / NewsArticle hygiene (single graph, coherent dates)  
- WebSub (PubSubHubbub) hub links + publish pings for near-real-time aggregator updates  
- Feed discoverability fixes (`index,follow` on content feeds; comment feeds stay noindex)  
- Soft authorship URL redirects and Internal Link Juicer disabled on the public frontend  
- Reciprocal directory consent link for iHeartRSS  

## What’s in this repo

```text
assets/logo/     Brand marks (square + horizontal)
mu-plugins/      WordPress must-use plugins (sanitized, no secrets)
opml/            Public feed subscription bundle
docs/            Architecture & RSS distribution notes
```

### Must-use plugins

| File | Purpose |
|------|---------|
| `04-exclude-commercial-board-from-gn-feed.php` | Keep commercial board out of GN channels |
| `48-revold-restore-wp-robots.php` | Restore core `robots.txt` when another plugin hijacks it |
| `50-revold-feed-disable-ilj.php` | Disable auto keyword linking on public HTML/feeds |
| `51-revold-schema-dedupe.php` | One Article/NewsArticle node; date alignment |
| `55-revold-feed-allow-index.php` | Allow indexing of content feeds for News discovery |
| `56-revold-websub-hub.php` | WebSub hub `<atom:link>` + publish ping |
| `57-revold-iheartrss-badge.php` | Homepage link-back for iHeartRSS listing |
| `58-revold-gn-discovery-magnet.php` | Google News auto-discovery: site name, favicon, NewsArticle enrich |
| `59-revold-gn-magnet-hardening.php` | Organization sameAs + homepage news discovery links |

Copy into `wp-content/mu-plugins/` on a WordPress install that already uses Yoast (or equivalent) for primary SEO.

## Quick subscribe

- [Feedly](https://feedly.com/i/subscription/feed/https%3A%2F%2Fblog.revold.us%2Ffeed%2F)  
- [Inoreader](https://www.inoreader.com/feed/https://blog.revold.us/feed/)  
- [NewsBlur](https://newsblur.com/?url=https%3A%2F%2Fblog.revold.us%2Ffeed%2F)  
- Listed on [RSSAmp](https://rssamp.com/blog-revold-us-2) · [iHeartRSS OPML](https://iheartrss.com/subscriptions.opml)

## Security

See [`SECURITY.md`](SECURITY.md). Report issues to `alert@revold.us`.

## License

Code in `mu-plugins/` is released under the [MIT License](LICENSE).  
Brand assets in `assets/logo/` remain © AIR RISE INC / REVOLD — use for attribution and news listing only; do not rebrand as your own product.
