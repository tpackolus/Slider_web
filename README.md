# 🖥️ IXDE Slider – Info Panel System

Webová aplikácia na správu a prehrávanie digitálneho obsahu na info paneloch (digital signage). Umožňuje jednoducho spravovať slidy cez admin rozhranie a zobrazovať ich na fullscreen prehrávači.

![IXDE](https://img.shields.io/badge/IXDE-Slider-blueviolet)
![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

---

## 📋 Funkcie

- **4 typy slidov** – obrázky, videá, webové stránky (iframe) a vlastný HTML text (WYSIWYG editor)
- **Admin panel** s prihlásením, dark mode a drag & drop radením slidov
- **Fullscreen prehrávač** s automatickým cyklovaním, fade animáciami a overlay hodinami
- **Odpočítavanie** do ďalšieho slidu (pre videá aj statický obsah)
- **Summernote editor** pre tvorbu textových slidov s formátovaním
- **REST API** pre načítanie aktívnych slidov (`api.php`)

---

## 🗂️ Štruktúra projektu

```
├── index.php          # Fullscreen prehrávač slidov
├── admin.php          # Admin panel (správa slidov)
├── api.php            # JSON API – vracia aktívne slidy
├── db.php             # Konfigurácia databázového pripojenia
├── upload.php         # Spracovanie uploadu nového slidu
├── delete.php         # Zmazanie slidu (vrátane súboru)
├── update_order.php   # Aktualizácia poradia slidov (AJAX)
├── logout.php         # Odhlásenie z admin panelu
└── uploads/           # Adresár pre uploadnuté obrázky a videá
```

---

## ⚙️ Požiadavky

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Webový server (Apache / Nginx)
- Modul `mod_rewrite` (voliteľné)

---

## 🚀 Inštalácia

### 1. Vytvorenie databázy

```sql
CREATE DATABASE slider CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE slider;

CREATE TABLE slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL DEFAULT 'Bez názvu',
    type ENUM('image', 'video', 'website', 'text') NOT NULL,
    content TEXT NOT NULL,
    duration INT NOT NULL DEFAULT 10,
    position INT NOT NULL DEFAULT 999,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 2. Konfigurácia pripojenia

Uprav súbor `db.php` a nastav prihlasovacie údaje k databáze:

```php
$host = 'localhost';
$db   = 'slider';
$user = 'tvoj_uzivatel';
$pass = 'tvoje_heslo';
```

### 3. Nastavenie oprávnení

```bash
chmod 755 uploads/
# Uisti sa, že webový server (www-data / apache) má právo zapisovať do uploads/
chown www-data:www-data uploads/
```

### 4. Nasadenie

Skopíruj všetky súbory do webového adresára (napr. `/var/www/html/slider/`) a otvor v prehliadači:

- **Prehrávač:** `https://tvoja-domena.sk/slider/`
- **Admin panel:** `https://tvoja-domena.sk/slider/admin.php`

---

## 🔧 Použitie

### Admin panel

1. Otvor `admin.php` a prihlás sa heslom
2. Vyber typ obsahu (obrázok, video, web stránka alebo text)
3. Vyplň názov, nahraj súbor / zadaj URL / napíš text a nastav trvanie
4. Klikni **Pridať do slidera**
5. Slidy môžeš preusporiadať ťahaním (drag & drop) alebo zmazať

### Prehrávač

- Otvor `index.php` vo fullscreen prehliadači (F11)
- Slidy sa automaticky cyklujú podľa nastaveného poradia a trvania
- Vľavo dole sa zobrazujú hodiny, vpravo dole odpočítavanie do ďalšieho slidu
- Po prehraní všetkých slidov sa automaticky načíta aktuálny zoznam z API

---

## 📡 API

```
GET /api.php
```

Vracia JSON pole aktívnych slidov zoradených podľa pozície:

```json
[
  {
    "id": 1,
    "title": "Uvítací slide",
    "type": "image",
    "content": "uploads/abc123.jpg",
    "duration": 10,
    "position": 0,
    "active": 1
  }
]
```

---

## 🛡️ Bezpečnostné odporúčania

> ⚠️ **Tento projekt je určený pre interné / lokálne nasadenie.** Pred produkčným použitím na verejnej sieti odporúčame:

- **Zmeniť prihlasovacie heslo** a ideálne implementovať `password_hash()` / `password_verify()`
- **Presunúť `db.php`** mimo webroot alebo použiť environment variables pre DB credentials
- **Pridať CSRF tokeny** do formulárov (upload, delete, reorder)
- **Validovať uploady** – whitelist povolených prípon (jpg, png, gif, mp4, webm) a kontrola MIME typu
- **Zmeniť delete na POST** metódu namiesto GET
- **Obmedziť prístup** k `uploads/` adresáru (zakázať spúšťanie PHP skriptov)
- **Pridať `.htaccess`** do `uploads/`:
  ```apache
  <FilesMatch "\.php$">
      Deny from all
  </FilesMatch>
  ```

---

## 🧰 Použité technológie

| Technológia | Účel |
|---|---|
| **PHP 8 + PDO** | Backend, databázové operácie |
| **MySQL** | Ukladanie slidov a ich metadát |
| **Bootstrap 5.3** | UI admin panelu (vrátane dark mode) |
| **Summernote** | WYSIWYG editor pre textové slidy |
| **SortableJS** | Drag & drop radenie slidov |
| **jQuery** | Podpora pre Summernote |
| **Vanilla JS** | Prehrávač, hodiny, odpočítavanie |

---

## 📄 Licencia

Tento projekt je licencovaný pod [MIT licenciou](LICENSE).

---

## 👤 Autor

**IXDE** – Profesionálna správa IT systémov a počítačovej siete

---

*Vyrobené s ❤️ pre jednoduchý digitálny signage.*
