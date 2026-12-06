# Módulo 9 — Blindagem Pré-Publicação (OWASP 2025 + LGPD + WCAG 2.2 + Backup)

## Objetivo
Atender integralmente ao checklist de prontidão para produção nas dimensões de **Segurança (OWASP Top 10 2025)**, **Privacidade e LGPD (Lei nº 13.709/2018)**, **Acessibilidade (WCAG 2.2 / ABNT NBR 17225:2025)**, **Resiliência de UX/SEO** e **Operação (Backup & Restauração verificada)**.

---

## Alterações Realizadas

### 1. Cadeia de Suprimentos (`composer audit`)
- Atualizado `symfony/yaml` para `v8.2.0+`, eliminando a `CVE-2026-123792` e atingindo **0 vulnerabilidades conhecidas** (`No security vulnerability advisories found`).

### 2. Cabeçalhos de Segurança HTTP (`SecurityHeadersMiddleware`)
- **Arquivo:** `app/Http/Middleware/SecurityHeadersMiddleware.php` (registrado no grupo `web` em `bootstrap/app.php`).
- **Cabeçalhos aplicados:**
  - `Content-Security-Policy` (`default-src 'self'`, `frame-ancestors 'self'`, `base-uri 'self'`, `form-action 'self'`, `font-src 'self' data:`, `img-src 'self' data:`)
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
  - `Strict-Transport-Security: max-age=31536000; includeSubDomains` (automático sob HTTPS).

### 3. Resiliência de Formulários, Rate Limiting e Páginas de Erro Customizadas
- **`resources/js/app.js`:** trava global contra clique duplo (*double-submit*) em formulários não-`GET` com feedback visual de carregamento, restauração via `pageshow` (*bfcache*) e envio delegado `data-auto-submit` nos checkboxes.
- **`routes/web.php`:** aplicado `throttle:5,1` também no cadastro (`POST /register`) e na exclusão de conta (`DELETE /dashboard/conta`).
- **`resources/views/errors/`:** telas customizadas em Português e adaptadas ao Light/Dark Mode para `403`, `404`, `419` (Sessão expirada), `429` (Muitas solicitações) e `500` (sem expor detalhes internos).

### 4. Privacidade, LGPD e Termos de Uso
- **Páginas públicas:** `/privacidade` (`resources/views/privacy.blade.php`) e `/termos` (`resources/views/terms.blade.php`) linkadas no rodapé e no cadastro.
- **Direito de Eliminação (LGPD Art. 18, VI):** `AccountController::destroy()` + `DeleteAccountRequest` + modal `<dialog>` em `habits/settings.blade.php`, exigindo senha atual (`current_password`) para apagar permanentemente o usuário e todos os hábitos/logs em cascata, mantendo a **Conta Demo protegida**.

### 5. Acessibilidade (WCAG 2.2) e SEO
- **Skip Link:** link *"Pular para o conteúdo principal"* no primeiro `Tab` apontando para `<main id="conteudo-principal" tabindex="-1">`.
- **`aria-invalid="true"`** nos campos com erro de validação, `<meta name="description">` em `layout.blade.php` e `public/robots.txt` ajustado (`Disallow: /dashboard/`).

### 6. Backup e Restauração Verificada (`SHA-256`)
- Adicionados `backup.bat` (`scripts/executar-backup.ps1`) e `restaurar.bat` (`scripts/restaurar-backup.ps1`) com validação criptográfica `.sha256` antes da restauração.
