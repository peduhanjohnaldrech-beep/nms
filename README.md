# NMS — Nutrition Monitoring System

A nutrition monitoring platform for the City/Municipal Health Unit Nutrition Department. Tracks children 0–59 months across OPT, DSP, and MNS programs. Consists of a **PHP web system** for coordinators and encoders, and a **Flutter Android app** for field health workers.

- **Web:** https://kabnms.duckdns.org
- **API:** https://kabnms.duckdns.org/api
- **Web repo:** https://github.com/peduhanjohnaldrech-beep/nms
- **Mobile repo:** https://github.com/peduhanjohnaldrech-beep/nmsMobile

---

## System Overview

```
┌─────────────────────────────────────────────────────────────┐
│                   NMS Web System (PHP)                      │
│   Nutrition Coordinators, Midwives, Encoders, BNS/BHW       │
│   https://kabnms.duckdns.org                                │
└───────────────────────────┬─────────────────────────────────┘
                            │  REST API (/api/*)
                            │  Bearer token auth
┌───────────────────────────▼─────────────────────────────────┐
│               NMS Mobile App (Flutter/Android)              │
│        BHW, BNS, Midwife — field data entry & sync          │
└───────────────────────────┬─────────────────────────────────┘
                            │
                            │  MySQL (kabnms.duckdns.org)
┌───────────────────────────▼─────────────────────────────────┐
│                  Shared MySQL Database                       │
│          DigitalOcean Droplet — /var/www/nms                 │
└─────────────────────────────────────────────────────────────┘
```

---

## User Roles

| Role | Web | Mobile | Scope |
|------|-----|--------|-------|
| **admin** (Nutrition Coordinator) | Full access | Full access | System-wide |
| **nutritionist** | All clinical features, reports | Full access | System-wide |
| **midwife** | Beneficiaries, assessments, validation, reports | Assessments, validation queue | Assigned barangay |
| **bns** (Barangay Nutrition Scholar) | Beneficiaries, assessments, programs, reports | Full field features | Assigned barangay |
| **bhw** (Barangay Health Worker) | Web login disabled | Register beneficiaries, record assessments | Assigned barangay |
| **encoder** | Add/edit beneficiaries and assessments, no deletions | — | System-wide |

---

## Web System

**Path:** `C:\xampp\htdocs\nms`
**Stack:** PHP 8, Custom MVC, MySQL, Bootstrap 5.3, Chart.js

### Features

#### Beneficiary Management
- Register children 0–59 months with full address, guardian, and socioeconomic data
- Name fields validate letters only — no numbers or special characters (Ñ/ñ, hyphens, periods, apostrophes allowed)
- Soft delete with Trash / Restore; duplicate detection on add/edit
- Data completeness indicator on each profile
- BHW/BNS scoped to their assigned barangay

#### Assessments
- Record weight, height, and MUAC per OPT period (January / July)
- WHO Z-score computation (WFA, HFA, WFL/H) with nutritional status classification
- Growth chart with WHO reference lines (−3SD, −2SD, median)
- Batch assessment entry for quick OPT weighing
- Validation workflow: BHW/BNS submissions start as `pending`; midwife/admin validates
- Assessment create form only shows beneficiaries with no existing assessment for the current year

#### Programs
- **OPT** — enrollment per period, eligible list, barangay coverage
- **DSP** — feeding program enrollments; pre/post weight outcome tracking via `dsp_monitoring` table (scoped per enrollment); Masterlist view; auto-enrollment when child is flagged malnourished (Enroll All)
- **MNS** — Vitamin A (February/August rounds), MNP, and LNS-SQ distributions; real-time eligibility lists; LNS-SQ eligibility requires age 6–24 months plus nutritional status criteria
- Custom programs via Program Manager
- TCL Master List uses year-end age calculation (`CONCAT(year, '-12-31')`) so children who age out mid-year are still included in their valid year

#### Dispensing Tracker
- Unified log of all supplement/medicine dispensing (MNS auto-populates here)
- Filter by year, program, barangay, purok, or specific beneficiary
- **Due This Month** tab — enrolled beneficiaries with no dispensing record for the selected month
- Quick Dispense modal directly from the Due list; Edit and Delete existing records
- Monthly MNS log (MNP, LNS-SQ, Vitamin A) for the selected month
- Excel and CSV export

