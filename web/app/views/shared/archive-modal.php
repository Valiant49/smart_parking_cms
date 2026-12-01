<dialog id="archive-dialog" class="fixed inset-0 m-0 h-screen max-h-none w-screen max-w-none border-0 bg-transparent p-4 backdrop:bg-slate-950/50">
  <div class="mx-auto mt-10 w-full max-w-md rounded-card bg-surface p-6 shadow-xl">
    <h2 class="text-xl font-semibold">Archive record?</h2>
    <p class="my-4 text-sm text-ink-muted">
      Archive <strong data-archive-record></strong>? It will be hidden from active lists. The record will remain in the database.
    </p>
    <form id="archive-form" method="post" class="flex justify-end gap-2">
      <button type="button" class="btn btn-secondary" data-archive-cancel>Cancel</button>
      <button class="btn btn-danger">Archive</button>
    </form>
  </div>
</dialog>
