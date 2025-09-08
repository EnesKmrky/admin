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

// Ülke listesini çek
$getCountries = StaticFunctions::dbQuery("SELECT * FROM countries", [], false);
// Sigorta şirketlerini çek
$getInsuranceCompanies = StaticFunctions::dbQuery("SELECT * FROM insurance_companies", [], false);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İkamet Hesaplama Robotu</title>
    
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
    <div class="container-table" style="max-width: 1200px;">
        <div class="header-nav-container">
            <div class="title-box-l">
            <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list">
                İkamet Hesaplama Robotu
            </div>
            <div class="title-box-l" >
                <?php echo date('d.m.Y'); ?>
            </div>
            
        </div>

        

        <div class="table-buttons-container" style="justify-content: center; align-items: start; margin-top: 50px;">
           
        <div class="square-team-squads">
            
           
            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st"></span> Yaşınız
                </div>
                <input type="number" id="age-input" placeholder="Yaş" min="1" max="120" class="form-first-container-input-delete" style="width: 80px;">
                <div class="form-first-container-input-delete" style="width: 115px;">
                    <span class="req-st"></span> Sorgulama
                </div>
            </div>

            
            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st"></span> Sigorta Seçiniz
                </div>
                <div class="form-first-container-input">
                    <select id="insurance-select" style="width: 212px;">
                        <option value="">Tüm Sigortalar</option>
                        <?php foreach($getInsuranceCompanies as $insurance): ?>
                        <option value="<?php echo $insurance['id']; ?>"><?php echo $insurance['company_name']; ?></option>
                        <?php endforeach; ?>
                    </select>
            
                </div>
            </div>
            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st"></span> Ülke Seçiniz
                </div>
                <div class="form-first-container-input">
                    <select id="country-select" style="width: 212px;">
                        <option value="">Seçiniz</option>
                        <?php foreach($getCountries as $country): ?>
                        <option value="<?php echo $country['name']; ?>"><?php echo $country['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
            
                </div>
            </div>
            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st"></span> İkamet Çeşidi
                </div>
                <div class="form-first-container-input">
                    <select id="residence-type-select" style="width: 212px;">
                        <option value="first_time">İlk Randevu</option>
                        <option value="extension">Uzatma Randevu</option>
            
                    </select>
            
                </div>
            </div>
            <div class="table-form">
                <div class="form-first-container">
                    <span class="req-st"></span> İkamet Süresi
                </div>
                <div class="form-first-container-input">
                    <select id="duration-select" style="width: 212px;">
                        <option value="1">1 Yıl</option>
                        <option value="2">2 Yıl</option>
                       
            
                    </select>
            
                </div>
            </div>
           
     
            <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: center;">
            
                
                <div class="table-button" onclick="window.location.href='index.php'">
                    Ana Sayfa
                </div>
                
                <div class="table-button" onclick="calculatePricing()">
                    Hesapla
                </div>
            
            
            </div>
            
        </div>
            
            <div class="left-sidebar-container" id="results-container" style="display: none;">
                <div class="sigorta-firma-container" style="display: flex;align-items: center;font-size: 18px; margin-left: 25px;">
                    <div class="style-fiw" style="width: 550px; display: flex; align-items: center; justify-content: space-between;">
                        <span id="insurance-name">Sigorta:</span> <span id="insurance-price" style="position: relative; left: 25px;">-</span>
                    </div>
                   
                </div>
                <hr style="border:1px dotted #29547780; width: 100%; position: relative; left: 25px;">
                <div class="sigorta-firma-container" style="display: flex;align-items: center;font-size: 18px; margin-left: 25px;">
                    <div class="style-fiw" style="width: 550px; display: flex; align-items: center; justify-content: space-between;">
                        <span>Danışmanlık Ücretimiz:</span> <span id="service-fee" style="position: relative; left: 25px;">-</span>
                    </div>
                   
                </div>
                <hr style="border:1px dotted #29547780; width: 100%; position: relative; left: 25px;">
                <div class="sigorta-firma-container" style="display: flex;align-items: center;font-size: 18px; margin-left: 25px;">
                    <div class="style-fiw" style="width: 550px; display: flex; align-items: center; justify-content: space-between;">
                        <span id="visa-fee-label">Vize Harcı:</span> <span id="visa-fee" style="position: relative; left: 25px;">-</span>
                    </div>
                   
                </div>
                <hr style="border:1px dotted #29547780; width: 100%; position: relative; left: 25px;">
                <div class="sigorta-firma-container" style="display: flex;align-items: center;font-size: 18px; margin-left: 25px;">
                    <div class="style-fiw" style="width: 550px; display: flex; align-items: center; justify-content: space-between;">
                        <span>Harç Bedeli:</span> <span id="main-fee" style="position: relative; left: 25px;">-</span>
                    </div>
                   
                </div>
                <hr style="border:1px dotted #29547780; width: 100%; position: relative; left: 25px;">
                <div class="sigorta-firma-container" style="display: flex;align-items: center;font-size: 18px; margin-left: 25px;">
                    <div class="style-fiw" style="width: 550px; display: flex; align-items: center; justify-content: space-between;">
                        <span>Kart Ücreti:</span> <span id="card-fee" style="position: relative; left: 25px;">-</span>
                    </div>
                   
                </div>
                <hr style="border:1px dotted #29547780; width: 100%; position: relative; left: 25px;">
                <div class="sigorta-firma-container" style="display: flex;align-items: center;font-size: 18px; margin-left: 25px;">
                    <div class="style-fiw" style="width: 550px; display: flex; align-items: center; justify-content: space-between; font-weight: 500;">
                        <span>Genel Toplam:</span> <span id="total-price" style="position: relative; left: 25px;">-</span>
                    </div>
                   
                </div>
                
                
            </div>

        </div>

        <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: end; max-width: 1050px; margin: auto;">
        
        
        
            <div class="table-button">
                Whatsapp
            </div>
        
        
        
        </div>

    </div>


    <script>
        function calculatePricing() {
            // Form verilerini al
            const age = document.getElementById('age-input').value;
            const insuranceId = document.getElementById('insurance-select').value;
            const country = document.getElementById('country-select').value;
            const residenceType = document.getElementById('residence-type-select').value;
            const duration = document.getElementById('duration-select').value;
            
            // Validasyon
            if (!age || !country) {
                toastr.error('Lütfen yaş ve ülke bilgisini giriniz.');
                return;
            }
            
            // Yaş kontrolü
            const ageNum = parseInt(age);
            if (ageNum < 1 || ageNum > 120) {
                toastr.error('Geçerli bir yaş giriniz (1-120).');
                return;
            }
            
            // API'ye gönderilecek veri
            const data = {
                action: 'get_pricing_standalone_ikamet',
                age: ageNum,
                insurance_id: insuranceId || null,
                country: country,
                duration: duration,
                residence_type: residenceType
            };
            
            // Loading göster
            document.getElementById('results-container').style.display = 'none';
            toastr.info('Hesaplama yapılıyor...');
            
            // API'ye istek at
            $.ajax({
                url: '/api/v1.php',
                type: 'POST',
                data: data,
                success: function(response) {
                    if (response.status === 'success') {
                        // Sonuçları göster
                        const defaultOffer = response.default;
                        
                        // Sigorta bilgilerini güncelle
                        document.getElementById('insurance-name').textContent = `${defaultOffer.insurance_name} - ${defaultOffer.policy_name}:`;
                        document.getElementById('insurance-price').textContent = `${defaultOffer.selected_year_price.toLocaleString('tr-TR')} TL`;
                        
                        // Diğer ücretleri güncelle
                        document.getElementById('service-fee').textContent = `${defaultOffer.service_fee.toLocaleString('tr-TR')} TL`;
                        
                        // Vize harcı etiketini güncelle
                        const visaFeeLabel = residenceType === 'first_time' ? 'İlk Vize Harcı:' : 'Uzatma Vize Harcı:';
                        document.getElementById('visa-fee-label').textContent = visaFeeLabel;
                        document.getElementById('visa-fee').textContent = `${defaultOffer.selected_visa_fee.toLocaleString('tr-TR')} TL`;
                        
                        document.getElementById('main-fee').textContent = `${defaultOffer.main_fee.toLocaleString('tr-TR')} TL`;
                        document.getElementById('card-fee').textContent = `${defaultOffer.card_fee.toLocaleString('tr-TR')} TL`;
                        document.getElementById('total-price').textContent = `${defaultOffer.general_total.toLocaleString('tr-TR')} TL`;
                        
                        // Sonuçları göster
                        document.getElementById('results-container').style.display = 'block';
                        toastr.success('Hesaplama tamamlandı!');
                        
                        // Global değişkenlere kaydet (gerekirse)
                        window.currentCalculation = {
                            defaultOffer: defaultOffer,
                            allOffers: response.data,
                            formData: data
                        };
                        
                    } else {
                        toastr.error(response.message || 'Hesaplama sırasında bir hata oluştu.');
                    }
                },
                error: function() {
                    toastr.error('Sunucu hatası oluştu.');
                }
            });
        }
        
        // Enter tuşu ile hesaplama
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                calculatePricing();
            }
        });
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
        "positionClass": "toast-bottom-center",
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
</script>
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
