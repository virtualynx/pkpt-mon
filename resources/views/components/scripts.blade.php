@push('styles')
    <style>
        .loading-no-scroll {
            overflow: hidden !important;
            position: fixed;
            width: 100%;
        }
    </style>
@endpush

<script>
    window.Utils = {
        ajaxErrorHandler: function(xhr, status, error) {
            let errorMessage = `Error ${xhr.status}: `;
            errorMessage += xhr.statusText || 'Unknown error';
            
            try {
                const response = JSON.parse(xhr.responseText);
                errorMessage = response.message || response.error || errorMessage;
            } catch (e) {
                // Not JSON response
            }
            
            if(window.Modal){
                window.Modal.showError(errorMessage || 'Terjadi kesalahan');
            }else{
                console.error('AJAX Error:', xhr.status, error);
                console.log(errorMessage);
            }
        },
        showBsModal: function(cssSelector){
            if ($(cssSelector).length == 0) {
                throw `Selector ${cssSelector} does not exist`;
            }

            const jqModal = $(cssSelector);

            // Clean up any existing modal instance
            const existingModal = bootstrap.Modal.getInstance(jqModal[0]);
            if (existingModal) {
                existingModal.hide();
            }

            const modal = new bootstrap.Modal(jqModal[0], {
                backdrop: 'static' // This prevents closing when clicking outside
            });
            
            // Handle hidden event to clean up
            jqModal.off('hidden.bs.modal').on('hidden.bs.modal', function() {
                window.Utils.hideBsModal(cssSelector);
            });
            
            modal.show();
        },
        hideBsModal: function(cssSelector){
            const modal = bootstrap.Modal.getInstance(document.querySelector(cssSelector));
            if (modal) {
                modal.hide();
            }
            
            // Remove backdrop if it exists
            $('.modal-backdrop').remove();
            
            // Reset body styles
            $('body').css({
                'overflow': '',
                'padding-right': ''
            }).removeClass('modal-open');
        },
        saveFormData: function(formId){
            const inputs = $('#'+formId).find('input');

            let datas = {};
            Object.entries(inputs).forEach(([key, value]) => {
                let el = $(value);
                if(el.prop('name') && el.prop('name').trim() !== '' && el.prop('type') != 'file'){
                    console.log(`Name: ${el.prop('name')}, Value:`, el.val());
                }
            });

            // console.log('inputs', inputs);
        },
        loadFormData: function(formId){

        }
    };

    window.Loading = {
        show: function(message = 'Loading ...') {
            const overlay = $('#globalLoadingOverlay');
            if (message) {
                overlay.find('p').text(message);
            }
            overlay.removeClass('d-none');
            
            // Store the current scroll position
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            $('body').data('previous-scroll-position', scrollTop);
            
            // Only disable scrolling if no modal is open
            if (!$('.modal.show').length) {
                $('body').addClass('loading-no-scroll');
            }
        },
        hide: function() {
            $('#globalLoadingOverlay').addClass('d-none');
            
            // Only re-enable scrolling if no modal is open
            if (!$('.modal.show').length) {
                $('body').removeClass('loading-no-scroll');
                
                // Restore scroll position
                const previousScroll = $('body').data('previous-scroll-position');
                if (previousScroll) {
                    window.scrollTo(0, previousScroll);
                }
            }
        },
        componentLoading: function(jquery_element, loading_text = 'Loading ...'){
            jquery_element.html(`
                <div class="row">
                    <div class="col-12 text-center py-2">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <span class="ms-2">${loading_text}</span>
                    </div>
                </div>
            `);
        },
        tableLoading: function(jquery_tbody, colspan, loading_text){
            jquery_tbody.html(`
                <tr>
                    <td colspan="${colspan}" class="text-center py-4">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <span class="ms-2">${loading_text}</span>
                    </td>
                </tr>
            `);
        },
        tableLoadingEmpty: function(jquery_tbody, colspan, empty_text = 'Tidak ada data ...'){
            jquery_tbody.html(`
                <tr>
                    <td colspan="${colspan}" class="text-center py-4">
                        <span class="">${empty_text}</span>
                    </td>
                </tr>
            `);
        },
        tableLoadingError: function(jquery_tbody, colspan, error_text){
            jquery_tbody.html(`
                <tr>
                    <td colspan="${colspan}" class="text-center py-4">
                        <span class="text-danger">${error_text}</span>
                    </td>
                </tr>
            `);
        },
    };
</script>