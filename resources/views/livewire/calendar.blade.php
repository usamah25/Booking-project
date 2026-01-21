<div x-data="{ open: @entangle('showModal') }">

    {{-- JEMBATAN --}}
    <input type="hidden" id="selectedJadwalInput" wire:model.live="selectedJadwal">

    {{-- KALENDER --}}
    <div wire:ignore>
        <div id="calendar" style="min-height:500px"></div>
    </div>

    {{-- MODAL --}}
    <div
        x-show="open"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
        style="display: none"
    >
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">

            <h2 class="text-lg font-bold mb-4">
                Booking Dosen
            </h2>

            <input
                type="text"
                wire:model="topik"
                placeholder="Topik bimbingan"
                class="border p-2 w-full mb-4"
            >

            <div class="flex justify-end gap-2">
                <button
                    @click="open = false"
                    class="px-4 py-2 bg-gray-300 rounded"
                >
                    Batal
                </button>

                <button
                    wire:click="book"
                    class="px-4 py-2 bg-blue-600 text-white rounded"
                >
                    Booking
                </button>
            </div>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        document.addEventListener('livewire:init', () => {
            const calendar = new FullCalendar.Calendar(
                document.getElementById('calendar'),
                {
                    plugins: [window.FullCalendar.timeGridPlugin],
                    initialView: 'timeGridWeek',
                    events: '/calendar/events',

                    eventClick(info) {
                        const input = document.getElementById('selectedJadwalInput');
                        input.value = info.event.id;
                        input.dispatchEvent(new Event('input', { bubbles: true }));

                        // 🔥 BUKA MODAL
                        @this.set('showModal', true);
                    }
                }
            );

            calendar.render();

            Livewire.on('calendar-refresh', () => {
                calendar.refetchEvents();
            });
        });
    </script>

</div>
