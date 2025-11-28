<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuotationSummaryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $quotation;
    public $pdfContent;

    public function __construct($quotation, $pdfContent)
    {
        $this->quotation = $quotation;
        $this->pdfContent = $pdfContent;
    }

    public function build()
    {
        return $this->subject('Your Quotation Summary')
            ->view('emails.quotation_summary_text') // plain text or HTML view for email body
            ->attachData($this->pdfContent, 'quotation_summary.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
