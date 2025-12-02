<div class="p-4 bg-white shadow rounded">
    <input type="file" wire:model="avatar">

    <input type="text" wire:model="name"
           class="w-full mt-2 border p-2 rounded">

    <textarea wire:model="bio"
              class="w-full mt-2 border p-2 rounded"
              placeholder="Bio"></textarea>

    <button wire:click="save"
            class="mt-3 px-4 py-2 bg-green-500 text-white rounded">
        Simpan
    </button>
</div>
