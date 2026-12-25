<div x-show="deleteUrl !== ''" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-light-on-surface/50 p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
    <div class="w-full max-w-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex items-start gap-gutter-md">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-light-error-container text-light-on-error-container shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">warning</span>
            </span>
            <div class="flex flex-col gap-gutter-xs">
                <h2 id="delete-modal-title" class="font-headline text-headline-sm text-light-on-surface">Hapus Data?</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Apakah Anda yakin ingin menghapus <span class="font-label text-light-on-surface" x-text="deleteName"></span>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>
        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-gutter-sm pt-gutter-xs">
            <button type="button" @click="deleteUrl = ''; deleteName = ''" class="px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">Batal</button>
            <button type="button" @click="$refs.deleteForm.action = deleteUrl; $refs.deleteForm.submit()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-error text-light-on-error font-label text-label-lg hover:opacity-90">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                <span>Ya, Hapus</span>
            </button>
        </div>
    </div>
</div>
