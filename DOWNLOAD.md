# Full source

This repository is being populated with the **Women in Tech (WIT)** pure PHP election platform.

## Complete package

If any files are missing while uploads finish, use the full zip from the project delivery (`wit-election-php.zip`) and push it:

```bash
unzip wit-election-php.zip
cd wit-election
git init
git remote add origin https://github.com/Moswettta/wit-election.git
git add .
git commit -m "Complete WIT election monitoring platform"
git branch -M main
git push -u origin main --force
```

## Quick start

1. Configure `backend/config/config.php` (DB credentials)
2. `php backend/install.php`
3. Point web root to `frontend/`

Repo: https://github.com/Moswettta/wit-election
