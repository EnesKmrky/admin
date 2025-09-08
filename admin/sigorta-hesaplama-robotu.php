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
    <title>Sigorta Hesaplama Robotu</title>
    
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
    <div class="container-table" style="max-width: 1550px;">
        <div class="header-nav-container">
            <div class="title-box-l">
            <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list">
                Sigorta Hesaplama Robotu
            </div>
            <div class="title-box-l" >
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>

        

        <div class="table-buttons-container" style="justify-content: start; align-items: start;">
           
        <div class="square-team-squads">
            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st">*</span> Doğum Tarihi
                </div>
                <div class="form-first-container-input">
                    <input class="square" type="text" placeholder="Gün">
                    <input class="square" type="text" placeholder="Ay">
                    <input class="square year" type="text" placeholder="Yıl" style="width: 74px !important;">
                </div>
            </div>
           
            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st"></span> Yaşınız
                </div>
                <div class="form-first-container-input-delete" style="width: 212px;">
                    <span class="req-st"></span> <span id="yas-alani">hesaplanıyor..</span>
                </div>
            </div>

            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st"></span> Sigorta Başlama Tarihi
                </div>
                <div class="form-first-container-input">
                    <input class="square" type="text" placeholder="Gün">
                    <input class="square" type="text" placeholder="Ay">
                    <input class="square year" type="text" placeholder="Yıl" style="width: 74px !important;">
                </div>
            </div>
            <div class="table-form">
                <div class="form-first-container" style="width: 15px;">
                    <span class="req-st">*</span> Sigorta Poliçe Süresi
                </div>
                <div class="form-first-container-input">
                    <select id="policy-duration" style="width: 212px;">
                        <option value="1">1 Yıl</option>
                        <option value="2">2 Yıl</option>
                    </select>
                </div>
            </div>
        <div class="table-form">
            <div class="form-first-container">
                <span class="req-st"></span> Telefon No:
            </div>
            <div class="form-first-container-input ">
                <div class="flex-phone-input">
                    <input type="text" placeholder="Numara">
                </div>
            </div>
        </div>
        </div>
            
            <div class="left-sidebar-container ">
                <!-- TEKLİFLERİN BASILACAĞI ALAN -->
                <div id="offers-container"></div>
            </div>

        </div>

        <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: center;">
        
            <div class="table-button" id="calculateBtn">
                Hesapla
            </div>
            <div class="table-button">
                Ana Sayfa
            </div>
            <div class="table-button">
                Whatsapp
            </div>
            <div class="table-button">
                Poliçe Kes
            </div>
            <div class="table-button close-modalbox">
                Kapat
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
<script>
// HESAPLA BUTONUNA TIKLANINCA TEKLİFLERİ GETİR
$('#calculateBtn').on('click', function() {
    // Formdan verileri topla
    const gun = $("input[placeholder='Gün']").eq(0).val();
    const ay = $("input[placeholder='Ay']").eq(0).val();
    const yil = $("input[placeholder='Yıl']").eq(0).val();
    const phone = $("input[placeholder='Numara']").val();
    const policyDuration = $("#policy-duration").val();
    
    // Zorunlu alan kontrolü
    if (!gun || !ay || !yil || !policyDuration) {
        toastr.error('Lütfen doğum tarihi ve poliçe süresini giriniz!');
        return;
    }
    
    // API'ye gönderilecek veri:
    const data = {
        action: 'get_pricing_standalone',
        phone: phone,
        birth_date: `${yil}-${ay.padStart(2,'0')}-${gun.padStart(2,'0')}`,
        duration: policyDuration
    };
    
    // API'ye istek at
    $.ajax({
        url: '../../api/v1.php',
        type: 'POST',
        data: data,
        success: function(response) {
            let offers = response.data || [];
            let defaultOffer = response.default || null;
            let html = '';
            
            if(response.status === 'success' && (offers.length > 0 || defaultOffer)) {
                // Varsayılan teklif varsa en üstte göster
                if(defaultOffer) {
                    html += `<div class="sigorta-firma-container" style="display: flex;align-items: center;font-size: 18px; width: 800px; margin-left: 25px;">
                        <div class="style-fiw" style="width: 750px;">
                            ${defaultOffer.insurance_name} / ${defaultOffer.policy_name} / ${defaultOffer.general_total}₺
                        </div>
                        <input name="selected_offer" type="radio" value="default" checked style="width: 20px; margin:0 10px; margin-top: 0;">
                    </div>`;
                }
                
                // Diğer teklifleri göster
                offers.forEach(function(offer, index) {
                    html += `<div class="sigorta-firma-container" style="display: flex;align-items: center;font-size: 18px; width: 800px; margin-left: 25px;">
                        <div class="style-fiw" style="width: 750px;">
                            ${offer.insurance_name} / ${offer.policy_name} / ${offer.general_total}₺
                        </div>
                        <input name="selected_offer" type="radio" value="${index}" style="width: 20px; margin:0 10px; margin-top: 0;">
                    </div>`;
                });
            } else {
                html = '<div style="color:red; padding:20px;">Teklif bulunamadı.</div>';
            }
            $('#offers-container').html(html);
        },
        error: function() {
            $('#offers-container').html('<div style="color:red; padding:20px;">Teklifler alınırken bir hata oluştu.</div>');
        }
    });
});
</script>
<script>
// YAŞ HESAPLAMA
function updateAgeField() {
    // Sadece ilk doğum tarihi alanındaki inputlar
    const dogumInputs = $(".form-first-container-input").eq(0).find("input");
    const gun = dogumInputs.eq(0).val();
    const ay = dogumInputs.eq(1).val();
    const yil = dogumInputs.eq(2).val();
    if (gun && ay && yil && !isNaN(gun) && !isNaN(ay) && !isNaN(yil)) {
        const birthDate = new Date(`${yil}-${ay.padStart(2,'0')}-${gun.padStart(2,'0')}`);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        if (age >= 0 && age < 120) {
            $('#yas-alani').text(age);
        } else {
            $('#yas-alani').text('hesaplanıyor..');
        }
    } else {
        $('#yas-alani').text('hesaplanıyor..');
    }
}
$(document).ready(function() {
    // Sadece ilk doğum tarihi inputlarına event bağla
    $(".form-first-container-input").eq(0).find("input").on('input', updateAgeField);
    updateAgeField();
});
</script>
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
