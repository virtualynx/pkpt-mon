@extends('app')

@section('title', 'Uploads')

@push('styles')
    <style>
        /* Tag styles */
        .tag-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
            padding: 0.5rem;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            min-height: 48px;
        }
        
        .tag-item {
            display: inline-flex;
            align-items: center;
            background-color: #e9ecef;
            padding: 0.25rem 0.75rem;
            border-radius: 50rem;
            font-size: 0.875rem;
        }
        
        .tag-remove {
            margin-left: 0.5rem;
            cursor: pointer;
            color: #6c757d;
        }
        
        .tag-remove:hover {
            color: #dc3545;
        }
        
        .tag-input {
            flex-grow: 1;
            border: none;
            outline: none;
            min-width: 150px;
        }
    </style>

    <style>
        /* Others */
        /* Add red asterisk after the label */
        .required::after {
            content: " *";
            color: red;
        }

        .label-width {
            width: 20% !important;
            min-width: 135px; /* Adjust as needed */
            white-space: nowrap; /* Prevent text wrapping */
        }
    </style>
@endpush

@include('components.import_autocomplete')

@section('content')

    <div class="row">
        <div class="col">
            <div class="card card-primary card-outline mb-4">
                <!--begin::Header-->
                <div class="card-header"><div class="card-title">Add Document</div></div>
                <!--end::Header-->

                <!--begin::Form-->
                <form id="upload_form">
                    <!--begin::Body-->
                    <div class="card-body">

                        {{-- <div class="mb-3">
                            <label class="form-label">No Surat</label>
                            <div class="input-group mb-3">
                                <input type="text" name="doc_number" class="form-control">
                            </div>
                        </div> --}}

                        <div class="input-group mb-3">
                            <span class="input-group-text label-width">No Surat</span>
                            <input type="text" name="doc_number" class="form-control">
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text label-width">Sifat</span>
                            <select name="urgency" class="form-control">
                                <option value="biasa" selected>Biasa</option>
                                <option value="penting">Penting</option>
                                <option value="segera">Segera</option>
                            </select>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text required label-width">Perihal</span>
                            <input type="text" name="subject" class="form-control">
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text label-width">Asal / Pengirim</span>
                            <input type="text" name="from" class="form-control">
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text label-width">Tertuju / Kepada</span>
                            <input type="text" name="to" class="form-control">
                        </div>
                        
                        <div class="input-group mb-3">
                            <span class="input-group-text label-width">Masuk / Keluar</span>
                            <select name="direction" class="form-control">
                                <option value="" selected>-</option>
                                <option value="masuk">Masuk</option>
                                <option value="keluar">Keluar</option>
                            </select>
                        </div>

                        <div class="input-group mb-3">
                            <label class="input-group-text label-width">Dasar Surat</label>
                            {{-- <input type="text" name="reference" placeholder="Ketik Nomor Surat" value="" autocomplete="off" class="form-control"> --}}
                            
                            <select name="parent_doc_number" placeholder="Ketik Nomor Surat" autocomplete="off" class="form-control">
                            </select>
                        </div>

                        <div class="input-group mb-3">
                            <label class="input-group-text label-width">Dasar Surat (Link)</label>
                            {{-- <input type="text" name="parent_doc_link" class="form-control"> --}}
                            <textarea name="parent_doc_link" class="form-control"></textarea>
                        </div>

                        @push('scripts')
                            <script>
                                let doc_numbers = [];

                                $(document).ready(function() {
                                    new TomSelect('[name="parent_doc_number"]', {
                                        plugins: ['dropdown_input'],
                                        allowEmptyOption: true,
	                                    create: true,
                                        valueField: 'value',
                                        labelField: 'text',
                                        searchField: 'text',
                                        load: function(query, callback) {
                                            // Only search when query has 2+ characters
                                            if (query.length < 2) {
                                                callback();
                                                return;
                                            }
                                            
                                            $.ajax({
                                                url: "{{ url('/api/docs/list_reference') }}",
                                                type: 'GET',
                                                data: { q: query },
                                                dataType: 'json',
                                                success: function(response) {
                                                    response.data.forEach((a) => {
                                                        if(doc_numbers.indexOf(a.value) === -1){
                                                            doc_numbers.push(a.value);
                                                        }
                                                    });
                                                    callback(response);
                                                },
                                                error: function() {
                                                    callback();
                                                }
                                            });
                                        },
                                        onDelete: function(values) {
                                            return true;
                                        },
                                        onChange: function(value) {
                                            let doc_number_link = $('[name="parent_doc_link"]');
                                            if(doc_numbers.indexOf(value) !== -1){
                                                doc_number_link.val('');
                                                doc_number_link.prop('disabled', true);
                                            }else{
                                                doc_number_link.prop('disabled', false);
                                            }
                                        }
                                    });
                                });
                            </script>
                        @endpush

                        <div class="mb-3">
                            <label for="published_date" class="form-label required">Tanggal Rilis</label>
                            <div class="input-group date mb-3" id="datepicker_published_date">
                                <span class="input-group-text">
                                    <i class="nav-icon bi bi-calendar"></i>
                                </span>
                                <div class="input-group-append">
                                    <input type="text" name="published_date" id="published_date" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="input-group mb-3">
                            <input type="file" name="files[]" id="files" multiple class="form-control" id="inputGroupFile02">
                            <label class="input-group-text required" for="inputGroupFile02">Upload</label>
                        </div>

                        @include('components.autocomplete_tags')
                        
                        <div id="progress_container" style="display: none;" class="mb-3">
                            <div class="progress">
                                <div id="upload_progress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <span id="status_message"></span>
                            <div id="file_statuses"></div>
                        </div>
                    </div>
                    <!--end::Body-->

                    <!--begin::Footer-->
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <!--end::Footer-->
                </form>
                <!--end::Form-->
            </div>
        </div>
    </div>

