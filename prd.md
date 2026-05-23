## 1. 🧠 OVERVIEW

Prospektiv.id adalah platform news publisher yang fokus pada:
- Insight keuangan
- Analisis bisnis
- Konten berbasis data & kredibel

Target audience:
- Profesional
- Middle class & aspiring investors
- Pembaca yang ingin upgrade financial literacy

Tone:
- Insightful
- Data-driven
- Clean & credible

---

## 2. 🎯 OBJECTIVES

### Primary Goals
- SEO-friendly publisher
- UX ringan & cepat
- Scan-friendly reading (TOC + section)
- CMS simpel & powerful

### Secondary Goals
- Monetization ready
- Scalable tanpa rewrite besar

---

## 3. 🏗️ TECH STACK

Backend:
- PHP Native 8.x (NO framework)

Database:
- MySQL (XAMPP → Production)

Frontend:
- HTML (existing template) at folder html-templates
- CSS sederhana
- Vanilla JS

---

## 4. 🧱 SYSTEM ARCHITECTURE

```

/app
/controllers
/models
/views

/core
/config
/public

```

Rules:
- MVC ringan
- Clean URL
- Reusable logic

---

## 5. 📰 CONTENT STRUCTURE

Struktur artikel:

1. Judul
2. Isi Konten (TOC)
3. Section per pembahasan
4. Sumber Kredibel
5. Support Prospektiv (global component)

---

## 6. ✨ FEATURE: ISI KONTEN (CLICKABLE TOC)

### Behavior:

- List pertanyaan/topik di atas artikel
- Klik → auto scroll ke section

---

### Implementation:

#### Anchor Link:
```

<a href="#slug-section">Judul Section</a>

```

#### Section:
```

<h2 id="slug-section">Judul Section</h2>
```

#### Smooth Scroll:

```
html {
  scroll-behavior: smooth;
}
```

---

## 7. 🗂️ DATABASE STRUCTURE (FINAL)

### articles

* id
* title
* slug
* excerpt
* featured_image
* author_id
* category_id
* status
* published_at
* created_at
* updated_at

---

### article_sections (CORE)

* id
* article_id
* title
* slug
* content (HTML)
* sort_order

---

### article_sources

Digunakan untuk "Sumber Kredibel"

* id
* article_id
* source_name
* source_url (optional)
* sort_order

Contoh:

* Kompas.id
* Tempo.co
* Bloomberg

---

### global_settings

Untuk global component seperti "Support Prospektiv"

* id
* key
* value (TEXT / JSON)

Contoh key:

* support_title
* support_description
* support_button_text
* support_button_link

---

### users

* id
* name
* email
* password
* role (super_admin / editor)

---

### categories

* id
* name
* slug

---

## 8. 🔐 USER ROLES

### super_admin

* Full access
* Manage users
* Manage global settings

### editor

* Create & edit artikel
* Manage section & sources
* Publish

---

## 9. ⚙️ CMS FEATURES (UPDATED)

### 1. Article Editor

#### Basic Info:

* Title
* Slug (auto)
* Excerpt
* Category
* Featured image

---

### 2. Section Builder (CORE)

* Add section
* Edit section
* Drag & reorder

Field:

* Judul (H2)
* Content (HTML)

---

### 3. 🔥 Sumber Kredibel (NEW)

Editor bisa:

* Tambah sumber
* Hapus sumber
* Reorder

Field:

* Nama sumber
* URL (optional)

---

### 4. 🔥 Global Support Prospektiv (NEW)

CMS → Settings Page

Editor / Admin bisa edit:

* Judul section
* Deskripsi
* Text tombol
* Link tombol (donasi)

---

### CMS Flow:

```
Create Article
→ Isi metadata
→ Tambah sections
→ Tambah sumber kredibel
→ Publish
```

---

## 10. 🌐 FRONTEND RENDER FLOW

### 1. Ambil data:

* Article
* Sections (ORDER BY sort_order)
* Sources
* Global settings

---

### 2. Render:

#### A. Isi Konten (TOC)

```
<ul>
  <li><a href="#slug">Title</a></li>
</ul>
```

---

#### B. Section Content

```
<h2 id="slug">Title</h2>
<p>Content</p>
```

---

#### C. 🔥 Sumber Kredibel

Tampil di bawah artikel:

```
Sumber kredibel:
• Kompas.id
• Tempo.co
• Bloomberg
```

Jika ada URL:
→ jadikan clickable link

---

#### D. 🔥 Support Prospektiv (GLOBAL)

Selalu muncul di setiap artikel (footer)

Struktur:

* Title
* Thank you text (dynamic)
* Description
* CTA button

Contoh:

```
⭐ Prospektiv Supporter

Terima kasih untuk [nama supporter dynamic]

---

Suka dengan konten ini? Dukung kami...

[Button]
```

---

## 11. ♾️ INFINITE LOAD SYSTEM

### Backend:

```
/api/articles?page=1
```

Query:

```
LIMIT 5 OFFSET n
```

---

### Frontend:

* Load awal: 5 artikel
* Scroll 80% → fetch next

---

### Optimization:

Index:

* published_at
* category_id

---

## 12. 🔍 SEO STRATEGY

### URL:

```
/artikel/{slug}
```

---

### Rules:

* H1 → Judul
* H2 → Section
* Internal structure kuat
* Fast load

---

## 13. 🚀 PERFORMANCE RULES

* Hindari N+1 query
* Gunakan SELECT spesifik
* Lazy load image
* Minimal JS

---

## 14. 🔄 DEVELOPMENT RULES

### WAJIB:

* No framework
* Clean & modular
* Reusable

---

### Naming:

* DB → snake_case
* PHP → camelCase
* URL → kebab-case

---

## 15. 📦 FUTURE EXTENSIONS

* Subscription / paywall
* Bookmark
* Related article
* Newsletter
* Ads system

---

## 16. 🧭 DEVELOPMENT PHASES

### Phase 1

* Setup project
* DB connection
* Routing

### Phase 2

* Auth system

### Phase 3 (CORE)

* Article CRUD
* Section builder
* Source management

### Phase 4

* Frontend render (TOC + section + sources)

### Phase 5

* Global settings (support section)

### Phase 6

* Infinite scroll

### Phase 7

* SEO + optimization

### Phase 8

## 10. CMS FEATURE: SECTION EDITING & JSON IMPORTER (PHASE 8)

### Objective
Provide advanced tools for content creators to manage and upload articles faster.

### Features
1. **Section Editing (Inline UX):** 
   - Ability to edit existing sections on the `edit article` page without deleting and recreating them.
2. **Quick JSON Importer:** 
   - New CMS page `/articles/import` that accepts a JSON string defining an entire article structure (Title, Excerpt, Category, Sections array, Sources array).
   - **Pre-flight validation:** System checks the JSON payload syntax and validates data requirements before making any DB changes.
   - **Image Handling:** Accepts `featured_image_url`, validates it (max 1MB, format: jpg/png/webp), and automatically downloads it to the server.
   - **Database Transaction:** All inserts (Article, Sections, Sources) are wrapped in a single PDO Transaction. If any fail, the whole operation is rolled back to prevent orphaned data.

---

## 17. ⚠️ NON-GOALS

Tidak perlu:

* Framework
* Microservices
* Over-engineering

---

## 18. ✅ SUCCESS METRICS

* Artikel enak dibaca (scan-friendly)
* TOC berfungsi smooth
* CMS mudah dipakai
* Load cepat
* Struktur SEO kuat

---

## 19. 📌 CURRENT STATE

* HTML template: ✅
* CMS: ❌
* Section system: ❌
* Source system: ❌
* Support system: ❌