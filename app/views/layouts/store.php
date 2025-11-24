 <?php
$brand = $appConfig['branding'] ?? ['primary' => '#05C069', 'dark' => '#152228', 'font' => 'Poppins'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Storefront') ?></title>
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
        body { font-family: 'Poppins', sans-serif; background: var(--brand-dark); color: #f7fff9; }
        .hero { background: radial-gradient(circle at 20% 20%, rgba(5, 192, 105, 0.25), transparent 35%), radial-gradient(circle at 80% 0%, rgba(5, 192, 105, 0.2), transparent 30%), linear-gradient(135deg, var(--brand-dark) 0%, rgba(21, 34, 40, 0.9) 60%); }
        a { color: var(--brand-primary); }
    </style>
</head>
<body>
    <header class="hero text-white">
        <div class="max-w-6xl mx-auto px-6 py-8 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-brand rounded-lg flex items-center justify-center text-dark font-bold">AS</div>
                <div>
                    <p class="text-sm uppercase tracking-[0.25em] text-brand">AROSOFT</p>
                    <p class="text-xl font-semibold">Storefront</p>
                </div>
            </div>
            <nav class="flex items-center gap-6 text-sm">
                <a href="#" class="hover:text-brand">Shop</a>
                <a href="#" class="hover:text-brand">POS</a>
                <a href="#" class="hover:text-brand">Support</a>
                <a href="/login" class="px-3 py-1 rounded-full bg-brand text-dark font-semibold">Login</a>
            </nav>
        </div>
    </header>
    <main class="max-w-6xl mx-auto px-6 py-10">
        <?= $content ?? '' ?>
    </main>
</body>
</html>
