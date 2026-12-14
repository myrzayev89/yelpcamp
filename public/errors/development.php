<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dev Error</title>
</head>

<body>
    <h1>Səhv baş verdi</h1>
    <p><b>Səhvin kodu:</b> <?= $errno; ?></p>
    <p><b>Səhvin mətni:</b> <?= $errstr; ?></p>
    <p><b>Səhv baş verən fayl:</b> <?= $errfile; ?></p>
    <p><b>Səhv baş verən sətir:</b> <?= $errline; ?></p>
</body>

</html>