<div class="grid w-full max-w-5xl overflow-hidden rounded-3xl border border-line bg-surface shadow-2xl md:min-h-[560px] md:grid-cols-2">
  <section class="relative isolate flex flex-col justify-between overflow-hidden bg-gradient-to-br from-sidebar via-slate-900 to-brand-900 p-7 text-white sm:p-10 md:p-12">
    <div aria-hidden="true" class="absolute -right-20 -top-20 h-64 w-64 rounded-full border border-white/10"></div>
    <div aria-hidden="true" class="absolute bottom-20 right-8 h-40 w-40 rounded-full bg-brand-500/10 blur-2xl"></div>

    <div class="relative">
      <div class="flex items-center gap-3">
        <div class="grid h-12 w-12 place-items-center rounded-2xl border border-white/15 bg-white/10 text-xl font-bold shadow-lg">P</div>
        <div>
          <p class="font-semibold tracking-wide">Smart Parking</p>
          <p class="text-xs text-blue-100/70">Operations platform</p>
        </div>
      </div>

      <div class="mt-10 max-w-md md:mt-16">
        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-blue-200">Parking operations</p>
        <h1 class="text-3xl font-semibold leading-tight sm:text-4xl">Everything moving.<br>Everyone accounted for.</h1>
        <p class="mt-4 max-w-sm text-sm leading-6 text-slate-300">
          Manage vehicles, parking spaces, devices and access events from one place.
        </p>
      </div>
    </div>

    <div class="relative mt-8 hidden md:block">
      <div class="grid max-w-md grid-cols-3 gap-3">
        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
          <span class="mb-3 block h-1.5 w-8 rounded-full bg-emerald-400"></span>
          <p class="text-xs font-medium text-white">Vehicle access</p>
          <p class="mt-1 text-[11px] text-slate-400">Entry and exit</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
          <span class="mb-3 block h-1.5 w-8 rounded-full bg-blue-400"></span>
          <p class="text-xs font-medium text-white">Space status</p>
          <p class="mt-1 text-[11px] text-slate-400">Live operations</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
          <span class="mb-3 block h-1.5 w-8 rounded-full bg-amber-400"></span>
          <p class="text-xs font-medium text-white">Activity</p>
          <p class="mt-1 text-[11px] text-slate-400">Event history</p>
        </div>
      </div>
      <p class="mt-6 text-[11px] uppercase tracking-[0.18em] text-slate-400">Secure access for your team</p>
    </div>
  </section>

  <section class="flex items-center justify-center p-7 sm:p-10 md:p-12">
    <div class="w-full max-w-sm">
      <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-700">Administrator portal</p>
      <h2 class="mt-3 text-3xl font-semibold tracking-tight text-ink">Welcome back</h2>
      <p class="mt-2 text-sm text-ink-muted">Sign in to continue to your parking dashboard.</p>

      <?php if ($error !== null): ?>
        <div class="card border-danger text-danger mt-6" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form action="/login" method="post" class="mt-8 space-y-5">
        <div>
          <label class="label" for="username">Username</label>
          <input class="input py-2.5" type="text" id="username" name="username" autocomplete="username" required autofocus>
        </div>
        <div>
          <label class="label" for="password">Password</label>
          <input class="input py-2.5" type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <div class="flex justify-center pt-2">
          <button class="btn btn-primary min-w-40 justify-center px-8 py-2.5 shadow-sm hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
            Sign in
            <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4">
              <path d="M4.5 10h11m0 0-4.5-4.5M15.5 10 11 14.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
      </form>

      <p class="mt-8 border-t border-line pt-5 text-center text-xs text-ink-muted">
        Authorized personnel only
      </p>
    </div>
  </section>
</div>