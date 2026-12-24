<?php
/**
 * EVO Soluções Protéticas — Política de Privacidade e Proteção de Dados (LGPD — Lei nº 13.709/2018).
 * Rota via .htaccess: /privacidade
 * IMPORTANTE: este texto é um modelo técnico e deve ser revisado por assessoria jurídica antes da publicação definitiva.
 */
declare(strict_types=1);

require __DIR__ . '/_inc/site.php';

$s = evo_settings();
$canonical = evo_abs_url('privacidade');
$addressFull = implode(', ', array_filter([$s['street'], $s['district'], $s['city']]));
$cnpj = trim((string)($s['cnpj'] ?? ''));
$dpo = trim((string)($s['dpo'] ?? ''));
$retention = trim((string)($s['retention'] ?? ''));

ob_start();
?>
    <main id="conteudo" class="article-page privacy-page">
      <article class="article-wrap">
        <a class="article-back" href="<?= evo_h(evo_url('')) ?>">← Voltar ao início</a>
        <div class="article-meta">
          <span>LGPD · PRIVACIDADE</span>
          <time datetime="2026-12-24">Última atualização: 24 DEZ 2026</time>
        </div>
        <h1>Política de Privacidade</h1>
        <p class="article-lead">A EVO Soluções Protéticas respeita a sua privacidade e trata dados pessoais em conformidade com a Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018 — LGPD).</p>

<?php if ($cnpj === ''): ?>
        <div class="privacy-notice" role="note">
          <strong>Nota de configuração:</strong> informe o <strong>CNPJ</strong> (e, se desejar, DPO e prazo de retenção) em <code>/admin/ → Configurações → Dados legais (LGPD)</code>. Assim que o CNPJ for salvo, este aviso deixa de aparecer automaticamente.
        </div>
<?php endif; ?>

        <div class="article-body privacy-body">
          <h2>1. Quem somos (Controlador)</h2>
          <p>O controlador dos dados pessoais tratados neste site é a <strong>EVO Soluções Protéticas</strong><?php if ($cnpj !== ''): ?> (CNPJ: <strong><?= evo_h($cnpj) ?></strong>)<?php endif; ?>, localizada em <?= evo_h($addressFull) ?>, e-mail <a href="mailto:<?= evo_h($s['email']) ?>"><?= evo_h($s['email']) ?></a> e WhatsApp <a href="https://wa.me/<?= evo_h($s['whatsapp']) ?>" target="_blank" rel="noreferrer"><?= evo_h($s['whatsappDisplay']) ?></a>.</p>

          <h2>2. Quais dados coletamos</h2>
          <p>Este site institucional coleta apenas os dados estritamente necessários para atendimento e segurança:</p>
          <ul>
            <li><strong>Formulário de contato:</strong> nome, empresa/consultório (opcional), telefone/WhatsApp, e-mail, mensagem e registro de data/hora do consentimento.</li>
            <li><strong>Dados técnicos mínimos:</strong> endereço IP usado temporariamente pelo servidor para proteção contra spam e limite de envios por hora no formulário de contato.</li>
          </ul>
          <p>O site não solicita dados pessoais sensíveis (como dados clínicos de pacientes). Por favor, <strong>não envie informações ou imagens identificáveis de pacientes</strong> pelo formulário do site.</p>

          <h2>3. Finalidade e base legal</h2>
          <p>Os dados informados no formulário são utilizados exclusivamente para:</p>
          <ul>
            <li>responder dúvidas, solicitações de orçamento e propostas de parceria comercial (art. 7º, I — consentimento, e art. 7º, V — procedimentos preliminares relacionados a contrato);</li>
            <li>proteger o site contra abusos e envios automatizados (art. 7º, IX — legítimo interesse).</li>
          </ul>

          <h2>4. Compartilhamento de dados</h2>
          <p>A EVO <strong>não vende, aluga ou cede</strong> dados pessoais para fins de marketing. O compartilhamento ocorre apenas com provedores estritamente necessários ao funcionamento do serviço:</p>
          <ul>
            <li>provedor de hospedagem e envio de e-mails (onde a mensagem do formulário é entregue à nossa caixa de entrada);</li>
            <li>WhatsApp, quando o próprio visitante escolhe iniciar ou continuar a conversa por esse aplicativo.</li>
          </ul>

          <h2>5. Armazenamento, segurança e prazo de retenção</h2>
          <p>As mensagens enviadas pelo formulário são encaminhadas por e-mail para nossa equipe e <strong>não ficam gravadas em banco de dados público neste site</strong>. O tráfego em produção utiliza HTTPS e cabeçalhos de proteção.</p>
          <p>Os dados de contato são mantidos apenas pelo tempo necessário para concluir o atendimento, dar seguimento à parceria ou cumprir obrigação legal<?= $retention !== '' ? ' (' . evo_h($retention) . ')' : '' ?>.</p>

          <h2>6. Cookies e tecnologias de rastreamento</h2>
          <p>A área pública deste site <strong>não utiliza cookies de publicidade, pixels de rastreamento ou ferramentas invasivas de análise</strong>. Apenas a área administrativa restrita (<code>/admin/</code>) utiliza cookie técnico de sessão necessário à autenticação da equipe.</p>

          <h2>7. Seus direitos como titular (LGPD, art. 18)</h2>
          <p>Você pode solicitar, a qualquer momento e gratuitamente:</p>
          <ul>
            <li>confirmação da existência de tratamento e acesso aos seus dados;</li>
            <li>correção de dados incompletos, inexatos ou desatualizados;</li>
            <li>anonimização, bloqueio ou eliminação de dados desnecessários ou excessivos;</li>
            <li>revogação do consentimento anteriormente concedido;</li>
            <li>informações sobre o compartilhamento dos seus dados.</li>
          </ul>

          <h2>8. Como falar sobre seus dados</h2>
          <p>Para exercer qualquer direito previsto na LGPD ou tirar dúvidas sobre esta política, entre em contato pelo e-mail <a href="mailto:<?= evo_h($s['email']) ?>"><?= evo_h($s['email']) ?></a> ou pelo WhatsApp <a href="https://wa.me/<?= evo_h($s['whatsapp']) ?>" target="_blank" rel="noreferrer"><?= evo_h($s['whatsappDisplay']) ?></a>, com o assunto <em>“Privacidade / LGPD”</em>.<?php if ($dpo !== ''): ?> Responsável / Encarregado (DPO): <strong><?= evo_h($dpo) ?></strong>.<?php endif; ?></p>

          <h2>9. Alterações nesta política</h2>
          <p>Esta política pode ser atualizada para refletir melhorias no site ou mudanças legais. A data da última revisão aparece sempre no topo desta página.</p>
        </div>

        <div class="article-cta">
          <strong>Ficou com alguma dúvida sobre privacidade?</strong>
          <a class="under-link" href="<?= evo_h(evo_url('') . '#contato') ?>">Fale com a equipe EVO →</a>
        </div>
      </article>
    </main>
<?php
evo_render_page([
    'title'       => 'Política de Privacidade — EVO Soluções Protéticas',
    'description' => 'Saiba como a EVO Soluções Protéticas coleta, usa e protege dados pessoais em conformidade com a LGPD (Lei nº 13.709/2018).',
    'canonical'   => $canonical,
    'active_nav'  => '',
], (string)ob_get_clean());
