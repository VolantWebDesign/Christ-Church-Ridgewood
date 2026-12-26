# Automatic deploys to SiteGround

**What this does:** once switched on, every time a pull request is merged into `main`, GitHub checks the PHP for syntax errors and then copies the changed files to SiteGround over SSH. No more FileZilla. Think of it as a courier who only carries the boxes that actually changed, and who keeps a copy of anything they replace.

Until you finish the steps below, merges only run the PHP check. Automatic deploys stay off until step 7, so nothing goes live before you have reviewed a preview.

**Time needed:** about 30 minutes.

---

## How it behaves

| Event | What happens |
|---|---|
| Pull request opened or updated | PHP syntax check only. Nothing is deployed. |
| Merge or push to `main` | PHP check, then a live deploy of changed files **if `DEPLOY_ENABLED` is `true`** (step 7). |
| **Actions → Deploy to SiteGround → Run workflow** | Manual run. "Preview only" is ticked by default, so it lists what *would* change and uploads nothing. Untick it to deploy for real. |

Safety rails:

- **Only changed files are sent** (compared by content, not date).
- **Nothing on the server is ever deleted.** Files that exist only on SiteGround stay put.
- **Some files are never uploaded:** settings files (`connect.php`, `php.ini`), the old `admin/` pages, source files, and a few PDFs such as `documents/insert.pdf` and `documents/bulletin.pdf` whose live copies are newer than the repo's. The full list is in `.github/deploy-exclude.txt`. A file on that list won't update when you merge a change to it.
- **Every overwritten file is backed up** to `www/christchurchridgewood.org/deploy-backups/<date>-<commit>/`, next to `public_html` and not visible on the web. To undo a deploy, copy those files back with File Manager.

**No cache flush needed.** Pages are sent with `Cache-Control: max-age=300` (set in `.htaccess`, and in `index.php` for the homepage), so SiteGround's Dynamic Cache replaces its copies after 5 minutes instead of the default 12 hours. Allow about 10 minutes for a change to show, since your browser can keep its own copy too. Each live run's summary shows the header the homepage returned.

---

## Setup checklist

### 0. Merge the pull request that adds this workflow

GitHub only shows the **Run workflow** button once the workflow is on `main`. Merging it uploads nothing, because automatic deploys are still off.

### 1. Make a deploy key on your computer

Use a dedicated key with **no passphrase** (GitHub can't type one). In Terminal:

```bash
ssh-keygen -t ed25519 -C "github-deploy-christchurch" -f ~/.ssh/ccr_deploy -N ""
```

That creates two files:
- `~/.ssh/ccr_deploy` — the **private** key (goes into GitHub, nowhere else)
- `~/.ssh/ccr_deploy.pub` — the **public** key (goes into SiteGround)

### 2. Add the public key to SiteGround

1. SiteGround → **Websites** → Christ Church → **Site Tools**.
2. **Devs → SSH Keys Manager**.
3. Choose **Import**. Name it `github-deploy`, paste the contents of `ccr_deploy.pub` (`cat ~/.ssh/ccr_deploy.pub | pbcopy` on a Mac), and save.
4. On the same page, open the key's **⋮ menu → SSH Credentials**. Write down:
   - **Hostname** (looks like `ssh.christchurchridgewood.org` or `gvamXXXX.siteground.biz`)
   - **Username** (looks like `u123-abcdefgh`)
   - **Port** (should be `18765`)

### 3. Test the connection from your computer

```bash
ssh -i ~/.ssh/ccr_deploy -p 18765 USERNAME@HOSTNAME
ls www
```

You should see your domain folder. Confirm the site path:

```bash
ls www/christchurchridgewood.org/public_html
exit
```

If you see `index.php`, `clergy.php` and friends, the path is right. (If the folder name differs, use whatever `ls www` showed.)

### 4. Add the secrets to GitHub

GitHub repo → **Settings → Secrets and variables → Actions → New repository secret**. Add these:

| Name | Value |
|---|---|
| `SITEGROUND_HOST` | Hostname from step 2 |
| `SITEGROUND_USER` | Username from step 2 |
| `SITEGROUND_PATH` | `www/christchurchridgewood.org/public_html` (no trailing slash) |
| `SITEGROUND_SSH_KEY` | Entire contents of `~/.ssh/ccr_deploy`, including the `-----BEGIN` and `-----END` lines (`cat ~/.ssh/ccr_deploy \| pbcopy`) |
| `SITEGROUND_PORT` | *Optional.* Only if SiteGround shows something other than `18765`. |

### 5. Do a preview run (important)

The server may have files that drifted from the repo over the years (edits made in File Manager, for example). Check before the first real upload.

1. GitHub → **Actions → Deploy to SiteGround → Run workflow** (branch `main`, leave **Preview only** ticked).
2. Open the finished run and look at the **Summary**. It lists every file that would be uploaded:
   - `<f+++++++++` = new file the server doesn't have
   - `<fc.......` = file that differs from the server copy
3. Anything surprising in the list? That means the server copy is different from the repo. Download it from SiteGround, compare, and commit whichever version is right **before** the first live deploy.

### 6. First live deploy

Run the workflow again with **Preview only** unticked, on branch `main`. Check the site afterward, and peek in `deploy-backups/` to see what was replaced.

### 7. Turn on automatic deploys

GitHub → **Settings → Secrets and variables → Actions → Variables tab → New repository variable**. Name: `DEPLOY_ENABLED`. Value: `true`. From now on, every merge to `main` deploys. To pause deploys, change it to `false`.

### 8. Optional: require a click before each deploy

GitHub → **Settings → Environments → production → Required reviewers → add yourself**. Each deploy then waits for you to press **Approve** in the Actions tab. Handy while you're getting comfortable; easy to remove later.

---

## Troubleshooting

- **"SiteGround secrets are not set yet"** — one of the four required secrets is missing or misspelled.
- **Merged, but nothing deployed** — `DEPLOY_ENABLED` isn't `true` (step 7).
- **"rsync is not available on the server"** — this SiteGround plan doesn't offer rsync, so the upload step needs to switch to SFTP.
- **"Could not reach … on the server"** — wrong host/user/port/path, or the public key isn't imported in Site Tools. Re-run step 3 from your computer to narrow it down.
- **`Permission denied (publickey)`** — the private key in GitHub doesn't match the public key in SiteGround, or the key was pasted without its BEGIN/END lines.
- **Deployed, but the site looks old** — wait 10 minutes, then open the page in a private window. If it's still old, flush it once in Site Tools → **Speed → Caching → Dynamic Cache**, and check the run summary for `cache-control: max-age=300`.
- **PHP check failed** — the log names the file and line. Fix it in a PR; nothing was deployed.
- **Rolling back** — copy files from `www/christchurchridgewood.org/deploy-backups/<latest>/` back into `public_html` with File Manager, or revert the commit on GitHub and let the next deploy push the old version.

## Changing what's skipped

Edit `.github/deploy-exclude.txt`. One pattern per line; a leading `/` means "only at the site root".
