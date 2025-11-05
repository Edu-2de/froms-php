<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - E-mails de Notificação</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f8fafc;color:#063;font-family:Inter,Arial,Helvetica,sans-serif}.card{padding:18px;border-radius:8px}</style>
</head>
<body>
  <div class="container mt-4">
    <div class="card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">E-mails de Notificação</h4>
        <div>
          <a href="{{ route('admin.notification_emails.create') }}" class="btn btn-sehab btn-primary">Adicionar e-mail</a>
        </div>
      </div>

      @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

      <div class="table-responsive">
        <table class="table table-striped">
          <thead class="table-light"><tr><th>ID</th><th>E-mail</th><th>Nome</th><th>Criado</th><th>Ações</th></tr></thead>
          <tbody>
            @foreach($emails as $e)
              <tr>
                <td>{{ $e->id }}</td>
                <td>{{ $e->email }}</td>
                <td>{{ $e->name }}</td>
                <td>{{ $e->created_at->format('d/m/Y H:i') }}</td>
                <td>
                  <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.notification_emails.edit', $e->id) }}">Editar</a>
                  <form class="d-inline" method="POST" action="{{ route('admin.notification_emails.destroy', $e->id) }}" onsubmit="return confirm('Remover este e-mail?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Remover</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-3">{{ $emails->links() }}</div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
