<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class Notificacion extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    protected $mensaje;

    public function __construct($mensaje)
    {
        $this->mensaje = $mensaje;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(env('MAIL_USERNAME'))
                    ->replyTo('NoResponder@catamarcaciudad.gob.ar', 'No Responder')
                    ->subject('Mensaje automatico del Sistema de Desarrollo Social. No responder')
                    ->view('mail.notificacion')
                    ->with(["mensaje" => $this->mensaje]);
    }
}
