   <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check for success message from Laravel session
            @if (session('success'))
                if (typeof window.showSuccessAlert === 'function') {
                    window.showSuccessAlert("{{ session('success') }}");
                }
            @endif

            // Check for error message from Laravel session
            @if (session('error'))
                if (typeof window.showErrorAlert === 'function') {
                    window.showErrorAlert("{{ session('error') }}");
                }
            @endif

            // Check for validation errors
            @if(isset($errors) && $errors->any())
                let errorHtml = '<ul style="text-align: left; padding-left: 20px;">';
                @foreach ($errors->all() as $error)
                    errorHtml += '<li>{{ $error }}</li>';
                @endforeach
                errorHtml += '</ul>';
                if (typeof window.showValidationAlert === 'function') {
                    window.showValidationAlert(errorHtml);
                }
            @endif
        });
    </script>
