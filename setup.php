<?php
declare(strict_types=1);

$isCli = PHP_SAPI === 'cli';

if (!$isCli && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true)) {
    http_response_code(403);
    exit('Chỉ có thể chạy cài đặt trên localhost.');
}

if (!$isCli) {
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store');
    session_start();
    $_SESSION['ltwb3_setup_token'] ??= bin2hex(random_bytes(32));
}

function checkSetupFiles(string $root): void
{
    if (PHP_VERSION_ID < 80100) {
        throw new RuntimeException('Dự án cần PHP từ phiên bản 8.1.');
    }

    foreach (['pdo_mysql', 'mbstring', 'fileinfo'] as $extension) {
        if (!extension_loaded($extension)) {
            throw new RuntimeException("Hãy bật extension $extension trong PHP của XAMPP.");
        }
    }

    $files = [
        'backend/database/schema.sql',
        'backend/database/current-data.sql',
        'frontend/assets/app.css',
        'frontend/assets/layout.css',
        'frontend/assets/fonts/font.css',
        'frontend/assets/vendor/bootstrap.min.css',
        'frontend/assets/vendor/bootstrap.bundle.min.js',
        'frontend/assets/vendor/chart.umd.js'
    ];

    $fontPath = $root . '/frontend/assets/fonts/font.css';
    if (is_readable($fontPath)) {
        $fontCss = file_get_contents($fontPath);
        preg_match_all('/url\(([a-zA-Z0-9._-]+)\)/', $fontCss, $fonts);
        foreach ($fonts[1] as $font) {
            $files[] = 'frontend/assets/fonts/' . $font;
        }
        if (!$fonts[1]) {
            throw new RuntimeException('Không tìm thấy font Be Vietnam Pro trong bộ cài.');
        }
    }

    foreach ($files as $file) {
        if (!is_readable($root . '/' . $file)) {
            throw new RuntimeException("Thiếu file $file. Hãy chép lại đầy đủ thư mục LTWB3.");
        }
    }

    if (!is_writable($root . '/backend/public/uploads')) {
        throw new RuntimeException('PHP cần quyền ghi vào thư mục ảnh backend/public/uploads.');
    }
}

/** Chỉ lấy các dòng INSERT từ bản mysqldump đi kèm, theo thứ tự khóa ngoại. */
function snapshotInserts(string $backup): array
{
    $inserts = [];
    $lines = file($backup, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        throw new RuntimeException('Không đọc được bản dữ liệu SQL đi kèm.');
    }
    foreach ($lines as $line) {
        if (preg_match('/^INSERT INTO `(\w+)` VALUES .+;$/D', $line, $match)) {
            $inserts[$match[1]][] = $line;
        }
    }
    return $inserts;
}

function verifyEvidenceFiles(PDO $pdo, string $root): void
{
    $paths = $pdo->query('SELECT file_path FROM violation_evidence')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($paths as $path) {
        $name = basename(str_replace('\\', '/', $path));
        if (!is_readable($root . '/backend/public/uploads/' . $name)) {
            throw new RuntimeException("Thiếu ảnh bằng chứng: $name. Hãy chép đủ thư mục uploads.");
        }
    }
}

