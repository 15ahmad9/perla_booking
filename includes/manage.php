<?php
require_once __DIR__ . '/functions.php';
require_role($panelRole);
require __DIR__ . '/panel.php';
$provider = $panelRole === 'provider';
$id = $action === 'add' ? 0 : (int)($_GET['id'] ?? 0);
$error = '';
$meta = [
    'salons' => ['salon', 'salons', ['id' => 'ID', 'name' => 'Name', 'category' => 'Category', 'location' => 'Location', 'price' => 'Starting price', 'provider_name' => 'Provider']],
    'services' => ['service', 'services', ['id' => 'ID', 'name' => 'Name', 'salon_name' => 'Salon', 'price' => 'Price', 'duration_minutes' => 'Minutes']],
    'bookings' => ['booking', 'bookings', ['id' => 'ID', 'customer_name' => 'Customer', 'service_name' => 'Service', 'salon_name' => 'Salon', 'booking_date' => 'Date', 'booking_time' => 'Time', 'status' => 'Status']],
    'users' => ['user', 'users', ['id' => 'ID', 'name' => 'Name', 'email' => 'Email', 'role' => 'Role', 'phone' => 'Phone']],
    'messages' => ['message', 'contact_messages', ['id' => 'ID', 'name' => 'Name', 'email' => 'Email', 'subject' => 'Subject', 'message' => 'Message', 'created_at' => 'Date']]
];
[$singular, $table, $columns] = $meta[$entity];
$list = $provider && $entity === 'bookings' ? 'provider_bookings.php' : 'manage_' . $entity . '.php';
$base = $panelRole . '/' . $entity . '/';
$joins = match ($entity) {
    'salons' => 'SELECT a.*,u.name AS provider_name FROM salons a JOIN users u ON u.id=a.provider_id',
    'services' => 'SELECT a.*,s.name AS salon_name FROM services a JOIN salons s ON s.id=a.salon_id',
    'bookings' => 'SELECT a.*,u.name AS customer_name,s.name AS service_name,t.name AS salon_name,s.provider_id FROM bookings a JOIN users u ON u.id=a.user_id JOIN services s ON s.id=a.service_id JOIN salons t ON t.id=s.salon_id',
    default => 'SELECT a.* FROM ' . $table . ' a'
};
$scope = $provider ? ($entity === 'bookings' ? 's.provider_id' : 'a.provider_id') : null;
if ($action === 'manage') {
    $rows = q($joins . ($scope ? ' WHERE ' . $scope . '=?' : '') . ' ORDER BY a.id DESC', $scope ? [uid()] : [])->fetchAll();
    panel_start('Manage ' . ucfirst($entity));
    if ($entity === 'salons' && !$provider && isset($_SESSION['salon_created_notice'])) {
        echo '<p class="success" role="status">' . e($_SESSION['salon_created_notice']) . '</p>';
        unset($_SESSION['salon_created_notice']);
    }
    if ($entity !== 'messages') echo '<a class="btn-custom" href="add_' . $singular . '.php">+ Add ' . ucfirst($singular) . '</a>';
    table_view($rows, $columns, $entity === 'messages' ? null : 'edit_' . $singular . '.php', 'delete_' . $singular . '.php');
    panel_end();
    return;
}
$row = [];
if ($action !== 'add') {
    $row = q($joins . ' WHERE a.id=?' . ($scope ? ' AND ' . $scope . '=?' : ''), $scope ? [$id, uid()] : [$id])->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Record not found');
    }
}
if (post()) {
    try {
        if ($action === 'delete') {
            if ($entity === 'users' && $id === uid()) throw new RuntimeException('You cannot delete your own account.');
            q('DELETE FROM ' . $table . ' WHERE id=?', [$id]);
            go($base . $list);
        }
        $p = $_POST;
        if ($entity === 'bookings') {
            booking_save($action === 'edit' ? (int)$row['user_id'] : (int)$p['user_id'], (int)$p['service_id'], $p['booking_date'], $p['booking_time'], $p['status'], $id);
            go($base . $list);
        }
        if ($entity === 'salons') {
            $owner = (int)$p['provider_id'];
            if (!q("SELECT id FROM users WHERE id=? AND role='provider'", [$owner])->fetch()) throw new RuntimeException('Select a valid provider.');
            if (!in_array($p['category'], ['women', 'clinic'], true) || !trim($p['name']) || !trim($p['location']) || !is_numeric($p['price']) || $p['price'] < 0 || $p['opening_time'] >= $p['closing_time']) throw new RuntimeException('Invalid salon information.');
            if ($id && (int)$row['provider_id'] !== $owner && q('SELECT id FROM services WHERE salon_id=? LIMIT 1', [$id])->fetch()) throw new RuntimeException('Remove or reassign services before changing the provider.');
            if ($id && $row['category'] !== $p['category'] && q('SELECT id FROM services WHERE salon_id=? LIMIT 1', [$id])->fetch()) throw new RuntimeException('Remove services before changing category.');
            $image = isset($p['reset_image']) ? null : ($row['image'] ?? null);
            if (($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $f = $_FILES['image'];
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
                $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
                if ($f['error'] !== UPLOAD_ERR_OK || !$ext || $f['size'] > 5000000) throw new RuntimeException('Upload a JPG, PNG or WebP image up to 5 MB.');
                $image = bin2hex(random_bytes(16)) . '.' . $ext;
                if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/salons/' . $image)) throw new RuntimeException('Image upload failed.');
            }
            $data = ['provider_id' => $owner, 'name' => trim($p['name']), 'category' => $p['category'], 'location' => trim($p['location']), 'price' => $p['price'], 'opening_time' => $p['opening_time'], 'closing_time' => $p['closing_time'], 'image' => $image];
        } elseif ($entity === 'services') {
            $s = q('SELECT * FROM salons WHERE id=?' . ($provider ? ' AND provider_id=?' : ''), $provider ? [(int)$p['salon_id'], uid()] : [(int)$p['salon_id']])->fetch();
            if (!$s || !trim($p['name']) || !is_numeric($p['price']) || $p['price'] < 0 || !filter_var($p['duration_minutes'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 480]])) throw new RuntimeException('Invalid service details.');
            if ($id && (int)$row['salon_id'] !== (int)$s['id'] && q('SELECT id FROM bookings WHERE service_id=? LIMIT 1', [$id])->fetch()) throw new RuntimeException('Cannot move a service with existing bookings.');
            $data = ['salon_id' => $s['id'], 'provider_id' => $s['provider_id'], 'category' => $s['category'] === 'women' ? 'female_salon' : 'beauty_clinic', 'name' => trim($p['name']), 'description' => $p['description'], 'price' => $p['price'], 'duration_minutes' => $p['duration_minutes']];
        } elseif ($entity === 'users') {
            if (!trim($p['first_name']) || !trim($p['last_name']) || !filter_var($p['email'], FILTER_VALIDATE_EMAIL) || !in_array($p['role'], ['admin', 'provider', 'customer'], true)) throw new RuntimeException('Invalid user.');
            if ($id && $row['role'] !== $p['role']) throw new RuntimeException('Existing account roles cannot be changed in this version.');
            $data = ['name' => trim($p['first_name']) . ' ' . trim($p['last_name']), 'first_name' => trim($p['first_name']), 'last_name' => trim($p['last_name']), 'email' => $p['email'], 'phone' => $p['phone'], 'birth_date' => $p['birth_date'] ?: null, 'city' => $p['city'], 'role' => $p['role']];
            if (!$id || $p['password'] !== '') {
                if (strlen($p['password']) < 8) throw new RuntimeException('Password must be at least 8 characters.');
                $data['password'] = password_hash($p['password'], PASSWORD_DEFAULT);
            }
        }
        if ($action === 'edit') q('UPDATE ' . $table . ' SET ' . implode(',', array_map(fn($k) => $k . '=?', array_keys($data))) . ' WHERE id=?', [...array_values($data), $id]);
        else q('INSERT INTO ' . $table . ' (' . implode(',', array_keys($data)) . ') VALUES (' . implode(',', array_fill(0, count($data), '?')) . ')', array_values($data));
        go($base . $list);
    } catch (RuntimeException $ex) {
        $error = $ex instanceof PDOException ? 'Unable to save or delete. Check related records and unique fields.' : $ex->getMessage();
    }
}
panel_start(ucfirst($action) . ' ' . ucfirst($singular));
echo '<p class="error">' . e($error) . '</p>';
?><form method="post" enctype="multipart/form-data" class="provider-form panel-form"><?= token() ?>
    <?php if ($action === 'delete'): ?><div class="delete-warning">
            <h2>Delete this record?</h2>
            <p>This action cannot be undone. Related records may also be affected.</p>
        </div>
    <?php elseif ($entity === 'salons'): ?>
        <?php field('name', 'Name', $row['name'] ?? '');
        select_field('category', 'Category', ['women' => "Women's Salon", 'clinic' => 'Beauty Clinic'], $row['category'] ?? '');
        select_field('provider_id', 'Provider', q("SELECT id,name FROM users WHERE role='provider'")->fetchAll(PDO::FETCH_KEY_PAIR), $row['provider_id'] ?? '');
        field('location', 'Location', $row['location'] ?? '');
        field('price', 'Starting price (JD)', $row['price'] ?? '', 'number');
        field('opening_time', 'Opening time', substr($row['opening_time'] ?? '09:00', 0, 5), 'time');
        field('closing_time', 'Closing time', substr($row['closing_time'] ?? '18:00', 0, 5), 'time'); ?>
        <label>Image<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label><?php if (!empty($row['image'])): ?><img class="salon-image" src="<?= e(url('uploads/salons/' . rawurlencode($row['image']))) ?>" alt="Current image"><label><input type="checkbox" name="reset_image" value="1"> Reset image</label><?php endif; ?>
    <?php elseif ($entity === 'services'): ?>
        <?php select_field('salon_id', 'Salon or clinic', q('SELECT id,name FROM salons' . ($provider ? ' WHERE provider_id=?' : ''), $provider ? [uid()] : [])->fetchAll(PDO::FETCH_KEY_PAIR), $row['salon_id'] ?? '');
        field('name', 'Service name', $row['name'] ?? ''); ?><label>Description<textarea name="description"><?= e($row['description'] ?? '') ?></textarea></label><?php field('price', 'Price (JD)', $row['price'] ?? '', 'number');
                                                                                                                                                                                                                                                                                                                                                            field('duration_minutes', 'Duration (minutes)', $row['duration_minutes'] ?? 30, 'number'); ?>
    <?php elseif ($entity === 'bookings'): ?>
        <?php if ($action === 'add') select_field('user_id', 'Customer', q("SELECT id,name FROM users WHERE role='customer'")->fetchAll(PDO::FETCH_KEY_PAIR));
        else echo '<p>Customer: ' . e($row['customer_name']) . '</p>';
        select_field('service_id', 'Service', q("SELECT s.id,CONCAT(a.name,' — ',s.name) FROM services s JOIN salons a ON a.id=s.salon_id" . ($provider ? ' WHERE s.provider_id=?' : ''), $provider ? [uid()] : [])->fetchAll(PDO::FETCH_KEY_PAIR), $row['service_id'] ?? '');
        field('booking_date', 'Date', $row['booking_date'] ?? '', 'date');
        field('booking_time', 'Time', substr($row['booking_time'] ?? '', 0, 5), 'time');
        select_field('status', 'Status', array_combine(['pending', 'confirmed', 'completed', 'cancelled'], ['Pending', 'Confirmed', 'Completed', 'Cancelled']), $row['status'] ?? 'pending'); ?>
    <?php elseif ($entity === 'users'): ?>
        <?php foreach (['first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'phone' => 'Phone', 'birth_date' => 'Birth date', 'city' => 'City'] as $k => $label) field($k, $label, $row[$k] ?? '', ['email' => 'email', 'birth_date' => 'date'][$k] ?? 'text', in_array($k, ['first_name', 'last_name', 'email']));
        field('password', 'Password (leave blank to keep current)', '', 'password', !$id);
        select_field('role', 'Role', ['customer' => 'Customer', 'provider' => 'Provider', 'admin' => 'Admin'], $row['role'] ?? 'customer'); ?>
    <?php endif; ?><button class="btn-custom <?= $action === 'delete' ? 'btn-danger' : '' ?>"><?= $action === 'delete' ? 'Confirm Delete' : 'Save' ?></button> <a href="<?= e($list) ?>">Cancel</a>
</form><?php panel_end(); ?>