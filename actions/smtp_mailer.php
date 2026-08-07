<?php
/**
 * smtp_mailer.php — Envio SMTP sem PHPMailer
 * Suporta TLS (STARTTLS na porta 587) e SSL (porta 465)
 */

require_once __DIR__ . '/../config/mail_config.php';

class SmtpMailer {

    private $conn   = null;
    private $log    = [];
    private $debug  = false;

    public function __construct(bool $debug = false) {
        $this->debug = $debug;
    }

    public function enviar(
        array  $para,
        string $assunto,
        string $htmlBody,
        string $fromEmail = SMTP_FROM,
        string $fromName  = SMTP_NAME
    ): bool {
        try {
            $this->conectar();
            $this->autenticar($fromEmail);

            foreach ($para as $dest) {
                if (!filter_var($dest, FILTER_VALIDATE_EMAIL)) continue;
                $this->enviarMensagem($fromEmail, $fromName, $dest, $assunto, $htmlBody);
            }

            $this->fechar();
            return true;

        } catch (Exception $e) {
            error_log('[SMTP] Erro: ' . $e->getMessage());
            if ($this->debug) {
                error_log('[SMTP] Log: ' . implode(' | ', $this->log));
            }
            return false;
        }
    }

    private function conectar(): void {
        $secure = strtolower(SMTP_SECURE);
        $port   = (int) SMTP_PORT;

        // SSL direto (porta 465)
        if ($secure === 'ssl') {
            $host = 'ssl://' . SMTP_HOST;
        } else {
            $host = SMTP_HOST;
        }

        $errno  = 0;
        $errstr = '';
        $this->conn = @fsockopen($host, $port, $errno, $errstr, 10);

        if (!$this->conn) {
            throw new Exception("Não foi possível conectar a {$host}:{$port} — {$errstr} ({$errno})");
        }

        stream_set_timeout($this->conn, 10);
        $this->lerResposta(220);

        // EHLO
        $this->enviarComando('EHLO ' . gethostname(), 250);

        // STARTTLS (porta 587)
        if ($secure === 'tls') {
            $this->enviarComando('STARTTLS', 220);
            if (!stream_socket_enable_crypto($this->conn, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new Exception('Falha ao iniciar TLS');
            }
            $this->enviarComando('EHLO ' . gethostname(), 250);
        }
    }

    private function autenticar(string $fromEmail): void {
        $this->enviarComando('AUTH LOGIN', 334);
        $this->enviarComando(base64_encode(SMTP_USER), 334);
        $this->enviarComando(base64_encode(SMTP_PASS), 235);
    }

    private function enviarMensagem(
        string $fromEmail,
        string $fromName,
        string $dest,
        string $assunto,
        string $html
    ): void {
        $this->enviarComando("MAIL FROM:<{$fromEmail}>", 250);
        $this->enviarComando("RCPT TO:<{$dest}>", 250);
        $this->enviarComando('DATA', 354);

        $boundary = md5(uniqid());
        $date     = date('r');
        $nameEnc  = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
        $subEnc   = '=?UTF-8?B?' . base64_encode($assunto)  . '?=';

        $msg  = "Date: {$date}\r\n";
        $msg .= "From: {$nameEnc} <{$fromEmail}>\r\n";
        $msg .= "To: <{$dest}>\r\n";
        $msg .= "Subject: {$subEnc}\r\n";
        $msg .= "MIME-Version: 1.0\r\n";
        $msg .= "Content-Type: text/html; charset=UTF-8\r\n";
        $msg .= "Content-Transfer-Encoding: base64\r\n";
        $msg .= "\r\n";
        $msg .= chunk_split(base64_encode($html));
        $msg .= "\r\n.\r\n";

        fwrite($this->conn, $msg);
        $this->lerResposta(250);
    }

    private function fechar(): void {
        if ($this->conn) {
            @fwrite($this->conn, "QUIT\r\n");
            @fclose($this->conn);
            $this->conn = null;
        }
    }

    private function enviarComando(string $cmd, int $esperado): string {
        fwrite($this->conn, $cmd . "\r\n");
        $resposta = $this->lerResposta($esperado);
        $this->log[] = ">> {$cmd} | << {$resposta}";
        return $resposta;
    }

    private function lerResposta(int $esperado): string {
        $resposta = '';
        while ($linha = fgets($this->conn, 515)) {
            $resposta .= $linha;
            if (substr($linha, 3, 1) === ' ') break;
        }
        $codigo = (int) substr($resposta, 0, 3);
        if ($codigo !== $esperado) {
            throw new Exception("SMTP esperava {$esperado}, recebeu {$codigo}: " . trim($resposta));
        }
        return trim($resposta);
    }
}

/**
 * Função global — mesma assinatura que a anterior.
 * Substitui o mail() nativo por SMTP real.
 */
function enviarEmailSMTP(array $para, string $assunto, string $html): bool {
    $mailer = new SmtpMailer(true); // true = debug no error_log
    return $mailer->enviar($para, $assunto, $html);
}