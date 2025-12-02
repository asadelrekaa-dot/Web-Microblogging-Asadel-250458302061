<div class="p-4 bg-white shadow rounded">
    <textarea wire:model="content" class="w-full border rounded p-2" placeholder="Apa yang kamu pikirkan?"></textarea>

    <input type="file" wire:model="image" class="mt-2">

    <button wire:click="createPost"
            class="mt-3 px-4 py-2 bg-blue-500 text-white rounded">
        Post
    </button>
</div>
