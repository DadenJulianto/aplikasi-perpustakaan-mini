<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <title>Document</title>
</head>
<body>
    @if (session('success'))
      <script>
          alert('{{ session('success') }}');
      </script>
    @endif

  <main  class='register-container'>
     <header class='register-header'>
        <h1 >Daftar</h1>
        <p >Lengkapi data diri Anda</p>
     </header>

    <form action="#" method="POST" class='register-form'>
        @csrf
        <div class='register-form-group'>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div class='register-form-group'>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <a href="{{ route('register') }}" style='text-align: center'>Daftar Akun</a>

        <button type="submit">Masuk</button>
    </form>
  </main>
</body>
</html>