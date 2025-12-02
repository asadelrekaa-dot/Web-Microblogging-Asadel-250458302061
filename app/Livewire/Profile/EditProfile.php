<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth; // Gunakan Facade Auth
use App\Models\User; // Asumsikan Model User ada

class EditProfile extends Component
{
    use WithFileUploads;

    // Tidak perlu mendeklarasikan $user sebagai properti publik
    // Kita hanya akan bekerja dengan ID dan properti yang diubah.

    public int $userId; // Menyimpan ID pengguna yang sedang login
    public string $name = '';
    public ?string $bio = null;
    public $avatar; // File upload sementara

    // Aturan validasi
    protected function rules()
    {
        // Pastikan nama unik, tetapi abaikan nama pengguna saat ini (Auth::id())
        return [
            'name' => 'required|string|max:50|unique:users,name,' . Auth::id(),
            'bio' => 'nullable|string|max:200',
            'avatar' => 'nullable|image|max:2048' // Max 2MB
        ];
    }

    public function mount()
    {
        // PENCEGAHAN ERROR: Pastikan pengguna sudah login
        if (!Auth::check()) {
            // Jika rute ini tidak dilindungi, redirect ke halaman login
            return $this->redirect('/login');
        }
        
        $user = Auth::user(); // Ambil objek pengguna
        
        // Inisialisasi properti
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->bio = $user->bio;
    }

    public function save()
    {
        // 1. Pengecekan Autentikasi Tambahan (Jika mount() gagal atau untuk keamanan ekstra)
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        // 2. Validasi Input
        $this->validate();

        // 3. Ambil ulang objek User yang akan di-update
        $user = User::findOrFail($this->userId);

        // 4. Proses Upload Avatar
        if ($this->avatar) {
            // Opsional: Hapus avatar lama sebelum menyimpan yang baru
            // if ($user->avatar) {
            //     Storage::disk('public')->delete($user->avatar);
            // }
            $avatarPath = $this->avatar->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        // 5. Update Data Teks
        $user->name = $this->name;
        $user->bio = $this->bio;
        
        // 6. Simpan ke Database
        $user->save();
        
        // 7. Bersihkan file upload dan beri Notifikasi
        $this->reset('avatar'); // Hanya reset file upload, bukan name atau bio
        session()->flash('success', 'Profil Anda berhasil diperbarui!');
    }

    public function render()
    {
        return view('livewire.profile.edit-profile');
    }
}