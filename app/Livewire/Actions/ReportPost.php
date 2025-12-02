<?php

namespace App\Livewire\Actions;

use Livewire\Component;
use App\Models\PostReport;
use App\Models\Post; // Import Model Post
use Illuminate\Support\Facades\Auth; // Gunakan Facade Auth

class ReportPost extends Component
{
    // Gunakan Type Hinting untuk Model Post
    public Post $post; 
    
    // Properti yang akan diikat dengan input (misalnya textarea)
    public string $reason = '';

    // Aturan validasi
    protected $rules = [
        'reason' => 'required|string|min:10|max:500',
    ];

    // Opsional: mount untuk menerima Model Post (asumsi Post di-passing dari view)
    public function mount(Post $post)
    {
        $this->post = $post;
    }

    public function submit()
    {
        // PENCEGAHAN ERROR & KEAMANAN: Hentikan dan redirect jika pengguna belum login
        if (!Auth::check()) {
            session()->flash('notification', 'Anda harus login untuk melaporkan postingan.');
            // Redirect ke halaman login setelah menampilkan pesan
            return $this->redirect('/login'); 
        }

        // 1. Validasi Input Reason
        $this->validate(); 

        // 2. Cek apakah pengguna sudah melaporkan post ini sebelumnya (Opsional, tapi disarankan)
        $existingReport = PostReport::where('post_id', $this->post->id)
                                    ->where('user_id', Auth::id())
                                    ->exists();
        
        if ($existingReport) {
            session()->flash('error', 'Anda sudah melaporkan postingan ini.');
            return;
        }


        // 3. Buat Laporan
        PostReport::create([
            'user_id' => Auth::id(), // Aman karena sudah dicek
            'post_id' => $this->post->id,
            'reason' => $this->reason,
        ]);

        // 4. Bersihkan input dan beri notifikasi sukses
        $this->reset('reason');
        session()->flash('success', 'Laporan berhasil dikirim. Terima kasih atas kontribusi Anda.');
    }

    public function render()
    {
        return view('livewire.actions.report-post');
    }
}