# Domain, DNS & 5 Business Email Accounts Checklist

> **Status:** `pending_provider_configuration`  
> Domain registration, mailbox creation, MX, SPF, DKIM, and DMARC have **NOT** been executed or verified yet.

## Preferred Domain
- `argalrenewableenergy.com`

## Suggested 5 Official Mailboxes (Confirm Final Names With Client)
1. `info@argalrenewableenergy.com` — General corporate & client enquiries
2. `projects@argalrenewableenergy.com` — Projects, EPC bids & tenders
3. `investors@argalrenewableenergy.com` — Investor relations & financing
4. `procurement@argalrenewableenergy.com` — Vendors, suppliers & contractors
5. `careers@argalrenewableenergy.com` — Recruitment & job applications

## Confirm With Chosen Provider (Google Workspace / Microsoft 365 / Zoho)
- [ ] Per-mailbox storage quota, archive/retention policy
- [ ] Annual/monthly renewal pricing & auto-renewal owner
- [ ] Admin 2FA/MFA & recovery contacts
- [ ] Alias/forwarding plan from `argalrenewableenergy@gmail.com`

## DNS Records Checklist
- [ ] **MX records** pointing to provider mail servers
- [ ] **SPF (`TXT` on `@`)**: `v=spf1 include:<provider-spf> ~all`
- [ ] **DKIM (`TXT`/`CNAME`)**: unique provider-generated selector
- [ ] **DMARC (`TXT` on `_dmarc`)**: start `p=none; rua=mailto:info@argalrenewableenergy.com`, then tighten after delivery verification
- [ ] Update `.env` SMTP settings & CMS `form_routing_rules` and test send/receive before cutover
