<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ActionMail extends Mailable
{
    public $title;
    public $messageText;
    public $actionUrl;
    public $buttonText;
    public $logoPath;
    public $headerPath;

    // لا تحتاج لتخزين logo/header هنا
    public function __construct(array $data)
    {
        $this->title       = $data['title'];
        $this->messageText = $data['message'];
        $this->actionUrl   = $data['action_url'];
        $this->buttonText  = $data['button_text'];
        $this->logoPath    = public_path('images/emails/' . $data['logo']);
        $this->headerPath  = public_path('images/emails/' . $data['headerImage']);
    }

    public function build()
    {
        return $this->subject($this->title)
                    ->view('action')
                    ->with([
                        'logoPath' => public_path('images/emails/logo.png'),
                        'headerPath' => public_path('images/emails/bg.jpg'),
                    ]);
    }
}
