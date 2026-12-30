# Deliverable E — Hosting, Domain & 5 Business Email Specifications

> **Current Status:** `pending_provider_configuration` — Do **not** claim domain registration, mailbox creation, SSL, or DNS records are complete until verified inside company-controlled provider accounts.

## 1. Domain Ownership & Registrar Access
- **Preferred Domain:** `argalrenewableenergy.com`
- **Registered Legal Owner:** Argal Renewable Energy & Infrastructure Development Pvt. Ltd. *(company-controlled registrar account, full EPP/transfer code & DNS control retained by client)*
- **Annual Renewal Charge:** `[TBD — confirm with chosen registrar]`
- **Transfer / Migration Rights:** Unlocked upon request; full ownership stays with the company.

## 2. Hosting & SSL Specifications (1-Year Term)
| Parameter | Recommended Minimum | Proposed Provider / Plan |
|---|---|---|
| Environment | PHP `8.2+`, MariaDB `10.4+` / MySQL `8.0+`, Apache `mod_rewrite` | `[TBD by VivekTech]` |
| Storage | `20 GB+` NVMe/SSD (for media, PDFs, private uploads & DB) | `[TBD]` |
| Bandwidth | `Unmetered` / `100 GB+ / month` | `[TBD]` |
| SSL / HTTPS | Let's Encrypt or paid TLS auto-renewing certificate | `[Included / TBD]` |
| Backups | Daily automated DB + weekly/daily file backups (`30-day` retention) | `[TBD — verify restore test]` |
| 1-Year Cost / Renewal | `[TBD]` | `[TBD]` |

## 3. Five Official Business Email Accounts
| # | Suggested Mailbox | Primary Routing | Storage / Quota | Annual Renewal |
|---:|---|---|---|---|
| 1 | `info@argalrenewableenergy.com` | `general_corporate` | `[TBD — e.g., 30 GB / 50 GB]` | `[TBD]` |
| 2 | `projects@argalrenewableenergy.com` | `project_epc`, `government_psu` | `[TBD]` | `[TBD]` |
| 3 | `investors@argalrenewableenergy.com` | `investor_funding` | `[TBD]` | `[TBD]` |
| 4 | `procurement@argalrenewableenergy.com` | `vendor_contractor`, `technology_partner` | `[TBD]` | `[TBD]` |
| 5 | `careers@argalrenewableenergy.com` | `careers_recruitment` | `[TBD]` | `[TBD]` |

## 4. Email Authentication DNS Checklist (Provider-Dependent)
- [ ] **MX Records** (per selected provider: Google Workspace / Microsoft 365 / Zoho Mail)
- [ ] **SPF (`TXT` on `@`)**: `v=spf1 include:<provider-spf> ~all`
- [ ] **DKIM (`TXT`/`CNAME`)**: provider-generated selector key
- [ ] **DMARC (`TXT` on `_dmarc`)**: `v=DMARC1; p=none; rua=mailto:info@argalrenewableenergy.com` → tighten to `p=quarantine` / `p=reject` after verifying delivery
- [ ] **Migration Plan:** Forward/migrate needed emails from `argalrenewableenergy@gmail.com` and update `.env` SMTP settings & CMS `form_routing_rules`.
