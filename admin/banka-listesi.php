<?php 
require_once '../../inc/class.functions.php'; 
$user = StaticFunctions::getUserCredentials();
if(!$user) {
    header('Location: /');
    echo "<script>window.close();</script>";
} else {
    if($user['type'] == '1' || $user['type'] == '3') {
        header('Location: /merchant/danisman');
    } else if($user['type'] == '2') {
        header('Location: /merchant/sigortaci');
    } else {
        if($user['type'] != '4') {
            header('Location: /');
            echo "<script>window.close();</script>";
        }
    }
}


$banks = [
    [
        "name" => "Adabank A.Ş.",
        "address" => "Büyükdere Cad. Rumelihan No 40 Kat 2 Mecidiyeköy İstanbul",
        "telephone" => "212-2726420",
        "fax" => "212-2726446",
        "web" => "http://www.adabank.com.tr",
        "telex" => "27282 adb TR",
        "eft" => "0100",
        "swift" => "ADABTRIS"
    ],
    [
        "name" => "Akbank T.A.Ş.",
        "address" => "Sabancı Center 4. Levent İstanbul",
        "telephone" => "212-3855555",
        "fax" => "212-2697383",
        "web" => "http://www.akbank.com",
        "telex" => "26449 aktc TR",
        "eft" => "0046",
        "swift" => "AKBKTRIS"
  ],
  [
      "name" => "Aktif Yatırım Bankası A.Ş.",
        "address" => "Büyükdere Cad. No 163 Zincirlikuyu Şişli İstanbul",
        "telephone" => "212-3408000",
        "fax" => "212-3408987",
        "web" => "http://www.aktifbank.com.tr",
        "telex" => null,
        "eft" => "0143",
        "swift" => "CAYTTRIS"
  ],
  [
      "name" => "Alternatifbank A.Ş.",
      "address" => "Cumhuriyet Caddesi No. 46 Elmadağ Şişli İstanbul",
      "telephone" => "212-3156500",
      "fax" => "212-2331500",
      "web" => "http://www.abank.com.tr",
      "telex" => "26191 ALFBTRIS",
      "eft" => "0124",
      "swift" => "ALFBTRIS"
  ],
  [
      "name" => "Anadolubank A.Ş.",
      "address" => "Cumhuriyet Mah. Silahşör Cad. No 69 Bomonti Şişli İstanbul",
      "telephone" => "212-3687000",
      "fax" => "212-2965715",
      "web" => "http://www.anadolubank.com.tr",
      "telex" => null,
      "eft" => "0135",
      "swift" => "ANDLTRIS"
  ],
  [
      "name" => "Burgan Bank A.Ş.",
      "address" => "Esentepe Mah. Büyükdere Cad. No 209, Tekfen Tower, Şişli İstanbul",
      "telephone" => "212-3713737",
      "fax" => "212-3714242",
      "web" => "http://www.burgan.com.tr",
      "telex" => null,
      "eft" => "0125",
      "swift" => "TEKFTRIS"
  ],
  [
      "name" => "Denizbank A.Ş.",
      "address" => "Büyükdere Cad. No 141 Esentepe Şişli İstanbul",
      "telephone" => "212-3482000",
      "fax" => "212-3363030",
      "web" => "http://www.denizbank.com",
      "telex" => null,
      "eft" => "0134",
      "swift" => "DENITRIS"
  ],
  [
      "name" => "Fibabanka A.Ş.",
      "address" => "Emirhan Caddesi Barbaros Plaza  Merkezi No 113 Dikilitaş  Beşiktaş İstanbul",
      "telephone" => "212-3818200",
      "fax" => "212-2583778",
      "web" => "http://www.fibabanka.com.tr",
      "telex" => null,
      "eft" => "0103",
      "swift" => "FBHLTRIS"
  ],
  [
      "name" => "Finans Bank A.Ş.",
      "address" => "Esentepe Mah. Büyükdere Cad. Kristal Kule Binası No 215 Şişli İstanbul",
      "telephone" => "212-3185000",
      "fax" => "212-3185850",
      "web" => "http://www.finansbank.com.tr",
      "telex" => "398242 fnb tr",
      "eft" => "0111",
      "swift" => "FNNBTRIS"
  ],
  [
      "name" => "HSBC Bank A.Ş.",
      "address" => "Esentepe Mah. Büyükdere Cad. No 128 Şişli İstanbul",
      "telephone" => "212-3764000",
      "fax" => "212-3362939",
      "web" => "http://www.hsbc.com.tr",
      "telex" => "38385 mdn TR",
      "eft" => "0123",
      "swift" => "HSBCTRIX"
  ],
  [
      "name" => "ING Bank A.Ş.",
      "address" => "Reşitpaşa Mahallesi Eski Büyükdere Cad. No 8 Sarıyer İstanbul",
      "telephone" => "212-3351000",
      "fax" => "212-2866100",
      "web" => "http://www.ingbank.com.tr",
      "telex" => null,
      "eft" => "0099",
      "swift" => "INGBTRIS"
  ],
  [
      "name" => "Odea Bank A.Ş.",
      "address" => "Levent 199, Büyükdere Cad. No 199, Kat 33-39 Şişli İstanbul",
      "telephone" => "212-3048444",
      "fax" => "212-3048445",
      "web" => "http://www.odeabank.com.tr",
      "telex" => null,
      "eft" => "0146",
      "swift" => "ODEATRIS"
  ],
  [
      "name" => "Şekerbank T.A.Ş.",
      "address" => "Büyükdere Caddesi No 171 Metrocity A- Blok Esentepe  Mecidiyeköy İstanbul",
      "telephone" => "212-3197000",
      "fax" => "212-3197429",
      "web" => "http://www.sekerbank.com.tr",
      "telex" => "46990 skgm- TR eker TR",
      "eft" => "0059",
      "swift" => "SEKETR2A"
  ],
  [
      "name" => "Türk Ekonomi Bankası A.Ş.",
      "address" => "TEB Kampüs C ve D Blok Saray Mah. Sokullu Cad. No. 7A-7B 34768 Ümraniye İstanbul",
      "telephone" => "216-6353535",
      "fax" => "216-6363636",
      "web" => "http://www.teb.com.tr",
      "telex" => "25358 tebu TR",
      "eft" => "0032",
      "swift" => "TEBUTRIS"
  ],
  [
      "name" => "Türkiye Cumhuriyeti Ziraat Bankası A.Ş.",
      "address" => "Anafartalar Mah. Atatürk Bulvarı No 8 Altındağ Ankara",
      "telephone" => "312-5842000",
      "fax" => "312-5842551",
      "web" => "http://www.ziraatbank.com.tr",
      "telex" => "44004 zbhm TR",
      "eft" => "0010",
      "swift" => "TCZBTR2A"
  ],
  [
      "name" => "Türkiye Garanti Bankası A.Ş.",
      "address" => "Nispetiye Mah. Aytar Cad. No 2 Levent Beşiktaş İstanbul",
      "telephone" => "212-3181818",
      "fax" => "212-3181888",
      "web" => "http://www.garanti.com.tr",
      "telex" => "27635 gatı TR",
      "eft" => "0062",
      "swift" => "TGBATRIS"
  ],
  [
      "name" => "Türkiye Halk Bankası A.Ş.",
      "address" => "Barbaros Mahallesi, Şebboy Sokak No:4 Ataşehir İstanbul",
      "telephone" => "216-5037070",
      "fax" => "212-3409399",
      "web" => "http://www.halkbank.com.tr",
      "telex" => "TRHBTR2A",
      "eft" => "0012",
      "swift" => "TRHBTR2A"
  ],
  [
      "name" => "Türkiye İş Bankası A.Ş.",
      "address" => "Kuleleri Levent Beşiktaş İstanbul",
      "telephone" => "212-3160000",
      "fax" => "212-3160900-05",
      "web" => "http://www.isbank.com.tr",
      "telex" => "42082 tab TR",
      "eft" => "0064",
      "swift" => "ISBKTRIS"
  ],
  [
      "name" => "Türkiye Kalkınma Bankası A.Ş.",
      "address" => "Necatibey Caddesi, No 98 Yenişehir Ankara",
      "telephone" => "312-2318400312-2313125",
      "fax" => "312-2313125",
      "web" => "http://www.kalkinma.com.tr",
      "telex" => "43206 turb-TR",
      "eft" => "0017",
      "swift" => "TKBNTR2A"
  ],
  [
      "name" => "Türkiye Vakıflar Bankası T.A.O.",
      "address" => "Sanayi Mahallesi Eski Büyükdere Caddesi Güler Sokak No: 51 Kağıthane İstanbul",
      "telephone" => "2123981515-2123981000",
      "fax" => "2123981155",
      "web" => "http://www.vakifbank.com.tr",
      "telex" => "46023 vbho-tr",
      "eft" => "0015",
      "swift" => "TVBATR2A"
  ],
  [
      "name" => "Yapı ve Kredi Bankası A.Ş.",
      "address" => "Yapı Kredi Plaza D Blok Levent İstanbul",
      "telephone" => "212-3397000",
      "fax" => "212-3396000",
      "web" => "http://www.yapikredi.com.tr",
      "telex" => "931002 ykge TR",
      "eft" => "0067",
      "swift" => "YAPITRISFEX"
  ]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banka Listesi (Admin) - ikamethizmetleri.com</title>
    
    <link rel="stylesheet" href="../responsive.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

<base href="https://ikamethizmetleri.com/">
<link rel="stylesheet" href="style.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet"/>
<style>
    input {
        font-size: 15px !important;
    }
</style>
</head>



<body>

<?php require 'header.php'; ?>

    <div class="container-table">
        <div class="header-nav-container">
            <div class="title-box-l">
                <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list" style="width: 390px;">
                Banka Listesi
            </div>
          
            <div class="title-box-l">
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>

        </div>
    <div class="container-bank-detail" style="width: 85vw; max-width: 77vw;">
        
       
       <div class="container-text-shadow" style="width: 90vw;">
        <div class="new-table" style="padding-right: 10px;width: 78vw !important;">
            <div class="table-list" style="margin-top: 25px; padding-bottom: 20px;">
                <div class="table-item" style="width: 300px;">
                    Banka İsmi
                </div>
        
                <div class="table-item" style="width: 150px;">
                    Adı Soyadı
                </div>
        
                <div class="table-item" style="width: 300px;">
                    İban Adresi
                </div>
        
                <div class="table-item" style="width: 150px;">
                    Havale Miktarı
                </div>

                <div class="table-item" style="width: 150px;">
                    Gelen Havale
                </div>
        
                <div class="table-item" style="width: 200px;">
                    Durumu
                </div>
        
            </div>
        
        </div>
        <form action="#" style="width: 80vw;">
            <div class="table-container-fluid">

                <?php
                $bank_accounts = StaticFunctions::dbQuery("SELECT * FROM bank_accounts WHERE holder = 0",[],false);
                
                if(empty($bank_accounts) || $bank_accounts == null) {
                    echo '<div style="text-align: center; margin-top: 10px; padding-bottom: 20px;">
                            Kayıtlı Banka Hesabı Bulunamadı
                        </div>';
                }

                foreach($bank_accounts as $bank_account) {
                    echo '<div class="new-table">
                    <div class="list-table">
                        <div class="table-list">
                            <div id="bankname_'.$bank_account['id'].'" class="table-item" style="width: 300px;">'.$bank_account['bank_name'].'</div>
                            <div id="aliciadi_'.$bank_account['id'].'" class="table-item" style="width: 150px;">'.$bank_account['account_holder'].'</div>
                            <div id="iban_'.$bank_account['id'].'" class="table-item" style="width: 300px; cursor: pointer;" onclick="copyIban(\''.$bank_account['iban'].'\')">'.$bank_account['iban'].'</div>
                            <div id="havale_'.$bank_account['id'].'" class="table-item" style="width: 150px;">'.number_format($bank_account['monthly_limit'], 2, ',', '.').' TL</div>
                            <div id="havale_gelenm_'.$bank_account['id'].'" class="table-item" style="width: 150px;">'.number_format($bank_account['used_limit'], 2, ',', '.').' TL</div>

                            <div class="table-item table-item-status" style="width: 250px;cursor: pointer;gap: 11px;font-size: 14px;">
                                <span onclick="changeStatus('.$bank_account['id'].')" '.($bank_account['status'] == 1 ? 'style="color: green;"' : '').'>Açık</span>
                                <span onclick="changeStatus('.$bank_account['id'].')" '.($bank_account['status'] == 0 ? 'style="color: red;"' : '').'>Kapalı</span>
                                <span id="edit_btn_'.$bank_account['id'].'" onclick="editBank('.$bank_account['id'].')">Düzenle</span>
                                <span onclick="deleteBank('.$bank_account['id'].')">Sil</span>
                            </div>
                        </div>
                    </div>
                </div>';
                }
                ?>
        
                
        
        
        
        
        
        
        
            </div>        
        </form>
       </div>
    </div>

   
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
    toastr.options = {
                "closeButton": true,
                "debug": false,
                "newestOnTop": false,
                "progressBar": true,
                "positionClass": "toast-bottom-center", // Burası önemli
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
    function addBank() {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'add_bank',
                bank_name: $('select[name=bank_name]').val(),
                account_holder: $('input[name=account_holder]').val(),
                iban: $('input[name=iban]').val(),
                monthly_limit: $('input[name=monthly_limit]').val(),
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(response) {
                toastr.error('Bilinmeyen bir hata oluştu.');
            },
        });
    }

    function changeStatus(id) {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'change_bank_status',
                id: id,
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(response) {
                toastr.error('Bilinmeyen bir hata oluştu.');
            },
        });
    }

    function deleteBank(id) {
        if(confirm('Banka hesabını silmek istediğinize emin misiniz?')) {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'delete_bank',
                id: id,
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(response) {
                toastr.error('Bilinmeyen bir hata oluştu.');
                },
            });
        }
    }

    function copyIban(iban) {
        navigator.clipboard.writeText(iban);
        toastr.success('IBAN başarıyla kopyalandı.');
    }

    function editBank(id) {
        // Get current values
        const bankName = document.getElementById('bankname_' + id).textContent;
        const accountHolder = document.getElementById('aliciadi_' + id).textContent;
        const iban = document.getElementById('iban_' + id).textContent;
        const monthlyLimit = document.getElementById('havale_' + id).textContent.replace(' TL', '').replace(/\./g, '').replace(',', '.');
        
        // Create bank name select
        const bankSelect = document.createElement('select');
        bankSelect.id = 'edit_bank_select_' + id;
        bankSelect.style.width = '100%';
        bankSelect.style.padding = '5px';
        bankSelect.style.border = '1px solid #ccc';
        bankSelect.style.borderRadius = '4px';
        
        // Add bank options
        const banks = <?php echo json_encode($banks); ?>;
        banks.forEach(bank => {
            const option = document.createElement('option');
            option.value = bank.name;
            option.textContent = bank.name;
            if (bank.name === bankName) {
                option.selected = true;
            }
            bankSelect.appendChild(option);
        });
        
        // Create account holder input
        const accountInput = document.createElement('input');
        accountInput.type = 'text';
        accountInput.id = 'edit_account_input_' + id;
        accountInput.value = accountHolder;
        accountInput.style.width = '100%';
        accountInput.style.padding = '5px';
        accountInput.style.border = '1px solid #ccc';
        accountInput.style.borderRadius = '4px';
        
        // Create IBAN input
        const ibanInput = document.createElement('input');
        ibanInput.type = 'text';
        ibanInput.id = 'edit_iban_input_' + id;
        ibanInput.value = iban;
        ibanInput.maxLength = '26';
        ibanInput.style.width = '100%';
        ibanInput.style.padding = '5px';
        ibanInput.style.border = '1px solid #ccc';
        ibanInput.style.borderRadius = '4px';
        
        // Create monthly limit input
        const limitInput = document.createElement('input');
        limitInput.type = 'text';
        limitInput.id = 'edit_limit_input_' + id;
        limitInput.value = monthlyLimit;
        limitInput.style.width = '100%';
        limitInput.style.padding = '5px';
        limitInput.style.border = '1px solid #ccc';
        limitInput.style.borderRadius = '4px';
        
        // Replace content with form elements
        document.getElementById('bankname_' + id).innerHTML = '';
        document.getElementById('bankname_' + id).appendChild(bankSelect);
        
        document.getElementById('aliciadi_' + id).innerHTML = '';
        document.getElementById('aliciadi_' + id).appendChild(accountInput);
        
        document.getElementById('iban_' + id).innerHTML = '';
        document.getElementById('iban_' + id).appendChild(ibanInput);
        document.getElementById('iban_' + id).style.cursor = 'default';
        document.getElementById('iban_' + id).onclick = null;
        
        document.getElementById('havale_' + id).innerHTML = '';
        document.getElementById('havale_' + id).appendChild(limitInput);
        
        // Change edit button to save button
        const editBtn = document.getElementById('edit_btn_' + id);
        editBtn.textContent = 'Kaydet';
        editBtn.onclick = function() { saveBank(id); };
    }

    function saveBank(id) {
        const bankName = document.getElementById('edit_bank_select_' + id).value;
        const accountHolder = document.getElementById('edit_account_input_' + id).value;
        const iban = document.getElementById('edit_iban_input_' + id).value;
        const monthlyLimit = document.getElementById('edit_limit_input_' + id).value;
        
        if(iban.length !== 26) {
            toastr.error('IBAN 26 haneli olmalıdır.');
            return;
        }
        
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'update_bank',
                id: id,
                bank_name: bankName,
                account_holder: accountHolder,
                iban: iban,
                monthly_limit: monthlyLimit,
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(response) {
                toastr.error('Bilinmeyen bir hata oluştu.');
            },
        });
    }