#### Barangay Management
- Full CRUD: add, rename, delete barangays
- Rename cascades automatically to all beneficiary records
- Delete blocked if barangay still has beneficiaries
- Per-barangay beneficiary counts

#### Import / Export
- Excel import with preview and row-level validation (Standard format and OPT Plus)
- **OPT Plus** — imports directly from the official eOPT Community Level Tool (21-sheet workbook); reads barangay from E6, data from row 10 of `Nut_StatusTool`
- **eOPT Export** — generates a fully-populated eOPT `.xlsx` workbook
- **eOPT Region 6 Export** — Region 6 format workbook

#### Reports
- OPT, DSP, MNS, Outcome, Summary, Period Comparison, Distribution reports
- CSV / Excel export for all reports

#### Admin Tools
- User management, Program Manager, Activity log, Database backup
- Email OTP for admin login (Resend HTTP API — SMTP blocked by DigitalOcean network)
- Back button auto-appears on all sub-pages via breadcrumb bar in `layout.php`

### Quick Start (Local)

```bash
# 1. Install dependencies
cd C:\xampp\htdocs\nms
composer install

# 2. Create and import database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS nms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root nms < database/nms_mysql.sql

# 3. Configure .env
APP_URL=http://localhost/nms/public
APP_ENV=production

# 4. Start Apache in XAMPP, then browse to:
#    http://localhost/nms/public
# Or use built-in server:
start.bat    # → http://127.0.0.1:3000
```

**Default login:** `admin` / `Admin@1234`

### Key Files

| File | Purpose |
|------|---------|
| `public/index.php` | Entry point — all routes defined here |
| `app/views/layout.php` | Main layout and sidebar nav |
| `app/controllers/AuthApiController.php` | Login, OTP verify/resend, logout |
| `app/controllers/DispensingApiController.php` | Dispensing CRUD + export |
| `app/controllers/BarangayApiController.php` | Barangay CRUD |
| `app/controllers/ProgramApiController.php` | DSP masterlist, enroll-all, MNS, OPT |
| `app/controllers/ReportApiController.php` | Reports + eOPT exports |
| `app/models/DispensingRecord.php` | Dispensing CRUD + Due This Month query |
| `app/models/Import.php` | Standard and OPT Plus import parsers |
| `app/helpers/ZScoreHelper.php` | WHO Z-score calculations |
| `app/helpers/EoptExport.php` | eOPT workbook generation |
| `docs/DATABASE.md` | Table and column reference |
| `docs/DEPLOYMENT.md` | Full setup and troubleshooting guide |

---

## Mobile App

**Path:** `C:\xampp\htdocs\nms_mobile`
**Stack:** Flutter 3.32.2, Dart 3.8.1, Provider, sqflite, flutter_secure_storage

### Features

#### Auth
- Bearer token login; session persisted securely on-device via `flutter_secure_storage`
- Admin login requires email OTP (same flow as web); Resend OTP button on verify screen
- Offline login with cached credentials after first successful login
- **Login attempt limit:** 5 failed attempts triggers a 5-minute lockout with live countdown

#### Beneficiary Management
- Register, view, edit child beneficiaries; scoped to assigned barangay for BHW/BNS
- Trash / Restore; duplicate detection online (API) and offline (local SQLite check)
- Name fields enforce letters-only input via `FilteringTextInputFormatter`
- Date of birth picker normalizes to local midnight to prevent UTC timezone shifts
- Follow-up list

#### Assessments
- Record weight, height, MUAC; auto OPT period detection
- Assessment form only lists beneficiaries with no existing assessment for the current year

#### Programs
- **OPT tab** — list of assessments with nutritional status per period/year; search bar
- **DSP tab** — enrollments list with search bar; Masterlist screen (pre/post weight from `dsp_monitoring`, gain, check count); Enroll All button
- **MNS tab** — Vitamin A, MNP, LNS-SQ; real-time eligibility panel; search bar per sub-tab; alphabetical sort (case-insensitive); LNS-SQ eligibility 6–24 months; age group auto-set from DOB
- **Others tab** — custom programs configured by admin

#### Dispensing
- Full dispensing log with edit (pencil) and swipe-to-delete
- Create and edit dispensing records
- CSV export of dispensing records

