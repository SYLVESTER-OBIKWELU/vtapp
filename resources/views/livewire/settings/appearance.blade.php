<x-admin.settings-layout heading="Appearance" subheading="Choose how the admin panel and website look on this device.">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-fg">Theme</p>
                <p class="mt-0.5 text-sm text-muted">Light, system or dark. The default follows your device setting.</p>
            </div>
            <x-site.theme-switch class="self-start sm:self-auto" />
        </div>
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach ([['light', 'icon-sun', 'Light', 'Bright surfaces for daytime work.'], ['system', 'icon-display', 'System', 'Matches your operating system and switches automatically.'], ['dark', 'icon-moon', 'Dark', 'Easier on the eyes in low light.']] as [$value, $icon, $label, $text])
                <button type="button" data-theme-set="{{ $value }}" aria-pressed="false"
                    class="group rounded-lg border border-line p-4 text-left transition-colors hover:border-line-strong aria-pressed:border-accent aria-pressed:bg-accent-soft/60">
                    <i class="icon {{ $icon }} text-lg text-subtle group-aria-pressed:text-accent" aria-hidden="true"></i>
                    <span class="mt-2 block text-sm font-medium text-fg">{{ $label }}</span>
                    <span class="mt-0.5 block text-xs leading-relaxed text-muted">{{ $text }}</span>
                </button>
            @endforeach
        </div>
        <p class="field-hint">Your choice is saved in this browser and applies to both the admin panel and the public website.</p>
    </div>
</x-admin.settings-layout>
