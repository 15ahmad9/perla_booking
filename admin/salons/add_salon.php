<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('admin');
require_once __DIR__ . '/../../includes/panel.php';

// A new provider and the new salon must be saved together.
$values = [
    'name' => '',
    'category' => '',
    'location' => '',
    'price' => '',
    'opening_time' => '09:00',
    'closing_time' => '18:00',
    'provider_first_name' => '',
    'provider_last_name' => '',
    'provider_email' => '',
];
$error = '';

if (post()) {
    foreach ($values as $key => $default) {
        $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    }
    $password = is_string($_POST['provider_password'] ?? null) ? $_POST['provider_password'] : '';
    $savedImage = null;

    try {
        $first = $values['provider_first_name'];
        $last = $values['provider_last_name'];
        $email = $values['provider_email'];

        // Validate sizes against the existing MySQL schema.
        $validText = static function (string $value, int $limit): bool {
            return $value !== '' && preg_match_all('/./us', $value) !== false
                && preg_match_all('/./us', $value) <= $limit;
        };
        if (!$validText($first, 100) || !$validText($last, 100)) {
            throw new RuntimeException('Enter the provider’s first and last name (up to 100 characters each).');
        }
        if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Enter a valid provider email address.');
        }
        if (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
            throw new RuntimeException('The provider password must be between 8 and 72 bytes.');
        }
        if (!$validText($values['name'], 150) || !$validText($values['location'], 255)) {
            throw new RuntimeException('Enter a valid salon name and location.');
        }
        if (!in_array($values['category'], ['women', 'clinic'], true)) {
            throw new RuntimeException('Select a valid category.');
        }
        if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $values['price'])) {
            throw new RuntimeException('Enter a non-negative price with no more than two decimal places.');
        }
        $validTime = '/^(?:[01]\d|2[0-3]):[0-5]\d$/D';
        if (
            !preg_match($validTime, $values['opening_time'])
            || !preg_match($validTime, $values['closing_time'])
            || $values['opening_time'] >= $values['closing_time']
        ) {
            throw new RuntimeException('Closing time must be later than opening time.');
        }

        if (q('SELECT id FROM users WHERE email = ?', [$email])->fetch()) {
            throw new RuntimeException('This email is already registered. Enter a different provider email.');
        }

        // Check the optional image before creating the new account.
        $file = $_FILES['image'] ?? null;
        $image = null;
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if (($file['error'] ?? null) !== UPLOAD_ERR_OK
                || !is_string($file['tmp_name'] ?? null)
                || !is_uploaded_file($file['tmp_name'])
                || ($file['size'] ?? 0) > 5000000
            ) {
                throw new RuntimeException('Image upload failed. Choose a JPG, PNG or WebP image up to 5 MB.');
            }
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
            if (!$ext || @getimagesize($file['tmp_name']) === false) {
                throw new RuntimeException('Choose a valid JPG, PNG or WebP image.');
            }
            $image = bin2hex(random_bytes(16)) . '.' . $ext;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->beginTransaction();

        q(
            "INSERT INTO users (name, first_name, last_name, email, password, role)
           VALUES (?, ?, ?, ?, ?, 'provider')",
            [$first . ' ' . $last, $first, $last, $email, $hash]
        );
        $providerId = (int) $pdo->lastInsertId();

        if ($image !== null) {
            $target = __DIR__ . '/../../uploads/salons/' . $image;
            if (!move_uploaded_file($file['tmp_name'], $target)) {
                throw new RuntimeException('Could not save the salon image.');
            }
            $savedImage = $target;
        }

        q(
            'INSERT INTO salons (provider_id, name, category, location, price, opening_time, closing_time, image)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $providerId,
                $values['name'],
                $values['category'],
                $values['location'],
                $values['price'],
                $values['opening_time'],
                $values['closing_time'],
                $image
            ]
        );
        $pdo->commit();

        $_SESSION['salon_created_notice'] = 'Salon and provider account created successfully.';
        go('admin/salons/manage_salons.php');
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($savedImage !== null && is_file($savedImage)) {
            unlink($savedImage);
        }

        if ($ex instanceof PDOException) {
            $error = (($ex->errorInfo[1] ?? null) == 1062)
                ? 'This email is already registered. Enter a different provider email.'
                : 'Could not create the salon and provider account. Please try again.';
        } elseif ($ex instanceof RuntimeException) {
            $error = $ex->getMessage();
        } else {
            $error = 'Could not create the salon and provider account. Please try again.';
        }
    }
}