#### Validation
- **Validation Queue** — midwife/admin reviews and validates pending submissions
- **My Submissions** — BHW/BNS/encoder tracks their own submitted records

#### Reports
- OPT, DSP, MNS, summary reports by barangay
- eOPT export and eOPT Region 6 export buttons

#### Admin (admin role only)
- User Management, Program Manager, Barangay Management (full CRUD), Activity Log

#### Offline & Sync
- Local SQLite database via `sqflite`; records created offline sync on next connection
- Auto-sync banner when device comes back online
- Duplicate check falls back to local SQLite query when offline

### Build

```bash
cd C:\xampp\htdocs\nms_mobile

# Debug
flutter build apk --debug --target-platform android-arm64

# Release
flutter build apk --release --target-platform android-arm64
# Output: build\app\outputs\flutter-apk\app-release.apk
```

Install by transferring the APK to the device. Enable "Install from unknown sources" if prompted.

### API URL

Default: `https://kabnms.duckdns.org/api` (set in `lib/config/app_config.dart`)

Can be changed at runtime via the Settings icon on the login screen (stored in SharedPreferences).

### Key Files

| File | Purpose |
|------|---------|
| `lib/main.dart` | App entry, theme, routes, main shell, drawer nav |
| `lib/config/app_config.dart` | Base URL config, app constants |
| `lib/services/api_service.dart` | All HTTP calls (singleton) |
| `lib/services/auth_provider.dart` | Auth state (ChangeNotifier) |
| `lib/services/local_db_service.dart` | SQLite operations |
| `lib/services/sync_service.dart` | Push/pull sync |
| `lib/screens/login/login_screen.dart` | Login UI |
| `lib/screens/login/otp_verify_screen.dart` | OTP input + resend |
| `lib/screens/dispensing/dispensing_screen.dart` | Dispensing list + edit/delete/export |
| `lib/screens/programs/programs_screen.dart` | DSP / MNS / OPT / Others tabs |
| `lib/screens/dsp/dsp_masterlist_screen.dart` | DSP masterlist with weights and gain |
| `lib/screens/admin/barangay_screen.dart` | Barangay CRUD |
| `lib/screens/reports/reports_full_screen.dart` | Full reports + eOPT exports |

---

## API Reference

All endpoints are prefixed `/api/`. Authentication via `Authorization: Bearer <token>`.

### Auth
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/login` | Login — returns token or OTP challenge |
| POST | `/api/auth/verify-otp` | Verify OTP code, returns token |
| POST | `/api/auth/resend-otp` | Resend OTP email |
| POST | `/api/auth/logout` | Invalidate token |
| GET | `/api/auth/me` | Get current user |

### Beneficiaries
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET/POST | `/api/beneficiaries` | List / create |
| GET/PUT | `/api/beneficiaries/{id}` | Detail / update |
| DELETE | `/api/beneficiaries/{id}` | Soft delete |
| POST | `/api/beneficiaries/{id}/restore` | Restore from trash |
| GET | `/api/beneficiaries/trash` | Trash list |
| GET | `/api/beneficiaries/followup` | Follow-up list |
| GET | `/api/beneficiaries/check-duplicate` | Duplicate check |
| POST | `/api/beneficiaries/{id}/submit` | Submit for validation |
| GET | `/api/beneficiaries/{id}/programs` | Program history |

### Assessments
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET/POST | `/api/assessments` | List / create |
| POST | `/api/assessments/batch` | Batch submit |
| GET/PUT | `/api/assessments/{id}` | Detail / update |
| DELETE | `/api/assessments/{id}` | Delete |

### Programs — DSP
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/programs/dsp` | Enrollments list |
| GET | `/api/programs/dsp/masterlist` | Masterlist with pre/post weights |
| POST | `/api/programs/dsp/enroll` | Enroll one beneficiary |
| POST | `/api/programs/dsp/enroll-all` | Auto-enroll all eligible (SUW/UW) |
| POST | `/api/programs/dsp/update` | Update enrollment |
| POST | `/api/programs/dsp/discharge` | Discharge |
| GET/POST | `/api/programs/dsp/monitoring` | Monitoring records |

