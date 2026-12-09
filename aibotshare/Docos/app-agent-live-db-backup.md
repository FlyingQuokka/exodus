# App agent: backing up the Lab's live database

Take a backup before any change to the live database, such as a release that runs migrations.

## Rules

- Do not open `.env`.
- Use `/home/btrvers/.lab-backup.cnf` only by passing its path to `mysqldump`. Never display, read, copy or edit it. Do not run `--print-defaults` or anything else that would show its contents.
- If the backup fails, stop. Do not release. Tell the owner what the error said.
- Do not restore a backup unless the owner tells you to.

## Before the first backup (the owner does this)

1. Create `/home/btrvers/.lab-backup.cnf` with the Lab database user and password:

   ```ini
   [client]
   user=THE_LAB_DB_USER
   password="THE_LAB_DB_PASSWORD"
   ```

2. Set its permissions to `600`.
3. Replace `THE_LAB_DB_NAME` below with the Lab database name. Add a `host=` line to the file if the database is not on the same server.

## Take the backup

Run this on the live server. `mysqldump` must be run directly, as `proc_open` is disabled there and tools that start it from PHP can fail without an error.

```bash
set -e
umask 077
mkdir -p /home/btrvers/backups
test -f /home/btrvers/.lab-backup.cnf
F=/home/btrvers/backups/lab-pre-release-$(date +%Y%m%d-%H%M).sql
mysqldump --defaults-extra-file=/home/btrvers/.lab-backup.cnf --single-transaction THE_LAB_DB_NAME > "$F"
ls -l "$F"
tail -n 1 "$F"
```

`--defaults-extra-file` must stay as the first option. A "Deprecated program name" notice is harmless.

## Check it before carrying on

- The command finished without an error.
- The last line says `Dump completed`.
- The size is in line with earlier backups. On the first one, check that the file holds the tables you expect with `grep -c "^CREATE TABLE" "$F"`.

## Report

Give the owner the backup's full path and size. Keep backups in `/home/btrvers/backups`, never inside a web folder. Do not delete old ones unless the owner asks.
