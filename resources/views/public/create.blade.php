<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro - SEHAB RS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{--sehab-green:#0b6b3a;--sehab-dark:#063;--accent-red:#b91c1c;}
    body{background:#fff;color:var(--sehab-dark);font-family:Inter,system-ui,Arial,Helvetica,sans-serif}
    .brand{background:linear-gradient(90deg,#fff 0,#fff 100%);padding:18px 0;border-bottom:4px solid #f1f5f9}
    .card-form{max-width:760px;margin:36px auto;padding:28px;border-radius:8px;box-shadow:0 6px 18px rgba(3,7,18,0.06)}
    .btn-sehab{background:var(--sehab-green);border-color:var(--sehab-green)}
    .btn-danger{background:var(--accent-red);border-color:var(--accent-red)}
    .logo{max-height:56px}
    footer{margin-top:28px;color:#6b7280;font-size:.9rem}
  </style>
</head>
<body>
  <header class="brand">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        <!-- Coloque o logo em public/images/logo.png se quiser mostrar -->
        <img src="/images/logo.png" alt="SEHAB" class="logo me-3" onerror="this.style.display='none'">
        <div>
          <h2 class="h5 mb-0">Programa Porta de Entrada</h2>
          <small class="text-muted">Secretaria de Habitação - Rio Grande do Sul</small>
        </div>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item active" aria-current="page">Formulário de Cadastro</li>
        </ol>
      </nav>
    </div>
  </header>

  <main class="container">
    <div class="card card-form">
      <h1 class="h4 mb-3">Cadastro</h1>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Nome completo</label>
          <input type="text" name="nome_completo" class="form-control" value="{{ old('nome_completo') }}" required>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">CPF</label>
            <input type="text" name="cpf" class="form-control" value="{{ old('cpf') }}" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Telefone</label>
            <input type="text" name="telefone" class="form-control" value="{{ old('telefone') }}">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Número PIS</label>
            <input type="text" name="numero_pis" class="form-control" value="{{ old('numero_pis') }}">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Departamento</label>
            <input type="text" name="nome_departamento" class="form-control" value="{{ old('nome_departamento') }}">
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-sehab btn-primary">Enviar</button>
          <a href="/" class="btn btn-outline-secondary">Limpar</a>
        </div>
      </form>

      <footer class="mt-4">SEHAB RS • Projeto institucional</footer>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
