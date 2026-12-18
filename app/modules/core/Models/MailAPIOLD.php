<?php

class Core_Model_Mail
{
    private $fromEmail;
    private $fromName;
    private $subject;
    private $html;
    private $text;

    private $to = [];
    private $bcc = [];

    public function __construct()
    {
        // valores por defecto
        $this->fromEmail = 'comunicaciones@mailing.fesdis.com.co';
        $this->fromName  = 'Notificaciones FESDIS';
    }

    /* ===============================
       MÉTODOS COMPATIBLES PHPMailer
    =============================== */

    public function getMail()
    {
        return $this;
    }

    public function setFrom($email, $name = '')
    {
        $this->fromEmail = $email;
        $this->fromName  = $name;
    }

    public function addAddress($email, $name = '')
    {
        $this->to[] = $email;
    }

    public function addBCC($email, $name = '')
    {
        // OneMall NO soporta BCC → se envía como TO oculto
        $this->bcc[] = $email;
    }

    public function msgHTML($html)
    {
        $this->html = $html;
        $this->text = strip_tags($html);
    }

    public function __set($name, $value)
    {
        if ($name === 'Subject') {
            $this->subject = $value;
        }

        if ($name === 'AltBody') {
            $this->text = $value;
        }
    }

    public function __get($name)
    {
        if ($name === 'ErrorInfo') {
            return 'Error enviando correo por API OneMall';
        }
    }
	
	public function clearAllRecipients()
	{
		$this->to  = [];
		$this->bcc = [];
	}


    /* ===============================
       ENVÍO REAL POR API ONEMALL
    =============================== */

    public function sed()
    {
        $destinations = [];

        foreach (array_merge($this->to, $this->bcc) as $email) {
            $destinations[] = [
                "to" => [
                    ["destination" => $email]
                ]
            ];
        }

        $payload = [
            "messages" => [
                [
                    "sender" => $this->fromEmail,
                    "destinations" => $destinations,
                    "content" => [
                        "subject" => $this->subject,
                        "html"    => $this->html,
                        "text"    => $this->text
                    ]
                ]
            ]
        ];

        $ch = curl_init("http://api.messaging-service.com/email/4/messages");

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_USERPWD => "FESDIS.MAIL:Fesdis2020",
            CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($status >= 200 && $status < 300);
    }
}
