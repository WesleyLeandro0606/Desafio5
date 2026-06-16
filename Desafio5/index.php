<?php
// --- CONFIGURAÇÃO DO FLUXO DE NAVEGAÇÃO ---
$ex = $_GET['ex'] ?? '1'; // Define o exercício 1 como padrão caso nenhum seja selecionado

// Variáveis de escopo global para o gerenciamento de estados da página
$erros = [];
$resultado = null;

// Inicialização de campos para repopulação segura de formulários
$valores_form = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    switch ($ex) {
        // ==========================================
        // BLOCO 1: ALGORITMOS SEQUENCIAIS
        // ==========================================
        case '1': // Conversor de Moedas
            $reais = str_replace(',', '.', trim($_POST['reais'] ?? ''));
            $cotacao = str_replace(',', '.', trim($_POST['cotacao'] ?? ''));

            $r_valido = filter_var($reais, FILTER_VALIDATE_FLOAT);
            $c_valido = filter_var($cotacao, FILTER_VALIDATE_FLOAT);

            if ($r_valido === false || $r_valido < 0) $erros[] = "Valor em Reais inválido.";
            if ($c_valido === false || $c_valido <= 0) $erros[] = "Cotação do Dólar inválida (deve ser maior que zero).";

            if (empty($erros)) {
                $conversao = $r_valido / $c_valido;
                $resultado = "R$ " . number_format($r_valido, 2, ',', '.') . " equivalem a US$ " . number_format($conversao, 2, ',', '.');
            }
            $valores_form = ['reais' => $_POST['reais'], 'cotacao' => $_POST['cotacao']];
            break;

        case '2': // Calculadora de Área e Perímetro
            $base = str_replace(',', '.', trim($_POST['base'] ?? ''));
            $altura = str_replace(',', '.', trim($_POST['altura'] ?? ''));

            $b_valido = filter_var($base, FILTER_VALIDATE_FLOAT);
            $alt_valido = filter_var($altura, FILTER_VALIDATE_FLOAT);

            if ($b_valido === false || $b_valido <= 0) $erros[] = "A base do retângulo deve ser um número maior que zero.";
            if ($alt_valido === false || $alt_valido <= 0) $erros[] = "A altura do retângulo deve ser um número maior que zero.";

            if (empty($erros)) {
                $area = $b_valido * $alt_valido;
                $perimetro = 2 * ($b_valido + $alt_valido);
                $resultado = "Área: <strong>" . number_format($area, 2, ',', '.') . " m²</strong><br>Perímetro: <strong>" . number_format($perimetro, 2, ',', '.') . " m</strong>";
            }
            $valores_form = ['base' => $_POST['base'], 'altura' => $_POST['altura']];
            break;

        case '3': // Consumo de Combustível
            $distancia = str_replace(',', '.', trim($_POST['distancia'] ?? ''));
            $combustivel = str_replace(',', '.', trim($_POST['combustivel'] ?? ''));

            $dist_valida = filter_var($distancia, FILTER_VALIDATE_FLOAT);
            $comb_valido = filter_var($combustivel, FILTER_VALIDATE_FLOAT);

            if ($dist_valida === false || $dist_valida <= 0) $erros[] = "A distância percorrida deve ser maior que zero.";
            if ($comb_valido === false || $comb_valido <= 0) $erros[] = "O total de combustível gasto deve ser maior que zero.";

            if (empty($erros)) {
                $consumo = $dist_valida / $comb_valido;
                $resultado = "Consumo Médio: <strong>" . number_format($consumo, 2, ',', '.') . " Km/L</strong>";
            }
            $valores_form = ['distancia' => $_POST['distancia'], 'combustivel' => $_POST['combustivel']];
            break;

        // ==========================================
        // BLOCO 2: ESTRUTURAS CONDICIONAIS (IF/ELSE)
        // ==========================================
        case '4': // Situação do Aluno
            $opcoes_nota = ["options" => ["min_range" => 0, "max_range" => 10]];
            $n1 = filter_var(str_replace(',', '.', trim($_POST['n1'] ?? '')), FILTER_VALIDATE_FLOAT, $opcoes_nota);
            $n2 = filter_var(str_replace(',', '.', trim($_POST['n2'] ?? '')), FILTER_VALIDATE_FLOAT, $opcoes_nota);

            if ($n1 === false) $erros[] = "Nota 1 inválida. Insira um valor de 0 a 10.";
            if ($n2 === false) $erros[] = "Nota 2 inválida. Insira um valor de 0 a 10.";

            if (empty($erros)) {
                $media = ($n1 + $n2) / 2;
                if ($media >= 7) {
                    $situacao = "Aprovado";
                } elseif ($media >= 4) {
                    $situacao = "Em Recuperação";
                } else {
                    $situacao = "Reprovado";
                }
                $resultado = "Média: " . number_format($media, 2, ',', '.') . " - Situação: <strong>$situacao</strong>";
            }
            $valores_form = ['n1' => $_POST['n1'], 'n2' => $_POST['n2']];
            break;

        case '5': // Verificador de Idade (Votação)
            $ano_nasc = filter_var(trim($_POST['ano_nascimento'] ?? ''), FILTER_VALIDATE_INT);
            $ano_atual = (int)date('Y');

            if ($ano_nasc === false || $ano_nasc < 1900 || $ano_nasc > $ano_atual) {
                $erros[] = "Insira um ano de nascimento válido (entre 1900 e $ano_atual).";
            }

            if (empty($erros)) {
                $idade = $ano_atual - $ano_nasc;
                if ($idade >= 18 && $idade < 70) {
                    $status = "Voto Obrigatório";
                } elseif (($idade >= 16 && $idade < 18) || $idade >= 70) {
                    $status = "Voto Facultativo";
                } else {
                    $status = "Não pode votar";
                }
                $resultado = "Idade: $idade anos. Condição: <strong>$status</strong>";
            }
            $valores_form = ['ano_nascimento' => $_POST['ano_nascimento']];
            break;

        case '6': // Par ou Ímpar
            $num = filter_var(trim($_POST['numero_par_impar'] ?? ''), FILTER_VALIDATE_INT);

            if ($num === false) {
                $erros[] = "Por favor, digite um número inteiro válido.";
            }

            if (empty($erros)) {
                $tipo = ($num % 2 == 0) ? "PAR" : "ÍMPAR";
                $resultado = "O número $num é <strong>$tipo</strong>";
            }
            $valores_form = ['numero_par_impar' => $_POST['numero_par_impar']];
            break;

        // ==========================================
        // BLOCO 3: CONDICIONAIS (SWITCH/CASE)
        // ==========================================
        case '7': // Dia da Semana
            $dia = filter_var(trim($_POST['dia_semana'] ?? ''), FILTER_VALIDATE_INT);

            switch ($dia) {
                case 1: $resultado = "1 - Domingo"; break;
                case 2: $resultado = "2 - Segunda-feira"; break;
                case 3: $resultado = "3 - Terça-feira"; break;
                case 4: $resultado = "4 - Quarta-feira"; break;
                case 5: $resultado = "5 - Quinta-feira"; break;
                case 6: $resultado = "6 - Sexta-feira"; break;
                case 7: $resultado = "7 - Sábado"; break;
                default: $erros[] = "Opção inválida. Escolha um número de 1 a 7.";
            }
            $valores_form = ['dia_semana' => $_POST['dia_semana']];
            break;

        case '8': // Operações Matemáticas
            $num1 = filter_var(str_replace(',', '.', trim($_POST['calc_n1'] ?? '')), FILTER_VALIDATE_FLOAT);
            $num2 = filter_var(str_replace(',', '.', trim($_POST['calc_n2'] ?? '')), FILTER_VALIDATE_FLOAT);
            $operacao = trim($_POST['operacao'] ?? '');

            if ($num1 === false) $erros[] = "O primeiro número é inválido.";
            if ($num2 === false) $erros[] = "O segundo número é inválido.";

            if (empty($erros)) {
                switch ($operacao) {
                    case 'somar': 
                        $calc = $num1 + $num2; $resultado = "$num1 + $num2 = <strong>$calc</strong>"; break;
                    case 'subtrair': 
                        $calc = $num1 - $num2; $resultado = "$num1 - $num2 = <strong>$calc</strong>"; break;
                    case 'multiplicar': 
                        $calc = $num1 * $num2; $resultado = "$num1 x $num2 = <strong>$calc</strong>"; break;
                    case 'dividir': 
                        if ($num2 == 0) {
                            $erros[] = "Erro! Erro matemático: Divisão por zero impossível.";
                        } else {
                            $calc = $num1 / $num2; $resultado = "$num1 / $num2 = <strong>$calc</strong>";
                        }
                        break;
                    default: $erros[] = "Operação desconhecida selecionada.";
                }
            }
            $valores_form = ['calc_n1' => $_POST['calc_n1'], 'calc_n2' => $_POST['calc_n2'], 'operacao' => $operacao];
            break;

        case '9': // Mês por Extenso
            $mes = filter_var(trim($_POST['num_mes'] ?? ''), FILTER_VALIDATE_INT);

            switch ($mes) {
                case 1: $resultado = "1 - Janeiro"; break;
                case 2: $resultado = "2 - Fevereiro"; break;
                case 3: $resultado = "3 - Março"; break;
                case 4: $resultado = "4 - Abril"; break;
                case 5: $resultado = "5 - Maio"; break;
                case 6: $resultado = "6 - Junho"; break;
                case 7: $resultado = "7 - Julho"; break;
                case 8: $resultado = "8 - Agosto"; break;
                case 9: $resultado = "9 - Setembro"; break;
                case 10: $resultado = "10 - Outubro"; break;
                case 11: $resultado = "11 - Novembro"; break;
                case 12: $resultado = "12 - Dezembro"; break;
                default: $erros[] = "Mês inválido. Digite um número de 1 a 12.";
            }
            $valores_form = ['num_mes' => $_POST['num_mes']];
            break;

        // ==========================================
        // BLOCO 4: LAÇOS DE REPETIÇÃO
        // ==========================================
        case '10': // Fatorial
            $n_fat = filter_var(trim($_POST['num_fatorial'] ?? ''), FILTER_VALIDATE_INT);

            if ($n_fat === false || $n_fat < 0) {
                $erros[] = "O cálculo do fatorial requer um número inteiro não-negativo.";
            }

            if (empty($erros)) {
                $fatorial = 1;
                for ($i = $n_fat; $i > 1; $i--) {
                    $fatorial *= $i;
                }
                $resultado = "O fatorial de $n_fat ($n_fat!) é: <strong>$fatorial</strong>";
            }
            $valores_form = ['num_fatorial' => $_POST['num_fatorial']];
            break;

        case '11': // Somatório de 1 a N
            $n_soma = filter_var(trim($_POST['num_soma'] ?? ''), FILTER_VALIDATE_INT);

            if ($n_soma === false || $n_soma <= 0) {
                $erros[] = "Insira um número inteiro positivo maior do que zero.";
            }

            if (empty($erros)) {
                $soma_total = 0;
                for ($i = 1; $i <= $n_soma; $i++) {
                    $soma_total += $i;
                }
                $resultado = "A soma acumulada de 1 até $n_soma é: <strong>$soma_total</strong>";
            }
            $valores_form = ['num_soma' => $_POST['num_soma']];
            break;

        case '12': // Sequência de Pares (Intervalo)
            $inicio = filter_var(trim($_POST['int_inicio'] ?? ''), FILTER_VALIDATE_INT);
            $fim = filter_var(trim($_POST['int_fim'] ?? ''), FILTER_VALIDATE_INT);

            if ($inicio === false) $erros[] = "O número inicial do intervalo é inválido.";
            if ($fim === false) $erros[] = "O número final do intervalo é inválido.";
            if ($inicio > $fim) $erros[] = "O número inicial não deve ser maior do que o final.";

            if (empty($erros)) {
                $pares = [];
                for ($i = $inicio; $i <= $fim; $i++) {
                    if ($i % 2 == 0) {
                        $pares[] = $i;
                    }
                }
                if (!empty($pares)) {
                    $resultado = "Pares encontrados entre $inicio e $fim: " . implode(', ', $pares);
                } else {
                    $resultado = "Nenhum número par foi encontrado no intervalo selecionado.";
                }
            }
            $valores_form = ['int_inicio' => $_POST['int_inicio'], 'int_fim' => $_POST['int_fim']];
            break;

        // ==========================================
        // BLOCO 5: MANIPULAÇÃO DE ARRAYS
        // ==========================================
        case '13': // Média de Vários Valores (Array)
            $arr_notas = $_POST['vetor_notas'] ?? [];
            $notas_validas = [];

            foreach ($arr_notas as $chave => $valor) {
                if (trim($valor) === '') {
                    $erros[] = "O campo Nota " . ($chave + 1) . " não pode ser vazio.";
                    continue;
                }
                $v_filtrado = filter_var(str_replace(',', '.', trim($valor)), FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0, "max_range" => 10]]);
                if ($v_filtrado === false) {
                    $erros[] = "A Nota " . ($chave + 1) . " deve ser um número real entre 0 e 10.";
                } else {
                    $notas_validas[] = $v_filtrado;
                }
            }

            if (empty($erros) && count($notas_validas) == 5) {
                $soma_vetor = 0;
                foreach ($notas_validas as $nota) {
                    $soma_vetor += $nota;
                }
                $media_vetor = $soma_vetor / count($notas_validas);
                $resultado = "A média aritmética das 5 notas digitadas é: <strong>" . number_format($media_vetor, 2, ',', '.') . "</strong>";
            }
            $valores_form = ['vetor_notas' => $arr_notas];
            break;

        case '14': // Lista de Compras (Checkboxes)
            $itens = $_POST['itens'] ?? [];

            if (empty($itens)) {
                $erros[] = "Selecione ao menos um item da lista antes de enviar.";
            }

            if (empty($erros)) {
                $resultado = "<strong>Itens selecionados no carrinho:</strong><ul>";
                foreach ($itens as $item) {
                    $resultado .= "<li>" . htmlspecialchars($item) . "</li>";
                }
                $resultado .= "</ul>";
            }
            $valores_form = ['itens' => $itens];
            break;

        case '15': // Encontrar o Maior Valor
            $arr_numeros = $_POST['vetor_numeros'] ?? [];
            $numeros_validos = [];

            foreach ($arr_numeros as $chave => $valor) {
                if (trim($valor) === '') {
                    $erros[] = "O campo Número " . ($chave + 1) . " não pode ficar vazio.";
                    continue;
                }
                $num_filtrado = filter_var(str_replace(',', '.', trim($valor)), FILTER_VALIDATE_FLOAT);
                if ($num_filtrado === false) {
                    $erros[] = "O valor inserido no campo Número " . ($chave + 1) . " é inválido.";
                } else {
                    $numeros_validos[] = $num_filtrado;
                }
            }

            if (empty($erros) && count($numeros_validos) == 5) {
                $maior = $numeros_validos[0];
                foreach ($numeros_validos as $n) {
                    if ($n > $maior) {
                        $maior = $n;
                    }
                }
                $resultado = "O maior número identificado dentre os digitados foi: <strong>" . str_replace('.', ',', $maior) . "</strong>";
            }
            $valores_form = ['vetor_numeros' => $arr_numeros];
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios de Lógica - PHP</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <aside class="sidebar">
        <h2>Lógica com PHP</h2>
        
        <h3>Bloco 1: Sequenciais</h3>
        <a href="index.php?ex=1" class="<?= $ex === '1' ? 'ativo' : '' ?>">1. Conversor de Moedas</a>
        <a href="index.php?ex=2" class="<?= $ex === '2' ? 'ativo' : '' ?>">2. Área e Perímetro</a>
        <a href="index.php?ex=3" class="<?= $ex === '3' ? 'ativo' : '' ?>">3. Consumo Combustível</a>

        <h3>Bloco 2: Condicionais (If)</h3>
        <a href="index.php?ex=4" class="<?= $ex === '4' ? 'ativo' : '' ?>">4. Situação do Aluno</a>
        <a href="index.php?ex=5" class="<?= $ex === '5' ? 'ativo' : '' ?>">5. Verificador de Idade</a>
        <a href="index.php?ex=6" class="<?= $ex === '6' ? 'ativo' : '' ?>">6. Par ou Ímpar</a>

        <h3>Bloco 3: Condicionais (Switch)</h3>
        <a href="index.php?ex=7" class="<?= $ex === '7' ? 'ativo' : '' ?>">7. Dia da Semana</a>
        <a href="index.php?ex=8" class="<?= $ex === '8' ? 'ativo' : '' ?>">8. Calculadora Simples</a>
        <a href="index.php?ex=9" class="<?= $ex === '9' ? 'ativo' : '' ?>">9. Mês por Extenso</a>

        <h3>Bloco 4: Repetição (Loops)</h3>
        <a href="index.php?ex=10" class="<?= $ex === '10' ? 'ativo' : '' ?>">10. Fatorial de um Número</a>
        <a href="index.php?ex=11" class="<?= $ex === '11' ? 'ativo' : '' ?>">11. Somatório de 1 a N</a>
        <a href="index.php?ex=12" class="<?= $ex === '12' ? 'ativo' : '' ?>">12. Intervalo de Pares</a>

        <h3>Bloco 5: Arrays / Vetores</h3>
        <a href="index.php?ex=13" class="<?= $ex === '13' ? 'ativo' : '' ?>">13. Média de Vários Valores</a>
        <a href="index.php?ex=14" class="<?= $ex === '14' ? 'ativo' : '' ?>">14. Lista de Compras</a>
        <a href="index.php?ex=15" class="<?= $ex === '15' ? 'ativo' : '' ?>">15. Encontrar o Maior</a>
    </aside>

    <main class="conteudo-principal">
        <div class="box-exercicio">
            
            <?php if (!empty($erros)): ?>
                <div class="erro">
                    <ul>
                        <?php foreach ($erros as $erro): ?>
                            <li><?= htmlspecialchars($erro) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($resultado !== null): ?>
                <div class="resultado">
                    <?= $resultado ?>
                </div>
            <?php endif; ?>

            <?php if ($ex === '1'): ?>
                <h2>1. Conversor de Moedas</h2>
                <p class="descricao-exercicio">Lê um montante em moeda nacional (Real), calcula e exibe a paridade financeira em relação ao Dólar Americano.</p>
                <form method="post" action="index.php?ex=1">
                    <div class="grupo-campo">
                        <label>Valor em Reais (R$):</label>
                        <input type="text" name="reais" placeholder="Ex: 150,50" value="<?= htmlspecialchars($valores_form['reais'] ?? '') ?>">
                    </div>
                    <div class="grupo-campo">
                        <label>Cotação Atual do Dólar (USD):</label>
                        <input type="text" name="cotacao" placeholder="Ex: 5.25" value="<?= htmlspecialchars($valores_form['cotacao'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Converter Moeda</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '2'): ?>
                <h2>2. Calculadora de Área e Perímetro</h2>
                <p class="descricao-exercicio">Realiza o cálculo da área e do perímetro de uma figura geométrica retangular a partir de suas dimensões métricas.</p>
                <form method="post" action="index.php?ex=2">
                    <div class="grupo-campo">
                        <label>Comprimento da Base (m):</label>
                        <input type="text" name="base" placeholder="Ex: 8.5" value="<?= htmlspecialchars($valores_form['base'] ?? '') ?>">
                    </div>
                    <div class="grupo-campo">
                        <label>Altura do Retângulo (m):</label>
                        <input type="text" name="altura" placeholder="Ex: 4.0" value="<?= htmlspecialchars($valores_form['altura'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Calcular Dimensões</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '3'): ?>
                <h2>3. Consumo de Combustível</h2>
                <p class="descricao-exercicio">Mede a eficiência mecânica do veículo através do cálculo da relação de quilômetros rodados por litro consumido.</p>
                <form method="post" action="index.php?ex=3">
                    <div class="grupo-campo">
                        <label>Distância Percorrida (Km):</label>
                        <input type="text" name="distancia" placeholder="Ex: 350.8" value="<?= htmlspecialchars($valores_form['distancia'] ?? '') ?>">
                    </div>
                    <div class="grupo-campo">
                        <label>Volume Total de Combustível (Litros):</label>
                        <input type="text" name="combustivel" placeholder="Ex: 32.5" value="<?= htmlspecialchars($valores_form['combustivel'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Calcular Consumo Médio</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '4'): ?>
                <h2>4. Situação Acadêmica do Aluno</h2>
                <p class="descricao-exercicio">Mapeia o aproveitamento estudantil através da média de duas avaliações bimestrais, retornando o status do estudante.</p>
                <form method="post" action="index.php?ex=4">
                    <div class="grupo-campo">
                        <label>Nota da Primeira Avaliação (N1):</label>
                        <input type="text" name="n1" placeholder="De 0 a 10" value="<?= htmlspecialchars($valores_form['n1'] ?? '') ?>">
                    </div>
                    <div class="grupo-campo">
                        <label>Nota da Segunda Avaliação (N2):</label>
                        <input type="text" name="n2" placeholder="De 0 a 10" value="<?= htmlspecialchars($valores_form['n2'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Verificar Status</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '5'): ?>
                <h2>5. Verificador de Idade (Elegibilidade de Voto)</h2>
                <p class="descricao-exercicio">Analisa a obrigatoriedade eleitoral baseando-se nas faixas etárias estipuladas pelas leis eleitorais vigentes.</p>
                <form method="post" action="index.php?ex=5">
                    <div class="grupo-campo">
                        <label>Ano de Nascimento:</label>
                        <input type="number" name="ano_validation" placeholder="Ex: 2005" id="ano_nascimento" name="ano_nascimento" value="<?= htmlspecialchars($valores_form['ano_nascimento'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Verificar Obrigatoriedade</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '6'): ?>
                <h2>6. Verificador de Par ou Ímpar</h2>
                <p class="descricao-exercicio">Verifica a paridade matemática de um número inteiro utilizando o operador matemático módulo (resto da divisão).</p>
                <form method="post" action="index.php?ex=6">
                    <div class="grupo-campo">
                        <label>Insira um Número Inteiro:</label>
                        <input type="number" name="numero_par_impar" placeholder="Ex: 42" value="<?= htmlspecialchars($valores_form['numero_par_impar'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Avaliar Paridade</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '7'): ?>
                <h2>7. Identificador de Dia da Semana</h2>
                <p class="descricao-exercicio">Associa valores numéricos ordinais de 1 a 7 aos dias correspondentes da semana através do laço condicional Switch.</p>
                <form method="post" action="index.php?ex=7">
                    <div class="grupo-campo">
                        <label>Selecione um Código:</label>
                        <select name="dia_semana">
                            <option value="">-- Escolha um dia --</option>
                            <?php for($i=1; $i<=7; $i++): ?>
                                <option value="<?= $i ?>" <?= ($valores_form['dia_semana'] ?? '') == $i ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-enviar">Exibir por Extenso</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '8'): ?>
                <h2>8. Operações Matemáticas (Calculadora)</h2>
                <p class="descricao-exercicio">Simula uma mini-calculadora estruturada em switch-case, contendo tratamento preventivo para mitigar a divisão por zero.</p>
                <form method="post" action="index.php?ex=8">
                    <div class="grupo-campo">
                        <label>Primeiro Operando:</label>
                        <input type="text" name="calc_n1" placeholder="Ex: 15" value="<?= htmlspecialchars($valores_form['calc_n1'] ?? '') ?>">
                    </div>
                    <div class="grupo-campo">
                        <label>Segundo Operando:</label>
                        <input type="text" name="calc_n2" placeholder="Ex: 3" value="<?= htmlspecialchars($valores_form['calc_n2'] ?? '') ?>">
                    </div>
                    <div class="grupo-campo">
                        <label>Operação Aritmética:</label>
                        <select name="operacao">
                            <option value="somar" <?= ($valores_form['operacao'] ?? '') === 'somar' ? 'selected' : '' ?>>Adição (+)</option>
                            <option value="subtrair" <?= ($valores_form['operacao'] ?? '') === 'subtrair' ? 'selected' : '' ?>>Subtração (-)</option>
                            <option value="multiplicar" <?= ($valores_form['operacao'] ?? '') === 'multiplicar' ? 'selected' : '' ?>>Multiplicação (x)</option>
                            <option value="dividir" <?= ($valores_form['operacao'] ?? '') === 'dividir' ? 'selected' : '' ?>>Divisão (/)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-enviar">Processar Operação</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '9'): ?>
                <h2>9. Mês por Extenso</h2>
                <p class="descricao-exercicio">Converte a representação numérica de um mês (1 a 12) em seu respectivo nome oficial no calendário gregoriano.</p>
                <form method="post" action="index.php?ex=9">
                    <div class="grupo-campo">
                        <label>Digite o Número do Mês:</label>
                        <input type="number" name="num_mes" min="1" max="12" placeholder="Ex: 6" value="<?= htmlspecialchars($valores_form['num_mes'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Buscar Nome do Mês</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '10'): ?>
                <h2>10. Fatorial de um Número</h2>
                <p class="descricao-exercicio">Loop de iterações consecutivas para achar o produto de todos os números inteiros positivos menores ou iguais a N.</p>
                <form method="post" action="index.php?ex=10">
                    <div class="grupo-campo">
                        <label>Valor Inteiro para o Fatorial (N):</label>
                        <input type="number" name="num_fatorial" min="0" placeholder="Ex: 5" value="<?= htmlspecialchars($valores_form['num_fatorial'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Executar Fatorial</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '11'): ?>
                <h2>11. Somatório de 1 a N</h2>
                <p class="descricao-exercicio">Realiza o somatório cumulativo sequencial partindo do número inicial unitário até o limite determinado pelo usuário.</p>
                <form method="post" action="index.php?ex=11">
                    <div class="grupo-campo">
                        <label>Calcular Somatório até (N):</label>
                        <input type="number" name="num_soma" min="1" placeholder="Ex: 100" value="<?= htmlspecialchars($valores_form['num_soma'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Calcular Soma Acumulada</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '12'): ?>
                <h2>12. Sequência de Pares (Intervalo)</h2>
                <p class="descricao-exercicio">Varre o intervalo estabelecido pelos limites mínimo e máximo, filtrando e listando os valores perfeitamente divisíveis por dois.</p>
                <form method="post" action="index.php?ex=12">
                    <div class="grupo-campo">
                        <label>Ponto Inicial:</label>
                        <input type="number" name="int_inicio" placeholder="Ex: 4" value="<?= htmlspecialchars($valores_form['int_inicio'] ?? '') ?>">
                    </div>
                    <div class="grupo-campo">
                        <label>Ponto Final:</label>
                        <input type="number" name="int_fim" placeholder="Ex: 18" value="<?= htmlspecialchars($valores_form['int_fim'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-enviar">Gerar Lista de Pares</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '13'): ?>
                <h2>13. Média de Vários Valores (Estrutura Matricial)</h2>
                <p class="descricao-exercicio">Captura e armazena os dados inseridos em múltiplos inputs encapsulados sob um mesmo vetor nominativo em array.</p>
                <form method="post" action="index.php?ex=13">
                    <label style="font-weight:600; color:#4d5656; display:block; margin-bottom:10px;">Informe as 5 Notas Requeridas:</label>
                    <div class="linha-campos">
                        <?php for($i=0; $i<5; $i++): ?>
                            <div class="grupo-campo">
                                <input type="text" name="vetor_notas[]" placeholder="Nota <?= $i+1 ?>" value="<?= htmlspecialchars($valores_form['vetor_notas'][$i] ?? '') ?>">
                            </div>
                        <?php endfor; ?>
                    </div>
                    <button type="submit" class="btn-enviar">Processar Média do Vetor</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '14'): ?>
                <h2>14. Lista de Compras (Seleção de Matrizes)</h2>
                <p class="descricao-exercicio">Exemplo prático de recebimento estruturado de elementos HTML dinâmicos do tipo Checkbox marcados em tempo de execução.</p>
                <form method="post" action="index.php?ex=14">
                    <label style="font-weight:600; color:#4d5656; display:block; margin-bottom:12px;">Selecione os Suprimentos:</label>
                    
                    <?php 
                    $opcoes_compras = ["Arroz Integrado", "Feijão Preto", "Leite Desnatado", "Ovos Caipiras", "Café Arábica"];
                    foreach ($opcoes_compras as $item): 
                        $marcado = in_array($item, $valores_form['itens'] ?? []) ? 'checked' : '';
                    ?>
                        <label class="grupo-checkbox">
                            <input type="checkbox" name="itens[]" value="<?= $item ?>" <?= $marcado ?>>
                            <span><?= $item ?></span>
                        </label>
                    <?php endforeach; ?>

                    <button type="submit" class="btn-enviar">Gerar Relatório de Seleção</button>
                </form>
            <?php endif; ?>

            <?php if ($ex === '15'): ?>
                <h2>15. Encontrar o Maior Valor do Vetor</h2>
                <p class="descricao-exercicio">Utiliza estruturas de repetição for/foreach sobre arrays para comparar os valores e descobrir o maior número isolado.</p>
                <form method="post" action="index.php?ex=15">
                    <label style="font-weight:600; color:#4d5656; display:block; margin-bottom:10px;">Insira os 5 Números para Análise Comparativa:</label>
                    <div class="linha-campos">
                        <?php for($i=0; $i<5; $i++): ?>
                            <div class="grupo-campo">
                                <input type="text" name="vetor_numeros[]" placeholder="N° <?= $i+1 ?>" value="<?= htmlspecialchars($valores_form['vetor_numeros'][$i] ?? '') ?>">
                            </div>
                        <?php endfor; ?>
                    </div>
                    <button type="submit" class="btn-enviar">Identificar Maior Valor</button>
                </form>
            <?php endif; ?>

        </div>
    </main>

</body>
</html>