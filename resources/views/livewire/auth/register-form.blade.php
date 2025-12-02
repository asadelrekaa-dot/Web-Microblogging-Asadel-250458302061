<form wire:submit.prevent="register" class="space-y-4">

    <div>
        <label class="text-sm font-semibold">Nama</label>
        <input type="text" wire:model="name"
               class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
        @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-semibold">Username</label>
        <input type="text" wire:model="username"
               class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
        @error('username') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-semibold">Email</label>
        <input type="email" wire:model="email"
               class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
        @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-semibold">Password</label>
        <input type="password" wire:model="password"
               class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
        @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-semibold">Konfirmasi Password</label>
        <input type="password" wire:model="password_confirmation"
            class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
    </div>

    <button type="submit"
        class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition">
        Register
    </button>
</form>
