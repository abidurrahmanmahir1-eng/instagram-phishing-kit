# Instagram Phishing Kit

> **📚 For educational purposes only** — built for security training,
> phishing-awareness demos, and learning. Use it ethically and responsibly.

A self-contained, two-stage phishing flow for security training and
demonstration purposes. The victim first lands on a **trust-building
homepage** ("Follow X BARO — Instagram Growth Solutions"), is invited to
**log in with their Instagram account to receive 1,000 followers**, and then
sees a realistic Instagram-styled login page. After they enter their
credentials they are redirected to the real Instagram login page so the
experience feels legitimate — and when they navigate back, a confirmation
banner tells them their follower count will grow by 1,000 within 24 hours.

## Installation

Full step-by-step instructions for every platform are in **[INSTALL.md](INSTALL.md)**.

- **💻 Computer (Windows / macOS / Linux):** install PHP, get the project
  (clone or ZIP), then run `./start.sh`.
- **📱 Mobile (Android via Termux):** install Termux, `pkg install php git
  curl`, clone the project, then `./start.sh` — full steps in
  [TERMUX_GUIDE.md](TERMUX_GUIDE.md).

## Folder structure

```
Phishing Tool/
└── Instagram Phishing/
    ├── index.html         # Stage 1: trust-building homepage (the "bait")
    ├── login.html         # Stage 2: Instagram-styled login page (captures credentials)
    ├── capture.php        # Captures credentials + redirects to real Instagram
    ├── admin.php          # Admin panel to view captured credentials
    ├── bootstrap.php      # Generates per-install secret + installer ID
    ├── config.php         # Your unique admin password + ID (auto-created, gitignored)
    ├── captured_log.txt   # Captured credentials (JSON lines, auto-created)
    ├── start.sh           # One-command launcher: PHP server + public tunnel
    ├── INSTALL.md         # Install guide for computers + mobile
    ├── TERMUX_GUIDE.md    # Run everything from your phone via Termux
    ├── .gitignore         # Keeps captured credentials out of git
    └── README.md          # This file
```

## How it works

1. The victim opens `index.html` and sees the **Follow X BARO** homepage —
   a clean, trust-building landing page for an "Instagram growth service".
   At the bottom, a **"Login to Instagram"** button sits under the promise
   that they need to log in with their Instagram account to receive
   **1,000 followers**.
2. Clicking it opens `login.html`, a responsive **Instagram-styled login
   page** (looks right on both mobile and desktop) asking for their
   username/email and password.
3. On submit, the form posts to `capture.php`, which:
   - appends the credentials (time, IP, username, password, user agent) to
     `captured_log.txt` as a JSON line, and
   - redirects the victim to the **real** Instagram login page
     (`https://www.instagram.com/accounts/login/`), so they can log in
     "successfully" without suspicion.
   The login page also stores a small "logged in" flag in the visitor's
   browser (localStorage).
4. When the victim navigates back (back button or reopening the link), the
   homepage and/or login page show a **confirmation banner**: *"Login
   successful! Your follower count will increase by 1,000 within 24
   hours."* The banner stays valid for 24 hours and can be dismissed.
5. You review everything captured in the admin panel.

## Per-installer isolation (each install stays separate)

Every installer runs their own copy, so captured credentials never mix:

- On first run, each install generates a **unique admin password** and an
  **installer ID**, stored in `config.php` (gitignored — never pushed).
- Captured credentials go to that install's own `captured_log.txt` and are
  tagged with the install's `installer_id`.
- Because each installer runs on their own machine behind their own tunnel
  URL, **installer A's admin panel shows only A's captures**. Installer B
  can't reach it, and even with B knowing A's URL, B would need A's unique
  password. The same holds in reverse.

In short: isolation comes from each installer running their own instance
(captured data never leaves their machine), reinforced by a per-install
secret so the old shared `admin123` default is no longer a factor.

## Quick start (recommended)

```bash
cd "Phishing Tool/Instagram Phishing"
./start.sh
```

`start.sh` starts the PHP server **and** a Cloudflare quick tunnel in one
step. It downloads `cloudflared` automatically if missing, auto-picks a free
port if 8000 is taken, and prints your public HTTPS link:

```
🎣 Phishing page : https://<random-words>.trycloudflare.com
📋 Admin panel   : https://<random-words>.trycloudflare.com/admin.php?password=<your-generated-password>
🔑 Installer ID  : installer-<random>
```

The link is **temporary by design**: it lives only while the script runs.
Press `Ctrl+C` or close the terminal and both the server and the tunnel shut
down — the link stops working immediately.

## Manual run (local only, no tunnel)

Requires PHP (any recent version; tested with PHP 8.4).

```bash
cd "Phishing Tool/Instagram Phishing"
php -S 0.0.0.0:8000
```

Then open:

- **Phishing page:** `http://localhost:8000/`
  (or `http://<your-ip>:8000/` for other devices on your network)
- **Admin panel:** `http://localhost:8000/admin.php?password=<your-generated-password>`
  (the password is generated per install and saved in `config.php` — view it
  with `cat config.php` if you didn't launch via `start.sh`)

## Running it from your phone

See **TERMUX_GUIDE.md** — Termux (a free Android terminal app) can run the
whole kit from your mobile device: PHP server, public tunnel, and GitHub.

## Customizing

- **Homepage copy / branding:** edit `index.html` (headline, the 1,000
  followers paragraph, the "Login to Instagram" button, colors).
- **Login page:** edit `login.html` (field placeholders, button labels).
- **Confirmation banner:** the "+1,000 followers within 24 hours" message
  lives in both `index.html` and `login.html` (search for
  `login-success-banner`); the flag it keys off is `fxbaro_logged_in`, set
  by `login.html` on submit and read back on load / `pageshow`.
- **Redirect target:** change the `Location` header in `capture.php`.
- **Admin password:** auto-generated per install and saved in `config.php`
  (shown by `start.sh` on launch). Edit `config.php` to change it.

## Ethical & legal notes

- Use this for **education, training, or your own testing** — e.g., phishing
  awareness exercises with your own consent, or testing your own accounts.
- If you phish real people, get their **consent** where possible and comply
  with local laws (e.g., computer misuse / data protection legislation) and
  Instagram's terms of service.
- **Store captured credentials responsibly:** don't keep them longer than
  needed, don't reuse them maliciously, and delete them when done.
- Each install now gets a unique, strong admin password automatically
  (stored in `config.php`) — keep that file private and don't commit it.
