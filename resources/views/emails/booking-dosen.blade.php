<h2>Booking Bimbingan Baru</h2>

<p>
    Mahasiswa:
    <strong>{{ $booking->mahasiswa->name }}</strong>
</p>

<p>
    Topik:
    <strong>{{ $booking->topik }}</strong>
</p>

<p>
    Waktu:
    {{ $booking->jadwal->tanggal }}
    {{ $booking->jadwal->jam_mulai }} -
    {{ $booking->jadwal->jam_selesai }}
</p>
