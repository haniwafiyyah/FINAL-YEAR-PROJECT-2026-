<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The RuMa | Register</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body class="register-page">
    <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: -1;"></div>

    <div class="bg-blur"></div>
    <div class="bg-overlay"></div>
    
    <div class="register-box">

        <div style="display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 25px;">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo" style="width: 100px; height: auto;">
            <div style="display: flex; flex-direction: column; text-align: left;">
                <h2 class="gold-text" style="margin: 0; line-height: 1.1; font-size: 28px; letter-spacing: 3px; font-weight: bold;">
                    THE RUMA
                </h2>
                <span style="color: #c5a059; font-size: 10px; letter-spacing: 2px; text-transform: uppercase;">
                    HOTEL AND RESIDENCES
                </span>
            </div>
        </div>

        <p style="font-size: 13px; margin-bottom: 30px; color: #ccc; letter-spacing: 1px;">
            PLEASE FILL THE REGISTRATION FORM
        </p>

        <form action="/register" method="POST">
            <script>
                const form = document.querySelector('form');
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const formData = new FormData(form);
                    const response = await fetch('/register', {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });

                    const result = await response.json();

                    if (result.success) {
                        Swal.fire({
                            title: 'Registration Successful!',
                            text: 'Please wait for approximately 24 hours for admin approval.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '/'; // Kembali ke login
                        });
                    }
                });
            </script>
            @csrf
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            
            <select name="user_role" required>
                <option value="" disabled selected>Select Role</option>
                <option value="Administrator">Administrator</option>
                <option value="Staff">Staff</option>
                <option value="manager">Manager</option>
            </select>
            
            <input type="password" name="password" placeholder="Password" required>
            
            <button type="submit" class="btn-register">CREATE ACCOUNT</button>
        </form>
        <a href="/" class="back-link">Back to Login</a>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>