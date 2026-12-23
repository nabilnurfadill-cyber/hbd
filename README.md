# Happy Birthday Mas Marco (CI4 + SQLite)
Butuh PHP 8.2+ dengan intl, mbstring, sqlite3. Tidak perlu composer atau MySQL.
Jalankan: jalankan-hbd-mas-marco.cmd, atau `php spark serve`. Database dibuat otomatis di writable/wishes.db.
Satu jaringan Wi-Fi: `php spark serve --host 0.0.0.0`, lalu ubah app.baseURL di .env ke http://IP-LAPTOP:8080/
Online: arahkan document root ke folder public/, set app.baseURL, dan ganti party.password di .env.
