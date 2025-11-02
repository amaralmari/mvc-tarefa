<!DOCTYPE html>
<html>
<head>
    <title>Nova Tarefa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>FORMULÁRIO - FUNCIONANDO!</h1>
    
    <div class="card">
        <div class="card-body">
            <form action="index.php?acao=salvar" method="post">
                <div class="mb-3">
                    <label class="form-label">Descrição da Tarefa:</label>
                    <input type="text" name="descricao" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Salvar Tarefa</button>
                <a href="index.php?acao=listar" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>