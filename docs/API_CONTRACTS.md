# API Contracts & Extension Boundaries — Argal Corporate Website

All API endpoints return consistent JSON envelopes via `Argal\ApiResponse` with `Content-Type: application/json; charset=UTF-8` and `X-Content-Type-Options: nosniff`.

### Standard Response Envelopes
```json
// Success
{ "ok": true, "message": "OK", "data": {} }

// Error
{ "ok": false, "error": "Human-readable error", "details": { "field": "Reason" } }
```

---

## 1. Public Endpoints

| Method | Endpoint | Purpose | Auth / Protections |
|---|---|---|---|
| `POST` | `/api/submit_form.php` | Submit any of the 8 enquiry/registration/career forms (with optional PDF/DOC/DOCX ≤ 5 MB) | CSRF token, math spam challenge, `Validator::validateEnquiry()`, `Validator::validateUpload()` (extension + size + `finfo` MIME) |
| `GET` | `/api/v1/pages/{slug}` *(planned)* | Fetch published page + ordered sections (`?locale=en`) | Public (`status = 'published'` only) |
| `GET` | `/api/v1/projects` *(planned)* | Filterable published projects (`?status=proposed&category=solar`) | Public |
| `GET` | `/api/v1/search?q=...` *(planned)* | Weighted search across published pages, projects, jobs, news, tenders | Public, rate-limited |
| `GET` | `/api/v1/jobs` *(planned)* | Active published job openings | Public |

---

## 2. Protected Admin CMS Endpoints (`/api/v1/admin/*` — To Build in Milestone 3)

Require authenticated PHP session (`$_SESSION['auth_user']`), CSRF header/token on mutations, and RBAC permission check (`Argal\Auth::userCan()`).

| Method | Endpoint | Required Permission | Audit Logged |
|---|---|---|---|
| `POST` | `/api/v1/admin/auth/login` | Public (rate-limited: 5 attempts / 15 min) | Yes (`auth.login`) |
| `POST` | `/api/v1/admin/auth/logout` | Authenticated | Yes (`auth.logout`) |
| `GET/POST/PUT/DELETE` | `/api/v1/admin/pages` | `content.read` / `create` / `edit` / `super_admin` | Yes + revision snapshot |
| `POST` | `/api/v1/admin/workflow/transition` | `content.submit_review` / `approve` / `publish` | Yes (`workflow.transition`) |
| `GET/POST/PUT/DELETE` | `/api/v1/admin/projects` | `content.*` | Yes + revision snapshot |
| `GET/POST/PUT/DELETE` | `/api/v1/admin/tenders` | `content.*` | Yes |
| `GET/POST/PUT/DELETE` | `/api/v1/admin/jobs` | `jobs.manage` | Yes |
| `GET/PATCH` | `/api/v1/admin/applications` | `applications.manage` | Yes |
| `GET/PATCH` | `/api/v1/admin/enquiries` | `enquiries.read` / `super_admin` | Yes |
| `GET` | `/api/v1/admin/files/{media_id}/download` | Role-gated (`private` resumes/docs only) | Yes (`media.download`) |
| `GET` | `/api/v1/admin/audit-logs` | `audit.read` | Read-only |

---

## 3. Future-Ready Extension Boundaries (Inactive in Initial Release)

Reserved in `integration_endpoints` (`is_enabled = 0` by default) and `roles` — **no fake portals or simulated integrations are built now**:

| Extension Key | Intended Future Module | Boundary / Contract |
|---|---|---|
| `investor_portal` | Secure Investor Login & Data Room | Reserved role `investor_portal_user`; scoped to `investor_enquiries` + private `media_assets` |
| `vendor_portal` | Vendor/Contractor Self-Service Portal | Reserved role `vendor_portal_user`; scoped to `partners_vendors` + `tenders` |
| `crm_adapter` | CRM Lead Sync Webhook | Triggered on `enquiries` / `investor_enquiries` insert via `form_routing_rules.webhook_target_key` |
| `erp_adapter` | ERP Project & Procurement Sync | Sync contract on `projects`, `project_milestones`, `partners_vendors` |
| `ai_copilot` | AI Business/Project Assistant | Read-only RAG/API boundary over published CMS + authorized project records |
| `analytics_export` | Project Analytics & Reporting | Export boundary for `projects`, `project_milestones`, `enquiries` |
| `dms_verification` | Online Document Review & Verification | Extends `media_assets.verification_status` + `audit_logs` |
