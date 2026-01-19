# Git Push Authentication Fix

## Issue
You're getting a 403 error because Git is using cached credentials from a different GitHub account.

## Solutions

### Option 1: Update Git Credentials (Recommended)

1. **Clear cached credentials:**
   ```bash
   git config --global --unset credential.helper
   ```

2. **Or on Windows, clear Windows Credential Manager:**
   - Press `Win + R`
   - Type: `control /name Microsoft.CredentialManager`
   - Go to "Windows Credentials"
   - Find and remove any GitHub entries

3. **Try pushing again:**
   ```bash
   git push -u origin main
   ```
   - It will prompt for username and password
   - **Use a Personal Access Token (not your password)**
   - Create token at: https://github.com/settings/tokens

### Option 2: Use SSH Instead

1. **Change remote to SSH:**
   ```bash
   git remote set-url origin git@github.com:muhammadhamzaqadri869/morefans.git
   ```

2. **Set up SSH key** (if not already):
   - Generate: `ssh-keygen -t ed25519 -C "your_email@example.com"`
   - Add to GitHub: https://github.com/settings/keys
   - Add to SSH agent: `ssh-add ~/.ssh/id_ed25519`

3. **Push:**
   ```bash
   git push -u origin main
   ```

### Option 3: Use Personal Access Token

1. **Create token:**
   - Go to: https://github.com/settings/tokens
   - Click "Generate new token (classic)"
   - Select scopes: `repo` (full control)
   - Copy the token

2. **Use token as password:**
   ```bash
   git push -u origin main
   ```
   - Username: `muhammadhamzaqadri869`
   - Password: `[paste your token here]`

### Quick Fix (Windows Credential Manager)

1. Open PowerShell as Administrator
2. Run:
   ```powershell
   cmdkey /list
   ```
3. Find GitHub entries and delete:
   ```powershell
   cmdkey /delete:git:https://github.com
   ```
4. Try pushing again
