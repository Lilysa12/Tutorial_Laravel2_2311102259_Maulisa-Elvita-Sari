<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; margin-top: 80px; }
        .container { width: 400px; }
        h2 { margin-left: 100px; font-weight: 500; font-size: 26px; margin-bottom: 30px; }
        .form-group { display: flex; align-items: center; margin-bottom: 20px; }
        .form-group label { width: 100px; font-size: 14px; color: #333; }
        .form-group input { flex: 1; padding: 8px; border: 1px solid #e0e0e0; border-radius: 4px; outline: none; }
        .form-group input:focus { border-color: #a0a0a0; }
        .actions { display: flex; align-items: center; margin-left: 100px; gap: 20px; }
        .btn { background-color: #198754; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .link { color: #0d6efd; text-decoration: underline; font-size: 14px; line-height: 1.4; display: inline-block; }
        .message { margin-left: 100px; margin-top: 20px; font-size: 12px; color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registration</h2>
        
        <form action="/register" method="POST">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="actions">
                <button type="submit" class="btn">Register</button>
                <a href="/login" class="link">Sudah punya<br>akun? Login</a>
            </div>
        </form>

        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif
    </div>
</body>
</html>