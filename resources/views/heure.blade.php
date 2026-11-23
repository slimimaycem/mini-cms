<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heure - Mini-CMS</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 40rem; margin: 3rem auto; padding: 0 1rem; color: #1f2937; line-height: 1.6; }
        h1 { color: #e6291b; }
        .heure { font-size: 3rem; font-weight: 700; margin: 1rem 0 0; }
        .date { font-size: 1.25rem; color: #4b5563; }
    </style>
</head>
<body>
    <h1>Heure de Tunis</h1>
    <p class="heure">{{ $heure }}</p>
    <p class="date">{{ $date }}</p>
</body>
</html>
