<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <title>Document</title>
</head>
<body>

    @if (session('error'))
      <script>
          alert('{{ session('error') }}');
      </script>
    @endif
    

  <main  class='register-container'>
     <header class='register-header'>
        <h1 >Daftar</h1>
        <p >Lengkapi data diri Anda</p>
     </header>
    
     <form action="{{ route('register.store') }}" method="POST" class='register-form' autocomplete="off">
        @csrf
        <div class='register-form-group'>
            <label for="name">Nama</label>
            <input type="text" name="name" id="name" autocomplete="off" required>
        </div>

        <div class='register-form-group'>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" autocomplete="off" required>
        </div>

        <div class='register-form-group'>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" autocomplete="new-password" required>
        </div>

        <div class='register-form-group'>
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" required>
        </div>

        <div>
            <input type="checkbox" name="terms" id="terms" required>
            <label for="terms">Saya setuju dengan syarat dan ketentuan</label>
        </div>

        <button type="submit">Daftar</button>
  </main>
</body>
</html>