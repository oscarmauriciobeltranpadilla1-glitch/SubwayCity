<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subway City - POO y MVC</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            background: #f4f6f9;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        .ataque {
            color: #1b5e20;
            font-weight: bold;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <h1>Personajes de Subway City</h1>

    <?php foreach ($personajes as $personaje): ?>
        <div class="card">
            <h2><?= htmlspecialchars(get_class($personaje)) ?></h2>
            <p><?= htmlspecialchars($personaje->mostrarInfo()) ?></p>
            <p class="ataque">Ataque especial: <?= htmlspecialchars($personaje->atacar()) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>