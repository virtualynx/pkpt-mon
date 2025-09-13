<div class="mb-2">
    <label>Tags</label>
    <input type="text" name="tag_objects" placeholder="Select Tags" value="" autocomplete="off">
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $.ajax({
                url: "{{ url('/api/master/tags') }}", // Replace with your API URL
                dataType: 'json',
                success: function(res) {
                    // console.log(res);
                    // let tags = res.data.map(a => a.name);
                    // response(tags); // Adjust based on your API response structure

                    let tag_objects = res.data.map(a => {
                        return {
                            value: a.tag_id,
                            text: a.name
                        };
                    });

                    new TomSelect('[name="tag_objects"]',{
                        plugins: {
                            remove_button:{
                                title:'Remove tag',
                            }
                        },
                        persist: false,
                        create: false,
                        onDelete: function(values) {
                            // return confirm(values.length > 1 ? 'Are you sure you want to remove these ' + values.length + ' items?' : 'Are you sure you want to remove "' + values[0] + '"?');
                            return true;
                        },
                        options: tag_objects
                    });
                },
                error: function() {
                }
            });
        });
    </script>
@endpush