{{-- Two recent projects with previews, from the homepage selection. Optional $title. --}}
@php
    try {
        $mailProjects = \App\Models\Project::homepage()->active()->ordered()
            ->whereNotNull('featured_image')->where('featured_image', '!=', '')
            ->take(2)->get();
    } catch (\Throwable $e) {
        $mailProjects = collect();
    }
@endphp

@if ($mailProjects->count() === 2)
    @include('mail.partials.section-label', ['text' => $title ?? 'Recent work'])
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            @foreach ($mailProjects as $i => $project)
                @php $href = $project->live_url && $project->live_url !== '#' ? $project->live_url : rtrim(config('app.url'), '/') . '/#work'; @endphp
                <td class="stack {{ $i === 0 ? 'stack-gap' : '' }}" width="50%" valign="top" style="{{ $i === 0 ? 'padding-right:8px;' : 'padding-left:8px;' }}">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="m-panel"
                        style="border:1px solid #e4e6eb; border-radius:12px; border-collapse:separate; background:#f6f7f9;">
                        <tr>
                            <td style="padding:6px 6px 0;">
                                <a href="{{ $href }}" target="_blank" style="text-decoration:none;">
                                    <img src="{{ $project->featured_image_url }}" width="240" alt="{{ $project->title }}"
                                        style="display:block; width:100%; max-width:100%; height:auto; border-radius:8px 8px 0 0;">
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:14px 16px 16px;">
                                <p class="m-accent" style="margin:0; font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#2f5bff;">{{ str_replace('-', ' ', $project->category) }}</p>
                                <p style="margin:4px 0 0; font-size:15px; font-weight:600; line-height:1.35;">
                                    <a href="{{ $href }}" target="_blank" class="m-strong" style="color:#0c0f17; text-decoration:none;">{{ $project->title }}</a>
                                </p>
                                <p class="m-body" style="margin:6px 0 0; font-size:13px; line-height:1.55; color:#4a5160;">{{ \Illuminate\Support\Str::limit($project->short_description, 92) }}</p>
                            </td>
                        </tr>
                    </table>
                </td>
            @endforeach
        </tr>
    </table>
@endif
