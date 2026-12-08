{{-- Lean AJAX fragment for `partial=grid` / `X-Alpine-Fetch` requests --}}
<div id="lowongan-explorer-container">
    @include('public.welcome.lowongan._results-header', ['actionsOnly' => true])
    @include('public.welcome.lowongan._qualification-banner')
    @include('public.welcome.lowongan._active-filter-chips')
    @include('public.welcome.lowongan._cards-grid')

    <div id="lowongan-pagination-container">
        @include('public.welcome.lowongan._pagination')
    </div>

    <script type="application/json" id="lowongan-jobs-data">@json($jobsMap)</script>
</div>
