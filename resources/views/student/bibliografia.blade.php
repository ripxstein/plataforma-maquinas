<x-app-layout>
    @php
        $page = \App\Models\CoursePage::findBySlug(\App\Models\CoursePage::SLUG_BIBLIOGRAFIA);
        $defaults = \App\Models\CoursePage::defaults()[\App\Models\CoursePage::SLUG_BIBLIOGRAFIA];
    @endphp

    <section class="content-section" id="bibliografia">
        <div class="section-header">
            <h3>{{ $page?->title ?? $defaults['title'] }}</h3>
        </div>
        <div class="section-body">
            <div @if($page) data-marker-source="course_page" data-marker-source-id="{{ $page->id }}" @endif>
                {!! $page?->content ?? $defaults['content'] !!}
            </div>
        </div>
    </section>
</x-app-layout>
