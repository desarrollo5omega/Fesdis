<?php

use PHPMailer\PHPMailer\PHPMailer;

class Core_Model_MailSM
{

    private $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);

        
		$this->mail->CharSet = 'UTF-8';
		$this->mail->isSMTP();
		$this->mail->SMTPDebug = 0;

		// CONFIGURACIÓN BREVO
		$this->mail->Host       = 'smtp-relay.brevo.com';
		$this->mail->SMTPAuth   = true;
		$this->mail->Username   = '83f073001@smtp-brevo.com';
		$this->mail->Password   = 'xWF7tXEPyCbS1v5g';
		$this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$this->mail->Port       = 587;

		$this->mail->setFrom(
			'comunicaciones@fesdis.com.co',
			'Notificaciones FESDIS'
		);
    }

    public function getMail()
    {
        return $this->mail;
    }

    public function sed()
    {
        if ($this->mail->send()) {
            return true;
        } else {
            return false;
        }
    }
}