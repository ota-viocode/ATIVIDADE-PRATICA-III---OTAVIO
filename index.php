<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Consultador de Países</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>Consultador de Países</h1>

  <form method="GET">
    <input type="text" name="pais" placeholder="Digite o nome do país..." required>
    <button type="submit">Buscar</button>
  </form>

  <div id="resultado">
    <?php
      if (isset($_GET['pais'])) {
        $nomePais = trim($_GET['pais']);
        $url = "https://restcountries.com/v3.1/name/" . urlencode($nomePais) . "?fullText=true";

        $resposta = @file_get_contents($url);
        if ($resposta === FALSE) {
          echo "<p style='color:red;'>País não encontrado.</p>";
        } else {
          $dados = json_decode($resposta, true);
          if (isset($dados[0])) {
            $pais = $dados[0];
            echo "<div class='resultado'>";
            echo "<h2>" . $pais['name']['common'] . " (" . $pais['cca2'] . ")</h2>";
            echo "<p><strong>Capital:</strong> " . ($pais['capital'][0] ?? 'N/A') . "</p>";
            echo "<p><strong>Região:</strong> " . $pais['region'] . "</p>";
            echo "<p><strong>População:</strong> " . number_format($pais['population'], 0, ',', '.') . "</p>";
            echo "<img src='" . $pais['flags']['svg'] . "' alt='Bandeira de " . $pais['name']['common'] . "'>";
            echo "</div>";
          } else {
            echo "<p style='color:red;'>País não encontrado.</p>";
          }
        }
      }
    ?>
  </div>
</body>
</html>
