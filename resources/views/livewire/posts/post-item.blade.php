<div class="p-4 bg-white rounded shadow mb-4">
    <p>{{ $post->content }}</p>

    @if ($post->image)
        <img src="{{ asset('storage/' . $post->image) }}" class="rounded mt-2">
    @endif

    <div class="flex gap-3 mt-3">
        <livewire:actions.like-button :post="$post" />
        <livewire:actions.bookmark-button :post="$post" />
        <livewire:actions.repost-button :post="$post" />
    </div>
</div>
