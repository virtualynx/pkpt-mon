<script>
    // localStorage.setItem('googleAuthRedirect', '{{ $redirect }}');

    try {
        // Try to send message to opener
        if (window.opener) {
            window.opener.postMessage({
                status: '{{ $status }}',
                message: '{{ $message }}',
                redirect: '{{ $redirect }}'
            }, window.location.origin);
        }
    } catch (e) {
        console.error("Error sending message:", e);
    } finally {
        window.close(); // Close the popup regardless
    }
</script>