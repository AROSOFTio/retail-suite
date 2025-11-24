<?php
$brand = $appConfig['branding'] ?? ['primary' => '#05C069', 'dark' => '#152228', 'font' => 'Poppins'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? $appConfig['name'] ?? 'AROSOFT POS') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#05C069',
                        dark: '#152228',
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        :root {
            --brand-primary: <?= $brand['primary'] ?>;
            --brand-dark: <?= $brand['dark'] ?>;
        }
        body { font-family: 'Poppins', sans-serif; background: var(--brand-dark); color: #fff; }
        .card { background: rgba(21, 34, 40, 0.85); border: 1px solid var(--brand-primary); }
        a { color: var(--brand-primary); }
    </style>
</head>
<body class="min-h-screen">
    <header class="border-b border-brand/30 bg-dark">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-between h-16">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-brand flex items-center justify-center text-dark font-bold">A</div>
                <div>
                    <p class="text-sm text-brand uppercase tracking-[0.2em]">AROSOFT</p>
                    <p class="text-white font-semibold">Admin Console</p>
                </div>
            </div>
            <nav class="flex items-center gap-6 text-sm">
                <a href="#" class="hover:text-brand">Dashboard</a>
                <a href="#" class="hover:text-brand">Catalog</a>
                <a href="#" class="hover:text-brand">Reports</a>
                <a href="/logout" class="px-3 py-1 rounded-full border border-brand text-brand hover:bg-brand hover:text-dark transition">Logout</a>
            </nav>
        </div>
    </header>
    <main class="max-w-6xl mx-auto px-6 py-10">
        <?= $content ?? '' ?>
    </main>
</body>
</html>
