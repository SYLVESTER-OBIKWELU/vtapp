<div>
    <x-admin.page-header title="Site visitors" subtitle="Visits to the VTAPP website, one record per visitor per day." />

    <x-admin.analytics-page :rows="$rows" :stats="$stats" :chart="$chart" :chart-max="$chartMax" :countries="$countries" :devices="$devices"
        :breakdown-total="$breakdownTotal" :range="$range" :search="$search" noun="visit"
        empty-text="Visits are recorded when people open the website." />
</div>
