<?php
require_once __DIR__ . '/../config/database.php';

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/'); }
function rupiah($value): string { return 'Rp ' . number_format((float)$value, 0, ',', '.'); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['_csrf'] ?? '';
        if (!$sent || !hash_equals($_SESSION['_csrf'] ?? '', $sent)) {
            http_response_code(419); exit('Sesi formulir berakhir. Silakan kembali dan coba lagi.');
        }
    }
}
function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) { $_SESSION['_flash'][$key] = $message; return null; }
    $value = $_SESSION['_flash'][$key] ?? null; unset($_SESSION['_flash'][$key]); return $value;
}
function cart_count(): int {
    return array_sum(array_map('intval', $_SESSION['cart'] ?? []));
}
function cart_items(PDO $pdo): array {
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return [];
    $ids = array_values(array_filter(array_map('intval', array_keys($cart))));
    if (!$ids) return [];
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE aktif=1 AND id IN ($marks)");
    $stmt->execute($ids);
    $items = [];
    foreach ($stmt->fetchAll() as $p) {
        $qty = max(1, min(99, (int)($cart[$p['id']] ?? 1)));
        $p['jumlah'] = $qty;
        $p['subtotal_item'] = $qty * (float)$p['harga'];
        $items[] = $p;
    }
    return $items;
}
function cart_total(array $items): float {
    return array_reduce($items, fn($sum, $item) => $sum + (float)$item['subtotal_item'], 0.0);
}
function order_status_label(string $status): string {
    return [
        'menunggu_konfirmasi'=>'Menunggu Konfirmasi','disetujui'=>'Disetujui','ditolak'=>'Ditolak',
        'diproses'=>'Sedang Diproses','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'
    ][$status] ?? ucfirst(str_replace('_',' ',$status));
}
function payment_status_label(string $status): string {
    return [
        'menunggu_persetujuan'=>'Menunggu Persetujuan','menunggu_pembayaran'=>'Menunggu Pembayaran',
        'menunggu_verifikasi'=>'Menunggu Verifikasi','lunas'=>'Lunas','dibatalkan'=>'Dibatalkan',
        'refund_diproses'=>'Refund Diproses','refund_selesai'=>'Refund Selesai'
    ][$status] ?? ucfirst(str_replace('_',' ',$status));
}
function require_owner(): void {
    if (empty($_SESSION['owner_id'])) redirect('login.php');
}
function owner_name(): string { return $_SESSION['owner_name'] ?? 'Pemilik HiraKitchen'; }
function shipping_cost(string $city): int {
    return match (strtolower(trim($city))) {
        'jakarta selatan','jakarta pusat','jakarta barat','jakarta timur','jakarta utara' => 15000,
        'depok','tangerang','tangerang selatan','bekasi' => 20000,
        default => 25000,
    };
}
