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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pazarlamacı Yetkili Oluştur (Admin) - ikamethizmetleri.com</title>
    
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

<?php require 'header.php'; ?>

    <div class="container-table">
        <div class="header-nav-container">
            <div class="title-box-l">
                <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list">
                Pazarlamacı Yetkili Oluştur
            </div>
            <div class="title-box-l" >
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>

        

        <div class="table-buttons-container" style="justify-content: center;">
           
            <div class="yetkili-ekle">
                <h2 style="font-weight: 400; text-align: center; width: 100%;">Yetkili Bilgileri</h2>
                <div class="table-form">
                    <div class="form-first-container">
                        <span class="req-st">*</span> Ad:
                    </div>
                    <div class="form-first-container-input">
                        <input type="text" placeholder="İsim Giriniz" name="name" class="validate-input">
                    </div>
                    <div class="input-error" style="color:red;font-size:13px;display:none;"></div>
                </div>

                <div class="table-form">
                    <div class="form-first-container">
                        <span class="req-st">*</span> Soyad:
                    </div>
                    <div class="form-first-container-input">
                        <input type="text" placeholder="Soyadı Giriniz" name="surname" class="validate-input">
                    </div>
                    <div class="input-error" style="color:red;font-size:13px;display:none;"></div>
                </div>

                <div class="table-form">
                    <div class="form-first-container">
                        <span class="req-st">*</span> Telefon No:
                    </div>
                    <div class="form-first-container-input ">
                        <div class="flex-phone-input">
                            <input style="width: 115px;" type="text" placeholder="Numara" name="phone" class="validate-input">
                        </div>
                    </div>
                    <div class="input-error" style="color:red;font-size:13px;display:none;"></div>
                </div>

                <div class="table-form">
                    <div class="form-first-container">
                        <span class="req-st">*</span> E-Posta:
                    </div>
                    <div class="form-first-container-input">
                        <input type="text" name="email" class="validate-input">
                    </div>
                    <div class="input-error" style="color:red;font-size:13px;display:none;"></div>
                </div>

                <div class="table-form">
                    <div class="form-first-container">
                        <span class="req-st">*</span> Şirket Seçiniz:
                    </div>
                    <div class="form-first-container-input">
                        <select name="company_id" class="validate-input">
                            <option value="">Şirket Seçiniz</option>
                            <?php
                                $companies = StaticFunctions::dbQuery("SELECT * FROM users WHERE type=3 AND refferal_code IS NULL", [], false);
                                foreach($companies as $company) {
                                    echo '<option value="'.$company['id'].'">'.$company['company_name'].'</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="input-error" style="color:red;font-size:13px;display:none;"></div>
                </div>

                <div class="table-form">
                    <div class="form-first-container">
                        <span class="req-st">*</span> Şifre:
                    </div>
                    <div class="form-first-container-input">
                        <input type="password" name="password" class="validate-input">
                    </div>
                    <div class="input-error" style="color:red;font-size:13px;display:none;"></div>
                </div>
                <div class="table-form">
                    <div class="form-first-container">
                        <span class="req-st">*</span> Şifre Tekrar:
                    </div>
                    <div class="form-first-container-input">
                        <input type="password" name="password_repeat" class="validate-input">
                    </div>
                    <div class="input-error" style="color:red;font-size:13px;display:none;"></div>
                </div>
            </div>
            
            


        </div>

        <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: center;">
        
            <div class="table-button" onclick="createFirm()">
                Oluştur
            </div>
            <div class="table-button" onclick="window.location.href='/merchant/admin'">
                Ana Sayfa
            </div>
            <div class="table-button close-modalbox" onclick="window.location.href='/merchant/admin/pazarlamaci-listesi.php'">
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
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
</body>

<div class="buttoninput" id="buttoninput">
    <div class="buttoninput-content">
        <div class="span-in" id="decrease">-</div>
        <input type="text" id="percentageInput" value="100%" />
        <div class="span-in" id="increase">+</div>
    </div>
</div>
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

    function createFirm() {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'create_firm_pazarlamaci_staff',
                name: $('input[name=name]').val(),
                surname: $('input[name=surname]').val(),
                phone: $('input[name=phone]').val(),
                email: $('input[name=email]').val(),
                company_id: $('select[name=company_id]').val(),
                password: $('input[name=password]').val(),
                password_repeat: $('input[name=password_repeat]').val(),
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
            error: function(xhr, status, error) {
                toastr.error('Bir hata oluştu.');
            }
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

    // --- FORM VALIDATION ---
    function validateInput(input) {
        const value = input.value.trim();
        const name = input.name;
        const errorDiv = input.parentElement.nextElementSibling;
        let valid = true;
        let errorMsg = '';
        if (name === 'name') {
            if (!value) {
                valid = false;
                errorMsg = 'Bu alan gereklidir.';
            }
        } else if (name === 'surname') {
            if (!value) {
                valid = false;
                errorMsg = 'Bu alan gereklidir.';
            }
        } else if (name === 'phone') {
            if (!value) {
                valid = false;
                errorMsg = 'Bu alan gereklidir.';
            } else if (!/^\d{10,15}$/.test(value.replace(/\D/g, ''))) {
                valid = false;
                errorMsg = 'Lütfen geçerli bir telefon numarası girin (sadece rakam, min 10 karakter).';
            }
        } else if (name === 'email') {
            if (!value) {
                valid = false;
                errorMsg = 'Bu alan gereklidir.';
            } else if (!/^([a-zA-Z0-9_\.-]+)@([a-zA-Z0-9\.-]+)\.([a-zA-Z]{2,6})$/.test(value)) {
                valid = false;
                errorMsg = 'Lütfen geçerli bir e-posta girin.';
            }
        } else if (name === 'company_id') {
            if (!value) {
                valid = false;
                errorMsg = 'Lütfen bir şirket seçiniz.';
            }
        } else if (name === 'password') {
            if (!value) {
                valid = false;
                errorMsg = 'Bu alan gereklidir.';
            } else if (value.length < 6) {
                valid = false;
                errorMsg = 'Şifre en az 6 karakter olmalı.';
            }
        } else if (name === 'password_repeat') {
            const password = document.querySelector('input[name=password]').value;
            if (!value) {
                valid = false;
                errorMsg = 'Bu alan gereklidir.';
            } else if (value !== password) {
                valid = false;
                errorMsg = 'Şifreler eşleşmiyor.';
            }
        }
        if (!valid) {
            input.style.border = '2px solid #e74c3c';
            errorDiv.style.display = 'block';
            errorDiv.textContent = errorMsg;
        } else {
            input.style.border = '2px solid #27ae60';
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
        }
        return valid;
    }

    // Tüm input ve selectlere event ekle
    const validateInputs = document.querySelectorAll('.validate-input');
    validateInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateInput(this);
        });
        input.addEventListener('input', function() {
            validateInput(this);
        });
        if (input.tagName === 'SELECT') {
            input.addEventListener('change', function() {
                validateInput(this);
            });
        }
    });

    function validateForm() {
        let allValid = true;
        validateInputs.forEach(input => {
            if (!validateInput(input)) {
                allValid = false;
            }
        });
        return allValid;
    }

    // Oluştur butonunu güncelle
    const createFirmBtn = document.querySelector('.table-button[onclick^="createFirm"]');
    if (createFirmBtn) {
        createFirmBtn.addEventListener('click', function(e) {
            if (!validateForm()) {
                toastr.error('Lütfen formdaki hataları düzeltin.');
                return;
            }
            createFirm();
        });
    }
</script>



</html>