@endsection

@include('components.import_datepicker')

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize tags array
            let tags = [];
            
            // Function to update the hidden input with tags data
            function updateHiddenInput() {
                $('#tags-data').empty();
                tags.forEach(tag => {
                    $('#tags-data').append(`<input type="hidden" name="tags[]" value="${tag}">`);
                });
            }
            
            // Function to add a tag
            function addTag(tagText) {
                const trimmedText = tagText.trim();
                
                if (trimmedText && !tags.includes(trimmedText)) {
                    tags.push(trimmedText);
                    
                    const tagElement = $(`
                        <span class="tag-item">
                            ${trimmedText}
                            <span class="tag-remove">&times;</span>
                        </span>
                    `);
                    
                    // Insert before the input
                    tagElement.insertBefore('#tags-input');
                    
                    // Update hidden input
                    updateHiddenInput();
                }
            }
            
            // Handle Enter key on tag input
            $('#tags-input').on('keydown', function(e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                    addTag($(this).val());
                    $(this).val('');
                }
            });
            
            // Handle tag removal
            $(document).on('click', '.tag-remove', function() {
                const tagText = $(this).parent().text().trim().replace('×', '').trim();
                tags = tags.filter(tag => tag !== tagText);
                $(this).parent().remove();
                updateHiddenInput();
            });
            
            // Optional: Handle comma separation
            $('#tags-input').on('keyup', function(e) {
                if (e.key === ',' || e.keyCode === 188) {
                    const val = $(this).val();
                    if (val) {
                        addTag(val.substring(0, val.length - 1));
                        $(this).val('');
                    }
                }
            });
        });
    </script>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#datepicker_published_date').datepicker({
                format: 'dd/mm/yyyy',
                autoclose: true,
                todayHighlight: true
            })
            .datepicker('setDate', new Date());

            $('#upload_form').on('submit', function(e) {
                e.preventDefault();

                const formObj = $(this);
                
                const formData = new FormData(this);
                // const files = $('#files')[0].files;
                const files = formObj.find('#files')[0].files;
                
                if (files.length === 0) {
                    alert('Please select at least one file');
                    return;
                }
                
                // Show progress container
                $('#progress_container').show();
                $('#status_message').text('Preparing upload...');
                $('#file_statuses').empty();
                
                // Initialize progress
                let totalUploaded = 0;
                const totalFiles = files.length;
                
                // Create a progress tracker for each file
                $.each(files, function(index, file) {
                    const fileId = 'file-' + index;
                    $('#file_statuses').append(`
                        <div id="${fileId}" class="file-status">
                            <span class="filename">${file.name}</span>
                            <span class="progress-text">0%</span>
                        </div>
                    `);
                });
                
                // AJAX request
                $.ajax({
                    url: "{{ url('/api/docs/uploads') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    xhr: function() {
                        const xhr = new window.XMLHttpRequest();
                        
                        // Track overall progress
                        xhr.upload.addEventListener('progress', function(e) {
                            if (e.lengthComputable) {
                                const percent = Math.round((e.loaded / e.total) * 100);
                                $('#upload_progress').css('width', percent + '%');
                                $('#status_message').text(`Uploading ${totalUploaded+1} of ${totalFiles} files (${percent}%)`);
                            }
                        });
                        
                        return xhr;
                    },
                    success: function(response) {
                        // console.log('response', response);
                        if(response.status == 0){
                            // $('#status_message').html(
                            //     `<span class="text-success">All files uploaded successfully!</span><br>
                            //     ${response.processed} files processed`
                            // );
                            
                            // Display individual file results
                            // $.each(response.files, function(index, fileInfo) {
                            //     const fileId = 'file-' + index;
                            //     $(`#${fileId} .progress-text`).html(
                            //         `<span class="text-success">✓ Uploaded</span><br>
                            //         <small>Path: ${fileInfo.path}</small>`
                            //     );
                            // });
                            
                            modalShow(
                                `<span class="text-success">Upload success !!</span>`,
                                null,
                                primaryButtonConfig = {
                                    label: 'Ok', 
                                    callback: function(event){
                                        location.reload();
                                    }
                                }
                            );
                        }else{
                            if(response.data.length > 0){
                                let errorMessages = '';
                                response.data.forEach(a => {
                                    errorMessages += `<li><span class="text-primary">File ${a.file}</span> -> <span class="text-danger">${a.error}</span></li>`;
                                });

                                $('#status_message').html(`
                                    <div class="text-danger">Error occured</div>
                                    <div class="text-danger">${response.data.length} errors</div>
                                    <ul>${errorMessages}</ul>
                                `);

                                modalShow(`
                                    <span class="text-danger">
                                        <div>Error Occured</div>
                                    </span>
                                `);
                            }
                            // $('#status_message').html(
                            //     `<span class="text-danger">Upload completed with errors</span><br>
                            //     ${response.processed} files processed, ${response.errors.length} errors`
                            // );
                        }
                    },
                    error: function(xhr) {
                        $('#status_message').html(
                            `<span class="text-danger">Upload failed</span><br>
                            <small>${xhr.responseJSON?.message || 'Server error'}</small>`
                        );
                    }
                });
            });
        });
    </script>
@endpush
