<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editar cadastro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f8fafc;color:#063;font-family:Inter,system-ui,Arial,Helvetica,sans-serif}
    .card-edit{max-width:760px;margin:36px auto;padding:24px;background:#fff;border-radius:8px;box-shadow:0 6px 18px rgba(3,7,18,0.06)}
    .btn-sehab{background:#0b6b3a;border-color:#0b6b3a;color:#fff}
  </style>
</head>
<body>
  <div class="container">
    <div class="card-edit">
      <h3>Editar cadastro #{{ $registration->id }}</h3>
      <form method="POST" action="{{ route('admin.registrations.update', $registration->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label">Nome completo</label>
          <input type="text" name="nome_completo" class="form-control" value="{{ old('nome_completo', $registration->nome_completo) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">CPF</label>
          <input type="text" name="cpf" class="form-control" value="{{ old('cpf', $registration->cpf) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Telefone</label>
          <input type="text" name="telefone" class="form-control" value="{{ old('telefone', $registration->telefone) }}">
        </div>
        <div class="mb-3">
          <label class="form-label">Número PIS</label>
          <input type="text" name="numero_pis" class="form-control" value="{{ old('numero_pis', $registration->numero_pis) }}">
        </div>
        <div class="mb-3">
          <label class="form-label">Departamento</label>
          <input type="text" name="nome_departamento" class="form-control" value="{{ old('nome_departamento', $registration->nome_departamento) }}">
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-sehab">Salvar</button>
          <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
