<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Devolucion;

class DevolucionesEmail extends Mailable
{
    use Queueable, SerializesModels;

    protected $devoluciones;

    public function __construct($devoluciones)
    {
        $this->devoluciones = $devoluciones;
    }

    public function build()
    {
        return $this->subject('Archivos de Devoluciones')->view('mail.devoluciones')->attach($this->devoluciones['pdfPath'])->attach($this->devoluciones['excelPath']);
    }
}
