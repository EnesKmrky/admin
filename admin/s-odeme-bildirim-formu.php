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
// İlk sigorta firmasının id'sini al
$companies = StaticFunctions::dbQuery("SELECT * FROM insurance_companies",[],false);
$firstCompanyId = isset($companies[0]['id']) ? $companies[0]['id'] : 0;

// GET parametresi ile gelen ID varsa onu kullan, yoksa ilk firmayı kullan
$selectedCompanyId = $firstCompanyId;

if(isset($_GET['id'])) {
    $userId = (int)$_GET['id'];
    // User ID'den merchant_id'yi al
    $targetUser = StaticFunctions::dbQuery("SELECT merchant_id FROM users WHERE id = ?", [$userId], false);
    if($targetUser && isset($targetUser[0]['merchant_id'])) {
        $merchantId = $targetUser[0]['merchant_id'];
        // Merchant ID ile insurance_companies'deki userId'yi eşleştir
        $company = StaticFunctions::dbQuery("SELECT id FROM insurance_companies WHERE userId = ?", [$merchantId], false);
        if($company && isset($company[0]['id'])) {
            $selectedCompanyId = $company[0]['id'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme Bildirim Formu - ikamethizmetleri.com</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

<base href="https://ikamethizmetleri.com/">
<link rel="stylesheet" href="style.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet"/>

</head>



<body>




    <?php require_once 'header.php'; ?>
    <div class="container-table">
        <div class="header-nav-container" style="gap: 5px;justify-content: center;">
            <div class="title-box-l" style="margin: 0;">
                 <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list" style="margin: 0;">
                Ödeme Bildirim Formu
            </div>
            <div class="title-box-l" style="margin: 0;">
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>

        

        <div class="table-buttons-container" style="justify-content: center;">

        <div class="square-team-squads" >
        <div class="table-form" style="width: 100%;">
                <div class="form-first-container">
                    <span class="req-st"></span> Sigorta Firması
                </div>
                <div class="form-first-container-input" style="flex: 0;">
                    <select name="company_name" class="validate-input" id="companySelect">
                        <?php
                        foreach($companies as $company) {
                            $selected = ($company['id'] == $selectedCompanyId) ? 'selected' : '';
                            echo '<option value="'.$company['id'].'" '.$selected.'>'.$company['company_name'].'</option>';
                        }
                        ?>
                    </select>
            
                </div>
            </div>
            <div class="table-form" style="width: 100%;">
                <div class="form-first-container">
                    <span class="req-st"></span> Banka
                </div>
                <div class="form-first-container-input" style="flex: 0;">
                    <input type="text" name="bank_name" id="bank_name" disabled value="Bekleniyor.." style="color: #000;">
            
                </div>
            </div>

            <div class="table-form" style="width: 100%;">
                <div class="form-first-container" style="flex: 0 0 auto; width: auto;">
                    <span class="req-st"></span> Ad Soyad
                </div>
                <div class="form-first-container-input-delete" style="flex: 1; min-height: 44px; max-height: 66px; overflow: hidden; display: flex; align-items: center; word-wrap: break-word;" id="account_holder_area">
                    <span class="req-st"></span> Bekleniyor..
                </div>
                <div class="form-first-container-input-delete" style="height: 44px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                <img width="25" height="25" src="https://img.icons8.com/ios-glyphs/30/copy.png" alt="copy" onclick="copyValue('<?php echo $bankInfo[0]['account_holder']; ?>')">
                </div>
            
            
            </div>
            <div class="table-form">
                <div class="form-first-container" style="flex: 0 0 auto; width: auto;">
                    <span class="req-st"></span> IBAN
                </div>
                <div class="form-first-container-input-delete" style="flex: 1; min-height: 44px; max-height: 66px; overflow: hidden; display: flex; align-items: center; word-wrap: break-word;" id="iban_area">
                    <span class="req-st"></span> Bekleniyor..
                </div>
                <div class="form-first-container-input-delete" style="height: 44px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                <img width="25" height="25" src="https://img.icons8.com/ios-glyphs/30/copy.png" alt="copy" onclick="copyValue('<?php echo $bankInfo[0]['iban']; ?>')">

                </div>
                
                
            </div>
            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st"></span> Tutar
                </div>
                <div class="form-first-container-input" style="flex: 0;">
                    <input type="text" name="amount" id="amount" placeholder="Tutar (TL)" oninput="validateAmount(this.value)" onkeypress="return isNumberKey(event)">
            
                </div>
               
            
            
            </div>
            
        </div>
            


        </div>

        <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: center;">
        
            <div class="table-button" onclick="submitPaymentNotification()">
                Bildirim Gönder
            </div>
            <div class="table-button" onclick="window.location.href='/merchant/danisman'">
                Ana Sayfa
            </div>
            <div class="table-button close-modalbox" onclick="window.location.href='/merchant/danisman'">
                Kapat
            </div>
        
        
        </div>

    </div>

    <div class="modal-overlay">
        <div class="modal-box">
            <div class="hesapla-header" style="text-align: center;">
                Hesaplama Robotu
            </div>
            <div class="hesapla-content">
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Ad
                    </div>
                    <div class="alt-hesapla-sec">
                        Umut Yıldızhan
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Soyad
                    </div>
                    <div class="alt-hesapla-sec">
                        Yıldız
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Telefon
                    </div>
                    <div class="alt-hesapla-sec">
                        05385921626
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Doğum Tarihi (Yaş)
                    </div>
                    <div class="alt-hesapla-sec">
                        19/02/1973 (52)
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        İkamet Türü
                    </div>
                    <div class="alt-hesapla-sec">
                        Kısa Dönem / İlk Randevu
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Ülke
                    </div>
                    <div class="alt-hesapla-sec">
                        Özbekistan
                    </div>
                </div>
                <div class="hr-line"></div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        İlk Vize Harç Bedeli
                    </div>
                    <div class="alt-hesapla-sec">
                        7882₺
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Harç Bedeli
                    </div>
                    <div class="alt-hesapla-sec">
                        2.650₺
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Sigorta Bedeli
                    </div>
                    <div class="alt-hesapla-sec">
                        5282₺
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Danışmanlık Ücreti
                    </div>
                    <div class="alt-hesapla-sec">
                        522₺
                    </div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Kart Ücreti
                    </div>
                    <div class="alt-hesapla-sec">
                        822₺
                    </div>
                </div>
                <div class="hr-line"></div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">
                        Toplam
                    </div>
                    <div class="alt-hesapla-sec">
                        17.212₺
                    </div>
                </div>

                <div class="table-buttons-container"
                    style="display: flex; align-items: center; justify-content: center;">

                    <div class="table-button">
                        <img width="25" height="25" src="https://img.icons8.com/material-outlined/50/whatsapp.png"
                            alt="whatsapp" />
                        WhatsApp
                    </div>
                    <div class="table-button">
                        SMS Gönder
                    </div>
                    <div class="table-button">
                        Sigorta
                    </div>
                    <div class="table-button">
                        Yazdır
                    </div>
                    <div class="table-button close-modalbox">
                        Kapat
                    </div>


                </div>

            </div>
        </div>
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

    function copyValue(value) {
        navigator.clipboard.writeText(value).then(function() {
            toastr.success('Kopyalandı');
        }).catch(function() {
            toastr.error('Kopyalanırken bir hata oluştu');
        });
    }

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

    // Tutar validasyon fonksiyonu
    function validateAmount(value) {
        // Sadece sayı ve nokta karakterlerine izin ver
        const cleanValue = value.replace(/[^0-9.]/g, '');
        
        // Birden fazla nokta varsa sadece ilkini al
        const parts = cleanValue.split('.');
        if (parts.length > 2) {
            cleanValue = parts[0] + '.' + parts.slice(1).join('');
        }
        
        // Maksimum 2 ondalık basamak
        if (parts.length === 2 && parts[1].length > 2) {
            cleanValue = parts[0] + '.' + parts[1].substring(0, 2);
        }
        
        document.getElementById('amount').value = cleanValue;
    }

    // Sadece sayı ve nokta girişine izin ver
    function isNumberKey(evt) {
        const charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode === 46) { // Nokta
            return true;
        }
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        return true;
    }

    let selectedAccountId = null;

    function loadBankInfo(companyId) {
        $.ajax({
            url: '/api/v1.php',
            type: 'POST',
            data: {
                action: 'get_bank_info_by_company',
                company_id: companyId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#bank_name').val(response.bank_name);
                    $('#account_holder_area').html('<span class="req-st"></span> ' + response.account_holder);
                    $('#iban_area').html('<span class="req-st"></span> ' + response.iban);
                    $('#copy_holder_btn').attr('onclick', "copyValue('" + response.account_holder + "')");
                    $('#copy_iban_btn').attr('onclick', "copyValue('" + response.iban + "')");
                    selectedAccountId = response.id;
                } else {
                    $('#bank_name').val('Yok');
                    $('#account_holder_area').html('<span class="req-st"></span> Bulunamadı');
                    $('#iban_area').html('<span class="req-st"></span> Bulunamadı');
                    $('#copy_holder_btn').attr('onclick', "copyValue('')");
                    $('#copy_iban_btn').attr('onclick', "copyValue('')");
                    selectedAccountId = null;
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Banka bilgisi alınamadı.');
            }
        });
    }

    $(document).ready(function() {
        // Sayfa ilk açılışında seçili firmaya göre banka bilgisi yükle
        loadBankInfo(<?php echo (int)$selectedCompanyId; ?>);
        // Firma değişince banka bilgisi güncelle
        $('#companySelect').on('change', function() {
            var companyId = $(this).val();
            loadBankInfo(companyId);
        });
    });

    function submitPaymentNotification() {
        const amount = document.getElementById('amount').value.trim();
        if (!amount || amount === '') {
            toastr.error('Lütfen tutar bilgisini giriniz.');
            return;
        }
        const amountValue = parseFloat(amount);
        if (isNaN(amountValue) || amountValue <= 0) {
            toastr.error('Lütfen geçerli bir tutar giriniz.');
            return;
        }
        const accountId = selectedAccountId;
        const ownerId = <?php echo (int)$user['id']; ?>;
        if (!accountId) {
            toastr.error('Banka hesabı seçili değil.');
            return;
        }
        toastr.info('Ödeme bildirimi gönderiliyor...', {
            timeOut: 1000,
            extendedTimeOut: 0,
            tapToDismiss: false,
            preventDuplicates: true,
            showDuration: 0,
        });
        $.ajax({
            url: '/api/v1.php',
            type: 'POST',
            data: {
                action: 'submit_payment_notification_admin',
                amount: amountValue,
                account_id: accountId,
                owner_id: ownerId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    setTimeout(() => {
                        toastr.success(response.message);
                        document.getElementById('amount').value = '';
                    }, 1000);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Bir hata oluştu. Lütfen tekrar deneyiniz.');
                console.error('AJAX Error:', error);
            }
        });
    }
</script>



</html>
