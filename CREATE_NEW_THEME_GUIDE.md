# Website Builder — Complete Step-by-Step Guide to Add a New Isolated Theme

> **Use this file in any new chat:** Tell the agent:
> *"Read `CREATE_NEW_THEME_GUIDE.md` first, then build the new `<THEME_NAME>` theme following every rule and step without affecting any existing theme or CRUD."*

---

## 1. Golden Rules (Must Follow — Zero Regressions)
1. **Strict Isolation:** Never modify existing themes' views (`digital_agency`, `interior`, `texigo`, `construction`, `evently`, `real_estate`, `salon_spa`, `gym_fitness`, `doctor_clinic`, `finance`) or other modules (`Ecommerce`, `SaaS`, `WhatsAppBulk`).
2. **Never Leave Required DB Columns `null`:** In `WbAgencySetting`, MySQL enforces `NOT NULL` on columns like `primary_btn_text`, `secondary_btn_text`, and `hero_badge`. Always set non-null string defaults in `create<Theme>DefaultInstance()` and guard against `null` before `$setting->save()`.
3. **Never Wipe Sub-Arrays on Main Form Save:** When saving `<theme>_data` in `AgencyAdminController::update()`, always merge defaults + existing DB JSON first (`array_merge`), then merge incoming form fields—so editing a title never erases `slides`, `items`, `faqs`, `steps`, or `partners`.
4. **100% Dynamic (No Hardcoded Content):** Every text, image, counter, list item, FAQ, and CTA must come from `$agency` / `$agency-><theme>_data` with clean fallbacks to `create<Theme>DefaultInstance()`.
5. **Mobile-First & Responsive:** Every section must render cleanly on mobile (`360px+`), tablet, and desktop without horizontal overflow.
6. **Section-Wise Tabs in Admin Studio:** Group the theme's Admin Studio settings into clean Bootstrap `nav-pills` tabs (`1. Header & Hero`, `2. About`, `3. Services`, `4. Extra Sections`, `5. Footer & FAQs`, etc.) with each tab showing only its own item table.
7. **Always Check `template_type` (not `template`):** On `WbAgencySetting`, the template column is `template_type` (with fallback to `WbTemplatePurchase` and `session('demo_template')`).

---

## 2. Step-by-Step Implementation Checklist

### Step 1: Database & Model (`app/Models/WebsiteBuilder/WbAgencySetting.php`)
- Add `<theme>_data` JSON cast / fillable / `ensureColumnsExist()` column (and mirror inside `social_links['_custom_fields']['<theme>_data']` as fallback).
- Add `public static function create<Theme>DefaultInstance(): self`:
  - Populate `site_title`, `hero_badge`, `hero_title`, `hero_subtitle`, `hero_image`, `primary_btn_text`, `primary_btn_url`, `secondary_btn_text`, `secondary_btn_url`, `about_badge`, `about_title`, `about_desc_1`, `about_image`, `services_badge`, `services_title`, `services_subtitle`, `stats_data`, `testimonials_data`, `blogs_data`, and `<theme>_data` (all arrays: hero slides, services/cards, workflow steps, FAQs, etc.).
- Add `apply<Theme>Defaults()` and register `<theme>` in `WbAgencySetting` template helpers.

### Step 2: Routes (`routes/web.php`)
- Add preview routes under `/website-builder/templates/<theme>`:
  - `/` (`index`), `/about`, `/services`, `/contact`, `/blogs`, `/blog/{id}`, `/policy/{type}`, plus any theme-specific detail route (e.g. `/item/{slug}`).
- Add Admin Studio routes under `/website-builder/agency-admin`:
  - `GET /<theme>` → `<Theme>Studio` settings page
  - `GET /<theme>/item` → add/edit single array item
  - `POST /<theme>/item/save` → save array item
  - `DELETE /<theme>/item/delete` → delete array item

