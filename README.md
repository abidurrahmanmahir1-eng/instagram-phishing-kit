# Instagram Phishing Kit

> **📚 For educational purposes only** — built for security training,
> phishing-awareness demos, and learning. Use it ethically and responsibly.

A self-contained, Instagram-styled phishing page for security training and
demonstration purposes. The victim is lured in with a **"1,000 free
followers"** offer, enters their credentials, and is then redirected to the
real Instagram login page so the experience feels legitimate.

## Folder structure

```
Phishing Tool/
└── Instagram Phishing/
    ├── index.html         # The phishing landing page (the "bait")
    ├── capture.php        # Captures credentials + redirects to real Instagram
    ├── admin.php          # Admin panel to view captured credentials
    ├── bootstrap.php      # Generates per-install secret + installer ID
    ├── config.php         # Your unique admin password + ID (auto-created, gitignored)
    ├── captured_log.txt   # Captured credentials (JSON lines, auto-created)
    ├── start.sh           # One-command launcher: PHP server + public tunnel
    ├── TERMUX_GUIDE.md    # Run everything from your phone via Termux
    ├── .gitignore         # Keeps captured credentials out of git
    └── README.md          # This file
```

## How it works

1. The victim opens `index.html` and sees an Instagram-styled page offering
   **1,000 free followers** for logging in.
2. They enter their Instagram username/email and password.
3. The form posts to `capture.php`, which:
   - appends the credentials (time, IP, username, password, user agent) to
     `captured_log.txt` as a JSON line, and
   - redirects the victim to the **real** Instagram login page
     (`https://www.instagram.com/accounts/login/`), so they can log in
     "successfully" without suspicion.
4. You review everything captured in the admin panel.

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

- **Offer text / branding:** edit `index.html` (headline, button label, colors).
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
