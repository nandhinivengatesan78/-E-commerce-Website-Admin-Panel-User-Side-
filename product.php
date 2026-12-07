<?php
function product_input(): array
{
    $name = text($_POST['name'] ?? '');
    $description = text($_POST['description'] ?? '');
    $price = text($_POST['price'] ?? '');
    $stock = text($_POST['stock'] ?? '');
    $category = (int) ($_POST['category_id'] ?? 0);

    if ($name === '' || strlen($name) > 150) fail('Product name is required (max 150 characters)');
    if ($description === '') fail('Description is required');
    if (!is_numeric($price) || $price <= 0 || $price > 9999999) fail('Enter a valid price');
    if (!ctype_digit($stock) || (int) $stock > 1000000) fail('Stock must be 0 or a positive whole number');

    $stmt = db()->prepare('SELECT id FROM categories WHERE id = ?');
    $stmt->execute([$category]);
    if (!$stmt->fetch()) fail('Choose a category');

    return [$category, $name, $description, round((float) $price, 2), (int) $stock];
}

// Returns the new file name, or null when no file was chosen.
function save_image(): ?string
{
    $file = $_FILES['image'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) fail('Image must be 2 MB or smaller');
    if ($file['error'] !== UPLOAD_ERR_OK) fail('Image upload failed');
    if ($file['size'] > 2 * 1024 * 1024) fail('Image must be 2 MB or smaller');

    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime]) || !getimagesize($file['tmp_name'])) fail('Only JPG, PNG or WEBP images are allowed');

    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $name)) {
        fail('Could not save the image. Check the uploads folder permission', 500);
    }
    return $name;
}

// Seed images are kept so that database.sql can be imported again.
function remove_image(?string $name): void
{
    if (!$name || strpos($name, 'seed-') === 0) return;
    $path = __DIR__ . '/../uploads/' . basename($name);
    if (is_file($path)) unlink($path);
}
