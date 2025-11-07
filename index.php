<?php
require 'vendor/autoload.php';

use Smalot\PdfParser\Parser;

$pdfPath = 'estoque.pdf';   // coloque seu PDF aqui
$csvPath = 'resultado_formatado.csv';

// Abre e extrai texto do PDF
$parser = new Parser();
$pdf = $parser->parseFile($pdfPath);
$text = $pdf->getText();

// Divide em linhas
$lines = explode("\n", $text);

// Abre CSV para escrita
$csv = fopen($csvPath, "w");

// Cabeçalho
fputcsv($csv, [
    'codigo_produto',
    'nome_produto',
    'referencia',
    'gtin',
    'preco_venda',
    'preco_custo',
    'ncm',
    'cest',
    'cst'
], ';');

// Regex base para capturar as colunas
$pattern = '/^(\d+)\s+(.*?)\s+(\d+|-)\s+(\d+|-)\s+(\d+,\d+|\d+.\d+)\s+R?\$?\s?(\d+,\d+|\d+.\d+)\s+(\d+|-)\s+(\d+|-)\s+(\d+|-)?$/';

foreach ($lines as $line) {
    $line = trim($line);
    echo $line.'<br>';
    if ($line === '') continue;

    if (preg_match($pattern, $line, $m)) {
        fputcsv($csv, [
            $m[1],   // Código
            $m[2],   // Nome
            $m[3],   // Referência
            $m[4],   // GTIN
            $m[5],   // Preço Venda
            $m[6],   // Preço Custo
            $m[7],   // NCM
            $m[8],   // CEST
            $m[9] ?? '' // CST
        ], ';');
    }
}

fclose($csv);

echo "✅ Conversão realizada com sucesso!\nArquivo gerado: $csvPath";
