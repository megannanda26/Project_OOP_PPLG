<?php
session_start();

if (isset($_POST['clear'])) {
$_SESSION['data_kopi'] = [];
header("Location: index.php");
exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['data_kopi'] = [];
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['data_kopi'])) {
    $_SESSION['data_kopi'] = [];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Coffee System Modern UI</h1>
    <div class="main">
        <div class="form">
            <form action="" method="POST">
                <input type="text" name="nama" placeholder="Nama Customer" required><br>
                <select name="kopi" id="kopi">
                    <option value="americano">Americano</option>
                    <option value="espresso">Espresso</option>
                    <option value="machiato">Machiato</option>
                    <option value="tidak">Tidak Pesan</option>
                </select><br>
                <select name="nonKopi" id="nonKopi">
                    <option value="latte">Latte</option>
                    <option value="matcha">Matcha</option>
                    <option value="chocolate">Chocolate</option>
                    <option value="tidak">Tidak Pesan</option>
                </select><br>
                <select name="ukuran">
                    <option value="regular">Regular</option>
                    <option value="small">Small</option>
                    <option value="big">Big</option>
                </select><br>
                <input type="text" name="voucher" placeholder="Voucher (opsional)"><br>
                <button type="submit" name="submit">Order Now</button>

            </form>
        </div>
        <div class="result">
            <div class="order">
                <?php

                class User
                {
                    private $nama;

                    public function __construct($nama)
                    {
                        $this->nama = $nama;
                    }

                    public function getUser()
                    {
                        return $this->nama;
                    }
                }

                class Menu
                {
                    protected $harga = 0;
                    protected $menu;
                }

                class Kopi extends Menu
                {
                    private $americano = 20000;
                    private $espresso = 22000;
                    private $machiato = 25000;
                    private $ukuran;

                    public function __construct($kopi, $ukuran)
                    {
                        $this->menu = $kopi;
                        switch ($ukuran) {
                            case 'small':
                                $this->ukuran = 4000;
                                break;
                            case 'regular':
                                $this->ukuran = 5000;
                                break;
                            case 'big':
                                $this->ukuran = 6000;
                                break;
                        }
                        switch ($kopi) {
                            case 'americano':
                                $this->harga = $this->americano;
                                break;
                            case 'espresso':
                                $this->harga = $this->espresso;
                                break;
                            case 'machiato':
                                $this->harga = $this->machiato;
                                break;
                            default:
                                $this->harga = 0;
                                $this->ukuran = 0;
                                break;
                        }
                    }

                    public function getHarga()
                    {
                        return $this->harga;
                    }

                    public function getUkuran()
                    {
                        return $this->ukuran;
                    }

                    public function getKopi()
                    {
                        return $this->menu;
                    }

                    public function hitungTotal()
                    {
                        return $this->harga + $this->ukuran;
                    }
                }


                class NonKopi extends Menu
                {
                    private $latte = 18000;
                    private $matcha = 22000;
                    private $chocolate = 23000;

                    public function __construct($rasa)
                    {
                        $this->menu = $rasa;
                        switch ($rasa) {
                            case 'matcha':
                                $this->harga = $this->matcha;
                                break;
                            case 'latte':
                                $this->harga = $this->latte;
                                break;
                            case 'chocolate':
                                $this->harga = $this->chocolate;
                                break;
                            default:
                                $this->harga = 0;
                                break;
                        }
                    }

                    public function getRasa()
                    {
                        return $this->menu;
                    }

                    public function getHarga()
                    {
                        return $this->harga;
                    }
                }

                trait Vouchers
                {
                    private $kodeVoucher = "123456";
                    private $status = "-";
                    private $diskon = 0;

                    public function cekVoucher($voucher)
                    {
                        if ($voucher == $this->kodeVoucher) {
                            $this->diskon = 7000;
                            $this->status = "Potongan RP7.000";
                        } elseif (!empty($voucher)) {
                            $this->status = "Vocher tidak valid";
                        }
                    }

                    public function getStatus()
                    {
                        return $this->status;
                    }
                    public function getDiskon()
                    {
                        return $this->diskon;
                    }
                }

                class Pesanan
                {
                    use Vouchers;
                    private $daftarMenu = [];
                    private $hargaAwal = 0;
                    private $poinMember;

                    public function __construct($userKopi, $userRasa, $ukuran)
                    {
                        if ($userKopi->getKopi() != 'tidak') {
                            $this->daftarMenu[] = ucfirst($userKopi->getKopi()) . " (" . ucfirst($ukuran) . ")";
                        }
                        if ($userRasa->getRasa() != 'tidak') {
                            $this->daftarMenu[] = ucfirst($userRasa->getRasa());
                        }

                        $this->hargaAwal = $userKopi->hitungTotal() + $userRasa->getHarga();
                    }

                    public function tampilkanMenu()
                    {
                        return empty($this->daftarMenu) ? 'Tidak ada pesanan' : implode(" & ", $this->daftarMenu);
                    }

                    public function getHargaAwal()
                    {
                        return $this->hargaAwal;
                    }

                    public function hitungTotal()
                    {
                        return $this->hargaAwal - $this->getDiskon();
                    }

                    public function getPoin()
                    {
                        if ($this->hitungTotal() <= 10000) {
                            return 1;
                        } elseif ($this->hitungTotal() > 10000 && $this->hitungTotal() <= 30000) {
                            return 3;
                        } elseif ($this->hitungTotal() > 30000 && $this->hitungTotal() <= 50000) {
                            return 5;
                        } elseif ($this->hitungTotal() > 50000) {
                            return 7;
                        }
                    }

                    public function getMember()
                    {
                        switch ($this->getPoin()) {
                            case 1:
                                return "Bronze";
                                break;
                            case 3:
                                return "Silver";
                                break;
                            case 5:
                                return "Gold";
                                break;
                            case 7:
                                return "Diamond";
                                break;
                        }
                    }
                }

                if (isset($_POST['submit'])) {
                    $nama = $_POST['nama'];
                    $kopi = $_POST['kopi'];
                    $rasa = $_POST['nonKopi'];
                    $ukuran = $_POST['ukuran'];
                    $voucher = $_POST['voucher'] ?? "";

                    $user = new User($nama);
                    $userKopi = new Kopi($kopi, $ukuran);
                    $userRasa = new NonKopi($rasa);

                    $pesananBaru = new Pesanan($userKopi, $userRasa, $ukuran, $user);
                    $pesananBaru->cekVoucher($voucher);

                    $_SESSION['data_kopi'][] = [
                        'date' => date("H:i:s") . " | ",
                        'nama' => $user->getUser() . " | ",
                        'harga' => $pesananBaru->hitungTotal(),
                    ];
                    echo '
                <h2>Order Summary</h2>
                <p>Nama: ' . $user->getUser() . '</p>
                <p>Menu: ' . $pesananBaru->tampilkanMenu() . '</p>
                <p>Harga Awal: ' . $pesananBaru->getHargaAwal() .  '</p>
                <p>Total Bayar: ' . $pesananBaru->hitungTotal() . '</p>
                <p>Voucher: ' . $pesananBaru->getStatus() . '</p>
                <p>Poin: ' . $pesananBaru->getPoin() . '</p>
                <p> ' . $pesananBaru->getMember() . '</p>
                ';
                } else {
                    echo "
                    <h2>Belum ada pesanan</h2>
                    ";
                }

                ?>
            </div>
            <div class="riwayat">
                <div class="riwayat-header">
                    <h2>Riwayat Transaksi</h2>

                    <form action="" method="post">
                        <button type="submit" name="clear">
                            Kosongkan Riwayat
                        </button>
                    </form>
                </div>

                <div class="rw">
                    <?php
                    if (!empty($_SESSION['data_kopi'])) {
                        foreach ($_SESSION['data_kopi'] as $data) {
                            echo "<p>{$data['date']} {$data['nama']} R{$data['harga']}</p>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>