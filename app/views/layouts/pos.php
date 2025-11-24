<?php
$brand = $appConfig['branding'] ?? ['primary' => '#05C069', 'dark' => '#152228', 'font' => 'Poppins'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'POS Station') ?></title>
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
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, var(--brand-dark) 0%, rgba(21, 34, 40, 0.8) 40%, var(--brand-primary) 100%); color: #fff; }
        .glass { background: rgba(21, 34, 40, 0.85); border: 1px solid rgba(5, 192, 105, 0.4); }
    </style>
</head>
<body class="min-h-screen">
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-brand">AROSOFT POS</p>
                <h1 class="text-3xl font-semibold">Counter Station</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full border border-brand text-sm">Cashier</span>
                <a href="/logout" class="px-3 py-1 rounded-full bg-brand text-dark font-semibold">Logout</a>
            </div>
        </div>
        <div class="glass rounded-xl shadow-xl p-6">
            <?= $content ?? '' ?>
        </div>
    </div>
</body>
</html>
