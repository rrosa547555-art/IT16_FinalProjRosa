# Security Policy Document — Laptop Factory IMS

**Version:** 1.0  
**Date:** March 11, 2026  
**Application:** Laptop Factory Inventory Management System  
**Framework:** Laravel (PHP)

---

## 1. Password Policy

| Rule | Requirement |
|------|-------------|
| Minimum length | 12 characters |
| Complexity | At least 1 uppercase letter, 1 number, 1 special character |
| Hashing algorithm | bcrypt (via `Hash::make()`) |
| Plain-text storage | **Prohibited** — never stored or logged |
| Default passwords | **Prohibited** — every user must set a unique password at registration |
| Password reset | Secure token-based reset via email with time-limited tokens |
| Login throttling | Max 5 failed attempts, then 2-minute lockout |

---

## 2. Authentication & Session Management

- **Login**: Uses Laravel's `AuthenticatesUsers` trait with built-in throttling.
- **Session fixation protection**: `AuthenticateSession` middleware enabled; sessions regenerated on login.
- **Session encryption**: Enabled (`encrypt => true` in `session.php`).
- **Session expiry**: Sessions expire on browser close (`expire_on_close => true`).
- **Cookie security**:
  - `HttpOnly`: true (prevents JavaScript access)
  - `SameSite`: lax (mitigates CSRF)
  - `Secure`: configurable via `SESSION_SECURE_COOKIE` env variable (should be `true` in production with HTTPS)
- **CSRF protection**: Enabled globally via `VerifyCsrfToken` middleware.
- **Logout**: Session invalidated and CSRF token regenerated.

---

## 3. Authorization & Role-Based Access Control (RBAC)

### Roles
| Role | Access Level |
|------|-------------|
| `manager` | Full access: users, categories, products, suppliers, reports, registration |
| `sales_associate` | Customers, product out/sales panel, returns |
| `inventory_staff` | Product in, inventory management |

### Enforcement
- Role-based middleware (`App\Http\Middleware\Role`) applied to all protected routes.
- Unauthorized access returns HTTP 403 with logging of the attempt (user ID, IP, URL).
- All admin routes (user management, registration) restricted to `manager` role.
- Registration is manager-only (no public self-registration).

---

## 4. Data Protection & Encryption

- **Secrets management**: All credentials stored in `.env` file, never committed to version control.
- **`.gitignore`**: Configured to exclude `.env`, vendor, node_modules.
- **Session data**: Encrypted at rest.
- **Password storage**: bcrypt hashed (never reversible).
- **HTTPS enforcement**: Forced via `URL::forceScheme('https')` in production environment.
- **Sensitive fields**: `password` and `password_confirmation` are never flashed to session (`$dontFlash`).

---

## 5. Input Validation & Sanitization

- **Server-side validation**: All form inputs validated using Laravel's validation rules (required, string, email, numeric, min/max, unique, exists, regex, etc.).
- **XSS prevention**:
  - Blade templates use `{{ }}` (auto-escaped) by default.
  - DataTables action columns cast IDs to `(int)` to prevent injection.
  - Image URLs escaped with `e()` helper in DataTables output.
- **SQL injection prevention**: Eloquent ORM with parameterized queries used throughout. No raw user input in SQL statements.
- **CSRF protection**: All POST/PUT/PATCH/DELETE routes protected by `VerifyCsrfToken` middleware.
- **File upload validation**: MIME type validation, file size limits (`max:2048`), sanitized filenames via `Str::slug()`.
- **Mass assignment protection**: Models use `$fillable` arrays; controllers use `$request->only()` for updates.

---

## 6. Error Handling & Logging

- **Debug mode**: Disabled in production (`APP_DEBUG=false`).
- **Error responses**: Generic error messages returned to users; no stack traces, file paths, or internal details exposed.
- **Exception handler**: Custom handler in `App\Exceptions\Handler` returns safe JSON responses for API requests.
- **Logging**: Errors logged via Laravel's logging system (stack driver). Sensitive data (passwords, tokens) never logged.
- **Authorization failures**: Logged with user ID, role, IP address, and requested URL.

---

## 7. Security Headers

The following HTTP security headers are applied to all responses via `SecurityHeaders` middleware:

