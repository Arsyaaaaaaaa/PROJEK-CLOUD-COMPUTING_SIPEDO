<?php

if (session_status() === PHP_SESSION_NONE) {
    session_name('SIPEDO1MYSQL');
    session_start();
}

require_once __DIR__ . '/database.php';

define('APP_NAME', 'SIPEDO');
define('APP_SUBTITLE', 'Sistem Pengelolaan Donasi');

function sipedo_initials(string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $a = strtoupper(substr($parts[0] ?? 'U', 0, 1));
    $b = strtoupper(substr($parts[1] ?? '', 0, 1));
    return $a . $b;
}

function sipedo_date_id(?string $date): string {
    if (!$date || $date === '0000-00-00') return '-';
    $bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $ts = strtotime($date);
    if (!$ts) return $date;
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function sipedo_default_program_image(string $kode, string $name): string {
    $key = strtoupper(trim($kode));
    $slug = strtolower(trim($name));
    $map = [
        'PR-01' => 'assets/images/beasiswa-anak-yatim.jpg',
        'PR-02' => 'assets/images/renovasi-panti-asuhan.jpg',
        'PR-03' => 'assets/images/bantuan-bencana-alam.jpg',
        'PR-04' => 'assets/images/pengobatan-gratis.jpg',
    ];
    if (isset($map[$key])) return $map[$key];
    if (str_contains($slug, 'beasiswa') || str_contains($slug, 'yatim')) return $map['PR-01'];
    if (str_contains($slug, 'panti') || str_contains($slug, 'renovasi')) return $map['PR-02'];
    if (str_contains($slug, 'bencana')) return $map['PR-03'];
    if (str_contains($slug, 'pengobatan') || str_contains($slug, 'medis')) return $map['PR-04'];
    return '';
}

function sipedo_program_image_path(string $kode, string $name, ?string $image): string {
    $image = trim((string)$image);
    if ($image !== '') {
        if (str_starts_with($image, 'public/')) return substr($image, 7);
        return ltrim($image, '/');
    }
    return sipedo_default_program_image($kode, $name);
}


function sipedo_sync_program_images(mysqli $conn): void {
    $updates = [
        'PR-01' => 'assets/images/beasiswa-anak-yatim.jpg',
        'PR-02' => 'assets/images/renovasi-panti-asuhan.jpg',
        'PR-03' => 'assets/images/bantuan-bencana-alam.jpg',
        'PR-04' => 'assets/images/pengobatan-gratis.jpg',
    ];

    $stmt = $conn->prepare("UPDATE programs SET image=? WHERE kode=? AND (image IS NULL OR image='' OR image LIKE 'assets/uploads/programs/prog-20260504-%')");
    foreach ($updates as $kode => $image) {
        $stmt->bind_param('ss', $image, $kode);
        $stmt->execute();
    }
}

function sipedo_load_session_from_db(): bool {
    if (!db_ready()) return false;
    $conn = db();
    sipedo_sync_program_images($conn);


    $_SESSION['users'] = [];
    $res = $conn->query("SELECT * FROM users ORDER BY id ASC");
    while ($u = $res->fetch_assoc()) {
        $_SESSION['users'][$u['email']] = [
            'db_id'    => (int)$u['id'],
            'role'     => $u['role'],
            'name'     => $u['name'],

            'email'    => $u['email'],
            'initials' => $u['initials'] ?: sipedo_initials($u['name']),
            'color'    => $u['color'] ?: '#059669',
            'photo'    => $u['photo'] ?? '',
        ];
    }


    $_SESSION['programs'] = [];
    $res = $conn->query("SELECT * FROM programs WHERE status <> 'deleted' ORDER BY id ASC");
    while ($p = $res->fetch_assoc()) {
        $target = (float)$p['target'];
        $collected = (float)$p['collected'];
        $pct = $target > 0 ? min(100, round(($collected / $target) * 100, 1)) : (float)$p['pct'];
        $_SESSION['programs'][] = [
            'num_id'     => (int)$p['id'],
            'id'         => $p['kode'],
            'name'       => $p['name'],
            'cat'        => $p['category'],
            'target'     => $target / 1000000,
            'collected'  => $collected / 1000000,
            'pct'        => $pct,
            'deadline'   => sipedo_date_id($p['deadline']),
            'deadline_raw' => $p['deadline'],
            'status'     => $p['status'],
            'image'      => sipedo_program_image_path($p['kode'], $p['name'], $p['image'] ?? ''),
            'desc'       => $p['description'] ?? '',
            'gradient'   => $p['gradient'] ?: 'linear-gradient(135deg,#0D1B3E,#2A4080)',
            'created_by' => (int)$p['created_by'],
        ];
    }


    $_SESSION['donations'] = [];
    $sql = "SELECT d.*, u.name donor_name, u.initials donor_initials, u.color donor_color, p.name program_name, p.kode program_kode, ps.name processed_name
            FROM donations d
            JOIN users u ON u.id = d.user_id
            JOIN programs p ON p.id = d.program_id
            LEFT JOIN users ps ON ps.id = d.processed_by
            ORDER BY d.donated_at DESC, d.id DESC";
    $res = $conn->query($sql);
    while ($d = $res->fetch_assoc()) {
        $_SESSION['donations'][] = [
            'num_id'      => (int)$d['id'],
            'id'          => $d['kode'],
            'user_id'     => (int)$d['user_id'],
            'donor'       => $d['donor_name'],
            'init'        => $d['donor_initials'] ?: sipedo_initials($d['donor_name']),
            'col'         => $d['donor_color'] ?: '#059669',
            'program'     => $d['program_name'],
            'progId'      => $d['program_kode'],
            'amount'      => number_format((float)$d['amount'], 0, ',', '.'),
            'method'      => $d['method'],
            'date'        => sipedo_date_id($d['donated_at']),
            'status'      => $d['status'],
            'processedBy' => $d['processed_name'] ?: '—',
            'proof'       => $d['proof'] ?? '',

            'note'        => $d['note'] ?? '',
        ];
    }


    $_SESSION['staffList'] = [];
    $sql = "SELECT sp.*, u.name, u.email FROM staff_profiles sp JOIN users u ON u.id = sp.user_id ORDER BY sp.id ASC";
    $res = $conn->query($sql);
    while ($s = $res->fetch_assoc()) {
        $_SESSION['staffList'][] = [
            'num_id' => (int)$s['id'],
            'user_id'=> (int)$s['user_id'],
            'id'     => $s['kode'],
            'name'   => $s['name'],
            'email'  => $s['email'],
            'role'   => $s['jabatan'],
            'since'  => sipedo_date_id($s['joined_at']),
            'status' => $s['status'],
        ];
    }


    $_SESSION['logs'] = [];
    $res = $conn->query("SELECT * FROM activity_logs ORDER BY created_at DESC, id DESC LIMIT 100");
    while ($l = $res->fetch_assoc()) {
        $_SESSION['logs'][] = [
            'no'    => (int)$l['id'],
            'time'  => sipedo_date_id($l['created_at']),
            'actor' => $l['actor_name'],
            'role'  => $l['role'],
            'desc'  => $l['description'],
            'ref'   => $l['ref'],
        ];
    }


    $conn->query("INSERT IGNORE INTO program_staff (program_id, staff_id, added_by, role_in_program)
        SELECT p.id, p.created_by, p.created_by, 'Koordinator'
        FROM programs p JOIN users u ON u.id = p.created_by AND u.role = 'staff'
        WHERE p.status <> 'deleted'");


    if (isset($_SESSION['currentUser']['email'])) {
        $email = $_SESSION['currentUser']['email'];
        if (isset($_SESSION['users'][$email])) {
            $_SESSION['currentUser'] = $_SESSION['users'][$email];
            $_SESSION['currentUser']['email'] = $email;
            $_SESSION['currentRole'] = $_SESSION['currentUser']['role'];
        } else {
            unset($_SESSION['currentUser'], $_SESSION['currentRole']);
        }
    }


    $_SESSION['settings'] = [];
    $res = $conn->query("SELECT `key`, `value` FROM settings");
    while ($row = $res->fetch_assoc()) {
        $_SESSION['settings'][$row['key']] = $row['value'];
    }

    return true;
}

if (!sipedo_load_session_from_db()) {
    http_response_code(503);
    exit('MySQL SiPEDO belum tersedia. Periksa koneksi dan instalasi skema.');
}
