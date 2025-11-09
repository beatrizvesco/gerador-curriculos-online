<?php

header('Content-Type: text/html; charset=utf-8');


// ========== FUNÇÕES AUXILIARES ==========

// Sanitiza entrada de texto
function sanitize_input($data) {
    return htmlspecialchars(trim((string)($data ?? '')), ENT_QUOTES, 'UTF-8');
}

// Valida e formata número de telefone
function sanitize_phone($phone) {
    $digits = preg_replace('/\D+/', '', (string)$phone);
    if (strlen($digits) < 10 || strlen($digits) > 11) {
        return 'Telefone inválido';
    }
    return $digits;
}

// Formata data no formato YYYY-MM para "Mês de Ano"
function format_month_year($ym) {
    if (empty($ym)) return '';
    
    $parts = explode('-', $ym);
    if (count($parts) < 2) return '';
    
    $year = $parts[0];
    $month = (int)$parts[1];
    if ($month < 1 || $month > 12) return '';
    
    $months = [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
    ];
    
    return ($months[$month] ?? '') . ' de ' . $year;
}

// Calcula idade a partir da data de nascimento
function calculate_age($birthDate) {
    if (empty($birthDate)) return '';
    
    try {
        $dob = new DateTime($birthDate);
        $today = new DateTime();
        return $today->diff($dob)->y;
    } catch (Exception $e) {
        return '';
    }
}


// ========== PROCESSAMENTO DE DADOS ==========

// Processa formações acadêmicas
function process_formacoes($formacoes) {
    $result = [];
    if (!is_array($formacoes)) return $result;
    
    foreach ($formacoes as $f) {
        if (!empty($f['curso']) || !empty($f['instituicao'])) {
            $result[] = [
                'curso' => sanitize_input($f['curso'] ?? ''),
                'instituicao' => sanitize_input($f['instituicao'] ?? ''),
                'status' => sanitize_input($f['status'] ?? ''),
                'anoConclusao' => sanitize_input($f['anoConclusao'] ?? '')
            ];
        }
    }
    
    return $result;
}

// Processa experiências profissionais e gera HTML
function process_experiencias($experiencias) {
    $html = '';
    if (!is_array($experiencias)) return $html;
    
    foreach ($experiencias as $exp) {
        $cargo = sanitize_input($exp['cargo'] ?? '');
        $empresa = sanitize_input($exp['empresa'] ?? '');
        $atividades_raw = sanitize_input($exp['atividades'] ?? '');
        
        $inicio = format_month_year($exp['periodo_inicio'] ?? '');
        $fim = (isset($exp['atual']) && $exp['atual']) ? 'Atual' : format_month_year($exp['periodo_fim'] ?? '');
        $periodo = trim($inicio . ' - ' . $fim, " -");

        $itens = array_filter(array_map('trim', explode("\n", $atividades_raw)), 'strlen');
        $li = '';
        foreach ($itens as $it) {
            $li .= '<li>' . $it . '</li>';
        }

        $html .= "<div class='experiencia-item'>\n" .
                 "<h4>" . $cargo . ($empresa ? ' - ' . $empresa : '') . "</h4>\n" .
                 "<p class='periodo'>" . $periodo . "</p>\n" .
                 "<ul class='atividades-lista'>" . $li . "</ul>\n" .
                 "</div>\n";
    }
    
    return $html;
}


// ========== GERAÇÃO DO HTML ==========

