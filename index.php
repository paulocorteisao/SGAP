<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title>Gestão de assiduidade — Academia</title>
    <link rel="stylesheet" href="attendance.css">
    <style>
        body { align-items: center; display: flex; justify-content: center; min-height: 100vh; padding: 22px; }
        .welcome-card { background: white; border: 1px solid #e9edf3; border-radius: 12px; max-width: 430px; padding: 38px; width: 100%; }
        .welcome-card .brand { margin: 0 0 34px; }
        .welcome-card h1 { font-size: 25px; letter-spacing: -.8px; margin-bottom: 12px; }
        .welcome-card p { color: #788294; font-size: 13px; line-height: 1.65; margin-bottom: 24px; }
        .welcome-card .button { min-height: 40px; width: 100%; }
        .welcome-meta { color: #788294; font-size: 10px; margin-top: 16px; text-align: center; }
    </style>
</head>
<body>
    <main class="welcome-card">
        <a class="brand" href="index.php" aria-label="Academia, início">
            <span class="brand-name">ACADEMIA</span>
            <span class="brand-caption">GESTÃO ACADÉMICA</span>
        </a>
        <h1>Gestão de assiduidade</h1>
        <p>Consulte os seus horários, acompanhe as turmas e registe a assiduidade dos formandos num só lugar.</p>
        <a class="button button-primary" href="dash.php">Aceder à plataforma</a>
        <div class="welcome-meta">Área do professor e formador</div>
    </main>
</body>
</html>
