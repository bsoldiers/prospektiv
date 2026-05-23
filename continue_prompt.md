Viewed robots.txt:1-12

**Prompt to give the next AI agent (so the work stays “in‑sync”)**

---

### 1️⃣ Project Overview
- **Name / repo path:** `/Applications/XAMPP/xamppfiles/htdocs/prospektiv`
- **Purpose:** SEO‑friendly news‑publisher web app (native PHP 8.x, MySQL, MVC).  
- **Current status:** All 7 development phases are **finished** and the MVP is ready for production testing.  
- **Key features already implemented**
  - Clean URL routing (`/artikel/{slug}`, `/api/articles`, etc.).
  - Authentication with two roles **super_admin** and **editor**.
  - Full CMS for Articles, Categories, Sections, Sources, Global Settings, Users.
  - Image uploader for article *featured_image* (stores files under `public/img/uploads/` with proper write permissions).
  - Infinite‑scroll on the homepage (IntersectionObserver + `/api/articles` endpoint).
  - SEO & performance optimisations (meta tags, Open‑Graph, canonical URLs, JSON‑LD schema, lazy‑load images, DB indexes, gzip, caching, robots.txt, dynamic sitemap).

### 2️⃣ Important Files & Their Current Content
| Path | Purpose | Notes |
|------|----------|-------|
| `app/controllers/Articles.php` | Article CRUD + image upload (`uploadImage()` uses absolute path `__DIR__.'/../../public/img/uploads/'`). |
| `app/controllers/Settings.php` | Global settings editor (support title/button + **About Us** field). |
| `app/controllers/Users.php` | **Super admin‑only** user management (add, list, delete). |
| `app/controllers/Sitemap.php` | Generates XML sitemap of all published articles (`/sitemap`). |
| `app/models/User_model.php` | `getAllUsers()`, `addUser()`, `deleteUser()`. |
| `app/views/front/read.php` | Article view with **SEO meta**, **canonical tag**, **JSON‑LD**, dynamic background image (`$bg_src`). |
| `app/views/front/index.php` | Homepage list + notification content driven by `$data['settings']['about_us_text']`. |
| `public/robots.txt` | Crawl rules + sitemap URL (see lines 1‑12). |
| `last_progress.md` | **Log of every phase** (Phase 1‑7 completed) + key decisions, credentials, folder‑permissions fix. **Essential** for any future AI to load first. |
| `prd.md` | Original product‑requirements document (keep for reference). |

### 3️⃣ What Has Already Been Done (so the next AI can skip it)
- **Phase 1‑5**: Core, Auth, CMS, Frontend render, Global Settings, User management.  
- **Phase 6**: Infinite scroll (API + JS).  
- **Phase 7**: Full SEO stack (meta, OG, canonical, Schema.org, robots, sitemap, DB indexes).  
- **Permissions**: `chmod 777 public/img/uploads/` (already applied).  
- **Roles**: `super_admin` can see *Settings* and *Users* menus; `editor` sees only article‑related menus.  
- **Image handling**: Upload works; featured image used in headline (`read.php` header) and article page background.

### 4️⃣ What You May Want to Do Next (optional extensions)

| Area | Possible next steps | Why it may be useful |
|------|---------------------|----------------------

[ignoring loop detection]

**Prompt for the next AI agent (to continue the Prospektiv project without losing context)**  

---

### 1️⃣ Project Snapshot
- **Repository root:** `/Applications/XAMPP/xamppfiles/htdocs/prospektiv`
- **Tech stack:** Native PHP 8.x, MySQL, MVC pattern, no external framework.
- **Current status:** All 7 development phases are **completed**; the MVP is SEO‑friendly, image upload works, infinite scroll is functional, and role‑based menus are in place.  

### 2️⃣ Key Files & Their Roles
| Path | Description |
|------|-------------|
| `app/controllers/Articles.php` | CRUD for articles, includes `uploadImage()` that saves uploaded featured images to `public/img/uploads/` (absolute path already fixed). |
| `app/controllers/Settings.php` | Handles global settings, now includes “About Us” text for homepage notification. |
| `app/controllers/Users.php` | **Super‑admin only** page to list, add, and delete users (role = `super_admin` / `editor`). |
| `app/controllers/Sitemap.php` | Generates a dynamic XML sitemap of published articles (`/sitemap`). |
| `app/models/User_model.php` | Methods: `getAllUsers()`, `addUser($data)`, `deleteUser($id)`. |
| `app/views/front/read.php` | Article view with full SEO meta tags, canonical URL, JSON‑LD schema, dynamic background image (`featured_image`). |
| `app/views/front/index.php` | Homepage list + notification content driven by `$data['settings']['about_us_text']`. |
| `public/robots.txt` | Crawl rules, disallow admin paths, point to sitemap (`http://localhost/prospektiv/public/sitemap`). |
| `last_progress.md` | **Chronological log** of all phases, decisions, credentials, and fixes (must be loaded first by any new AI). |
| `prd.md` | Original product‑requirements document for reference. |

### 3️⃣ What Has Already Been Implemented (so the new AI can skip them)
- **Phases 1‑5:** Core MVC, authentication, article/category/section/source management, global settings UI, user management UI, image upload, role‑based sidebar menus.
- **Phase 6:** Infinite‑scroll on homepage via `/api/articles` and IntersectionObserver JS.
- **Phase 7:** SEO package – meta description, Open Graph, canonical links, JSON‑LD, robots.txt, dynamic sitemap, DB indexes (`idx_status_created`, `idx_category`), lazy‑loaded images, performance‑ready CSS.
- **Permissions:** `chmod 777 public/img/uploads/` applied so uploads succeed.
- **Roles:** `super_admin` sees Settings & Users menus; `editor` sees only article‑related menus.

### 4️⃣ How to Continue (optional next steps)
| Area | Suggested Enhancements |
|------|------------------------|
| **Testing / CI** | Add PHPUnit tests for Controllers/Models, functional tests for upload & API. |
| **Security Hardening** | Implement CSRF tokens on forms, rate‑limit login, enforce HTTPS, Content‑Security‑Policy header. |
| **Performance** | Enable HTTP/2, add server‑side caching (e.g., Redis or file cache for article listings), configure gzip/deflate in `.htaccess`. |
| **Internationalisation** | Add language files, allow article translations. |
| **Analytics** | Integrate Google Analytics / Matomo via a configurable setting in `global_settings`. |
| **Dashboard UI** | Polish admin dashboard with cards showing stats (total articles, new users, etc.). |
| **Documentation** | Auto‑generate API docs (OpenAPI) for `/api/articles`. |
| **Deployment** | Dockerfile or Vagrant setup for easy dev/prod provisioning. |

### 5️⃣ Immediate Action (if any)
- Verify that `last_progress.md` reflects **Phase 6 & 7 completed** (it does).  
- Ensure the new AI loads `last_progress.md` first, then reads `prd.md` for original requirements.  
- After loading, the AI can start from **any** of the optional next steps above or begin a new feature set per user request.

**End of hand‑off.**  