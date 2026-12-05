@if (session('success'))
    <div role="status" class="px-4 py-3 rounded border border-success/30 bg-success-container text-on-success-container font-body text-body-md flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-on-success-container/80 hover:text-on-success-container" aria-label="Tutup notifikasi">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="px-4 py-3 rounded border border-light-error/30 bg-light-error-container text-light-on-error-container font-body text-body-md flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-light-on-error-container/80 hover:text-light-on-error-container" aria-label="Tutup notifikasi">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    </div>
@endif

@if ($errors->any() && ! (Auth::user()?->role === 'guru' && $errors->hasAny(['current_password', 'password'])))
    <div role="alert" class="px-4 py-3 rounded border border-light-error/30 bg-light-error-container text-light-on-error-container font-body text-body-md flex items-start justify-between gap-3">
        <div class="flex items-start gap-2.5">
            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">warning</span>
            <ul class="flex flex-col gap-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-light-on-error-container/80 hover:text-light-on-error-container" aria-label="Tutup notifikasi">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    </div>
@endif
