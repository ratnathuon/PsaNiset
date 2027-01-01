@if ($errors->any())
    <div
        data-validation-summary
        role="alert"
        tabindex="-1"
        aria-labelledby="validation-summary-title"
        class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
    >
        <h2 id="validation-summary-title" class="font-bold">Please review the following:</h2>
        <ul class="mt-1 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
