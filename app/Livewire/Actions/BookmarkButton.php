<?php

namespace App\Livewire\Actions;

use Livewire\Component;
use App\Models\Bookmark;
use App\Models\Post;
use Illuminate\Support\Facades\Auth; // Gunakan Facade Auth

class BookmarkButton extends Component
{
    // Gunakan Type Hinting (Disarankan di Livewire 3+)
    public Post $post; 
    
    // Properti publik
    public bool $saved = false;

    public function mount(Post $post)
    {
        $this->post = $post;
        
        // WAJIB: Hanya periksa status Bookmark jika pengguna sudah login.
        if (Auth::check()) {
            $this->saved = Bookmark::where('post_id', $post->id)
                                    ->where('user_id', Auth::id()) // Gunakan Auth::id()
                                    ->exists();
        } 
        // Jika tidak login, $this->saved akan tetap false (nilai default).
    }

    public function toggle()
    {
        // PENCEGAHAN ERROR & KEAMANAN: Redirect jika pengguna belum login
        if (!Auth::check()) {
            session()->flash('notification', 'Anda harus login untuk menyimpan postingan.');
            return $this->redirect('/login');
        }
        
        $userId = Auth::id(); // Ambil ID pengguna yang sudah terautentikasi

        // Tentukan kriteria pencarian bookmark
        $conditions = [
            'post_id' => $this->post->id,
            'user_id' => $userId,
        ];

        if ($this->saved) {
            // UNSAVE: Hapus bookmark
            Bookmark::where($conditions)->delete();
            $this->saved = false;
        } else {
            // SAVE: Buat bookmark baru
            Bookmark::create($conditions);
            $this->saved = true;
        }
    }

    public function render()
    {
        return view('livewire.actions.bookmark-button');
    }
}