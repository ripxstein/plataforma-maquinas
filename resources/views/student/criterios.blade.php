<x-app-layout>
    @php
        $page = \App\Models\CoursePage::findBySlug(\App\Models\CoursePage::SLUG_CRITERIOS);
        $defaults = \App\Models\CoursePage::defaults()[\App\Models\CoursePage::SLUG_CRITERIOS];
    @endphp

    <section class="content-section" id="criterios">
        <div class="section-header">
            <h3>{{ $page?->title ?? $defaults['title'] }}</h3>
        </div>
        <div class="section-body">
            {!! $page?->content ?? $defaults['content'] !!}
        </div>
    </section>
</x-app-layout>
