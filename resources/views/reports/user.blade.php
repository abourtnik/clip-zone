<a class="d-flex text-decoration-none align-items-center gap-2" href="{{ $report->reportable->route }}">
    <img
        class="rounded"
        src="{{ $report->reportable->avatar_url }}"
        alt="{{ $report->reportable->username }} avatar"
        style="width: 50px"
    />
    <div>{{ $report->reportable->username }}</div>
</a>
