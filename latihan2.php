<?php
# Contoh Abstract Class
abstract class Notifikasi {

    abstract public function kirim();
}

# Contoh Child Class
class Email extends Notifikasi {

    public function kirim() {
        echo "Notifikasi dikirim melalui Email";
    }
}

class SMS extends Notifikasi {

    public function kirim() {
        echo "Notifikasi dikirim melalui SMS";
    }
}
class WhatsApp extends Notifikasi {
    public function kirim(): void {
        echo "Notifikasi dikirim melalui WhatsApp";
    }
}
# Pemanggilan
$email = new Email();
$SMS = new SMS();
$WhatsApp = new WhatsApp();

$email->kirim();
echo "<br>";

$SMS->kirim();
echo "<br>";

$WhatsApp->kirim();
?>