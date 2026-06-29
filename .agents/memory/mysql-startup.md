---
name: MySQL startup in Replit
description: How to reliably start MySQL 8.0 in the workflow start script for this project.
---

## Rule
Start mysqld as a background foreground process (not --daemonize), health-check via socket (not TCP), and skip mysqlx plugin.

**Why:** `--daemonize` starts MySQL and immediately exits the parent process, which means the PID tracked by the shell is gone and the workflow thinks MySQL died. In Replit's NixOS environment, TCP on 127.0.0.1:3306 also appears unreachable from shell health checks even though MySQL is running. The socket at `/home/runner/mysql_run/mysql.sock` is reliable.

**How to apply:**
```bash
mysqld \
  --datadir=/home/runner/mysql_data \
  --socket=/home/runner/mysql_run/mysql.sock \
  --port=3306 \
  --user=$(whoami) \
  --log-error=/home/runner/mysql_run/mysql.err \
  --skip-mysqlx \
  > /home/runner/mysql_run/mysqld.out 2>&1 &

# Health check — use socket
for i in $(seq 1 30); do
  sleep 1
  if [ -S /home/runner/mysql_run/mysql.sock ]; then
    if mysql --socket=/home/runner/mysql_run/mysql.sock -u root -e "SELECT 1;" 2>/dev/null; then
      break
    fi
  fi
done
```

Also: set `DB_SOCKET=/home/runner/mysql_run/mysql.sock` in .env so Laravel connects via socket.
