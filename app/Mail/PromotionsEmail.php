<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PromotionsEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->view('product.email.promotion_mail_template')
                    ->subject('🔥 Ventes Flash - Jusqu\'à -'.$this->data['reduction'].' - Douxelia')
                    ->with($this->data);
    }
}