<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Jadwal;
use App\Models\Booking;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingToDosen;
use App\Mail\BookingToMahasiswa;

class Calendar extends Component
{
    public ?int $selectedJadwal = null;
    public string $topik = '';
    public bool $showModal = false;

    public function book()
    {
        // 1️⃣ Simpan booking
        $booking = Booking::create([
            'jadwal_id' => $this->selectedJadwal,
            'mahasiswa_id' => auth()->id(),
            'topik' => $this->topik,
            'status' => 'pending',
        ]);

        // 2️⃣ Nonaktifkan slot
        Jadwal::where('id', $this->selectedJadwal)
            ->update(['is_available' => false]);

        // 3️⃣ Kirim email
        Mail::to($booking->jadwal->dosen->user->email)
            ->send(new BookingToDosen($booking));

        Mail::to(auth()->user()->email)
            ->send(new BookingToMahasiswa($booking));

        Mail::to($booking->jadwal->dosen->user->email)
            ->queue(new BookingToDosen($booking));

        Mail::to(auth()->user()->email)
            ->queue(new BookingToMahasiswa($booking));


        // 4️⃣ Reset state + tutup modal
        $this->reset(['selectedJadwal', 'topik', 'showModal']);

        // 5️⃣ Refresh kalender
        $this->dispatch('calendar-refresh');
    }

    public function render()
    {
        return view('livewire.calendar');
    }
}
