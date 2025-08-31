<script type="text/javascript">
    // CSRF Token for Laravel
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Ensure CSRF token meta tag exists in your HTML head
        }
    });

    $('#userForm').submit(function (e) {
        e.preventDefault();

        // Clear previous errors
        clearValidationErrors();

        $.ajax({
            url: '{{route("account.updateProfile")}}',
            type: 'PUT', // HTTP method
            dataType: 'json',
            data: $('#userForm').serialize(), // Serialize form data
            success: function (response) {
                if (response.status) {
                    // Redirect on success
                    let x = document.querySelector('#xy');
                    x.addEventListener('click', function() { 
                        console.log('object'); 
                        window.location.href = '{{ route("account.profile") }}'; 
                    });
                    // window.location.href = '{{route("account.profile")}}';
                } else {
                    // Show validation errors
                    showValidationErrors(response.errors);
                }
            },
            error: function (xhr, status, error) {
                // Handle unexpected server errors or connectivity issues
                console.error("AJAX Error: " + error);
                alert("An error occurred while updating. Please try again later.");
            }
        });
    });

    // Function to clear validation errors
    function clearValidationErrors() {
        $('#name, #email').removeClass('is-invalid');
        $('#name').siblings('p').removeClass('invalid-feedback').html('');
        $('#email').siblings('p').removeClass('invalid-feedback').html('');
    }

    // Function to display validation errors
    function showValidationErrors(errors) {
        if (errors.name) {
            $('#name').addClass('is-invalid')
                .siblings('p').addClass('invalid-feedback')
                .html(errors.name);
        }
        if (errors.email) {
            $('#email').addClass('is-invalid')
                .siblings('p').addClass('invalid-feedback')
                .html(errors.email);
        }
    }
</script>
