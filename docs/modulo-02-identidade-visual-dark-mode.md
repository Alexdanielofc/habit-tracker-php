# Módulo 2 — Identidade Visual Autoral, Dark Mode e Fonte Local

## Objetivo
Aplicar ao **Habit Tracker** a identidade visual autoral alinhada ao **Portfólio (`alexdanielofc.github.io`)** e ao **Site Gerencial**, com tipografia variável `IBM Plex Sans` 100% auto-hospedada (zero dependência externa), paleta **Slate + Azul**, alternância **Light/Dark Mode** persistente sem *flash* de carregamento (anti-FOUC), navegação responsiva (desktop + mobile) e assinatura `<AlexNunes />`.

---

## Alterações Realizadas

### 1. Fonte Variável `IBM Plex Sans` Auto-Hospedada (`.woff2`)
- **Arquivos adicionados em `public/fonts/`:**
  - `ibm-plex-sans-latin-400-700.woff2`
  - `ibm-plex-sans-latin-ext-400-700.woff2`
- **Configuração:**
  - Declaradas regras `@font-face` (`font-weight: 400 700`, `font-display: swap`, `unicode-range`) em `resources/css/app.css`.
  - Adicionado `<link rel="preload" as="font" type="font/woff2" crossorigin>` no `<head>` de `resources/views/components/layout.blade.php`.
  - Removidas todas as chamadas externas ao Google Fonts e ao plugin Bunny Fonts do `vite.config.js`, garantindo funcionamento 100% offline.

### 2. Design System Autoral (Slate + Azul + Tokens Semânticos)
- **Arquivo:** `resources/css/app.css`
- **Estrutura de Tokens:**
  - Definidos tokens semânticos para superfícies (`--bg`, `--dot`, `--surface`, `--surface-2`, `--line`), tipografia (`--ink`, `--ink-soft`), destaque (`--accent`, `--blu7` a `--blu1`), moldura superior/inferior (`--chrome`, `--chrome-ink`, `--chrome-line`) e estados semânticos (`grn`, `red`, `yel`) tanto em `:root` (modo claro) quanto em `html[data-theme='dark']` (modo escuro).
  - Configurada variante `@custom-variant dark (&:where([data-theme=dark], [data-theme=dark] *));` no Tailwind CSS v4.
  - Criados utilitários reutilizáveis `.starter-mark`, `.ht-card`, `.ht-btn-primary` e `.ht-btn-secondary`.

### 3. Light/Dark Mode Persistente + Prevenção de FOUC
- **Arquivos:**
  - `resources/views/components/layout.blade.php`
  - `resources/views/components/theme-toggle.blade.php`
  - `resources/views/components/icons/sun.blade.php` e `moon.blade.php`
  - `resources/js/app.js`
- **Comportamento:**
  - Script inline síncrono no `<head>` consulta `localStorage.getItem('theme')` (com fallback para `prefers-color-scheme: dark`) e aplica `data-theme="dark"` antes da primeira pintura da página.
  - Botão acessível (`data-theme-toggle`, `aria-pressed`) alterna entre Sol e Lua e persiste a preferência no `localStorage`.

### 4. Header Responsivo, Menu Mobile e Assinatura `<AlexNunes />`
- **Arquivos:**
  - `resources/views/components/header.blade.php`
  - `resources/views/components/navbar.blade.php`
  - `resources/views/components/footer.blade.php`
- **Comportamento:**
  - Barra superior fixa em Slate escuro com selo `HT` (`starter-mark`), links ativos de navegação desktop, alternador de tema, atalho para o GitHub e menu hambúrguer mobile (`#mobile-menu` com suporte à tecla `Escape` e `aria-expanded`).
  - Rodapé autoral exibindo a assinatura `<AlexNunes />` com links para o Portfólio e repositório no GitHub.

### 5. Padronização das Views em Light/Dark Mode e PT-BR
- Atualizadas todas as views (`home`, `login`, `register`, `dashboard`, `habits/create`, `habits/edit`, `habits/history`, `habits/settings`, `contribution`, `title`, `toast` e ícones SVG em `currentColor`) para contraste consistente nos dois temas e textos 100% em Português.

---

## Cobertura de Testes Automatizados
- `tests/Feature/ModuleTwoVisualIdentityTest.php`: verifica presença dos arquivos `.woff2` locais, ausência de chamadas ao Google Fonts, script anti-FOUC no `<head>`, botão `data-theme-toggle`, menu mobile responsivo e assinatura `<AlexNunes />`.
