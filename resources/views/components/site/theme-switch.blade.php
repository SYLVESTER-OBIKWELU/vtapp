<div {{ $attributes->merge(['class' => 'theme-switch']) }} role="group" aria-label="Colour theme">
    <button type="button" data-theme-set="light" aria-pressed="false" title="Light theme">
        <i class="icon icon-sun" aria-hidden="true"></i><span class="sr-only">Light</span>
    </button>
    <button type="button" data-theme-set="system" aria-pressed="true" title="Match system setting">
        <i class="icon icon-display" aria-hidden="true"></i><span class="sr-only">System</span>
    </button>
    <button type="button" data-theme-set="dark" aria-pressed="false" title="Dark theme">
        <i class="icon icon-moon" aria-hidden="true"></i><span class="sr-only">Dark</span>
    </button>
</div>
