<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NotifikasiTarikSaldo extends Notification
{
    use Queueable;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('Pembelian Berhasil')
            ->greeting('Halo ' . ($this->data['nama'] ?? 'nasabah') . ',')
            ->line('Transaksi pembelian Anda telah berhasil diproses pada:')
            ->line('')
            ->line('**' . $this->data['tanggal'] . '**')
            ->line('')
            ->line('Rincian item:')
            ->line('');

        foreach ($this->data['items'] as $item) {
            $mail->line('**Item** : ' . $item['nama']);
            $mail->line('**Qty** : ' . rtrim(rtrim(number_format($item['qty'], 2, '.', ''), '0'), '.'));
            $mail->line('**Harga** : Rp ' . number_format($item['harga'], 0, ',', '.'));
            $mail->line('**Subtotal** : Rp ' . number_format($item['subtotal'], 0, ',', '.'));
            $mail->line('');
        }

        $mail->line('---')
            ->line('**Total Belanja : Rp ' . number_format($this->data['total'], 0, ',', '.') . '**')
            ->line('**Dipotong dari Saldo : Rp ' . number_format($this->data['from_balance'], 0, ',', '.') . '**')
            ->line('**Tunai : Rp ' . number_format($this->data['cash'], 0, ',', '.') . '**')
            ->line('')
            ->line('Terima kasih telah bertransaksi di My Darling.')
            ->salutation('© ' . date('Y') . ' My Darling. All rights reserved.');

        return $mail;
    }
}
