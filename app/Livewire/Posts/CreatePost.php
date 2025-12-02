<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Post;
use Illuminate\Support\Facades\Auth; // Gunakan Facade Auth
use Illuminate\Validation\Rule; // Diperlukan untuk validasi yang kompleks

class CreatePost extends Component
{
    use WithFileUploads;

    // Type hinting untuk properti
    public ?string $content = null; // Boleh null
    public $image; // Tipe Livewire uploaded file

    // Aturan validasi
    protected function rules()
    {
        return [
            // Konten wajib jika tidak ada gambar, atau gambar wajib jika tidak ada konten.
            'content' => [
                'nullable', 
                'string', 
                'max:500',
                // Rule untuk memastikan salah satu (content ATAU image) harus ada
                Rule::requiredIf(empty($this->image)), 
            ],
            // Gambar wajib jika tidak ada konten
            'image'   => [
                'nullable', 
                'image', 
                'max:2048', // Maksimal 2MB
                // Rule untuk memastikan salah satu (image ATAU content) harus ada
                Rule::requiredIf(empty($this->content)),
            ],
        ];
    }

    public function createPost()
    {
        // 1. KEAMANAN: Cek Autentikasi dan Redirect Guest
        if (!Auth::check()) {
            session()->flash('notification', 'Anda harus login untuk membuat postingan.');
            return $this->redirect('/login');
        }

        // 2. Validasi Input (akan menggunakan rules() di atas)
        $this->validate(); 

        $imagePath = null;
        
        // 3. Proses Upload Gambar jika ada
        if ($this->image) {
            // Livewire/Laravel akan mengurus nama unik dan penyimpanan
            $imagePath = $this->image->store('posts', 'public');
        }

        // 4. Buat Postingan
        Post::create([
            'user_id' => Auth::id(), // ID pengguna yang posting (Aman karena sudah dicek)
            'content' => $this->content,
            'image'   => $imagePath,
            // Jika ada kolom 'type' atau sejenisnya, tambahkan di sini
        ]);

        // 5. Bersihkan form dan beri notifikasi
        $this->reset(['content', 'image']);
        session()->flash('success', 'Postingan berhasil dibuat!');

        // 6. Dispatch Event untuk me-refresh PostList atau timeline
        $this->dispatch('post-created');
    }

    public function render()
    {
        return view('livewire.posts.create-post');
    }
}