<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f8fafc;color:#063;font-family:Inter,system-ui,Arial,Helvetica,sans-serif}
    .login-card{max-width:420px;margin:72px auto;padding:28px;border-radius:8px;background:#fff;box-shadow:0 6px 18px rgba(3,7,18,0.06)}
    .btn-sehab{background:#0b6b3a;border-color:#0b6b3a;color:#fff}
  </style>
</head>
<body>
  <div class="container">
    <div class="login-card">
      <h3 class="mb-3">Área administrativa</h3>
      @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
      @endif
      <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Usuário</label>
          <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Senha</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-sehab">Entrar</button>
          <a href="/" class="btn btn-outline-secondary">Voltar</a>
        </div>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
