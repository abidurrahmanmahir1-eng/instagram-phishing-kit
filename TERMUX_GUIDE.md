# Running the Kit from Your Phone with Termux

Termux is a free Android terminal app that gives you a full Linux
environment on your phone. You can run the PHP server, the public tunnel,
and even manage the GitHub repo — all from your mobile device.

## 1. Install Termux

- **Recommended:** install from [F-Droid](https://f-droid.org/packages/com.termux/)
  (the Google Play build is outdated).
- Open the app once installed — the first launch sets up the home directory.

## 2. Install the basics

```bash
pkg update -y && pkg upgrade -y
pkg install -y php git curl
```

That's everything you need. `start.sh` downloads `cloudflared` (the tunnel
tool) automatically on first run — it picks the right build for your phone
(arm64 on virtually all modern devices).

## 3. Get the project onto your phone

**Option A — clone from GitHub** (once the repo is pushed):

```bash
git clone https://github.com/abidurrahmanmahir1-eng/instagram-phishing-kit.git
cd instagram-phishing-kit
```

**Option B — copy the folder over** (cloud drive, USB, or
`termux-setup-storage`), then:

```bash
cd path/to/Instagram\ Phishing
```

## 4. Launch

```bash
chmod +x start.sh
./start.sh
```

You'll get output like:

```
🎣 Phishing page : https://some-random-words.trycloudflare.com
📋 Admin panel   : https://some-random-words.trycloudflare.com/admin.php?password=admin123
```

- The link is **public and HTTPS** (hosted at Cloudflare's edge), so it works
  for anyone, anywhere.
- It lives **only while the script runs**. Swipe Termux away, hit `Ctrl+C`,
  or close the app → server and tunnel shut down → the link dies instantly.

### Keep it alive while the phone is locked (optional)

Android may sleep the app and kill the tunnel. Prevent that with:

```bash
termux-wake-lock
./start.sh
```

(Release later with `termux-wake-unlock`. You can also acquire a wakelock
from the Termux notification.)

## 5. Managing everything from the phone

- **View captured credentials:** open the admin-panel link in any browser,
  or `cat captured_log.txt` in Termux.
- **Git works normally:**
  ```bash
  git add -A
  git commit -m "update"
  git push
  ```
- **GitHub auth from Termux:** install the GitHub CLI if available
  (`pkg install gh`, then `gh auth login`), or authenticate `git` with a
  Personal Access Token (GitHub → Settings → Developer settings → Personal
  access tokens) when prompted for a password on push.

## Notes

- Tested setup: PHP 8.x on Termux (aarch64). `start.sh` auto-downloads the
  matching `cloudflared` build for x86_64, arm64, and armv7l.
- **Educational purposes only** — see README.md for the ethical guidance.
