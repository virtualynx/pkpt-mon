@extends('app')

@section('title', 'Manajemen User')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Pengguna</h3>
            <div class="card-tools">
                <a href="javascript:void(0)" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#userModal">
                    <i class="bi bi-plus-circle"></i> Tambah User
                </a>
            </div>
        </div>
        <div class="card-body">
            <table id="table_users" class="table table-bordered table-hover w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Roles Modal -->
    <div class="modal fade" id="rolesModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kelola Roles User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form id="rolesForm" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" id="roles_user_id">
                    
                    <div class="modal-body">
                        <div class="user-info mb-4 p-3 bg-light rounded">
                            <h6>Informasi User</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Username:</strong> <span id="roles_username">-</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Nama:</strong> <span id="roles_name">-</span>
                                </div>
                            </div>
                        </div>

                        <div class="roles-section">
                            <div id="rolesContainer">
                                <!-- Role rows will be dynamically added here -->
                            </div>
                            <button type="button" id="addRole" class="btn btn-secondary btn-sm mt-2">
                                <i class="bi bi-plus"></i> Tambah Role
                            </button>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Roles</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@include('components.import_datatable')

@push('styles')
    <style>
        .role-row {
            align-items: center;
        }
        .btn-xs {
            padding: 0.15rem 0.4rem;
            font-size: 0.7rem;
        }
        .user-info {
            border-left: 4px solid #007bff;
        }
    </style>
@endpush

@push('scripts')
    <script>
        var dt_table;
        var user_role_map = {};

        $(document).ready(function() {
            // Initialize DataTable
            dt_table = $('#table_users').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('api/user/dt_list') }}",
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
                    // Update user_role_map with current page data
                    var data = this.api().rows().data();
                    user_role_map = {};
                    data.toArray().forEach(a => {
                        user_role_map[a.user_id] = a.roles || [];
                    });
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'username', name: 'username' },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    {
                        data: 'formatted_roles', 
                        name: 'formatted_roles',
                        orderable: false, 
                        render: function(data, type, row) {
                            const btn_text = `
                                <button 
                                    class="btn btn-xs btn-outline-primary edit-roles-btn mt-1" 
                                    data-user_id="${row.user_id}" 
                                    title="Edit Roles"
                                >
                                    <i class="bi bi-pencil"></i> Edit Roles
                                </button>
                            `;

                            if(data && data.length > 0){
                                let roleList = '<ul class="list-unstyled mb-0" style="font-size: 0.8rem;">';
                                data.forEach(role => {
                                    roleList += `<li class="text-nowrap">• ${role.role}${role.unit ? ' (' + role.unit + ')' : ''}</li>`;
                                });
                                roleList += '</ul>'+btn_text;
                                return roleList;
                            }else{
                                return `<span class="badge bg-danger text-white">No Roles</span>`+btn_text;
                            }
                        }
                    },
                    { 
                        data: 'is_active', 
                        name: 'is_active',
                        render: function(data, type, row) {
                            const badgeClass = data ? 'bg-success' : 'bg-danger';
                            const text = data ? 'Aktif' : 'Nonaktif';
                            return `<span class="badge ${badgeClass}">${text}</span>`;
                        }
                    }
                ]
            });

            // Edit Roles button handler
            $('#table_users').on('click', '.edit-roles-btn', function() {
                const userId = $(this).data('user_id');
                openRolesModal(userId);
            });

            // Add Role button handler for roles modal
            $('#addRole').on('click', function() {
                addRoleRow();
            });

            // Remove Role button handler
            $(document).on('click', '.remove-role', function() {
                if ($('#rolesContainer .role-row').length > 1) {
                    $(this).closest('.role-row').remove();
                    updateRemoveButtons();
                }
            });

            // Roles Form submit handler
            $('#rolesForm').on('submit', function(e) {
                e.preventDefault();
                saveUserRoles();
            });

            function openRolesModal(userId) {
                // Get user data from DataTable
                const userData = getUserDataFromTable(userId);
                
                if (!userData) {
                    Modal.showError('Data user tidak ditemukan');
                    return;
                }

                // Populate user info
                $('#roles_user_id').val(userId);
                $('#roles_username').text(userData.username);
                $('#roles_name').text(userData.name);

                // Populate roles
                populateRolesForm(userId);

                // Show modal
                $('#rolesModal').modal('show');
            }

            function getUserDataFromTable(userId) {
                const data = dt_table.rows().data().toArray();
                return data.find(user => user.user_id == userId);
            }

            function populateRolesForm(userId) {
                $('#rolesContainer').empty();

                const userRoles = user_role_map[userId] || [];

                if (userRoles.length === 0) {
                    addRoleRow(); // Add one empty row if no roles
                } else {
                    userRoles.forEach(role => {
                        addRoleRow(role);
                    });
                }

                updateRemoveButtons();
            }

            function addRoleRow(selectedRole = null) {
                const roleCount = $('#rolesContainer .role-row').length;

                const roleId = selectedRole!=null? selectedRole.user_role_id: '';

                const roleRow = `
                    <div class="role-row row mb-2">
                        <input type="hidden" name="roles[${roleCount}][role_id]" value="${roleId}" />
                        <div class="col-md-5">
                            <label>Role</label>
                            <select name="roles[${roleCount}][role]" class="form-control role-select" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="USER">User</option>
                                <option value="ADMIN">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label>Unit</label>
                            <select name="roles[${roleCount}][unit_id]" class="form-control unit-select">
                                <option value="">-- Pilih Unit --</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->unit_id }}">{{ $unit->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-role">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
                
                $('#rolesContainer').append(roleRow);

                // Set selected values if provided
                if (selectedRole) {
                    $(`select[name="roles[${roleCount}][role]"]`).val(selectedRole.role);
                    $(`select[name="roles[${roleCount}][unit_id]"]`).val(selectedRole.unit_id);
                }
            }

            function updateRemoveButtons() {
                const roleCount = $('#rolesContainer .role-row').length;
                if (roleCount === 1) {
                    $('.remove-role').hide();
                } else {
                    $('.remove-role').show();
                }
            }

            function saveUserRoles() {
                const userId = $('#roles_user_id').val();
                const formData = new FormData($('#rolesForm')[0]);

                const roleCount = $('#rolesContainer .role-row').length;
                if (roleCount == 0) {
                    Modal.showError('Pilih minimal satu role');
                    return;
                }

                $.ajax({
                    url: "{{ url('api/user/roles_save') }}",
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 0) {
                            $('#rolesModal').modal('hide');
                            dt_table.ajax.reload();
                            Modal.showSuccess('Roles berhasil disimpan');
                        } else {
                            Modal.showError(response.message || 'Error saving roles');
                        }
                    },
                    beforeSend: function() {
                        Loading.show('Menyimpan data...');
                    },
                    complete: function() {
                        Loading.hide();
                    },
                    error: function(xhr) {
                        Modal.showError('Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                    }
                });
            }
        });
    </script>
@endpush