@php
    use App\Services\RoleService;
@endphp

@extends('app')

@section('title', 'PKPT')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar PKPT</h3>
            <div class="card-tools">
                <a href="javascript:void(0)" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#pkptModal">
                    <i class="bi bi-plus-circle"></i> Tambah PKPT
                </a>
            </div>
        </div>
        <div class="card-body">
            <table id="table_pkpt" class="table table-bordered table-hover w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Rencana</th>
                        <th>Tanggal Realisasi</th>
                        <th>Status PKPT</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="pkptModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah PKPT</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="#" method="POST">
                    @csrf

                    <input type="hidden" name="edit_id">     
                    <div class="modal-body">
                        @if ($units)
                            <div class="form-group mb-3">
                                <label for="unit">Unit</label>
                                <select name="unit_id" id="unit" class="form-control">
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->unit_id }}">{{ $unit->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="form-group mb-3">
                            <label for="nama">Nama</label>
                            <input type="text" class="form-control" id="nama" name="name" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="deskripsi">Deskripsi (Opsional)</label>
                            <textarea class="form-control wysiwyg" id="deskripsi" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jadwal_mulai">Jadwal Mulai</label>
                                    <input type="text" class="form-control datepicker" id="jadwal_mulai" name="planned_from" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jadwal_selesai">Jadwal Selesai</label>
                                    <input type="text" class="form-control datepicker" id="jadwal_selesai" name="planned_to" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="is_pkpt" name="is_pkpt" checked>
                            <label class="form-check-label" for="is_pkpt">Is PKPT ?</label>
                        </div>
                        
                        <div id="realize_panel" class="row mb-3" style="display: none;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="realize_mulai">Realisasi Mulai</label>
                                    <input type="text" class="form-control datepicker" id="realize_mulai" name="realized_from">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="realize_selesai">Realisasi Selesai</label>
                                    <input type="text" class="form-control datepicker" id="realize_selesai" name="realized_to">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@include('components.import_datatable')
@include('components.import_wysiwyg')
@include('components.import_datepicker')

@push('scripts')
    <script>
        var dt_table;
        
        $(document).ready(function() {
            // Add click handler for the "Tambah PKPT" button
            $('.btn-primary[data-bs-target="#pkptModal"]').on('click', function() {
                // Reset form and ensure it's in create mode
                $('form')[0].reset();
                $('.modal-title').text('Tambah PKPT');
                $('[name="edit_id"]').val('');
                
                $('#nama').val('');
                $('#deskripsi').summernote('code', '');
                // Reset datepickers to current date
                $('#jadwal_mulai').datepicker('setDate', new Date());
                $('#jadwal_selesai').datepicker('setDate', new Date());
                
                // Ensure checkbox is checked by default
                $('#is_pkpt').prop('checked', true);
                
                // Hide realize panel for create mode
                $('#realize_panel').hide();
            });

            dt_table = $('#table_pkpt').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('api/sched/dt_list') }}",
                    type: 'GET',
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                    },
                    beforeSend: function() {
                        Loading.show('Memuat data...');
                    },
                    complete: function() {
                        Loading.hide();
                    },
                    error: function(xhr, error, thrown) {
                        Loading.hide();
                        console.error('DataTable AJAX error:', error);
                    }
                },
                drawCallback: function(settings) {
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'description', name: 'description' },
                    { data: 'planning', name: 'planning' },
                    { data: 'realization', name: 'realization' },
                    { 
                        data: 'is_pkpt', 
                        name: 'is_pkpt',
                        render: function(data, type, row) {
                            return `<span class="badge ${data ? 'bg-success' : 'bg-secondary'}">${data ? 'Ya' : 'Tidak'}</span>`;
                        }
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-warning edit-btn" data-id="${row.sch_id}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-btn" data-id="${row.sch_id}" data-name="${row.name}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
            });

            $('#table_pkpt').on('click', '.edit-btn', function() {
                const id = $(this).data('id');
                
                // Fetch data and populate modal
                $.ajax({
                    url: "{{ url('api/sched/info') }}/" + id,
                    type: 'GET',
                    success: function(response) {
                        // Your existing success logic
                        $('#nama').val(response.data.name);
                        $('#deskripsi').summernote('code', response.data.description);
                        $('#jadwal_mulai').datepicker('setDate', new Date(response.data.planned_from));
                        $('#jadwal_selesai').datepicker('setDate', new Date(response.data.planned_to));
                        $('#is_pkpt').prop('checked', response.data.is_pkpt);

                        if(response.data.realized_from) {
                            $('#realize_mulai').datepicker('setDate', new Date(response.data.realized_from));
                        }else{
                            $('#realize_mulai').val('');
                        }
                        if(response.data.realized_to) {
                            $('#realize_selesai').datepicker('setDate', new Date(response.data.realized_to));
                        }else{
                            $('#realize_selesai').val('');
                        }
                        
                        $('.modal-title').text('Edit PKPT');
                        $('[name="edit_id"]').val(id);
                        $('#realize_panel').show();
                        $('#pkptModal').modal('show');
                    },
                    beforeSend: function() {
                        // This runs before request is sent
                        console.log('Starting request for ID:', id);
                        Loading.show();
                    },
                    complete: function() {
                        // This runs after request completes (success or error)
                        console.log('Request completed');
                        Loading.hide();
                    },
                    error: Utils.ajaxErrorHandler
                });
            });

            $('#table_pkpt').on('click', '.delete-btn', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                
                if(confirm(`Yakin menghapus PKPT "${name}"?`)) {
                    $.ajax({
                        url: "{{ url('api/sched/delete') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            sch_id: id
                        },
                        success: function(res) {
                            dt_table.ajax.reload();
                            Modal.showSuccess('Berhasil dihapus');
                        },
                        beforeSend: function() {
                            Loading.show(`Menghapus ${name}...`);
                        },
                        complete: function() {
                            Loading.hide();
                        },
                        error: Utils.ajaxErrorHandler
                    });
                }
            });
            
            // $('.datepicker').datepicker({
            //     dateFormat: 'dd/mm/yy'
            // });
            
            // Set default to current date
            // $('#jadwal_mulai').datepicker('setDate', new Date());
            // $('#jadwal_selesai').datepicker('setDate', new Date());
        });

        $('form').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: "{{ url('api/sched/save') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    $('#pkptModal').modal('hide');
                    dt_table.ajax.reload();
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.responseText);
                },
                beforeSend: (xhr)=>{
                    Loading.show('Menyimpan data ...');
                },
                complete: (xhr, status)=>{
                    Loading.hide();
                }
            });
        });
    </script>
@endpush