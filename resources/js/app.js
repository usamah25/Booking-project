import './bootstrap';

// import Alpine from 'alpinejs';

// window.Alpine = Alpine;

// Alpine.start();

import { Calendar } from '@fullcalendar/core';
import timeGridPlugin from '@fullcalendar/timegrid';


// expose ke window supaya bisa dipakai di Blade
window.FullCalendar = {
    Calendar,
    timeGridPlugin
};