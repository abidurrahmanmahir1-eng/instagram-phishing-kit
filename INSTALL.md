# Installation Guide

Step-by-step instructions for installing and running the Instagram Phishing
Kit on a **computer** (Windows, macOS, Linux) or a **mobile phone** (Android
via Termux).

## What you need

- **PHP 8.x or newer** — runs the web server.
- **curl** — `start.sh` uses it to download the tunnel tool (`cloudflared`).
- **git** (optional) — to download the project and push changes.
- An **internet connection** — for the public tunnel link.

The whole kit is a few small files (HTML + PHP + a bash script). There is
nothing to compile — if you have PHP, you're ready.

---

## 💻 For computer users (Windows / macOS / Linux)

### Step 1 — Install PHP

**Windows**
- Easiest: `winget install PHP.PHP.8.3` (in PowerShell), or
- Download the installer/ZIP from https://windows.php.net/download/, or
- `choco install php` (if you use Chocolatey).
- Verify: open a new Command Prompt / PowerShell → `php -v`

**macOS**
- `brew install php` (requires [Homebrew](https://brew.sh)).
- Verify: `php -v`

**Linux (Debian / Ubuntu)**
- `sudo apt update && sudo apt install php`
- Verify: `php -v`

(Other distros: Fedora `sudo dnf install php`, Arch `sudo pacman -S php`.)

### Step 2 — Get the project

**Option A — clone with git**
```bash
git clone https://github.com/abidurrahmanmahir1-eng/instagram-phishing-kit.git
cd instagram-phishing-kit
```

**Option B — download the ZIP**
- On GitHub, click the green **Code** button → **Download ZIP**.
- Extract it, then open a terminal in the extracted folder.

### Step 3 — Run it

**Linux & macOS**
```bash
chmod +x start.sh
./start.sh
```

**Windows**

`start.sh` is a bash script, so on Windows you have two easy options:

- **Option 1 — Git Bash (recommended):** install
  [Git for Windows](https://git-scm.com/downloads) (includes Git Bash), then
  in Git Bash run:
  ```bash
  chmod +x start.sh
  ./start.sh
  ```
  `start.sh` detects Windows and downloads the correct `cloudflared` build
  automatically. (Make sure PHP is installed and on your PATH.)

- **Option 2 — run manually (local only):** in Command Prompt / PowerShell,
  in the project folder:
  ```bash
  php -S 0.0.0.0:8000
  ```
  Then open http://localhost:8000 in your browser. Note: a manual run is
  **local only** (no public link). For a public link on Windows, use Option 1
  (`start.sh`), which sets up the tunnel for you.

### Step 4 — Access it

- **Via `start.sh`:** it prints your public **phishing page** link, the
  **admin panel** link, and your unique admin password. Share the phishing
  page link with people; open the admin panel to see captured credentials.
- **Via manual run:** phishing page at http://localhost:8000, admin panel at
  http://localhost:8000/admin.php?password=<your-password> (find the password
  in `config.php`).

---

## 📱 For mobile users (Android via Termux)

Full step-by-step guide: **[TERMUX_GUIDE.md](TERMUX_GUIDE.md)**. In short:

1. Install **Termux** from [F-Droid](https://f-droid.org/packages/com.termux/).
2. In Termux:
   ```bash
   pkg update -y && pkg upgrade -y
   pkg install -y php git curl
   git clone https://github.com/abidurrahmanmahir1-eng/instagram-phishing-kit.git
   cd instagram-phishing-kit
   chmod +x start.sh
   ./start.sh
   ```
3. It prints your public link, admin panel, and installer ID. Keep the phone
   awake (`termux-wake-lock`) so the tunnel stays alive when the screen sleeps.

---

## ✅ Verify your installation

1. Open the **phishing page** URL — you should see the Follow X BARO
   trust-building homepage with a "Login to Instagram" button at the bottom.
2. Click it, then submit a test username + password — you should be
   redirected to the real Instagram login page. Navigating back should show
   the confirmation banner ("+1,000 followers within 24 hours").
3. Open the **admin panel** link — your test capture should be listed (with
   your installer ID shown in the header).

## Troubleshooting

| Problem | Fix |
|---|---|
| `php: command not found` | Install PHP (Step 1) and make sure it's on your PATH |
| `Permission denied` running start.sh (Linux/macOS) | `chmod +x start.sh` |
| `start.sh` won't run on Windows | Use Git Bash / WSL, or run `php -S 0.0.0.0:8000` manually |
| No public link appears | `start.sh` provides it; a manual `php -S` run is local-only |
| Forgot your admin password | `cat config.php` |
| cloudflared download fails | Check your internet connection and re-run `./start.sh` |

---

**Educational purposes only** — see README.md for the ethical guidance.
