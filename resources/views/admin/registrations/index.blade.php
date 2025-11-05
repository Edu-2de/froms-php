<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Cadastros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f8fafc;color:#063;font-family:Inter,system-ui,Arial,Helvetica,sans-serif}
    .container-card{max-width:1100px;margin:32px auto;padding:20px;background:#fff;border-radius:8px;box-shadow:0 6px 18px rgba(3,7,18,0.06)}
    .btn-sehab{background:#0b6b3a;border-color:#0b6b3a;color:#fff}
  </style>
</head>
<body>
  <div class="container">
    <div class="container-card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Cadastros</h3>
        <div>
          <form id="logout-form" method="POST" action="{{ route('admin.logout') }}" class="d-inline">@csrf
            <button class="btn btn-outline-secondary" type="submit">Sair</button>
          </form>
        </div>
      </div>

      @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Nome</th>
              <th>CPF</th>
              <th>Departamento</th>
              <th>Criado</th>
              <th style="width:220px">Ações</th>
            </tr>
          </thead>
          <tbody>
            @foreach($regs as $r)
              <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->nome_completo }}</td>
                <td>{{ $r->cpf }}</td>
                <td>{{ $r->nome_departamento }}</td>
                <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                <td>
                  <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.registrations.edit', $r->id) }}">Editar</a>
                  <form class="d-inline" method="POST" action="{{ route('admin.registrations.destroy', $r->id) }}" onsubmit="return confirm('Excluir este registro?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-3">{{ $regs->links() }}</div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
