<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerenciar E-mail</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f8fafc;color:#063;font-family:Inter,Arial,Helvetica,sans-serif}.card{padding:18px;border-radius:8px}</style>
</head>
<body>
  <div class="container mt-4">
    <div class="card">
      <h4>{{ $email->exists ? 'Editar e-mail' : 'Adicionar e-mail' }}</h4>

      @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
      @endif

      <form method="POST" action="{{ $email->exists ? route('admin.notification_emails.update', $email->id) : route('admin.notification_emails.store') }}">
        @csrf
        @if($email->exists) @method('PUT') @endif
        <div class="mb-3">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $email->email) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nome (opcional)</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $email->name) }}">
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-sehab btn-primary" type="submit">Salvar</button>
          <a href="{{ route('admin.notification_emails.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
