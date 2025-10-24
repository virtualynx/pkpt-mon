@extends('app')

@section('title', 'Kalender PKPT')

@section('content')

    <div class="row">
        <div class="col">
            <div class="card mb-4">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">Kalender PKPT</h3>
                        <a
                            href="javascript:void(0);"
                            class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                        >Lihat Rekap</a>
                    </div>
                </div>
                <div class="card-body">
                    <div id="calendar"></div>
                    <div id="event-list" class="mt-4">
                        <h4>Daftar Kegiatan</h4>
                        <div id="events-container"></div>
                    </div>
                    <style>
                        .event-item {
                            transition: all 0.3s ease;
                        }
                        .event-item:hover {
                            background-color: #f8f9fa;
                            transform: translateX(5px);
                        }
                    </style>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const eventsContainer = document.getElementById('events-container');

            // Pass data as JSON to avoid Blade syntax issues
            const events = @json($schedules);

            // Initialize calendar
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: events,
                eventClick: function(info) {
                    alert('Event: ' + info.event.title);
                },
                datesSet: function(info) {
                    updateEventList(info.start, info.end);
                }
            });

            calendar.render();

            // Function to update event list based on visible calendar range
            function updateEventList(start, end) {
                const filteredEvents = events.filter(event => {
                    // const eventStart = new Date(event.start);
                    // const eventEnd = event.end ? new Date(event.end) : new Date(event.start);
                    // return (eventStart >= start && eventStart <= end) || 
                    //     (eventEnd >= start && eventEnd <= end) ||
                    //     (eventStart <= start && eventEnd >= end);

                    const eventStart = new Date(event.start);
                    const eventEnd = event.end ? new Date(event.end) : new Date(event.start);
                    
                    // Only show events that overlap with the current month view
                    return (eventStart >= start && eventStart <= end) || 
                        (eventEnd >= start && eventEnd <= end) ||
                        (eventStart <= start && eventEnd >= end);
                });
                
                // Sort events by start date ascending
                filteredEvents.sort((a, b) => new Date(a.start) - new Date(b.start));

                renderEventList(filteredEvents);
            }
            
            // Function to render event list
            function renderEventList(events) {
                eventsContainer.innerHTML = '';
                
                if (events.length === 0) {
                    eventsContainer.innerHTML = '<p class="text-muted">No events in this period</p>';
                    return;
                }
                
                events.forEach(event => {
                    // Adjust end date for display (subtract 1 day)
                    const displayEnd = event.end ? 
                        new Date((new Date(event.end)).getTime() - (24 * 60 * 60 * 1000)) : // Subtract 1 day in milliseconds
                        null;

                    const eventElement = document.createElement('div');
                    eventElement.className = `event-item mb-3 p-3 border rounded ${event.is_pkpt ? 'border-primary' : 'border-secondary'}`;
                    eventElement.innerHTML = `
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">${event.title}</h6>
                                <p class="mb-1 text-muted small">${event.description || 'No description'}</p>
                                ${event.additional_info ? `<div class="mb-2">${event.additional_info}</div>` : ''}
                                <span class="badge ${event.is_pkpt ? 'bg-primary' : 'bg-secondary'}">
                                    ${event.is_pkpt ? 'PKPT' : 'Non-PKPT'}
                                </span>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">
                                    ${formatDate(event.start)} ${displayEnd ? ' - ' + formatDate(displayEnd) : ''}
                                </small>
                            </div>
                        </div>
                    `;
                    eventsContainer.appendChild(eventElement);
                });
            }
            
            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', { 
                    day: '2-digit', 
                    month: 'short', 
                    year: 'numeric' 
                });
            }
            
            // Initial render with current month events
            updateEventList(calendar.view.activeStart, calendar.view.activeEnd);
        });
    </script>
@endpush