param(
    [Parameter(Mandatory=$true)] [string]$RemoteUrl,
    [string]$Branch = "main",
    [string]$Message = "Initial commit"
)

# Check Git availability
$git = Get-Command git -ErrorAction SilentlyContinue
if (-not $git) {
    Write-Error "Git not found. Install Git from https://git-scm.com/download/win and ensure it's on PATH."
    exit 1
}

Set-Location -Path (Convert-Path .)

try {
    if (-not (Test-Path -Path .git)) {
        git init
    }
    git add -A
    # Commit (if there are changes)
    git commit -m $Message 2>$null
} catch {
    Write-Host "Warning: commit may have failed (no changes to commit) or an error occurred: $_" -ForegroundColor Yellow
}

# Ensure branch
git branch -M $Branch 2>$null

# Add or update remote
$existing = git remote get-url origin 2>$null
if ($LASTEXITCODE -eq 0 -and $existing) {
    git remote set-url origin $RemoteUrl
} else {
    git remote add origin $RemoteUrl
}

# Push
git push -u origin $Branch
