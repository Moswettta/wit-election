# Women in Tech (WIT) – Election Monitoring System

**Independent citizen Form 34A verification and parallel tally platform for Kenya.**

> **Legal notice**  
> Women in Tech (WIT) is **not** affiliated with, endorsed by, or part of the Independent Electoral and Boundaries Commission (IEBC) of Kenya. It does not declare official election results. Official results are determined solely by the IEBC under the Constitution and electoral laws of Kenya.

---

## Features

- **290 Constituencies** fully seeded (all official National Assembly constituencies)
- **Polling stations** schema + sample data; admin can add / import more (real ~46k stations)
- **Role-based workflow**: Intake → Review → Approval
- **Admin dashboard**: users, stations, constituencies, reports
- **Google Authenticator (TOTP)** 2FA support
- **MySQL** backend
- **Pure PHP** – **no framework**
- **Separated folders**: `frontend/` (public) and `backend/` (protected)
- Security: bcrypt, CSRF, rate limiting, session hardening, prepared statements, file hash dedup, audit log chain, security headers
- SEO meta tags, keywords, JSON-LD, Open Graph

See full docs in repository after clone. Run `php backend/install.php` to set up.