| Header | Value | Purpose |
|--------|-------|---------|
| `X-Content-Type-Options` | `nosniff` | Prevents MIME-type sniffing |
| `X-Frame-Options` | `SAMEORIGIN` | Prevents clickjacking |
| `X-XSS-Protection` | `1; mode=block` | Browser XSS filter |
| `Referrer-Policy` | `strict-origin-when-cross-origin` | Limits referrer leakage |
| `Permissions-Policy` | `camera=(), microphone=(), geolocation=()` | Restricts browser features |

---

## 8. Rate Limiting

| Endpoint | Limit | Lockout |
|----------|-------|---------|
| Login | 5 attempts | 2 minutes |
| Password reset (email) | 5 requests per minute | Throttled |
| Password reset (submit) | 5 requests per minute | Throttled |
| API endpoints | 60 requests per minute | Per IP |

---

## 9. Backup Plan

- **Database backups**: MySQL dump should be performed daily using `mysqldump` or a scheduled Laravel command.
- **File backups**: Uploaded files in `public/upload/` should be backed up to a separate storage location.
- **Backup storage**: Backups should be stored in a secure, off-site location (e.g., cloud storage).
- **Backup retention**: Retain at least 7 daily backups and 4 weekly backups.
- **Backup testing**: Test restoration from backup at least once per month.

---

## 10. Incident Response Plan

### 10.1 Incident Classification
| Severity | Description | Example |
|----------|-------------|---------|
| Critical | System breach, data exfiltration | Database compromised, credentials leaked |
| High | Unauthorized access, privilege escalation | User accessing admin functions |
| Medium | Failed attack attempts, suspicious activity | Repeated login failures from single IP |
| Low | Minor policy violations | Weak password detected |

### 10.2 Response Procedure
1. **Detection**: Monitor application logs (`storage/logs/laravel.log`) for suspicious activity.
2. **Containment**: Disable affected user accounts; rotate compromised credentials immediately.
3. **Investigation**: Review logs, identify scope and attack vector.
4. **Remediation**: Patch vulnerability, update affected credentials, restore from backup if needed.
5. **Notification**: Inform affected users and relevant stakeholders.
6. **Post-incident review**: Document lessons learned and update security controls.

### 10.3 Key Actions Checklist
- [ ] Rotate all passwords and API keys
- [ ] Regenerate `APP_KEY` (`php artisan key:generate`)
- [ ] Review and clear active sessions
- [ ] Check for unauthorized database changes
- [ ] Update dependencies to patch known vulnerabilities
- [ ] Document the incident timeline and resolution

---

## 11. Development Security Practices

- **No hardcoded credentials**: All secrets in `.env`, never in source code.
- **No dangerous functions**: `eval()`, `exec()`, `system()` are prohibited.
- **Dependency management**: Regular updates via `composer update`; check for advisories with `composer audit`.
- **Code review**: All changes should be reviewed for security implications before deployment.
- **Version control**: `.env` and sensitive files excluded via `.gitignore`.

---

## 12. Checklist Summary

| # | Requirement | Status |
|---|-------------|--------|
| 1 | No hardcoded credentials | ✅ Implemented |
| 2 | Environment variables for secrets | ✅ Implemented |
| 3 | Parameterized queries / ORM | ✅ Implemented |
| 4 | Password hashing (bcrypt) | ✅ Implemented |
| 5 | Strong password policy (12+ chars, complexity) | ✅ Implemented |
| 6 | RBAC with middleware | ✅ Implemented |
| 7 | Session security (encryption, fixation protection) | ✅ Implemented |
| 8 | CSRF protection | ✅ Implemented |
| 9 | Input validation (server-side) | ✅ Implemented |
| 10 | XSS prevention | ✅ Implemented |
| 11 | Error handling (no exposed stack traces) | ✅ Implemented |
| 12 | Security headers | ✅ Implemented |
| 13 | Rate limiting on auth endpoints | ✅ Implemented |
| 14 | HTTPS enforcement (production) | ✅ Implemented |
| 15 | `.gitignore` for secrets | ✅ Implemented |
| 16 | Mass assignment protection | ✅ Implemented |
| 17 | Secure logout (session invalidation) | ✅ Implemented |
| 18 | Access control logging | ✅ Implemented |
