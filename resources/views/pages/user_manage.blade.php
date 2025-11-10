@extends('app')

@section('title', 'Manajemen User')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Pengguna</h3>
            <div class="card-tools">
                {{-- <a href="javascript:void(0)" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserTypeModal"> --}}
                <a href="javascript:void(0)" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#googleUserModal">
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

    <!-- Add User Type Selection Modal -->
    <div class="modal fade" id="addUserTypeModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pilih Tipe User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="bi bi-person-plus display-4 text-primary mb-3"></i>
                                    <h5>Manual Login</h5>
                                    <p class="text-muted">User dengan username dan password</p>
                                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#manualUserModal">
                                        Pilih
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="bi bi-google display-4 text-danger mb-3"></i>
                                    <h5>Google Login</h5>
                                    <p class="text-muted">User dengan login Google</p>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#googleUserModal">
                                        Pilih
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Manual User Modal -->
    <div class="modal fade" id="manualUserModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User Manual</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="manualUserForm" method="POST">
                    @csrf
                    <input type="hidden" name="login_type" value="manual">
                    
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> User akan login menggunakan username dan password.
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="manual_username">Username *</label>
                                    <input type="text" class="form-control" id="manual_username" name="username" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="manual_name">Nama Lengkap *</label>
                                    <input type="text" class="form-control" id="manual_name" name="name" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="manual_email">Email</label>
                                    <input type="email" class="form-control" id="manual_email" name="email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="manual_password">Password *</label>
                                    <input type="password" class="form-control" id="manual_password" name="password" required minlength="6">
                                    <small class="form-text text-muted">Minimal 6 karakter</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="manual_description">Deskripsi</label>
                            <textarea class="form-control" id="manual_description" name="description" rows="2"></textarea>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="manual_is_active" name="is_active" checked>
                            <label class="form-check-label" for="manual_is_active">User Aktif</label>
                        </div>

                        <div class="roles-section">
                            <label>Roles *</label>
                            <div id="manualRolesContainer">
                                <div class="role-row row mb-2">
                                    <div class="col-md-5">
                                        <select name="roles[0][role]" class="form-control role-select" required>
                                            <option value="">Pilih Role</option>
                                            @foreach($roles as $code => $name)
                                                <option value="{{ $code }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <select name="roles[0][unit_id]" class="form-control unit-select">
                                            <option value="">Pilih Unit (Opsional)</option>
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->unit_id }}">{{ $unit->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-sm remove-role" style="display: none;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="addManualRole" class="btn btn-secondary btn-sm mt-2">
                                <i class="bi bi-plus"></i> Tambah Role
                            </button>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#addUserTypeModal">Kembali</button>
                        <button type="submit" class="btn btn-primary">Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Google User Modal -->
    <div class="modal fade" id="googleUserModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User Google</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="googleUserForm" method="POST">
                    @csrf
                    <input type="hidden" name="login_type" value="google">
                    <input type="hidden" name="is_google_login" value="1">
                    
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-google"></i> User akan login menggunakan akun Google. Pastikan email sudah terdaftar di Google.
                        </div>

                        <div class="row">
                            {{-- <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="google_name">Nama Lengkap *</label>
                                    <input type="text" class="form-control" id="google_name" name="name" required>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="google_email">Email *</label>
                                    <input type="email" class="form-control" id="google_email" name="email" required>
                                    <small class="form-text text-muted">Email harus terdaftar di Google</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="google_description">Deskripsi</label>
                            <textarea class="form-control" id="google_description" name="description" rows="2"></textarea>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="google_is_active" name="is_active" checked>
                            <label class="form-check-label" for="google_is_active">User Aktif</label>
                        </div>

                        <div class="roles-section">
                            <label>Roles *</label>
                            <div id="googleRolesContainer">
                                <div class="role-row row mb-2">
                                    <div class="col-md-5">
                                        <select name="roles[0][role]" class="form-control role-select" required>
                                            <option value="">Pilih Role</option>
                                            @foreach($roles as $code => $name)
                                                <option value="{{ $code }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <select name="roles[0][unit_id]" class="form-control unit-select">
                                            <option value="">Pilih Unit (Opsional)</option>
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->unit_id }}">{{ $unit->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-sm remove-role" style="display: none;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="addGoogleRole" class="btn btn-secondary btn-sm mt-2">
                                <i class="bi bi-plus"></i> Tambah Role
                            </button>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#addUserTypeModal">Kembali</button>
                        <button type="submit" class="btn btn-primary">Simpan User</button>
                    </div>
                </form>
            </div>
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
        .card:hover {
            transform: translateY(-2px);
            transition: transform 0.2s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
@endpush

@push('scripts')
    <script>
        var dt_table;
        var user_role_map = {};
        var manualRoleCounter = 0;
        var googleRoleCounter = 0;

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

            // Add Role button handlers
            $('#addManualRole').on('click', function() {
                addRoleRow('manualRolesContainer', manualRoleCounter);
                manualRoleCounter++;
            });

            $('#addGoogleRole').on('click', function() {
                addRoleRow('googleRolesContainer', googleRoleCounter);
                googleRoleCounter++;
            });

            $('#addRole').on('click', function() {
                addRoleRow('rolesContainer');
            });

            // Remove Role button handler
            $(document).on('click', '.remove-role', function() {
                const container = $(this).closest('.role-row').parent();
                if (container.find('.role-row').length > 1) {
                    $(this).closest('.role-row').remove();
                    updateRemoveButtons(container);
                }
            });

            // Form submit handlers
            $('#manualUserForm').on('submit', function(e) {
                e.preventDefault();
                saveUser('manual');
            });

            $('#googleUserForm').on('submit', function(e) {
                e.preventDefault();
                saveUser('google');
            });

            $('#rolesForm').on('submit', function(e) {
                e.preventDefault();
                saveUserRoles();
            });

            // Edit Roles button handler
            $('#table_users').on('click', '.edit-roles-btn', function() {
                const userId = $(this).data('user_id');
                openRolesModal(userId);
            });

            // Reset forms when modals are hidden
            $('#manualUserModal').on('hidden.bs.modal', function() {
                $('#manualUserForm')[0].reset();
                $('#manualRolesContainer').html(createRoleRow(0));
                manualRoleCounter = 1;
            });

            $('#googleUserModal').on('hidden.bs.modal', function() {
                $('#googleUserForm')[0].reset();
                $('#googleRolesContainer').html(createRoleRow(0));
                googleRoleCounter = 1;
            });

            function createRoleRow(index) {
                return `
                    <div class="role-row row mb-2">
                        <div class="col-md-5">
                            <select name="roles[${index}][role]" class="form-control role-select" required>
                                <option value="">Pilih Role</option>
                                @foreach($roles as $code => $name)
                                    <option value="{{ $code }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <select name="roles[${index}][unit_id]" class="form-control unit-select">
                                <option value="">Pilih Unit (Opsional)</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->unit_id }}">{{ $unit->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-role" style="display: none;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            }

            function addRoleRow(containerId, index = null) {
                const container = $('#' + containerId);
                const roleCount = container.find('.role-row').length;
                const roleIndex = index !== null ? index : roleCount;
                
                const roleRow = createRoleRow(roleIndex);
                container.append(roleRow);
                updateRemoveButtons(container);
            }

            function updateRemoveButtons(container) {
                const roleCount = container.find('.role-row').length;
                if (roleCount === 1) {
                    container.find('.remove-role').hide();
                } else {
                    container.find('.remove-role').show();
                }
            }

            function saveUser(type) {
                const form = type === 'manual' ? $('#manualUserForm') : $('#googleUserForm');
                const formData = new FormData(form[0]);

                // Validate at least one role is selected
                let hasValidRole = false;
                form.find('select[name^="roles["][name$="[role]"]').each(function() {
                    if ($(this).val()) {
                        hasValidRole = true;
                    }
                });

                if (!hasValidRole) {
                    Modal.showError('Pilih minimal satu role');
                    return;
                }

                $.ajax({
                    url: "{{ url('api/user/save') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 0) {
                            $(`#${type}UserModal`).modal('hide');
                            dt_table.ajax.reload();
                            Modal.showSuccess('User berhasil ditambahkan');
                        } else {
                            Modal.showError(response.message || 'Error saving user');
                        }
                    },
                    error: function(xhr) {
                        Modal.showError('Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                    }
                });
            }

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
                    addRoleRow('rolesContainer');
                } else {
                    userRoles.forEach(role => {
                        addRoleRow('rolesContainer');
                        const roleCount = $('#rolesContainer .role-row').length - 1;
                        $(`select[name="roles[${roleCount}][role]"]`).val(role.role);
                        if (role.unit_id) {
                            $(`select[name="roles[${roleCount}][unit_id]"]`).val(role.unit_id);
                        }
                    });
                }

                updateRemoveButtons($('#rolesContainer'));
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
                    error: function(xhr) {
                        Modal.showError('Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                    }
                });
            }
        });
    </script>
@endpush