panel_start('Add Salon', '
    .salon-create-section {border:0;margin:0;padding:0;min-width:0;}
    .salon-create-section legend {font:400 1.4rem Georgia,serif;color:#2d2147;margin:0 0 14px;padding:0;}
    .salon-create-section + .salon-create-section {border-top:1px solid #e5dfed;padding-top:24px;margin-top:10px;}
    .salon-fields {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 16px;}
    .salon-fields .wide {grid-column:1/-1;}
    .provider-hint {color:#645e70;font-size:.88rem;margin:0 0 18px;}
    .salon-create-actions {display:flex;align-items:center;gap:18px;flex-wrap:wrap;margin-top:12px;}
    @media(max-width:620px){.salon-fields {grid-template-columns:1fr;}}
');
?>
<?php if ($error): ?>
    <p class="error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
<form method="post" enctype="multipart/form-data" class="provider-form panel-form">
    <?= token() ?>

    <fieldset class="salon-create-section">
        <legend>Salon details</legend>
        <div class="salon-fields">
            <label class="wide">Salon Name
                <input name="name" type="text" maxlength="150" value="<?= e($values['name']) ?>" required>
            </label>
            <label>Category
                <select name="category" required>
                    <option value="">Select category...</option>
                    <option value="women" <?= $values['category'] === 'women' ? 'selected' : '' ?>>Women's Salon</option>
                    <option value="clinic" <?= $values['category'] === 'clinic' ? 'selected' : '' ?>>Beauty Clinic</option>
                </select>
            </label>
            <label>Starting Price (JD)
                <input name="price" type="number" min="0" max="99999999.99" step="0.01" value="<?= e($values['price']) ?>" required>
            </label>
            <label class="wide">Location
                <input name="location" type="text" maxlength="255" value="<?= e($values['location']) ?>" required>
            </label>
            <label>Opening Time
                <input name="opening_time" type="time" value="<?= e($values['opening_time']) ?>" required>
            </label>
            <label>Closing Time
                <input name="closing_time" type="time" value="<?= e($values['closing_time']) ?>" required>
            </label>
            <label class="wide">Salon Image (optional)
                <input name="image" type="file" accept="image/jpeg,image/png,image/webp">
                <small class="provider-hint">JPG, PNG or WebP, up to 5 MB.</small>
            </label>
        </div>
    </fieldset>

    <fieldset class="salon-create-section">
        <legend>New Provider Account</legend>
        <p class="provider-hint">The provider will be able to sign in and manage this location's services and bookings.</p>
        <div class="salon-fields">
            <label>Provider First Name
                <input name="provider_first_name" type="text" maxlength="100" value="<?= e($values['provider_first_name']) ?>" required>
            </label>
            <label>Provider Last Name
                <input name="provider_last_name" type="text" maxlength="100" value="<?= e($values['provider_last_name']) ?>" required>
            </label>
            <label class="wide">Provider Email
                <input name="provider_email" type="email" maxlength="190" value="<?= e($values['provider_email']) ?>" autocomplete="off" required>
            </label>
            <label class="wide">Provider Password
                <input name="provider_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                <small class="provider-hint">Use at least 8 characters. Share the password privately with the provider.</small>
            </label>
        </div>
    </fieldset>

    <div class="salon-create-actions">
        <button type="submit" class="btn-custom">Create Salon &amp; Provider →</button>
        <a href="<?= e(url('admin/salons/manage_salons.php')) ?>">Cancel</a>
    </div>
</form>
<?php panel_end(); ?>