// Gera o HTML completo do currículo
function generate_cv_html($data) {
    $name_line = $data['nome'];
    if (!empty($data['idade_display'])) {
        $name_line .= ' <span class="idade">(' . $data['idade_display'] . ')</span>';
    }
    
    $address_parts = array_filter([$data['endereco'] ?? '', $data['cidadeEstado'] ?? '']);
    $address_line = $address_parts ? implode(' | ', $address_parts) : '';
    $address_html = $address_line ? "<p class='contact-line'>" . htmlspecialchars($address_line) . "</p>" : '';

    $experiencias_section = $data['experiencias_html'] 
        ? "<div class='section'><h2>EXPERIÊNCIAS PROFISSIONAIS</h2>" . $data['experiencias_html'] . "</div>" 
        : '';
    
    $formacao_section = $data['formacao_html'] 
        ? "<div class='section'><h2>FORMAÇÃO ACADÊMICA</h2>" . $data['formacao_html'] . "</div>" 
        : '';

    $habilidades_section = '';
    if (!empty($data['habilidades']) || !empty($data['idiomas'])) {
        $habilidades_section = "<div class='section'><h2>HABILIDADES E IDIOMAS</h2>";
        if (!empty($data['habilidades'])) {
            $habilidades_section .= "<p><strong>Habilidades Técnicas:</strong> " . $data['habilidades'] . "</p>";
        }
        if (!empty($data['idiomas'])) {
            $habilidades_section .= "<p><strong>Idiomas:</strong> " . $data['idiomas'] . "</p>";
        }
        $habilidades_section .= "</div>";
    }

    $contact_parts = [];

    if (!empty($data['email'])) {
        $email = htmlspecialchars($data['email']);
        $email_icon = "<svg aria-hidden='true' focusable='false' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1 .9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z'/></svg>";
        $contact_parts[] = $email_icon . "<span class='contact-value'>" . $email . "</span>";
    }

    if (!empty($data['telefone']) && $data['telefone'] !== 'Telefone inválido') {
        $tel = htmlspecialchars($data['telefone']);
        $tel_icon = "<svg aria-hidden='true' focusable='false' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.55.57 1 1 0 011 1v3.5a1 1 0 01-1 1A17 17 0 013 5a1 1 0 011-1H7.5a1 1 0 011 1 11.36 11.36 0 00.57 3.55 1 1 0 01-.21 1.11l-2.24 2.13z'/></svg>";
        $contact_parts[] = $tel_icon . "<span class='contact-value'>" . $tel . "</span>";
    }

    if (!empty($data['linkedin'])) {
        $ln_icon = "<svg aria-hidden='true' focusable='false' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='M19 0h-14c-2.8 0-5 2.2-5 5v14c0 2.8 2.2 5 5 5h14c2.8 0 5-2.2 5-5v-14c0-2.8-2.2-5-5-5zm-11 19h-3v-9h3v9zm-1.5-10.3c-1 0-1.7-.8-1.7-1.7s.8-1.7 1.7-1.7 1.7.8 1.7 1.7-.8 1.7-1.7 1.7zm13.5 10.3h-3v-4.6c0-1.1 0-2.6-1.6-2.6-1.6 0-1.8 1.2-1.8 2.5v4.7h-3v-9h2.8v1.2h.1c.4-.8 1.4-1.6 2.9-1.6 3.1 0 3.7 2 3.7 4.6v4.8z'/></svg>";
        $ln_url = trim($data['linkedin']);
        $parsed = parse_url($ln_url);
        $path = $parsed['path'] ?? '';
        $host = $parsed['host'] ?? '';
        
        $display_host = str_replace('www.', '', $host ?: 'linkedin.com');
        $display_path = $path ?: '/in/perfil';
        $display = $display_host . $display_path;
        
        $contact_parts[] = $ln_icon . "<span class='contact-value'>" . htmlspecialchars($display) . "</span>";
    }

    $contact_html = '';
    if (!empty($contact_parts)) {
        $contact_html = "<p class='contact-line'>" . implode(' | ', $contact_parts) . "</p>";
    }
    $html = "<!DOCTYPE html>\n<html lang='pt-BR'>\n<head>\n" .
            "<meta charset='UTF-8'>\n" .
            "<title>Currículo de " . $data['nome'] . "</title>\n" .
            "<link rel='stylesheet' href='style.css'>\n" .
            "</head>\n<body>\n" .
            "<main class='cv-container'>\n" .
            "<header class='header-cv' style='position:relative;'>\n" .
            "<h1>" . $name_line . "</h1>\n" .
            "<div class='contact'>\n" . $contact_html . "\n" . $address_html . "\n</div>\n" .
            "<!-- Botão de impressão (oculto na impressão via CSS) -->\n" .
            "<button id='printCv' class='print-btn' type='button' onclick='window.print()' aria-label='Imprimir currículo'>Imprimir</button>\n" .
            "</header>\n\n<article>\n" .
            "<section class='section'>\n<h2>RESUMO PROFISSIONAL</h2>\n<p>" . $data['resumo'] . "</p>\n</section>\n" .
            $experiencias_section . $formacao_section . $habilidades_section .
            "\n</article>\n</main>\n</body>\n</html>";

    return $html;
}

/* PROCESSAMENTO PRINCIPAL */

/* Redireciona para o formulário se não for requisição POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}
/* Captura e valida dados do formulário */
$nome = sanitize_input($_POST['nome'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) 
    ? trim($_POST['email']) 
    : 'E-mail inválido';
$telefone = sanitize_phone($_POST['telefone'] ?? '');
$linkedin = filter_var(trim($_POST['linkedin'] ?? ''), FILTER_VALIDATE_URL) 
    ? trim($_POST['linkedin']) 
    : '';
$resumo = sanitize_input($_POST['resumo'] ?? '');
$endereco = sanitize_input($_POST['endereco'] ?? '');
$cidadeEstado = sanitize_input($_POST['cidadeEstado'] ?? '');
$habilidades = sanitize_input($_POST['habilidades'] ?? 'N/A'); 
$idiomas = sanitize_input($_POST['idiomas'] ?? 'N/A');

$idade = calculate_age($_POST['dataNasc'] ?? '');
$idade_display = is_numeric($idade) && $idade !== '' ? $idade . ' anos' : '';

$experiencias_html = process_experiencias($_POST['experiencias'] ?? []);

$formacoes_array = process_formacoes($_POST['formacoes'] ?? []);
$formacao_html = '';

foreach ($formacoes_array as $f) {
    $ano_display = '';
    
    if (!empty($f['anoConclusao']) && is_numeric($f['anoConclusao'])) {
        $ano = (int)$f['anoConclusao'];
        if ($ano >= 1900 && $ano <= 2050) {
            $ano_display = $f['anoConclusao'];
        }
    } elseif ($f['status'] === 'Em Andamento') {
        $ano_display = 'Em andamento';
    }
    
    $formacao_html .= "<div class='formacao-item'>\n" .
                      "<p><strong>" . $f['curso'] . "</strong>" . 
                      (!empty($f['instituicao']) ? ' - ' . $f['instituicao'] : '') . 
                      (!empty($f['status']) ? ' (' . $f['status'] . ')' : '') . "</p>" .
                      (!empty($ano_display) ? "<p class='ano-conclusao'>Ano de Conclusão: " . $ano_display . "</p>" : '') .
                      "</div>\n";
}
$data = [
    'nome' => $nome,
    'email' => $email,
    'telefone' => $telefone,
    'linkedin' => $linkedin,
    'resumo' => $resumo,
    'endereco' => $endereco,
    'cidadeEstado' => $cidadeEstado,
    'habilidades' => $habilidades,
    'idiomas' => $idiomas,
    'idade_display' => $idade_display,
    'experiencias_html' => $experiencias_html,
    'formacao_html' => $formacao_html
];

echo generate_cv_html($data);
?>