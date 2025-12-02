<?php

namespace App\Livewire\Actions;

use Livewire\Component;
use App\Models\UserReport;
use App\Models\User; // Import Model User
use Illuminate\Support\Facades\Auth; // Gunakan Facade Auth

class ReportUser extends Component
{
    // Gunakan Type Hinting untuk Model User (pengguna yang dilaporkan)
    public User $user; 
    
    // Properti yang akan diikat dengan input (misalnya textarea)
    public string $reason = '';

    // Aturan validasi
    protected $rules = [
        'reason' => 'required|string|min:20|max:500', // Alasan harus lebih detail
    ];

    // Opsional: mount untuk menerima Model User (yang dilaporkan)
    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function submit()
    {
        // 1. KEAMANAN: Cek Autentikasi dan Redirect Guest
        if (!Auth::check()) {
            session()->flash('notification', 'Anda harus login untuk melaporkan pengguna.');
            return $this->redirect('/login');
        }

        // 2. Pencegahan Melapor Diri Sendiri
        if (Auth::id() === $this->user->id) {
            session()->flash('error', 'Anda tidak dapat melaporkan akun Anda sendiri.');
            return;
        }

        // 3. Validasi Input Reason
        $this->validate(); 

        // 4. Pencegahan Duplikasi Laporan
        $existingReport = UserReport::where('user_id', Auth::id())
                                    ->where('reported_user_id', $this->user->id)
                                    ->exists();
        
        if ($existingReport) {
            session()->flash('error', 'Anda sudah melaporkan pengguna ini sebelumnya.');
            $this->reset('reason');
            return;
        }

        // 5. Buat Laporan
        UserReport::create([
            'user_id' => Auth::id(), // ID pengguna yang melaporkan (pelapor)
            'reported_user_id' => $this->user->id, // ID pengguna yang dilaporkan
            'reason' => $this->reason,
        ]);

        // 6. Bersihkan input dan beri notifikasi sukses
        $this->reset('reason');
        session()->flash('success', 'Laporan pengguna berhasil dikirim. Kami akan segera meninjaunya.');
    }

    public function render()
    {
        return view('livewire.actions.report-user');
    }
}