### Step 3: Frontend Controller (`app/Http/Controllers/WebsiteBuilder/FrontendController.php`)
- Add `<theme>` slug aliases everywhere template slugs are normalized (e.g. `['<theme>', '<theme>_theme']`).
- Route subdomain & custom-domain requests (`/`, `/about`, `/services`, `/contact`, `/blogs`, `/blog/{id}`, `/policy/{type}`, detail pages) to `website_builder.<theme>_theme.*` when `$tmplType === '<theme>'`.
- Ensure `resolveWebsiteBuilderImage(...)` is used for all uploaded and default images.

### Step 4: Admin Controller (`app/Http/Controllers/WebsiteBuilder/AgencyAdminController.php`)
- Add `<theme>` Studio view method, `<theme>ItemForm()`, `save<Theme>Item()`, and `delete<Theme>Item()`.
- In `save<Theme>Item()` & `delete<Theme>Item()`:
  - Check `session('wb_demo_admin')` read-only guard.
  - Guard `primary_btn_text`, `secondary_btn_text`, `hero_badge` against `null` before `$setting->save()`.
  - Persist both `$setting-><theme>_data` and `social_links['_custom_fields']['<theme>_data']`.
- In `update()`:
  - Handle `<theme>_data_present` by seeding missing sub-arrays from `create<Theme>DefaultInstance()-><theme>_data` before `array_merge($existing, $input)` and processing uploaded images into `public/uploads/website_builder/`.

### Step 5: Admin Sidebar & Studio Views (`resources/views/website_builder/agency_template/admin/`)
- **`layout.blade.php`**:
  - Add `<Theme> Studio` link in the sidebar (shown when `$currTmplSlug === '<theme>'` or demo switcher).
  - Hide irrelevant sidebar links (e.g., `Portfolio Page` if unused by the theme) **only** when `$currTmplSlug === '<theme>'`.
- **`pages/<theme>.blade.php`**:
  - Build **Section-Wise Tabs** (`nav-pills` + `tab-content`) so all inputs remain inside one `<form>` while each tab displays its own section fields and matching item table.
  - Do **not** duplicate sections that already exist in the sidebar (`Counter Section`, `Testimonials`, `Articles & Blogs`, `Header & Footer`, `Contact Page`).
- **`pages/<theme>_item.blade.php`**:
  - Build clean Add/Edit form for every item `kind` (`hero_slide`, `service_item`, `faq`, `workflow_step`, etc.), including image upload inputs and detail-page fields.
- **`pages/services.blade.php` & `agency_template/services.blade.php`**:
  - If `<theme>` is active and `services_data` is empty or still holds Digital Agency defaults, fall back to `<theme>`'s default services.

### Step 6: Frontend Theme Views (`resources/views/website_builder/<theme>_theme/`)
Create isolated Blade views extending `website_builder.<theme>_theme.layout`:
- `layout.blade.php` (header, mobile drawer, navbar, footer, disclaimer rules for custom domains vs platform pages)
- `index.blade.php` (home page matching reference UI, merging `$fd` with `create<Theme>DefaultInstance()-><theme>_data` so no section ever renders blank)
- `about.blade.php`
- `services.blade.php` (cards link to detail page if applicable)
- `<detail>.blade.php` (if applicable — dynamic hero, stats, about, eligibility, sticky lead form, FAQs)
- `contact.blade.php` (connected to existing form/SMTP/WhatsApp config)
- `blogs.blade.php` & `blog_detail.blade.php`
- `policy.blade.php`

### Step 7: Verification Before Pushing
Run these commands in `/media/bahad/Data/xamp/htdocs/launchshop_dev`:
```bash
php -l app/Models/WebsiteBuilder/WbAgencySetting.php
php -l app/Http/Controllers/WebsiteBuilder/AgencyAdminController.php
php -l app/Http/Controllers/WebsiteBuilder/FrontendController.php
php artisan view:clear && php artisan view:cache
```
Only commit the files you created/modified, push to `main`, and remind the server to run `php artisan view:clear` after `git pull`.
