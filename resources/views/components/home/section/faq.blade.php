@php
    $faqs = [
        ['q' => 'What services does VTAPP provide?',
         'a' => 'We provide website development, web application development, mobile app development (NativePHP for iOS and Android), UI/UX design, search engine optimisation, CMS implementation (WordPress and custom), maintenance and support, and performance and security reviews.'],
        ['q' => 'How much does a website or application cost?',
         'a' => 'Cost depends on scope, features and complexity. Business websites typically start from $1,500; custom web applications and mobile apps generally range from $5,000 to $25,000 or more. Every project begins with a free, itemised proposal, and staged payment plans are available.'],
        ['q' => 'How long does a typical project take?',
         'a' => 'A standard business website takes two to four weeks. E-commerce sites and web applications typically take six to ten weeks, and mobile apps eight to sixteen weeks depending on scope. You receive a timeline with defined milestones after the discovery phase.'],
        ['q' => 'Is search engine optimisation included?',
         'a' => 'Every build includes on-page SEO fundamentals: metadata, structured data, clean URLs, sitemaps, mobile responsiveness and fast load times. Ongoing SEO retainers covering keyword research, content strategy, link acquisition, local SEO and monthly reporting are available separately.'],
        ['q' => 'Do you offer maintenance after launch?',
         'a' => 'Yes. Maintenance plans include security and dependency updates, uptime monitoring, scheduled backups, performance tuning, bug fixes and priority support, with a defined response time for critical issues.'],
        ['q' => 'Can you work on an existing website or application?',
         'a' => 'Yes. We take on redesigns, platform migrations (for example to WordPress or a custom Laravel CMS), performance audits and feature development for existing products.'],
        ['q' => 'Which technologies do you use?',
         'a' => 'Front end: React, Next.js, Vue.js, Livewire, HTML/CSS and Tailwind CSS. Back end: PHP and Laravel. Mobile and desktop: NativePHP (iOS, Android, Windows, macOS, Linux) and Electron. Data: PostgreSQL and SQL. Content management: WordPress and custom CMS builds. Delivery: Git, Hostinger and infrastructure engineering, supported by AI-assisted development workflows. Design: UI/UX research and prototyping.'],
        ['q' => 'Do you work with startups and small businesses?',
         'a' => 'Yes. We work with sole traders, startups building an MVP, and established companies. Scope and pricing are adjusted to your stage and budget; the delivery standard is the same for every client.'],
    ];
@endphp

<section id="faq" class="section border-t border-line bg-surface">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="lg:sticky lg:top-24 lg:col-span-4 lg:self-start" data-reveal>
            <p class="eyebrow">FAQ</p>
            <h2 class="h-section">Frequently asked questions.</h2>
            <p class="lead">
                Can't find what you need?
                <a href="#contact" class="font-medium text-brand hover:underline underline-offset-4">Contact our team</a>
                and we will respond within one business day.
            </p>
        </div>

        <div class="space-y-3 lg:sticky lg:top-24 lg:col-span-7 lg:col-start-6 lg:self-start">
            @foreach ($faqs as $faq)
                <details class="faq-item card group px-6 transition-colors open:border-line-strong" data-reveal>
                    <summary>
                        <span>{{ $faq['q'] }}</span>
                        <span class="flex size-7 shrink-0 items-center justify-center rounded-full border border-line bg-surface"><i class="icon icon-plus-lg faq-icon !mt-0 text-sm" aria-hidden="true"></i></span>
                    </summary>
                    <p class="pb-6 pr-10 text-sm leading-relaxed text-muted">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
