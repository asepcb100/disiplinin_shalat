#!/bin/bash
# =============================================================
# Synology Queue Worker - for Laravel (SendAttendanceWhatsApp)
# -------------------------------------------------------------
# Menjalankan `php artisan queue:work` secara terus-menerus
# (daemon) agar job WhatsApp terkirim ke orang tua siswa.
#
# CARA PAKAI DI SYNOLOGY:
#  1. Salin file ini ke Synology (mis. /volume1/web/disiplin/deploy/)
#  2. Beri hak eksekusi:  chmod +x synology-queue-worker.sh
#  3. Buka "Control Panel > Task Scheduler"
#  4. Buat task baru:  Create > Scheduled Task > User-defined script
#     - General: beri nama "Laravel Queue Worker"
#       User:     (user yang punya akses ke folder project, mis. http)
#     - Schedule: pilih "Run on the following days" > pilih semua hari,
#       atur waktu mulai (mis. 00:00), dan centang
#       "When task execution is overdue, run task immediately"
#     - Task Settings: di kolom "User-defined script" isi:
#         /volume1/web/disiplin/deploy/synology-queue-worker.sh
#       (sesuaikan path absolut sesuai lokasi project Anda)
#  5. Jalankan task sekali secara manual (kanan > Run) untuk mengecek.
#
# CATATAN:
#  - Ubah VARIABEL di bawah sesuai environment Anda.
#  - Jika pakai Docker, ganti <PHP_BIN> jadi:
#      docker exec -i <container_name> php
#    dan <ARTISAN_DIR> jadi path artisan di dalam container.
# =============================================================

# ---------- KONFIGURASI (sesuaikan) ----------
# Path absolut composer/php binary. Default diasumsikan ada di PATH.
PHP_BIN="${PHP_BIN:-php}"

# Direktori project Laravel (lokasi file artisan).
# GANTI path ini sesuai lokasi project di Synology Anda.
ARTISAN_DIR="${ARTISAN_DIR:-/volume1/web/disiplin}"

# Koneksi queue (database karena terpakai di production).
QUEUE_CONNECTION="${QUEUE_CONNECTION:-database}"

# Log worker. Pastikan direktori storage/logs bisa ditulis user task.
LOG_FILE="${ARTISAN_DIR}/storage/logs/queue-worker.log"
# =============================================================

# Pastikan direttori project ada
if [ ! -f "${ARTISAN_DIR}/artisan" ]; then
    echo "$(date '+%Y-%m-%d %H:%M:%S') ERROR: artisan tidak ditemukan di ${ARTISAN_DIR}" >> "${LOG_FILE}"
    exit 1
fi

echo "$(date '+%Y-%m-%d %H:%M:%S') Starting Laravel queue worker (connection=${QUEUE_CONNECTION})" >> "${LOG_FILE}"

# Jalankan worker secara terus-menerus.
# Tambahkan opsi --max-time jika ingin worker restart berkala.
cd "${ARTISAN_DIR}" || exit 1
"${PHP_BIN}" artisan queue:work "${QUEUE_CONNECTION}" \
    --sleep=3 \
    --tries=3 \
    --max-time=3500 \
    >> "${LOG_FILE}" 2>&1

echo "$(date '+%Y-%m-%d %H:%M:%S') Queue worker stopped (restart by Synology Task Scheduler)" >> "${LOG_FILE}"
