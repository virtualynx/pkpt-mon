@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <!-- Optional: Add localization if needed -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.es.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.datepicker').datepicker({
                format: 'dd-mm-yyyy',
                language: 'id'
            });

            // $('.datepicker').datepicker({
            //     format: 'dd MM yyyy',
            //     autoclose: true,
            //     todayHighlight: true
            // }).on('show', function() {
            //     // Force Indonesian month names
            //     $('.datepicker .datepicker-switch').text($('.datepicker .datepicker-switch').text().replace(/\w+/, function(m) {
            //         var months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            //         var englishMonths = ['January','February','March','April','May','June','July','August','September','October','November','December'];
            //         var index = englishMonths.indexOf(m);
            //         return index !== -1 ? months[index] : m;
            //     }));
            // });

            // $('.datepicker').datepicker({
            //     dateFormat: 'yyyy-mm-dd',
            //     altFormat: 'dd/mm/yy',  // Format visual yang ditampilkan
            //     // altField: '#hidden_date', // Optional: jika perlu field tersembunyi
            //     dayNames: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            //     dayNamesMin: ['Mg', 'Sn', 'Sl', 'Rb', 'Km', 'Jm', 'Sb'],
            //     monthNames: ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
            //     monthNamesShort: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des']
            // });
        });
    </script>
@endpush