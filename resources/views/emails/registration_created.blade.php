<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>body{font-family:Arial,Helvetica,sans-serif;color:#064e3b}</style>
</head>
<body>
  <h2>Novo cadastro recebido</h2>
  <p><strong>Nome:</strong> {{ $registration->nome_completo }}</p>
  <p><strong>CPF:</strong> {{ $registration->cpf }}</p>
  <p><strong>Telefone:</strong> {{ $registration->telefone }}</p>
  <p><strong>Nº PIS:</strong> {{ $registration->numero_pis }}</p>
  <p><strong>Departamento:</strong> {{ $registration->nome_departamento }}</p>
</body>
</html>
