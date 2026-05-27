<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — Clínica Dental</title>
    <link rel="stylesheet" href="/citas/assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <?php require_once __DIR__ . '/sidebar.php'; ?>
        <main class="content">
            <div class="content-header">
                <h1><?= htmlspecialchars($title) ?></h1>
            </div>
            <div class="content-body">
                <?php require_once __DIR__ . '/../' . $view . '.php'; ?>
            </div>
        </main>
    </div>
    <script src="/citas/assets/js/app.js"></script>
</body>
</html>
