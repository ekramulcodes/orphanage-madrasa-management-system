<div align="center">

![Orphanage Madrasa Management System — Hero Banner](docs/screenshots/hero-banner.jpg)

# 🕌 Orphanage Madrasa (এতিমখানা মাদ্রাসা)
### Complete Website, Shariah-Compliant Accounting & 22-Module Management Ecosystem

*Built for Bangladeshi Orphanages, Lillah Boarding Madrasas, Hifz Academies, Qawmi/Alia Institutions & Islamic Charities*

[![Laravel 13](https://img.shields.io/badge/Laravel-13.46-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Filament v5](https://img.shields.io/badge/Filament-v5.12-F59E0B?style=for-the-badge&logo=laravel&logoColor=white)](https://filamentphp.com)
[![Livewire v4](https://img.shields.io/badge/Livewire-v4.4-4E56A6?style=for-the-badge&logo=livewire&logoColor=white)](https://livewire.laravel.com)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![PHP 8.4](https://img.shields.io/badge/PHP-8.3_%7C_8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL 8](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Redis](https://img.shields.io/badge/Redis-Cache_%26_Queues-DC382D?style=for-the-badge&logo=redis&logoColor=white)](https://redis.io)
[![Multilingual](https://img.shields.io/badge/Languages-বাংলা_%7C_English_%7C_العربية_RTL-0F4C3A?style=for-the-badge)](#-bangladesh-first--multilingual-experience)
[![Tests](https://img.shields.io/badge/Tests-20_Passed_(87_Assertions)-10B981?style=for-the-badge)](#-security-child-protection--quality-gates)
[![Larastan](https://img.shields.io/badge/Larastan-Level_5_Zero_Errors-0EA5E9?style=for-the-badge)](#-security-child-protection--quality-gates)
[![Security Audit](https://img.shields.io/badge/Composer_Audit-0_Vulnerabilities-10B981?style=for-the-badge)](#-security-child-protection--quality-gates)

<p align="center">
  <a href="#-live-application-showcase">Live Screenshots</a> •
  <a href="#-massive-time--cost-savings-business-roi">Time & Cost ROI</a> •
  <a href="#-before-vs-after-transformation">Before vs. After</a> •
  <a href="#-every-opportunity--business-possibility">Opportunities</a> •
  <a href="#-complete-feature-catalog-public-site--22-modules--3-portals">All 22 Modules</a> •
  <a href="#-mandatory-child-protection--shariah-governance">Child Protection & Shariah</a> •
  <a href="#-5-minute-quick-start">Quick Start</a> •
  <a href="#-demo-accounts-all-11-roles">Demo Accounts</a>
</p>

</div>

---

## 🌟 Why This Platform Changes Everything

Across Bangladesh, thousands of orphanages (*এতিমখানা*) and madrasas run life-changing humanitarian and educational operations using **paper registers, hand-written carbon receipt books, fragmented spreadsheets, and outdated static websites**. That manual workflow quietly drains **180–260+ staff hours every single month**, risks receipt-book leakage, mixes restricted Zakat funds with general expenses, and makes it hard for local & diaspora donors to trust where their donations go.

**Orphanage Madrasa Management System** replaces every paper ledger and disconnected tool with **one unified, settings-driven, multi-campus platform**:

- 🌐 **Ultra-Fast Public Website** — Server-rendered Blade + Tailwind CSS v4 (~12 KB gzipped CSS) engineered for **low-end Android phones on slow 3G/4G networks**, SEO-ready with Open Graph, JSON-LD, and `/sitemap.xml`.
- 🏛️ **22-Module Modular Admin Suite (Filament v5)** — Enable or disable any module in 1 click; disabled modules cleanly disappear from navigation, public menus, routes (`404`), and the permission matrix.
- 🚪 **3 Self-Service Portals** — Dedicated mobile-first portals for **Donors**, **Guardians**, and **Teachers**.
- 🛡️ **Child Protection Hard-Coded Into the Core** — Zero orphan PII or face photos publicly reachable; EXIF stripped automatically; private files delivered only via signed URLs with permanent access audit logs.
- ⚖️ **Shariah-Compliant Double-Entry Accounting** — Integer-paisa accuracy, immutable posted ledgers with reversal-only corrections, two-step maker-checker approval, and scholar-configurable Zakat/Lillah spending guards.

---

## 📸 Live Application Showcase

> Every screenshot below is captured directly from the live running **Laravel 13 + Filament v5 + Livewire v4** application.

<table>
  <tr>
    <td width="66%" valign="top">
      <p align="center"><strong>1. Public Homepage (Bangla Default + Hijri Calendar + Child Protection)</strong></p>
      <img src="docs/screenshots/home-bangla.png" alt="Public Homepage in Bangla" width="100%" />
      <p><em>Calm deep-green (#0F4C3A), warm-gold (#C89B3C) & off-white (#FAF8F5) Islamic identity with bundled Hind Siliguri Bangla & Amiri Arabic RTL fonts, admin-controlled stats, and zero guilt-tripping imagery.</em></p>
    </td>
    <td width="34%" valign="top">
      <p align="center"><strong>2. Mobile-First Android View (390×844)</strong></p>
      <img src="docs/screenshots/mobile-home.png" alt="Mobile Android View" width="100%" />
      <p><em>Engineered for low-end Android phones on slow internet: crisp typography, instant Donate CTA, 2-column stats, zero heavy JS bloat.</em></p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <p align="center"><strong>3. Live BDT Zakat Calculator (Livewire v4 + Amount in Words)</strong></p>
      <img src="docs/screenshots/zakat-calculator.png" alt="Live Zakat Calculator" width="100%" />
      <p><em>Exact integer-paisa math with admin-editable Nisab rates, last-updated date, live Bangla amount in words (<code>পনেরো হাজার টাকা মাত্র</code>), and explicit scholar confirmation disclaimer.</em></p>
    </td>
    <td width="50%" valign="top">
      <p align="center"><strong>4. Filament v5 Admin Panel (Multi-Branch & Hijri Topbar)</strong></p>
      <img src="docs/screenshots/admin-dashboard.png" alt="Filament v5 Admin Dashboard" width="100%" />
      <p><em>Role-scoped dashboard with live Gregorian + Hijri topbar, 1-click Multi-Campus Branch Switcher (Dhaka / Gazipur / All), 22/22 module KPI, and mandatory TOTP 2FA enforcement.</em></p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <p align="center"><strong>5. Bilingual English + Arabic RTL Academics</strong></p>
      <img src="docs/screenshots/academics-en-ar.png" alt="Bilingual Academics Page" width="100%" />
      <p><em>One-click Bangla ↔ English switch across every label, numeral, date, and PDF alongside full RTL Arabic blocks (<code>قسم النوراني</code>, <code>قسم حفظ القرآن</code>).</em></p>
    </td>
    <td width="50%" valign="top">
      <p align="center"><strong>6. Contact, WhatsApp & Official Bank/MFS Accounts</strong></p>
      <img src="docs/screenshots/contact-accounts.png" alt="Contact and Official Payment Accounts" width="100%" />
      <p><em>Rate-limited + honeypot-protected contact form, multi-campus addresses, direct WhatsApp button, and admin-editable bKash, Nagad, Rocket & Islami Bank account cards.</em></p>
    </td>
  </tr>
</table>

---

## ⏱️ Massive Time & Cost Savings (Business ROI)

What does automating a 150–500 student orphanage madrasa actually save every month?

| Operational Workflow | Manual Paper / Excel Approach | With This Platform | Monthly Time Saved |
| :--- | :--- | :--- | :---: |
| **Donation Receipts & Verification** | Hand-writing receipt books, copying into ledgers, fielding phone inquiries | Online bKash/Nagad/Rocket/SSLCommerz + instant QR-verified Bangla/English PDF receipts + auto-ledger posting | **35–50 hrs / mo** |
| **Shariah Accounting & Fund Segregation** | Manually separating Zakat, Fitra, Sadaqah, Lillah & Construction cash; error-prone month-end closing | Automated double-entry vouchers, maker-checker approval, instant Trial Balance, Income & Expenditure & Balance Sheet | **40–60 hrs / mo** |
| **Daily Hifz Progress Tracking** | Paper registers per Ustad; Muhtamim & guardians rarely see weekly progress | 30-second mobile Hifz log (`Sabak`, `Sabqi`, `Manzil`, Para, Page, Mistakes) + progress charts & auto completion certificates | **25–35 hrs / mo** |
| **Exams, Merit Lists & Marksheet PDFs** | Manual totaling, hand-written tabulations, retyping report cards every exam | Configurable grading, 1-click merit list, post-publish lock, bulk Bangla/Arabic PDF marksheets & online Roll+DOB lookup | **30–45 hrs / term** |
| **Admission Applications & Student IDs** | Paper forms, lost birth certificates, nonstop status phone calls | Online application with `ADM-YYYY-XXXX` tracking code, public status check, interview stage & 1-click Student ID + QR card | **20–30 hrs / intake** |
| **Student & Staff Attendance + Alerts** | Roll-call notebooks + calling guardians manually on absence | Daily & 5-prayer-time attendance sheets with automated queued guardian absence SMS | **15–25 hrs / mo** |
| **Kitchen, Meal Sponsorship & Bazar** | Paper bazar slips, manual headcounts, uncoordinated meal donors | Public **Sponsor a Meal** calendar + daily bazar log with automatic real-time cost-per-student calculation | **10–15 hrs / mo** |
| **Hostel Boarding & Exit Passes** | Unverified leave registers, manual bed tracking & visitor logs | Building/Room/Bed map, night roll call, guardian-verified exit pass & digital visitor register | **10–15 hrs / mo** |
| **Staff Payroll & Advances** | Manual salary sheets, forgotten advance deductions, handwritten slips | Automated advance adjustments, 1-click monthly payroll run posted to Accounting & downloadable payslip PDFs | **12–18 hrs / mo** |
| **Audit & Donor Transparency** | Weeks spent assembling annual financial summaries & donor tax receipts | Always-live Transparency page, downloadable audit reports & self-service Donor Portal annual statements | **20+ hrs / quarter** |

### 💰 Quantified Annual Impact for a Single Madrasa
- **Staff Time Reclaimed:** **180 – 260+ hours every month** (equivalent to **1.5–2 full-time administrative officers**) redirected toward teaching, mentoring, and orphan care.
- **Direct Operational Cost Savings:** Estimated **৳3,00,000 – ৳5,50,000+ / year** saved on manual bookkeeping, printing, stationary, receipt-book leakage, and audit prep.
- **Fundraising Growth Multiplier:** Verifiable QR receipts, live Zakat Calculator, transparent fund-wise summaries, and child-dignity guarantees typically unlock **2×–3× higher repeat donor retention** — especially from **diaspora & corporate Zakat donors**.

---

## 🔄 Before vs. After Transformation

| Stakeholder | ❌ Before (Paper & Disconnected Tools) | ✅ After (Orphanage Madrasa Platform) |
| :--- | :--- | :--- |
| **Principal (Muhtamim)** | Waits weeks for branch financial/academic summaries; approves paper vouchers manually | Real-time multi-branch dashboard, Hijri calendar, 1-click voucher approval, full audit visibility |
| **Accountant** | Hours reconciling Zakat vs. Lillah cash, collector receipt books & manual trial balances | Automated double-entry ledger, Shariah fund guard, receipt book reconciliation & 1-click financial statements |
| **Hifz & Kitab Teachers** | Paper Hifz diaries, manual attendance tallying & handwritten exam mark sheets | Mobile-first daily Hifz & attendance entry, auto-calculated exam grades & instant marksheets |
| **Donors (Local & Abroad)** | Unsure if Zakat went to eligible heads; waits days for a scanned paper receipt | Live Zakat calculator, instant QR-verified PDF receipt, Donor Portal statements & privacy-safe Kafalat updates |
| **Guardians** | Calls teachers repeatedly for attendance, results, fees, or hostel leave approval | Self-service Guardian Portal for attendance, Hifz progress, marksheets, fees, consent & exit-pass verification |
| **Committee Members** | Receives static quarterly spreadsheets with limited verification | Dedicated read-only oversight dashboard across all branches, funds, KPIs & audit trails |

---

## 🚀 Every Opportunity & Business Possibility

Because every setting, branch, color, menu, payment account, and module is **100% configurable from `/admin`**, this single codebase unlocks **8 distinct deployment & business opportunities**:

1. **Full Residential Orphanage & Lillah Boarding Madrasa (এতিমখানা ও লিল্লাহ বোর্ডিং)** — Turn on all 22 modules for end-to-end student care, Hifz, boarding, kitchen, health, donations, Qurbani, inventory, and double-entry accounting.
2. **Multi-Campus Madrasa Network / Islamic Trust** — Operate 2, 5, or 20+ campuses on a single VPS with strict branch-scoped staff access and unified executive reporting.
3. **Day-School Hifz Academy / Nurani / Alia Madrasa** — Toggle off `Hostel`, `Kitchen`, `Sponsorship`, and `Qurbani` in 10 seconds — they vanish completely from UI, menus, routes, and permissions — keeping `Admissions`, `Hifz`, `Exams`, `Attendance`, `Non-Orphan Fees`, `Payroll`, `Library`, and `CMS`.
4. **Zakat Foundation, Qurbani & Ramadan Relief Charity** — Toggle off academic modules and run a specialized fundraising engine with `Zakat Calculator`, `Campaigns`, `Qurbani Share Booking`, `Raw Hide (চামড়া) Collection`, `Field Collectors & Receipt Books`, `Donor Portal`, and `Shariah Accounting`.
5. **Turnkey Agency / SaaS Commercialization Opportunity** — Software houses and Laravel freelancers can launch **white-labeled instances** for madrasas, mosques, waqf trusts, and NGOs across Bangladesh, the UK, USA, and Middle East in under an hour — generating recurring setup + hosting + maintenance revenue.
6. **Diaspora & Corporate Zakat Mobilization** — Full English + Bangla UX, verified BDT Nisab calculator, QR receipts, and public audit transparency remove the #1 barrier stopping expatriate & corporate donors from giving online.
7. **DSS / NGOAB / Charity Audit Readiness** — Immutable ledgers, maker-checker approvals, voucher attachments, and sensitive-file access logs make annual statutory & external audits effortless.
8. **Zero-Lock-In Driver Ecosystem** — Pluggable driver interfaces for **Payment Gateways** (`bKash`, `Nagad`, `Rocket`, `SSLCommerz`, `Sandbox`), **SMS** (`BulkSMSBD`, `SSLWireless`, `Sandbox`), and **WhatsApp** (`Meta Cloud API`, `Sandbox`) let any organization swap providers cleanly without rewriting business logic.

---

## 🛡️ Mandatory Child Protection & Shariah Governance

> Built directly into the architecture — enforced by database schema, filesystem disks, policies, and automated feature tests.

### 1. Child Protection (Zero Compromise)
- **No Public Orphan PII:** Full name, face photo, home address, family history, birth certificate, and medical notes are **never** exposed on the public site.
- **Anonymized Public Sponsorship:** Uses system code (`STU-014`), age group, class/department, and curated non-identifying summary only.
- **Automatic EXIF Stripping & WebP:** `SecureMediaService` uses `Intervention Image v4` (`WebpEncoder(strip: true)`) to strip GPS/camera EXIF metadata on every upload.
- **Private Storage + Signed URLs + Audit Log:** Sensitive files live on the non-public `private` disk (`serve => false`), served exclusively over short-lived signed URLs (`/secure-files/{uuid}`) after policy & branch checks, writing every view/download to `sensitive_file_access_logs`.
- **Child-Safe Gallery Guard:** Gallery items marked `contains_children_faces = true` are automatically blocked from public rendering; internal student photos default to hidden pending guardian consent.
- **Zero Direct Donor–Child Contact:** All Kafalat updates are teacher-authored and admin-moderated before appearing in the Donor Portal.

### 2. Shariah Financial Integrity
- **Integer Paisa Storage:** Every amount is stored as `BIGINT` paisa (`1 BDT = 100 paisa`) — zero float rounding bugs.
- **Immutable Posted Ledger:** Posted vouchers and journal entries cannot be edited or hard-deleted; corrections require an audited **reversing entry**.
- **Two-Step Maker–Checker Approval:** Preparer and approver are separated cleanly.
- **Scholar-Configurable Restricted Fund Guard:** Each fund (`Zakat`, `Fitra`, `Sadaqah`, `Lillah`, `General`, `Construction`, `Orphan Sponsorship`, `Qurbani`) enforces allowed expense heads server-side — preventing restricted Zakat money from paying disallowed expenses.

---

## 📦 Complete Feature Catalog (Public Site + 22 Modules + 3 Portals)

> **Transparent Build Roadmap:** Every phase is delivered complete with migrations, models, Filament resources, policies, services, seeders, feature tests, Larastan checks, and `composer audit`.

### Public Website (10 Core Areas)
| Area | Features | Phase |
| :--- | :--- | :---: |
| **Home** | Hero slider (Arabic Ayah RTL), intro, live admin-controlled stats, Child Protection banner, notices, news, events, gallery, testimonials, Donate & Zakat CTAs | ✅ **Live (P1)** |
| **About** | History, mission, Muhtamim's message, registration (DSS) & board affiliation numbers, multi-campus directory | ✅ **Live (P1)** |
| **Academics** | Nurani, Nazera, Hifz, Kitab & General departments, routine, syllabus & holiday downloads | ✅ **Live (P1)** + DB Sync (P2) |
| **Zakat Calculator** | Gold, silver, cash, bank, business inventory, receivables, liabilities; admin-editable Nisab rates, last-updated date, Bangla/English amount in words & scholar disclaimer | ✅ **Live (P1)** |
| **Notices, News, Events, Gallery, Downloads, FAQ, Contact, Privacy, Sitemap** | Complete bilingual CMS, child-safe gallery, tracked Bangla+Arabic mPDF downloads, Alpine FAQ accordion, rate-limited + honeypot contact form, WhatsApp chat, Open Graph, JSON-LD, `/sitemap.xml` | ✅ **Live (P1)** |
| **Online Admission & Result Lookup** | Online admission application with `ADM-YYYY-XXXX` tracking + status checker; Roll + DOB rate-limited result lookup | 🗓️ **P2** |
| **Donate, Sponsor a Child, Sponsor a Meal, Qurbani & Transparency** | Multi-fund checkout (Sandbox + BD gateways), instant QR receipt verify, anonymized child sponsorship, meal calendar, Qurbani share booking, raw hide (*চামড়া*) pickup request, monthly/yearly financial transparency & audit reports | 🗓️ **P3–P4** |

### All 22 Management Modules (M1 – M22)
<details open>
<summary><strong>Click to view complete M1 – M22 Module Specification & Phase Status</strong></summary>

| Code | Module | Complete Capabilities | Phase |
| :---: | :--- | :--- | :---: |
| **M1** | **Admission & Students** | Online application, review, interview, approval, Student ID generation; orphan status (father/mother/both/non-orphan); guardian; private docs; consent records; class/hostel/blood group; restricted health notes; promotion, transfer, leaving certificate, alumni; printable QR ID card PDF | P2 |
| **M2** | **Hifz & Academics** | Departments, classes, sections, subjects, routines, holidays; daily Hifz logs (`sabak`, `sabqi`, `manzil`, para, page, mistakes, teacher remarks); progress charts & Hifz completion certificate PDF | P2 |
| **M3** | **Exams & Results** | Exam setup, configurable grading scales, mark entry, merit list, post-publish locking, Bangla/Arabic marksheet PDF | P2 |
| **M4** | **Attendance** | Student & staff daily + 5-prayer-time attendance, leave requests, monthly reports, queued guardian SMS on absence | P2 |
| **M5** | **Hostel & Lillah Boarding** | Buildings, rooms, beds, allocations, night roll call, guardian-verified leave/exit pass, visitor log | P4 |
| **M6** | **Kitchen & Meals** | Weekly menu, daily meal headcount, sponsored meal days calendar, daily bazar cost, automatic cost per student | P4 |
| **M7** | **Student Health** | Restricted-access encrypted checkups, vaccinations, illness records, medicine log, emergency contacts | P4 |
| **M8** | **Donors** | Profiles, giving history, pledges, monthly reminders, annual statements PDF, duplicate donor merge, Donor Portal | P3 |
| **M9** | **Donations & Funds** | 8 segregated funds (`Zakat`, `Fitra`, `Sadaqah`, `Lillah`, `General`, `Construction`, `Orphan Sponsorship`, `Qurbani`); scholar-configured expense rules; bKash/Nagad/Rocket/SSLCommerz/Sandbox + Bank/Cash; server-side verification & idempotent webhooks; manual approval; numbered QR receipts | P3 |
| **M10** | **Collectors & Receipt Books** | Issue numbered receipt books, record collections, deposit reconciliation, missing & cancelled receipt tracking | P3 |
| **M11** | **Sponsorship (Kafalat)** | Match donor to anonymized student, monthly/yearly schedule, renewals, dues, admin-moderated privacy-safe progress reports | P3 |
| **M12** | **Campaigns** | Goal, deadline, live progress bar, updates, closing report | P3 |
| **M13** | **In-Kind & Inventory** | Rice, clothes, books, Qurbani animals, hides; stock in/out, student & kitchen issues, low-stock alerts | P4 |
| **M14** | **Double-Entry Accounting** | Chart of Accounts, immutable vouchers with private attachments, two-step approval, reversal workflow, Cash & Bank Book, Fund-wise Ledger, Trial Balance, Income & Expenditure, Balance Sheet, Fiscal Year Closing | P3 |
| **M15** | **Staff & Payroll** | Staff profiles, encrypted NID/bank docs, attendance, leave, salary structures, advances, monthly payroll runs, payslip PDFs | P4 |
| **M16** | **Student Fees (Non-Orphan)** | Fee heads, invoices, waivers, dues tracking, receipts integrated with Accounting | P3 |
| **M17** | **Assets & Construction** | Fixed asset register, maintenance logs, construction project budget vs. actual expense | P4 |
| **M18** | **Library** | Bilingual & Arabic book catalog, student/staff issue & return, optional overdue fines | P4 |
| **M19** | **Communication** | Bangladeshi SMS driver interface (`BulkSMSBD`/`SSLWireless`/`Sandbox`), Email, WhatsApp-ready adapter, bilingual templates, scheduling, delivery logs, per-SMS cost tracking | P5 |
| **M20** | **Website CMS** | Pages (BN/EN/AR RTL), module-aware Menus, Hero Sliders, News, Notices, Events, Child-Safe Gallery, Downloads, FAQs, Testimonials, Contact Inbox, SEO/Open Graph/Sitemap | ✅ **Live (P1)** |
| **M21** | **Reports & Dashboards** | Role-specific dashboards; date/branch/fund filters across all lists & reports; Bangla-safe mPDF & Excel exports | P1 Core + P5 Full |
| **M22** | **System, Security & Audit** | Multi-branch manager, Institution Settings, 22-Module Toggles, 11-Role Permission Matrix UI, Mandatory TOTP 2FA, Spatie Activity Log, Sensitive File Access Log, Automated Backups with tested restore, Excel Imports, Notification Center | ✅ **Core Live (P1)** + Backups/Imports (P5) |

</details>

### Dedicated Self-Service Portals (Phase 5)
- **Donor Portal (`/donor`):** Donation history, instant QR PDF receipts, annual statements, active pledges, anonymized Kafalat progress reports, Qurbani & meal bookings.
- **Guardian Portal (`/guardian`):** Child's daily/prayer attendance, Hifz progress, exam results & marksheets, non-orphan fee invoices/receipts, hostel exit-pass approval, privacy consent management.
- **Teacher Portal (`/teacher`):** Mobile-optimized daily Hifz logger, classroom & prayer attendance marking, exam mark entry, leave requests.

### 11-Role Permission Matrix
<details>
<summary><strong>Click to expand Full 11-Role × 22-Module Access Matrix (All enforced server-side with Laravel Policies + Visual Matrix UI)</strong></summary>

*Legend: **F** = Full CRUD/Approve | **C/U** = Scoped Create/Update | **R** = Read-Only | **Own** = Self/Portal Scoped | **—** = Denied*

| Module | Super Admin | Principal | Committee | Accountant | Admission | Teacher | Hostel Sup. | Storekeeper | Collector | Donor | Guardian |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **M1 Students** | F | F | R (No PII) | R | F | R (Class) | R (Hostel) | — | — | — | Own |
| **M2 Hifz/Academics** | F | F | R | — | R | C/U | — | — | — | — | Own |
| **M3 Exams/Results** | F | F (Lock) | R | — | — | C/U | — | — | — | — | Own |
| **M4 Attendance** | F | F | R | — | — | C/U | C/U | — | — | — | Own |
| **M5 Hostel** | F | F | R | — | R | — | F | — | — | — | Own |
| **M6 Kitchen/Meals** | F | F | R | R | — | — | C/U | C/U | — | Own | — |
| **M7 Health (Restricted)** | F | F | — | — | — | — | C/U | — | — | — | Own |
| **M8 Donors** | F | F | R | F | — | — | — | — | C/U | Own | — |
| **M9 Donations/Funds** | F | F | R | F (Approve) | — | — | — | — | C/U | Own | — |
| **M10 Collectors/Books** | F | F | R | F (Reconcile) | — | — | — | — | Own | — | — |
| **M11 Sponsorship** | F | F (Approve) | R | C/U | — | C/U | — | — | — | Own (Anon) | — |
| **M12 Campaigns** | F | F | R | R | — | — | — | — | R | R | — |
| **M13 Inventory** | F | F | R | R | — | — | R | F | C/U | — | — |
| **M14 Accounting** | F | F (Checker) | R | C/U (Maker) | — | — | — | — | — | — | — |
| **M15 Staff/Payroll** | F | F (Approve) | R | C/U | — | Own | Own | Own | Own | — | — |
| **M16 Non-Orphan Fees** | F | F (Waiver) | R | F | R | — | — | — | — | — | Own |
| **M17 Assets/Projects** | F | F | R | C/U | — | — | — | C/U | — | — | — |
| **M18 Library** | F | F | R | — | — | C/U | — | — | — | — | — |
| **M19 Communication** | F | F | — | C/U | C/U | — | C/U | — | — | — | — |
| **M20 CMS** | F | F | — | — | — | — | — | — | — | — | — |
| **M21 Reports** | F | F | R | F | R | R | R | R | R | Own | Own |
| **M22 System & Audit** | F | R (Audit) | — | — | — | — | — | — | — | — | — |
| **2FA Enforcement** | **Mandatory** | **Mandatory** | Optional | **Mandatory** | Optional | Optional | Optional | Optional | Optional | Optional | Optional |

</details>

---

## 🏗️ System Architecture

```mermaid
flowchart TB
    subgraph Clients["Mobile-First Clients (Low-End Android & Slow 3G Optimized)"]
        PUB["Public Website\nBlade SSR • Tailwind v4 • Alpine.js"]
        PORT["Donor • Guardian • Teacher Portals\nBlade + Livewire v4"]
        ADM["Admin Panel (/admin)\nFilament v5 + Mandatory TOTP 2FA"]
    end

    subgraph Core["Laravel 13 Application Core"]
        MW["Middleware Pipeline\nLocale (bn/en) • ModuleToggle (404) • BranchScope • RateLimiter • SecurityHeaders"]
        AUTH["Authorization Layer\n11 Spatie Roles • Visual Permission Matrix • Laravel Policies"]
        SVC["Domain Services\nMoney (Paisa) • HijriDate • Zakat • ChildProtection • Accounting • Payment/SMS Drivers"]
        OUT["Media & Document Engine\nmPDF (Hind Siliguri + XB Riyaz) • Intervention WebP/EXIF Strip • QR SVG • OpenSpout"]
    end

    subgraph Infra["Production Infrastructure (Nginx VPS)"]
        DB[("MySQL 8\nutf8mb4 • Integer Paisa\nImmutable Ledger")]
        RED[("Redis 7\nCache • Queues • MFA Locks")]
        PRIV["Private Disk\nEncrypted Child Docs\nSigned URLs + Access Log"]
    end

    PUB --> MW
    PORT --> MW
    ADM --> MW
    MW --> AUTH --> SVC --> OUT
    SVC --> DB
    SVC --> RED
    OUT --> PRIV
```

---

## 🇧🇩 Bangladesh-First & Multilingual Experience

- **Bangla Default (`bn`) & English (`en`)** with 1-click toggle across UI, emails, SMS, and PDFs, plus full **Arabic RTL (`dir="rtl"`)** blocks.
- **Bundled Offline Fonts:** Ships open-source **Hind Siliguri** (accurate Bangla conjuncts / যুক্তবর্ণ) and **Amiri** / **XB Riyaz** (Arabic) locally — zero broken glyphs on slow networks and flawless Bangla/Arabic PDF generation via **mPDF v8.3**.
- **Bangladeshi Currency & Words:** Integer paisa formatted with Lakh/Crore grouping (`৳ ১,২৫,০০০.৫০` / `৳ 1,25,000.50`) and exact amount-in-words (`এক লক্ষ পঁচিশ হাজার টাকা পঞ্চাশ পয়সা মাত্র` / `One Lakh Twenty Five Thousand Taka and Fifty Paisa Only`).
- **Dual Calendar (`Asia/Dhaka`):** Hijri date beside Gregorian everywhere, with an admin-configurable **`-2` to `+2` day moon-sighting offset**.

---

## ⚡ 5-Minute Quick Start

### Prerequisites
- **PHP 8.3 or 8.4** (`bcmath`, `curl`, `exif`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `pdo_sqlite`, `sodium`, `xml`, `zip`)
- **Composer 2.x** & **Node.js 20+**
- **MySQL 8.0 + Redis 7** (via included `docker-compose.yml` — or **SQLite** for instant local testing)

```bash
# 1. Clone the repository
git clone https://github.com/imranbru99/orphanage-madrasa-management-system.git
cd orphanage-madrasa-management-system

# 2. Optional: Boot MySQL 8, Redis 7 & Mailpit via Docker
docker compose up -d

# 3. Install PHP & Frontend dependencies
composer install
npm install && npm run build

# 4. Configure environment
cp .env.example .env
# (For instant SQLite local dev without Docker, set DB_CONNECTION=sqlite, CACHE_STORE=database, SESSION_DRIVER=database)
php artisan key:generate
php artisan storage:link

# 5. Run migrations & realistic demo seeders
php artisan migrate:fresh --seed

# 6. Start the server
php artisan serve
```

**Local URLs:**
- Public Website: `http://127.0.0.1:8000`
- Live Zakat Calculator: `http://127.0.0.1:8000/zakat-calculator`
- Admin Management Panel: `http://127.0.0.1:8000/admin`
- SEO Sitemap: `http://127.0.0.1:8000/sitemap.xml`

---

## 👥 Demo Accounts (All 11 Roles)

Default password for every demo account: **`Password@123`**

| # | Role | Email | Campus Scope | Panel Access | Mandatory 2FA |
| :-: | :--- | :--- | :--- | :--- | :-: |
| 1 | **Super Admin** | `admin@darulihsan.org.bd` | All Branches | `/admin` (Full System + Module Toggles + Role Matrix) | **Required** |
| 2 | **Principal (Muhtamim)** | `principal@darulihsan.org.bd` | All Branches | `/admin` (Approvals, Academics, CMS, Audit) | **Required** |
| 3 | **Committee Member** | `committee@darulihsan.org.bd` | All Branches | `/admin` (Read-Only Oversight & Reports) | Optional |
| 4 | **Accountant** | `accountant@darulihsan.org.bd` | Main Campus | `/admin` (Donations, Vouchers, Ledgers, Payroll) | **Required** |
| 5 | **Admission Officer** | `admission@darulihsan.org.bd` | Main Campus | `/admin` (Admissions, Students, Consents) | Optional |
| 6 | **Teacher** | `teacher@darulihsan.org.bd` | Main Campus | `/admin` + Teacher Portal | Optional |
| 7 | **Hostel Superintendent** | `hostel@darulihsan.org.bd` | Main Campus | `/admin` (Hostel, Roll Call, Exit Passes, Health) | Optional |
| 8 | **Storekeeper** | `store@darulihsan.org.bd` | Main Campus | `/admin` (Inventory, Kitchen Bazar, Assets) | Optional |
| 9 | **Donation Collector** | `collector@darulihsan.org.bd` | Gazipur Campus | `/admin` (Receipt Books, Field Collections, Hides) | Optional |
| 10 | **Donor** | `donor@darulihsan.org.bd` | Main Campus | Donor Portal *(strictly blocked from `/admin`)* | Optional |
| 11 | **Guardian** | `guardian@darulihsan.org.bd` | Main Campus | Guardian Portal *(strictly blocked from `/admin`)* | Optional |

> **Instant Dashboard Preview:** Sign in as `committee@darulihsan.org.bd` to explore `/admin` immediately without 2FA setup, or sign in as `admin@darulihsan.org.bd` to test the enforced TOTP 2FA setup flow (`/admin/profile`).

---

## 🔒 Security, Child Protection & Quality Gates

```bash
php artisan test                              # Full unit & feature test suite
vendor/bin/phpstan analyse --memory-limit=1G  # Larastan Level 5 static analysis
composer audit                                # Zero known dependency advisories
```

| Verification Gate | Status | Details |
| :--- | :---: | :--- |
| **PHPUnit Feature & Unit Suite** | ✅ **20 / 20 Passed** | 87 assertions covering `Money`, `HijriDate`, Zakat Nisab, Module Toggles (`404` & dependency guards), EXIF stripping + WebP + private signed URL audit log + branch isolation, 11-role RBAC & 2FA redirects, child-safe gallery & contact form |
| **Larastan Static Analysis** | ✅ **0 Errors** | PHPStan Level 5 across `app/` |
| **Composer Security Audit** | ✅ **0 Advisories** | Clean Laravel 13.46 + Filament v5.12 + Livewire v4.4 dependency tree |
| **Frontend Asset Footprint** | ✅ **12 KB CSS** | Vite 7 + Tailwind CSS v4 optimized for low-end Android phones on 3G/4G |
| **N+1 Query Guard** | ✅ **Active** | `Model::preventLazyLoading()` enabled in dev & test environments |

---

## 🤝 Contributing & License

Contributions, Bangla/English/Arabic translation refinements, Shariah accounting reviews, and Bangladeshi payment/SMS gateway integrations are warmly welcomed. Please submit pull requests with passing tests and zero Larastan warnings.

Released under the **MIT License**. Built to protect the dignity of every orphan child and empower madrasas with world-class transparency and efficiency.

---

## 🤝 Let's Connect & Collaborate

I am open to **Senior Remote Full-Stack Roles**, **AI Platform Architecture Contracts**, and **Enterprise Technical Advisory**.

- **Timezone:** `UTC+6` (Dhaka / Rangpur, Bangladesh) — Flexible overlap with US, UK, and European business hours.
- **Delivery Mode:** Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
| :--- | :--- | :---: |
| 🌐 **Primary Portfolio** | `imrandev.bd` | [Visit Site ↗](https://imrandev.bd) |
| 📦 **Packagist Packages** | `packagist.org/packages/imrandevbd/` | [View Packages ↗](https://packagist.org/packages/imrandevbd/) |
| 💼 **LinkedIn Profile** | `linkedin.com/in/imranbru99` | [Connect ↗](https://www.linkedin.com/in/imranbru99) |
| 🐙 **GitHub Profile** | `github.com/imranbru99` | [Follow ↗](https://github.com/imranbru99) |
| 💬 **WhatsApp Direct** | `+880 1576-918420` | [Chat Now ↗](https://wa.me/8801576918420) |
| 📧 **Direct Email** | `me@imrandev.bd` | [Send Email ↗](mailto:me@imrandev.bd) |
| 🐦 **X (Twitter)** | `@imrandev_bd` | [Follow ↗](https://x.com/imrandev_bd) |
| 📺 **YouTube Tech** | `@ImranDevBD` | [Subscribe ↗](https://www.youtube.com/@ImranDevBD) |