### Programs — MNS
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/programs/mns` | MNS data (?tab=vitaminA\|mnp\|lnssq\|defaulter) |
| POST | `/api/programs/mns/vitamina` | Record Vitamin A |
| POST | `/api/programs/mns/mnp` | Record MNP |
| POST | `/api/programs/mns/lnssq` | Record LNS-SQ |
| GET | `/api/programs/mns/distribution-status` | Monthly distribution status |

### Programs — OPT
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/programs/opt` | OPT assessments list |

### Dispensing
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/dispensing` | List records |
| POST | `/api/dispensing` | Create record |
| POST | `/api/dispensing/{id}/update` | Update record |
| DELETE | `/api/dispensing/{id}` | Delete record |
| GET | `/api/dispensing/export` | Export CSV/Excel |

### Barangays
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/barangays` | List with beneficiary counts |
| POST | `/api/barangays` | Create barangay |
| PUT | `/api/barangays/{id}` | Rename (cascades to beneficiaries) |
| DELETE | `/api/barangays/{id}` | Delete (blocked if has beneficiaries) |

### Reports
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/reports/summary` | Summary report |
| GET | `/api/reports/opt` | OPT report |
| GET | `/api/reports/dsp` | DSP report |
| GET | `/api/reports/mns` | MNS report |
| GET | `/api/reports/export` | Export (type=opt\|dsp\|mns_vita\|mns_mnp\|mns_lns) |
| GET | `/api/reports/export-eopt` | eOPT workbook export |
| GET | `/api/reports/export-eopt-region6` | eOPT Region 6 export |

### Users & Admin
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET/POST | `/api/users` | List / create users |
| PUT | `/api/users/{id}` | Update user |
| DELETE | `/api/users/{id}` | Delete user |
| GET | `/api/stats/dashboard` | Dashboard stats |
| GET | `/api/sync/pull` | Pull server data |
| POST | `/api/sync/push` | Push local records |

---

## Production Server

| Item | Value |
|------|-------|
| Host | DigitalOcean Droplet — 152.42.197.110 (Singapore, SGP1) |
| OS | Ubuntu 24.04 LTS |
| Stack | Nginx + PHP 8.3-FPM + MySQL |
| Web URL | https://kabnms.duckdns.org |
| API URL | https://kabnms.duckdns.org/api |
| Files | /var/www/nms |
| Email | Resend HTTP API (`RESEND_API_KEY` in `.env`), from `onboarding@resend.dev` |
| SSH | Blocked by local ISP — use DigitalOcean web console |

### Deploy Web Updates

```bash
# 1. Local (Git Bash)
cd /c/xampp/htdocs/nms
git add .
git commit -m "description"
git push

# 2. Server (DigitalOcean web console)
cd /var/www/nms && git pull && composer install --no-dev
```

---

## Database Tables

| Table | Description |
|-------|-------------|
| `users` | System accounts with role-based access |
| `barangays` | Managed barangay list; rename cascades to `beneficiaries.barangay` |
| `beneficiaries` | Child beneficiary records (soft-deletable) |
| `assessments` | Anthropometric measurements and Z-scores |
| `programs` | Program definitions (OPT, DSP, MNS, and custom) |
| `program_enrollments` | OPT/DSP/custom program enrollment records |
| `vitamin_a_records` | Vitamin A distribution records |
| `mnp_records` | Micronutrient Powder distribution records |
| `lns_sq_records` | LNS-SQ distribution records |
| `dispensing_records` | All supplement/medicine dispensing |
| `api_tokens` | Mobile bearer tokens |
| `api_otp_challenges` | Admin OTP challenges (auto-created on first use) |
| `activity_logs` | Timestamped audit trail of all user data actions |
| `who_growth_standards` | WHO LMS values for Z-score calculations |

See `docs/DATABASE.md` for full column reference and relationships.

---

## Security

- CSRF token validation on all POST forms (web)
- Passwords hashed with bcrypt
- PDO prepared statements throughout (no SQL injection)
- XSS prevention via `htmlspecialchars()` on all output
- Role-based access control on every route
- BHW/BNS data isolation by assigned barangay
- Email OTP for admin login (Resend API)
- Bearer token auth for mobile API
- Mobile login lockout: 5 failed attempts → 5-minute lockout with live countdown
- Name field validation blocks special characters / numbers on both web and mobile

---

*NMS — Nutrition Monitoring System — December 2026 | v1.3*
