<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MonthlyReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $periodLabel;
    public string $csvContent;

    public function __construct(string $periodLabel, string $csvContent)
    {
        $this->periodLabel = $periodLabel;
        $this->csvContent = $csvContent;
    }

    public function build(): self
    {
        return $this
            ->subject('Laporan Bulanan '.$this->periodLabel)
            ->view('emails.monthly_report')
            ->attachData($this->csvContent, 'laporan-'.$this->periodLabel.'.csv', [
                'mime' => 'text/csv',
            ]);
    }
}