</script>

    </div>

   
    <script>
        const calc_btn = document.querySelectorAll(".calc-bot")
        const modalBox = document.querySelector(".modal-overlay")
        const modalBoxC = document.querySelector(".close-modalbox")

        for (let i = 0; i < calc_btn.length; i++) {
            calc_btn[i].addEventListener("click", () => {
                modalBox.style.display = "flex"
            })

        }
        modalBoxC.addEventListener("click", () => {
            modalBox.style.display = "none"
        })


        const calc_btn_sigorta = document.querySelectorAll(".calc-bot_sigorta")
        const modalBox_sigorta = document.querySelector(".modal-overlay_sigorta")
        const modalBoxC_sigorta = document.querySelector(".close-modalbox_sigorta")

        for (let i = 0; i < calc_btn_sigorta.length; i++) {
            calc_btn_sigorta[i].addEventListener("click", () => {
                modalBox_sigorta.style.display = "flex"
            })

        }
        modalBoxC_sigorta.addEventListener("click", () => {
            modalBox_sigorta.style.display = "none"
            modalBox.style.display = "none"
        })
        const calc_btn_sigorta_bedeli = document.querySelectorAll(".calc-bot_sigorta_bedeli")
        const modalBox_sigorta_bedeli = document.querySelector(".modal-overlay_sigorta_bedeli")
        const modalBoxC_sigorta_bedeli = document.querySelector(".close-modalbox_sigorta_bedeli")

        for (let i = 0; i < calc_btn_sigorta_bedeli.length; i++) {
            calc_btn_sigorta_bedeli[i].addEventListener("click", () => {
                modalBox_sigorta_bedeli.style.display = "flex"
            })

        }
        modalBoxC_sigorta_bedeli.addEventListener("click", () => {
            modalBox_sigorta_bedeli.style.display = "none"
            modalBox.style.display = "none"
        })

    </script>

    <script src="script.js"></script>
