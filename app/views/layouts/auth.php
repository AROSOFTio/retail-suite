<?php
$brand = $appConfig['branding'] ?? ['primary' => '#05C069', 'dark' => '#152228', 'font' => 'Poppins'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Login') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: '#05C069', dark: '#152228' },
                    fontFamily: { poppins: ['Poppins', 'sans-serif'] },
                }
            }
        }
    </script>
    <style>
        :root { --brand-primary: <?= $brand['primary'] ?>; --brand-dark: <?= $brand['dark'] ?>; }
        body { font-family: 'Poppins', sans-serif; min-height: 100vh; background: linear-gradient(135deg, var(--brand-dark) 0%, rgba(21, 34, 40, 0.85) 60%, var(--brand-primary) 100%); color: #e9fff4; }
        .panel { background: rgba(21, 34, 40, 0.85); border: 1px solid rgba(5, 192, 105, 0.5); }
    </style>
</head>
<body class="flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-4xl grid md:grid-cols-2 gap-6 items-center">
        <div class="text-white space-y-4">
            <p class="text-sm uppercase tracking-[0.3em] text-brand">AROSOFT POS</p>
            <h1 class="text-3xl font-semibold leading-tight">Sell smarter with a clean POS + storefront stack.</h1>
            <p class="text-brand">Secure login protects transactions and inventory data end-to-end.</p>
        </div>
        <div class="panel rounded-2xl shadow-2xl p-8">
            <?= $content ?? '' ?>
        </div>
    </div>
</body>
</html>
