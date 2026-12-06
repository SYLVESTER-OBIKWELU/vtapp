<div>
    <x-admin.page-header title="Portfolio views" subtitle="Visits to your founder portfolio at /profile." >
        <x-slot:actions>
            <a href="{{ route('portfolio') }}" target="_blank" rel="noopener" class="btn btn-secondary"><i class="icon icon-box-arrow-up-right" aria-hidden="true"></i> Open portfolio</a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.analytics-page :rows="$rows" :stats="$stats" :chart="$chart" :chart-max="$chartMax" :countries="$countries" :devices="$devices"
        :breakdown-total="$breakdownTotal" :range="$range" :search="$search" noun="view"
        empty-text="Views are recorded when people open your portfolio page." />
</div>
