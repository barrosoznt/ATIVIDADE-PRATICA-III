<?php
$htmlResultado = "";
$valorPesquisado = "";

if (isset($_GET['pais'])) {
  $nomePais = trim($_GET['pais']);
  $valorPesquisado = htmlspecialchars($nomePais); // Para preencher o campo de busca

  if (empty($nomePais)) {
    $htmlResultado = "<p>Por favor, digite um nome de país.</p>";
  } else {
    // Monta a URL da API
    $url = "https://restcountries.com/v3.1/name/" . urlencode($nomePais) . "?fullText=true";

  
    $options = [
      'http' => [
        'method' => 'GET',
        'header' => "User-Agent: PHP-Country-App/1.0\r\n",
        'ignore_errors' => true // Permite capturar respostas de erro (ex: 404)
      ]
    ];
    $context = stream_context_create($options);
    
   
    $respostaJson = @file_get_contents($url, false, $context);

  
    if ($respostaJson === FALSE) {
      $htmlResultado = '<p style="color:red;">Erro ao tentar conectar com a API.</p>';
    } else {
      $dados = json_decode($respostaJson, true);

      
      if (isset($dados['status']) && $dados['status'] == 404 || empty($dados)) {
        $htmlResultado = '<p style="color:red;">País não encontrado.</p>';
      } else {
        
        $pais = $dados[0];

        
        $nomeComum = $pais['name']['common'] ?? 'N/A';
        $capital = $pais['capital'][0] ?? 'N/A';
        $regiao = $pais['region'] ?? 'N/A';
        
        $populacao = $pais['population'] ? number_format($pais['population'], 0, ',', '.') : 'N/A';
        $bandeiraSvg = $pais['flags']['svg'] ?? '';
        $bandeiraAlt = $pais['flags']['alt'] ?? "Bandeira de $nomeComum";

        
        $htmlResultado = "
          <div class='resultado'>
            <h2>Informações sobre: {$nomeComum}</h2>
            <p><strong>Capital:</strong> {$capital}</p>
            <p><strong>Região:</strong> {$regiao}</p>
            <p><strong>População:</strong> {$populacao} habitantes</p>
            <img src='{$bandeiraSvg}' alt='{$bandeiraAlt}'>
          </div>
        ";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ATIVIDADE PRÁTICA III</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>ATIVIDADE PRÁTICA III</h1>
  
  <form method="GET" action="">
    <input type.php="text" id="pais" name="pais" placeholder="Digite o nome do país..." value="<?php echo $valorPesquisado; ?>">
    <button type="submit">Buscar</button>
  </form>

  <div id="resultado">
    <?php echo $htmlResultado; ?>
  </div>

</body>
</html>