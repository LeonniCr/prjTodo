<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Carregando...</title>
<link rel="stylesheet" href="{{ url('css/style.css') }}">
<script>
setTimeout(function(){
    window.location.href = "/login";
}, 3000); 
</script>
</head>
<body>
<div class="splash-container">
    <div class="logo">📋</div>
    <div class="loader"></div>
    <div class="app-name">Minhas Tarefas</div>
    <div class="loading">Carregando...</div>
</div>
</body>
</html>