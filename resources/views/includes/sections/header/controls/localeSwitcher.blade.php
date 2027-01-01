<select id="demo-locale" wire:model.live="chosenLocale" class="{{ $controlClass ?? 'px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500' }}">
    <option value='en'>English</option>
    <option value='fr'>French</option>
    <option value='es'>Spanish</option>
    <option value='it'>Italian</option>
    <option value='fa'>Farsi</option>
    <option value='ar'>Arabic</option>
</select>
