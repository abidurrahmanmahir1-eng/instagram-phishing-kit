# Running the Kit from Your Phone with Termux

Termux is a free Android terminal app — a mini Linux environment on your
phone. This guide walks you through running the whole Instagram phishing kit
from your phone: hosting the public page, capturing credentials, viewing them
in the admin panel, and managing the GitHub repo.

## At a glance (quick reference)

| Step | Command |
|---|---|
| Install basics (one-time) | `pkg update -y && pkg upgrade -y && pkg install -y php git curl` |
| Get the project (one-time) | `git clone https://github.com/abidurrahmanmahir1-eng/instagram-phishing-kit.git && cd instagram-phishing-kit` |
| Keep phone awake (optional) | `termux-wake-lock` |
| Launch | `chmod +x start.sh && ./start.sh` |
| View captured creds | `cat captured_log.txt` (or open the admin panel link) |
| Find your admin password | `cat config.php` |
| Stop | `Ctrl+C` (or close Termux) — the public link dies |
| Push changes to GitHub | `git add -A && git commit -m "..." && git push` |

## 1. Install Termux

- **Recommended:** install from [F-Droid](https://f-droid.org/packages/com.termux/)
  — the Google Play build is outdated and can cause issues.
- Open the app once installed. The first launch initializes the environment
  (takes a few seconds).

## 2. Install the basics (one-time)

In Termux, run:

```bash
pkg update -y && pkg upgrade -y
pkg install -y php git curl
```

- `pkg` is Termux's package manager.
- `php` runs the web server, `git` manages the repo, `curl` downloads the
  tunnel tool.

`start.sh` downloads `cloudflared` (the tunnel tool) automatically on first
run — it picks the right build for your phone (arm64 on virtually all modern
devices). You don't need to install it manually.

## 3. Get the project (one-time)

Clone from GitHub:

```bash
git clone https://github.com/abidurrahmanmahir1-eng/instagram-phishing-kit.git
cd instagram-phishing-kit
```

(Or copy the folder over via cloud drive / USB / `termux-setup-storage`, then
`cd` into it.)

## 4. Launch

```bash
chmod +x start.sh
./start.sh
```

What happens:

1. It starts a PHP web server (auto-picks a free port).
2. It opens a Cloudflare quick tunnel → gives you a **public HTTPS link**.
3. It generates a **unique admin password + installer ID** for your install
   (saved to `config.php`).
4. It prints something like:

```
🎣 Phishing page : https://some-random-words.trycloudflare.com
📋 Admin panel   : https://some-random-words.trycloudflare.com/admin.php?password=YOUR_PASSWORD
🔑 Installer ID  : installer-xxxxxxxx
```

- **Phishing page** = the link you share with people. They first see the
  Follow X BARO trust-building homepage, then the Instagram-styled login
  page ("Log in with your Instagram account to receive 1,000 followers").
- **Admin panel** = where you view captured credentials (open it in any
  browser, or `cat captured_log.txt` in Termux).

The link is **temporary**: it lives only while `start.sh` is running.
`Ctrl+C` or closing Termux shuts it down and the link dies.

## 5. Keep it alive while the phone sleeps (important)

Android may put Termux to sleep and kill the tunnel. Prevent that:

```bash
termux-wake-lock
./start.sh
```

(Release later with `termux-wake-unlock`. You can also acquire a wakelock
from the Termux notification: pull down the notification shade → tap Termux
→ "Acquire wakelock".)

Also in Android settings: **Settings → Apps → Termux → Battery → Unrestricted**
so Android doesn't kill it in the background.

## 6. View captured credentials

- **In a browser:** open the Admin panel link (with your password).
- **In Termux:** `cat captured_log.txt` — each captured credential is one
  JSON line with time, installer_id, ip, username, password, user_agent.

## 7. Manage the GitHub repo from your phone

Edit files (e.g., `nano index.html`), then:

```bash
git add -A
git commit -m "describe your change"
git push
```

When `git push` asks for credentials:

- **Username:** your GitHub username (`abidurrahmanmahir1-eng`)
- **Password:** a **Personal Access Token** with the `repo` scope — *not*
  your account password. Create one at: github.com → Settings → Developer
  settings → Personal access tokens → Tokens (classic).

To avoid re-entering the token, cache it once:

```bash
git config --global credential.helper store
```

(Or install GitHub CLI if available: `pkg install gh`, then `gh auth login`.)

To pull changes made elsewhere:

```bash
git pull
```

## 8. Stop

- In the terminal running `start.sh`: press **Ctrl+C**. This stops the PHP
  server + tunnel → the public link dies.
- Or just **close / swipe away Termux** — the link dies too (it only lives
  while the script runs).
- Release the wakelock if you set one: `termux-wake-unlock`.

## 9. Run it again next time

```bash
cd instagram-phishing-kit   # if you're not already in the folder
./start.sh
```

- Your **admin password + installer ID are saved** in `config.php`, so you
  get the same admin credentials each run. A **new tunnel URL** is generated
  each run.
- To **reset everything** (new admin password + empty capture log):

  ```bash
  rm config.php captured_log.txt
  ```

  Then run `./start.sh` again — it regenerates fresh.

## 10. Troubleshooting

| Problem | Fix |
|---|---|
| `Permission denied` running start.sh | `chmod +x start.sh` |
| cloudflared download fails | Check internet; re-run `./start.sh` (it retries) |
| `php: command not found` | `pkg install php` |
| Forgot admin password | `cat config.php` |
| Link not loading | Make sure `start.sh` is still running + wakelock is on |
| Termux killed in background | Wake lock + Battery → Unrestricted (step 5) |
| git push asks for password every time | `git config --global credential.helper store` |

## Notes

- Tested setup: PHP 8.x on Termux (aarch64). `start.sh` auto-downloads the
  matching `cloudflared` build for x86_64, arm64, and armv7l.
- **Educational purposes only** — see README.md for the ethical guidance.
