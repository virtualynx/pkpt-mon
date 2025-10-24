@extends('app')

@section('title', 'Login')

@section('content')

    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light p-4">
        <div class="card shadow-sm p-4 mb-4" style="max-width: 500px; width: 100%;">
            <div class="text-center mb-4">
                <!-- Added a logo placeholder - replace with your actual logo -->
                <div class="text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                    {{-- <i class="bi bi-people-fill"></i> --}}
                    <img src="{{ asset('images/logo-color.png') }}" alt="App Logo" width="80" class="mb-3">
                </div>
            </div>
            
            <!-- Client Name Section -->
            <div class="row mb-3">
                <div class="col-12 text-center">
                    <h2 class="fw-bold text-primary">{{ config('app.name') }}</h2>
                </div>
            </div>
            
            <!-- Client Description Section -->
            <div class="row mb-3">
                <div class="col-12 text-center">
                    <p class="text-muted">Sistem Monitoring PKPT</p>
                </div>

                <!-- Error Message -->
                <div id="error_message" class="col-12 text-center mt-3 d-none">
                    <p class="text-danger"></p>
                </div>
            </div>
            
            <!-- Google Login Button -->
            <div class="row">
                <div class="col-12 d-flex justify-content-center">
                    <button id="googleLoginBtn" class="btn w-100 py-2 mb-3 d-flex align-items-center justify-content-center" 
                            style="background-color: #4285F4; color: white; max-width: 300px;">
                        <i class="bi bi-google me-2" style="background: white; color: #4285F4; padding: 2px 3px; border-radius: 2px;"></i>
                        Sign in with Google
                    </button>
                </div>
            </div>
            
            <!-- Optional Footer Text -->
            <div class="row mt-3">
                <div class="col-12 text-center">
                    <small class="text-muted">Secure login with your Google account</small>
                </div>
            </div>
        </div>
        
        <!-- Optional Copyright Text -->
        {{-- <div class="text-center mt-4">
            <small class="text-muted">&copy; 2023 Your Company. All rights reserved.</small>
        </div> --}}
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const params = new URLSearchParams(window.location.search);
            let alert = params.get('alert');

            if(alert != null){
                showError(alert);
            }

            $('#googleLoginBtn').click(function() {
                const width = 600;
                const height = 600;
                const left = (screen.width - width) / 2;
                const top = (screen.height - height) / 2;
                
                // Store the reference to the popup window
                let googleAuthWindow = window.open(
                    '{{ url("auth/google") }}?{{ $url_query }}', 
                    'google_auth', 
                    `width=${width},height=${height},left=${left},top=${top}`
                );
                
                // Listen for messages that sent back from the popup
                window.addEventListener('message', function(event) {
                    // Verify origin for security
                    if (event.origin !== window.location.origin) return;
                    
                    if (event.data.status === 'success') {
                        console.log('event.data.message', event.data.message);
                        console.log('event.data.redirect', event.data.redirect);

                        let redirect = event.data.redirect.replaceAll('amp;', '');
                        console.log('redirect', redirect);

                        // window.location.href = redirect;
                        window.location.replace(redirect);
                    } else if(event.data.status === 'error') {
                        // Handle error
                        // console.error('Error:', event.data.message);
                        showError(event.data.message);
                    } else {
                        // Maybe its not ours (e.g: metamask's plugin)
                        // console.error('Error:', event.data);
                    }
                });
            });
        });

        function showError(errorMessage){
            let error_msg_div = $('#error_message');
            error_msg_div.removeClass('d-none');
            error_msg_div.addClass('d-block');

            error_msg_div.find('p').html(errorMessage);
        }

        function hideError(){
            let error_msg_div = $('#error_message');
            error_msg_div.removeClass('d-block');
            error_msg_div.addClass('d-none');

            error_msg_div.find('p').html('');
        }
    </script>
@endpush
