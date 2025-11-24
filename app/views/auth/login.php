<?php /** @var string $csrf */ ?>
<form action="/login" method="POST" class="space-y-5">
    <div class="flex items-center gap-2 mb-2">
        <div class="w-10 h-10 rounded-lg bg-brand flex items-center justify-center text-dark font-bold">A</div>
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-brand">AROSOFT</p>
            <p class="text-lg font-semibold text-white">POS Access</p>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="rounded-lg border border-brand/60 bg-brand/10 text-white px-4 py-3 text-sm">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="space-y-1">
        <label class="text-sm text-brand">Email</label>
        <input type="email" name="email" required class="w-full rounded-lg bg-dark/70 border border-brand/40 px-4 py-3 text-white focus:border-brand focus:ring-1 focus:ring-brand outline-none" placeholder="you@example.com">
    </div>

    <div class="space-y-1">
        <label class="text-sm text-brand">Password</label>
        <input type="password" name="password" required class="w-full rounded-lg bg-dark/70 border border-brand/40 px-4 py-3 text-white focus:border-brand focus:ring-1 focus:ring-brand outline-none" placeholder="••••••••">
    </div>

    <input type="hidden" name="_token" value="<?= htmlspecialchars($csrf) ?>">

    <button type="submit" class="w-full rounded-lg bg-brand text-dark font-semibold py-3 hover:translate-y-[1px] transition">Sign in</button>
    <p class="text-xs text-brand/80 text-center">Default: superadmin@example.com / password</p>
</form>
