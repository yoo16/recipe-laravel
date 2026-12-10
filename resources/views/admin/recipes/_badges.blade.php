@if ($recipe->source === \App\Models\Recipe::SOURCE_AI)
    <span class="rounded bg-purple-100 px-2 py-0.5 text-xs font-semibold text-purple-700">AI</span>
@endif
@unless ($recipe->is_published)
    <span class="rounded bg-yellow-100 px-2 py-0.5 text-xs font-semibold text-yellow-800">未公開</span>
@endunless
