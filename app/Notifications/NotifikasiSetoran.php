<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotifikasiSetoran extends Notification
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
            ->subject('Penukaran Sampah Berhasil')
            ->greeting('Halo ' . ($this->data['nama'] ?? 'nasabah') . ',')
            ->line('Transaksi setoran sampah Anda telah berhasil diproses pada:')
            ->line('')
            ->line('**' . $this->data['tanggal'] . '**')
            ->line('')
            ->line('Rincian item:')
            ->line('');

        foreach ($this->data['items'] as $item) {
            $mail->line('**Jenis** : ' . $item['nama']);
            $mail->line('**Berat** : ' . number_format($item['berat'], 2) . ' kg');
            $mail->line('**Harga/KG** : Rp ' . number_format($item['harga'], 0, ',', '.'));
            $mail->line('**Total** : Rp ' . number_format($item['subtotal'], 0, ',', '.'));
            $mail->line(''); // spasi antar item
        }

        $mail->line('---')
            ->line('**Total Masuk: Rp ' . number_format($this->data['total'], 0, ',', '.') . '**')
            ->line('')
            ->line('Silakan cek riwayat transaksi di aplikasi My Darling.')
            ->salutation('© ' . date('Y') . ' My Darling. All rights reserved.');

        return $mail;
    }
}
