# Cloudflare (Free) WAF / Bot protections — suggested rules

Cloudflare free plan doesn't allow all enterprise WAF features, but you *can* add helpful Firewall Rules and Rate Limiting (depending on plan availability).

## A) Firewall Rules (recommended)
Create rules in: **Security → WAF → Firewall rules** (or **Security → Events** depending on UI).

### 1) Block obvious bad bots by UA
Expression:
```
(http.user_agent contains "sqlmap") or
(http.user_agent contains "nikto") or
(http.user_agent contains "acunetix") or
(http.user_agent contains "nmap")
```
Action: **Block**

### 2) Challenge admin area (bot friction)
Expression:
```
(http.request.uri.path contains "/admin")
```
Action: **Managed Challenge** (or **JS Challenge**)

### 3) Block access to sensitive files
Expression:
```
(http.request.uri.path matches "(?i).*(\.env|\.git|composer\.json|composer\.lock|package\.json|webpack\.config).*")
```
Action: **Block**

### 4) Block suspicious query strings (basic)
Expression:
```
(lower(http.request.uri.query) contains "union select") or
(lower(http.request.uri.query) contains "<script") or
(lower(http.request.uri.query) contains "../")
```
Action: **Managed Challenge** (or **Block** if you get many attacks)

## B) Rate limiting (if available on your plan)
Target endpoints:
- `/login`
- `/admin/login`
- `/request-service`

Suggested limits:
- 10 requests / 1 minute per IP (action: Block 10 minutes)

## C) Always use HTTPS
Enable:
- **SSL/TLS → Full (strict)** (recommended with origin cert / Let's Encrypt)
- **Always Use HTTPS**
- **HSTS** (after verifying site works)

> Tip: If you use Cloudflare, ensure your origin (Ubuntu) also enforces HTTPS and has proper certificates.