function installProject(string $root): string
{
    checkSetupFiles($root);
    $config = require $root . '/backend/config/app.php';
    $database = $config['database'];
    $name = $database['name'];

    if (!preg_match('/^[a-zA-Z0-9_]{1,64}$/D', $name)) {
        throw new RuntimeException('Tên CSDL trong backend/config/app.php không hợp lệ.');
    }

    $pdo = new PDO(
        "mysql:host={$database['host']};port={$database['port']};charset=utf8mb4",
        $database['user'],
        $database['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_MULTI_STATEMENTS => false
        ]
    );

    $lock = $pdo->prepare('SELECT GET_LOCK(?, 5)');
    $lock->execute(['LTWB3:' . hash('sha224', $name)]);
    if ((int) $lock->fetchColumn() !== 1) {
        throw new RuntimeException('Một lượt cài đặt khác đang chạy. Hãy thử lại sau.');
    }

    try {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$name`");
        $tables = ['users', 'vehicles', 'violation_types', 'violations', 'violation_evidence'];
        $existing = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $present = array_intersect($tables, $existing);

        foreach ($present as $table) {
            if ((int) $pdo->query("SELECT EXISTS(SELECT 1 FROM `$table`)")->fetchColumn() === 1) {
                if (count($present) !== count($tables)) {
                    throw new RuntimeException('CSDL đã có dữ liệu nhưng thiếu bảng. Hãy chọn một tên CSDL trống trong config.');
                }
                verifyEvidenceFiles($pdo, $root);
                return 'CSDL đã có dữ liệu. Setup giữ nguyên dữ liệu hiện tại.';
            }
        }

        $inserts = snapshotInserts($root . '/backend/database/current-data.sql');
        foreach ($tables as $table) {
            if (empty($inserts[$table])) {
                throw new RuntimeException("Bản dữ liệu SQL đi kèm thiếu dữ liệu cho bảng $table.");
            }
        }

        // File schema chỉ chứa CREATE TABLE IF NOT EXISTS.
        $schema = file_get_contents($root . '/backend/database/schema.sql');
        foreach (explode(';', $schema) as $statement) {
            if (trim($statement) !== '') {
                $pdo->exec($statement);
            }
        }

        $pdo->beginTransaction();
        try {
            foreach ($tables as $table) {
                foreach ($inserts[$table] as $statement) {
                    $pdo->exec($statement);
                }
            }
            verifyEvidenceFiles($pdo, $root);
            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }

        $records = $pdo->query('SELECT COUNT(*) FROM violations')->fetchColumn();
        return "Cài đặt thành công. Đã nhập $records hồ sơ cùng dữ liệu liên quan.";
    } finally {
        $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
        $release->execute(['LTWB3:' . hash('sha224', $name)]);
    }
}

$message = null;
$error = null;

if ($isCli || ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    try {
        if (!$isCli && !hash_equals($_SESSION['ltwb3_setup_token'], (string) ($_POST['token'] ?? ''))) {
            throw new RuntimeException('Phiên cài đặt hết hạn. Hãy tải lại trang rồi thử lại.');
        }
        $message = installProject(__DIR__);
    } catch (PDOException $exception) {
        error_log('LTWB3 setup: ' . $exception->getMessage());
        $error = 'Không cài được CSDL. Hãy bật MySQL và kiểm tra tên CSDL, cổng và tài khoản trong backend/config/app.php.';
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    } catch (Throwable $exception) {
        error_log('LTWB3 setup: ' . $exception->getMessage());
        $error = 'Cài đặt chưa hoàn tất. Xem nhật ký PHP của XAMPP để biết chi tiết.';
    }
}

if ($isCli) {
    fwrite($error ? STDERR : STDOUT, ($error ?? $message) . PHP_EOL);
    exit($error ? 1 : 0);
}

if ($error !== null) {
    http_response_code(422);
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cài đặt LTWB3</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/app.css">
    <link rel="stylesheet" href="assets/layout.css">
</head>
<body class="admin-body">
    <main class="container py-5" style="max-width: 650px">
        <section class="panel p-4">
            <h1 class="h3 mb-3">Cài đặt LTWB3</h1>
            <?php if ($error !== null): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php elseif ($message !== null): ?>
                <div class="alert alert-success" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
            <?php else: ?>
                <p class="mb-3">Bấm cài đặt để tạo CSDL và nhập dữ liệu có sẵn. Font và ảnh được dùng từ các file đi kèm.</p>
            <?php endif; ?>
            <?php if ($message === null): ?>
                <form method="post">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['ltwb3_setup_token'], ENT_QUOTES, 'UTF-8') ?>">
                    <button class="btn btn-brand" type="submit">Cài đặt</button>
                </form>
            <?php else: ?>
                <a class="btn btn-brand" href="./">Mở trang tra cứu</a>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
