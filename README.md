# Project: Admin (XAMPP)

Repo for the `admin` web app running under XAMPP. This repository contains the site's PHP, assets, and configuration files.

Quick steps to upload the project to GitHub:

1. Install Git for Windows: https://git-scm.com/download/win
2. Open PowerShell in this folder (`C:\xampp\htdocs\admin`).
3. Create a repository on GitHub (via web) and copy the repository HTTPS URL.
4. Run the helper script to initialize and push:

```powershell
.\push-to-github.ps1 -RemoteUrl "https://github.com/USERNAME/REPO.git" -Branch main -Message "Initial commit"
```

Security note:
- Check for sensitive credentials (e.g., database passwords) before pushing. Remove or add them to `.gitignore`.

Files added to help you:
- `push-to-github.ps1` — helper script to initialize, commit, and push.
- `.gitignore` — common ignores for PHP/XAMPP projects.

If you want me to open the Git download page or attempt an automated installer, tell me to proceed.