</body>

<div class="buttoninput" id="buttoninput">
    <div class="buttoninput-content">
        <div class="span-in" id="decrease">-</div>
        <input type="text" id="percentageInput" value="100%" />
        <div class="span-in" id="increase">+</div>
    </div>
</div>
<script>
    const body = document.querySelector("body");
    const percentageInput = document.getElementById("percentageInput");
    const decreaseButton = document.getElementById("decrease");
    const increaseButton = document.getElementById("increase");
    const buttonInput = document.getElementById("buttoninput");

    // localStorage'den zoom değeri al, yoksa 1 (100%) olarak ayarla
    let zoomValue = parseFloat(localStorage.getItem("zoomValue")) || 1;

    function updateZoom() {
        body.style.zoom = zoomValue;
        percentageInput.value = `${Math.round(zoomValue * 100)}%`;
        // Zoom değeri localStorage'e kaydedilsin
        localStorage.setItem("zoomValue", zoomValue);
    }

    decreaseButton.addEventListener("click", () => {
        if (zoomValue > 0.5) {
            zoomValue -= 0.01;
            updateZoom();
        }
    });

    increaseButton.addEventListener("click", () => {
        if (zoomValue < 1.25) { // %125 sınırı
            zoomValue += 0.01;
            updateZoom();
        }
    });

    updateZoom();

    document.addEventListener("keydown", (e) => {
        if (e.ctrlKey && e.key === "m") {
            if (buttonInput.style.display === "none" || buttonInput.style.display === "") {
                buttonInput.style.display = "flex";
            } else {
                buttonInput.style.display = "none";
            }
        }
    });

    percentageInput.addEventListener("blur", () => {
        let value = parseFloat(percentageInput.value);
        if (!isNaN(value) && value >= 50 && value <= 125) { // %125 sınırı
            zoomValue = value / 100;
            updateZoom();
        } else {
            percentageInput.value = `${Math.round(zoomValue * 100)}%`;
        }
    });

    percentageInput.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            let value = parseFloat(percentageInput.value);
            if (!isNaN(value) && value >= 50 && value <= 125) { // %125 sınırı
                zoomValue = value / 100;
                updateZoom();
            } else {
                percentageInput.value = `${Math.round(zoomValue * 100)}%`;
            }
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.ctrlKey && e.key === "+") {
            if (zoomValue < 1.25) { // %125 sınırı
                zoomValue += 0.01;
                updateZoom();
            }
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.ctrlKey && e.key === "-") {
            if (zoomValue > 0.5) {
                zoomValue -= 0.01;
                updateZoom();
            }
        }
    });
</script>



</html>
