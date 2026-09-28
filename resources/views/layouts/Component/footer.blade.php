<script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=["your-google-map-api"]&libraries=places"></script>
<script src="{{asset('js/app.js')}}"></script>
{{-- CKEditor 5 classic build is intentionally disabled here because booking pages use CKEditor 4 upload-enabled config. Loading both causes the Image Upload tab to disappear. --}}
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/d3/4.5.0/d3.min.js'></script>
<script src="{{asset('js/datatables.min.js')}}"></script>
<!--<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>-->
<script src="{{asset('js/script.js')}}"></script>
{{-- <script>
    document.onkeydown = function(e) {
if(event.keyCode == 123) {
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){
return false;
}
}
</script> --}}
{{-- <script>
    window.ondragstart = function() { return false; }
</script> --}}
<script>
    $(document).ready(function () {
    $('#example').DataTable();
});
</script>
<script>
    (function () {
        const reminderBadgeSelector = '#flight-reminder-count-badge';
        const reminderUrl = '{{ route('booking.reminder.count') }}';

        function updateReminderBadge() {
            if (!document.querySelector(reminderBadgeSelector)) {
                return;
            }

            fetch(reminderUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                const count = Number(data.count || 0);
                const badge = document.querySelector(reminderBadgeSelector);

                if (!badge) {
                    return;
                }

                if (count > 0) {
                    badge.textContent = count;
                    badge.style.display = 'inline-flex';
                } else {
                    badge.textContent = '0';
                    badge.style.display = 'none';
                }
            })
            .catch(function () {
                // Ignore fetch failures silently so the sidebar remains usable.
            });
        }

        updateReminderBadge();
        setInterval(updateReminderBadge, 30000);
    })();
</script>
