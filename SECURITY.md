# Security policy

Publication background: [ABOUT.md](ABOUT.md) · official links: [BACKLINKS.md](BACKLINKS.md) · live site: https://blog.revold.us/

## Reporting a Vulnerability

Email **alert@revold.us** with a clear description and steps to reproduce. Do not open public issues for active exploitation paths against blog.revold.us.

## What this repository intentionally omits

This public tree is a **sanitized engineering showcase**. The following are **never** published here:

- API keys, Application Passwords, OAuth tokens, GIAPI / Search Console credentials  
- Database dumps, `wp-config.php`, `.env`, secret JSON under private paths  
- SSH keys, VPN/proxy credentials, hosting panel passwords  
- Private/LAN IPs, firewall rules, nginx full configs with upstream secrets  
- Raw WordPress / PHP error logs, analytics export dumps, PII  
- Cloudflare / DNS zone API tokens, payment profiles, Publisher Center session data  
- Exploit PoCs aimed at the live site or third-party stacks we run  

Operational scripts that talk to internal hosts stay in a private workspace.

## Safe to discuss publicly

- High-level architecture (WordPress + Yoast + MU plugins + WebSub)  
- Public feed URLs and OPML  
- Plugin source that contains no credentials (as in `mu-plugins/`)  
- Public directory listings (RSSAmp, iHeartRSS, etc.)

## Hardening notes (operators)

1. Prefer secrets on disk with least privilege for the PHP-FPM user — never in the git tree.  
2. Rotate any credential that ever appeared in chat logs, screenshots, or shared folders.  
3. Keep MCP / Application Passwords out of `llms.txt` and public pages.  
4. Treat feed submitter accounts as separate from production admin.
