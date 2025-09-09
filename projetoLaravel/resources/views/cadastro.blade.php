<!DOCTYPE html>
<html>
<head>
    <title>cadastro</title>
</head>
<body>
    <h1>Formulário de cadastro</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="/cadastro" method="POST">
        @csrf
        <label>Nome:</label>
        <input type="text" name="nome" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <button type="submit">Enviar</button>
    </form>

    <ul>
        @foreach($cadastros as $cadastro)
            <li>{{ $cadastro->nome }} - {{ $cadastro->email }} </li>
        @endforeach
    </ul>

    <a href="/">Voltar</a>
</body>
</html>