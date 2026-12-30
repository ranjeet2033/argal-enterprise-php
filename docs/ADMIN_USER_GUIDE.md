# Admin CMS User Guide — Argal Corporate Website

## 1. First-Time Super Admin Setup (CLI Only)
No default credentials exist in the codebase. Create your first Super Admin via terminal:
```powershell
& "C:\xampp\php\php.exe" database/create_super_admin.php admin@example.com "YourStrongPassword123!" "Argal Super Admin"
```
Then sign in at `/admin/login`.

## 2. Admin Roles (RBAC)
| Role | Access |
|---|---|
| `Super Admin` | Full control, users/roles, settings, publish, restore revisions |
| `Administrator` | Content, media, projects, news, resources, tenders, menus, SEO, translations |
| `Editor` | Create/edit drafts & submit for review (cannot publish directly) |
| `Publisher / Approver` | Review, approve, publish, unpublish, schedule |
| `Enquiry Manager` | View, filter, assign, update, and export enquiries |
| `HR Manager` | Manage job openings & applications (protected resume downloads) |
| `Vendor / Partner Manager` | Review vendor, supplier, contractor & partner submissions |

## 3. Core Modules (`/admin/*`)
- **`/admin/dashboard`**: Live database counts for pages, drafts, projects by status, enquiries, jobs, media & recent activity.
- **`/admin/pages`**: Edit all 70 pages, structured section blocks, SEO fields, schedule timestamp, workflow transitions (`draft -> in_review -> approved -> published -> archived`), duplicate, and restore revisions.
- **`/admin/projects`**: Filter & manage projects. Moving a project into **Ongoing / Completed / Awarded** requires explicit documentary-evidence confirmation.
- **`/admin/media`**: Upload public images or private documents (resumes/PDFs stored securely outside web root).
- **`/admin/enquiries`**, **`/admin/investors`**, **`/admin/partners`**, **`/admin/vendors`**, **`/admin/applications`**: Filter by form type, status, date, keyword; internal notes; permission-gated CSV export; protected resume downloads.
- **`/admin/translations`**: Edit EN/HI keys and spot `MISSING HI` items.
- **`/admin/seo`**, **`/admin/settings`**, **`/admin/users-roles`**, **`/admin/audit-logs`**.
