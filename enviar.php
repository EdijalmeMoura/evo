<?php
/**
 * EVO Soluções Protéticas — recebe o formulário de contato e envia por e-mail.
 * Usa o mail() nativo da hospedagem (Hostinger e similares). Não precisa de banco de dados.
 * Se este arquivo não existir/funcionar, o site abre o WhatsApp como alternativa.
 */
declare(strict_types=1);

const DESTINO     = 'evosolucoesesp@gmail.com'; // quem recebe as mensagens
const MIN_MS      = 2000;                        // tempo mínimo de preenchimento (anti-robô)
const INTERVALO_S = 30;                          // segundos entre envios do mesmo IP
const MAX_HORA    = 10;                          // envios por hora por IP

/** E-mail que recebe as mensagens: o das Configurações do site (content/settings.json) ou, se faltar, o padrão acima. */
function destino(): string
{
    $f = __DIR__ . '/content/settings.json';
    $cfg = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
    $e = is_array($cfg) ? trim((string)($cfg['email'] ?? '')) : '';
    return filter_var($e, FILTER_VALIDATE_EMAIL) ? $e : DESTINO;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function responder(int $status, array $dados): void
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

function linha(string $s, int $max): string
{
    $s = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $s) ?? '';
    return mb_substr(trim($s), 0, $max);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    responder(405, ['ok' => false, 'error' => 'Método não permitido.']);
}

// Aceita apenas requisições vindas do próprio site
$host   = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '') ?? '';
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$originHost = $origin !== '' ? (string)parse_url($origin, PHP_URL_HOST) : '';
if ($origin !== '' && strcasecmp($originHost, $host) !== 0) {
    responder(403, ['ok' => false, 'error' => 'Origem não permitida.']);
}

$raw  = file_get_contents('php://input', false, null, 0, 20000);
$dado = json_decode($raw === false ? '' : $raw, true);
if (!is_array($dado)) {
    responder(400, ['ok' => false, 'error' => 'Requisição inválida.']);
}

// Campo-isca: humanos não veem nem preenchem
if (!empty($dado['website'])) {
    responder(200, ['ok' => true]);
}
if ((int)($dado['elapsed'] ?? 0) < MIN_MS) {
    responder(429, ['ok' => false, 'error' => 'Aguarde um instante e tente novamente.']);
}

$nome     = linha((string)($dado['name'] ?? ''), 120);
$empresa  = linha((string)($dado['company'] ?? ''), 120);
$telefone = linha((string)($dado['phone'] ?? ''), 30);
$email    = linha((string)($dado['email'] ?? ''), 160);
$mensagem = mb_substr(trim((string)($dado['message'] ?? '')), 0, 3000);

$digitos = preg_replace('/\D/', '', $telefone) ?? '';
if (mb_strlen($nome) < 2 || strlen($digitos) < 10 || strlen($digitos) > 13
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($mensagem) < 5) {
    responder(422, ['ok' => false, 'error' => 'Confira os campos do formulário.']);
}
if (empty($dado['lgpd'])) {
    responder(422, ['ok' => false, 'error' => 'Confirme o consentimento com a Política de Privacidade.']);
}
$lgpdVersao = linha((string)($dado['lgpd_version'] ?? '1.0'), 20) ?: '1.0';
$lgpdData   = date('d/m/Y H:i');

// Limite simples por IP (arquivo temporário)
$arquivo = sys_get_temp_dir() . '/evo_rl_' . md5($_SERVER['REMOTE_ADDR'] ?? 'x') . '.json';
$agora   = time();
$lista   = is_file($arquivo) ? json_decode((string)@file_get_contents($arquivo), true) : [];
$lista   = array_values(array_filter(is_array($lista) ? $lista : [], fn($t) => is_int($t) && $agora - $t < 3600));
if (count($lista) >= MAX_HORA || ($lista && $agora - end($lista) < INTERVALO_S)) {
    responder(429, ['ok' => false, 'error' => 'Muitos envios. Tente novamente em instantes.']);
}

$assunto = '=?UTF-8?B?' . base64_encode('Novo contato pelo site — ' . $nome) . '?=';
$corpo   = "Nome: $nome\r\nEmpresa/consultório: " . ($empresa !== '' ? $empresa : '-') . "\r\nWhatsApp: $telefone\r\nE-mail: $email\r\nConsentimento LGPD: Sim (v{$lgpdVersao} — {$lgpdData})\r\n\r\nMensagem:\r\n"
         . str_replace(["\r\n", "\r", "\n"], "\r\n", $mensagem) . "\r\n";
$dominio = $host !== '' ? preg_replace('/^www\./', '', $host) : 'localhost';
$cabecalhos = implode("\r\n", [
    'From: Site EVO <nao-responda@' . $dominio . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
]);

if (!@mail(destino(), $assunto, $corpo, $cabecalhos)) {
    error_log('[EVO] mail() falhou para o contato de ' . $email);
    responder(500, ['ok' => false, 'error' => 'Não foi possível enviar agora.']);
}

$lista[] = $agora;
@file_put_contents($arquivo, json_encode($lista), LOCK_EX);
responder(200, ['ok' => true]);
