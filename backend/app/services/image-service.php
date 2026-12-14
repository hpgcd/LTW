<?php
declare(strict_types=1);

function remove_image(string $path): void
{
    $name = basename($path);
    if ($name !== '' && is_file(ROOT . '/public/uploads/' . $name)) {
        unlink(ROOT . '/public/uploads/' . $name);
    }
}

function upload_images(string $key): array
{
    if (!isset($_FILES[$key])) {
        return [];
    }
    $f = $_FILES[$key];
    $names = is_array($f['name']) ? $f['name'] : [$f['name']];
    $out = [];
    try {
        foreach ($names as $i => $unused) {
            $error = is_array($f['error']) ? $f['error'][$i] : $f['error'];
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($error !== UPLOAD_ERR_OK) {
                throw new DomainException('Tải ảnh thất bại. Mỗi ảnh tối đa 5 MB.');
            }
            $tmp = is_array($f['tmp_name']) ? $f['tmp_name'][$i] : $f['tmp_name'];
            $size = is_array($f['size']) ? $f['size'][$i] : $f['size'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
            $ext =
                ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ??
                null;
            if (!$ext || $size > 5 * 1024 * 1024 || !getimagesize($tmp)) {
                throw new DomainException('Chỉ nhận ảnh JPG, PNG, WebP tối đa 5 MB.');
            }
            $name = bin2hex(random_bytes(16)) . '.' . $ext;
            if (!move_uploaded_file($tmp, ROOT . '/public/uploads/' . $name)) {
                throw new RuntimeException('Không lưu được ảnh.');
            }
            $out[] = $name;
        }
    } catch (Throwable $ex) {
        foreach ($out as $name) {
            remove_image($name);
        }
        throw $ex;
    }
    return $out;
}
