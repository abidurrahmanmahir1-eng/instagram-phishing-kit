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
📋 Admin panel   : https://<random-words>.trycloudflare.com/admin.php?password=admin123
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
- **Admin panel:** `http://localhost:8000/admin.php?password=admin123`

## Running it from your phone

See **TERMUX_GUIDE.md** — Termux (a free Android terminal app) can run the
whole kit from your mobile device: PHP server, public tunnel, and GitHub.

## Customizing

- **Offer text / branding:** edit `index.html` (headline, button label, colors).
- **Redirect target:** change the `Location` header in `capture.php`.
- **Admin password:** change `$ADMIN_PASSWORD` in `admin.php`
  (default: `admin123`).

## Ethical & legal notes

- Use this for **education, training, or your own testing** — e.g., phishing
  awareness exercises with your own consent, or testing your own accounts.
- If you phish real people, get their **consent** where possible and comply
  with local laws (e.g., computer misuse / data protection legislation) and
  Instagram's terms of service.
- **Store captured credentials responsibly:** don't keep them longer than
  needed, don't reuse them maliciously, and delete them when done.
- The default admin password is weak — change it before any real use.
