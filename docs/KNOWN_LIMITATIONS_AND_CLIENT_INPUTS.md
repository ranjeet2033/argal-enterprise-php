# Known Limitations & Required Client Inputs

## Required Client Inputs Before Public Launch
1. **Verified Corporate Details:** CIN, incorporation date, registered office address, official phone number(s), optional WhatsApp number, social media URLs.
2. **Executive & Board Content:** Approved CMD message, Board/Leadership bios & verified headshots.
3. **Logo & Media:** Official vector logo (`.svg` / transparent `.png` light & dark), favicon, OG share image (`1200×630`), and additional licensed vertical/project photos beyond the 5 existing JPGs.
4. **Projects & Credentials:** Confirmation of `Proposed 250 MW Solar` wording/details; any verified completed/ongoing projects, ISO certificates, or PSU empanelments.
5. **Legal Copy:** Counsel-approved Privacy Policy, Terms & Conditions, Disclaimer, and Cookie Policy.
6. **Domain & Email:** Registrar access for `argalrenewableenergy.com`, chosen email provider, credentials for 5 mailboxes, SMTP credentials for `.env`.
7. **Approved Translations:** Human review of Hindi UI copy and full Hindi page body translations (plus AR/FR/SW only if approved later).
8. **Resources & Careers:** Real brochure/profile/presentation PDFs and any verified job openings.

## Known Technical Limitations (Local Dev Phase)
- Tailwind CSS still loads from `cdn.tailwindcss.com` (recommended to compile locally before strict CSP rollout).
- PHPMailer is not yet installed/configured (requires SMTP credentials from provider).
- Automated daily off-site backups & HTTPS/HSTS are documented but require a live production host.
- All 70 seeded CMS pages remain in `draft` status awaiting client review/approval.
