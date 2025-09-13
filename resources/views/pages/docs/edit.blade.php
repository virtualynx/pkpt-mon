@extends('app')

@section('title', 'Input / Edit')

@section('content')

    <div class="row">
        <div class="col">
            <div class="card card-primary card-outline mb-4">
                <!--begin::Header-->
                <div class="card-header"><div class="card-title">Add Document</div></div>
                <!--end::Header-->

                <!--begin::Form-->
                <form id="input_edit_form">
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="doc_name" class="form-label">Document Name</label>
                            <input type="text" class="form-control" id="doc_name" name="doc_name" aria-describedby="emailHelp">
                            {{-- <div id="emailHelp" class="form-text">
                                We'll never share your email with anyone else.
                            </div> --}}
                        </div>
                        <div class="input-group mb-3">
                            <input type="file" class="form-control" id="inputGroupFile02">
                            <label class="input-group-text" for="inputGroupFile02">Upload</label>
                        </div>
                        <div class="mb-3">
                            <label>Tags</label>
                            <div></div>
                        </div>
                        <div class="mb-3">
                            <label for="autocomplete_tag">Search Tag</label>
                            <input type="text" class="form-control" id="autocomplete_tag" placeholder="Start typing...">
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

@include('components.import_autocomplete')

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#autocomplete_tag').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "{{ url('/api/master/tags') }}", // Replace with your API URL
                        dataType: 'json',
                        data: {
                            query: request.term // Send the user's input to the API
                        },
                        success: function(res) {
                            // console.log(res);
                            // let tags = res.data.map(a => a.name);
                            // response(tags); // Adjust based on your API response structure

                            let tag_objects = res.data.map(a => {
                                return {
                                    value: a.name,
                                    label: a.name,
                                    id: a.tag_id,
                                };
                            });
                            response(tag_objects);
                        },
                        error: function() {
                            response([]); // Return an empty array on error
                        }
                    });
                },
                minLength: 2, // Minimum characters before search
                select: function(event, ui) {
                    // console.log('ui.item', ui.item);
                }
            });
        });
    </script>
@endpush