<?php
/**
 * Racik POS · atur ulang kata sandi pengguna (CLI saja).
 *   php api/bin/reset-password.php                → daftar akun Pemilik (email, nama, status)
 *   php api/bin/reset-password.php <email>        → buat kata sandi sementara acak untuk akun itu
 *
 * Yang dilakukan saat mengatur ulang:
 * - kata sandi diganti dengan kata sandi acak 16 karakter (ditampilkan sekali di layar, tidak disimpan);
 * - akun diaktifkan dan wajib ganti kata sandi saat masuk (kecuali mode uji coba lock_accounts);
 * - semua sesi akun itu diakhiri dan kunci percobaan masuknya dihapus;
 * - kejadian dicatat di log aktivitas.
 * PIN kasir tidak diubah.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../src/bootstrap.php';

$email = mb_strtolower(trim((string) ($argv[1] ?? '')));

if ($email === '') {
    $owners = Db::all("SELECT email, name, is_active, last_login_at FROM users WHERE role_id = 'owner' ORDER BY id");
    if (!$owners) {
        echo "Belum ada akun Pemilik. Jalankan: php api/bin/migrate.php\n";
        exit(1);
    }
    echo "Akun Pemilik:\n";
    foreach ($owners as $o) {
        echo '  ' . $o['email'] . '  (' . $o['name'] . ', ' . ((int) $o['is_active'] ? 'aktif' : 'nonaktif')
            . ', terakhir masuk: ' . ($o['last_login_at'] ? $o['last_login_at'] . ' UTC' : 'belum pernah') . ")\n";
    }
    echo "\nAtur ulang dengan: php api/bin/reset-password.php <email>\n";
    exit(0);
}

$user = Db::one('SELECT id, name, email FROM users WHERE email = ?', [$email]);
if (!$user) {
    fwrite(STDERR, "! email tidak ditemukan: $email\n");
    exit(1);
}

// tanpa huruf/angka yang mirip (0/O, 1/l/I) agar mudah diketik ulang
$alphabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$password = '';
for ($i = 0; $i < 16; $i++) {
    $password .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}
$mustChange = Auth::accountsLocked() ? 0 : 1;

Db::tx(function () use ($user, $password, $mustChange) {
    Db::run(
        'UPDATE users SET password_hash = ?, must_change_password = ?, is_active = 1, updated_at = ? WHERE id = ?',
        [Auth::makeHash($password), $mustChange, now_utc(), $user['id']]
    );
    Db::run('DELETE FROM sessions WHERE user_id = ?', [$user['id']]);
    Db::run('DELETE FROM login_attempts WHERE k = ?', ['pw:' . $user['email']]);
    Audit::log($user, 'Kata sandi diatur ulang', 'Lewat skrip CLI di server; semua sesi diakhiri', 'cli');
});

echo "Kata sandi akun {$user['email']} ({$user['name']}) sudah diatur ulang.\n";
echo "Kata sandi sementara: $password\n";
echo $mustChange
    ? "Masuk dengan kata sandi ini, lalu aplikasi akan meminta kata sandi baru.\n"
    : "Mode uji coba (lock_accounts) aktif: kata sandi ini berlaku sampai diatur ulang lagi lewat skrip.\n";
