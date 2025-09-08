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
    <title>Tablo</title>
    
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
    <div class="container-table" style="max-width: 85vw;">
        <div class="header-nav-container" > 
            <div class="title-box-l">
            <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list">
                Alınan Randevu Listesi
            </div>
            <div class="title-box-l" >
                <?php echo date('d.m.Y'); ?>
            </div>
           
        </div>

        <div class="new-table" style="padding-right: 10px; padding-bottom: 10px;">
            <div class="table-list" style="margin-top: 80px; padding-bottom: 5px;">
                <div class="table-item" style="width: 180px;">
                    Müşteri<br> Adı Soyadı
                </div>
                <div class="table-item" style="width: 170px;">
                    Rndv. Başvuru<br> Numarası
                </div>
                <div class="table-item" style="width: 150px;">
                    Pasaport<br> Numarası
                </div>
                <div class="table-item" style="width: 150px;">
                    Telefon<br>Numarası
                </div>
                <div class="table-item" style="width: 120px;">
                    Doğum<br> Tarihi
                </div>
                
                <div class="table-item" style="width: 150px;">
                    Danışmanlık<br> Firması
                </div>
                <div class="wideomancho" style="width: 97px; display: flex;">
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 130px; top: -52px; height: 40px">
                                Detaylar
                            </div>
                        </div>
                    </div>
                    
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 130px; top: -52px; height: 40px">
                                Randevu PDF
                            </div>
                        </div>
                    </div>
                    
                </div>
        
                <div class="table-item" style="width: 160px;">
                    Sonuç<br>Seçiniz
                </div>
                <div class="table-item" style="width: 150px;">
                    İkamet Bitiş<br>Tarihi
                </div>
                <div class="table-item" style="width: 150px;">
                    PDF<br> Ekle
                </div>
                
                
                <div class="rotated-item-div list-item" style="font-size: 13px; visibility: hidden;">
                    <img width="50" height="50" src="https://img.icons8.com/ios/100/instagram-check-mark.png"
                        alt="identification-documents">
                </div>
            </div>
        
        </div>
        <form action="#">
            <div class="table-container-fluid" style="height: 440px;">
                <?php
                $getClientsStatus6 = StaticFunctions::dbQuery("SELECT * FROM clients WHERE status = 6", [], false);
                foreach ($getClientsStatus6 as $client) {
                    $getClientDanisman = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id' => $client['created_by']], false);
                    if(empty($getClientDanisman[0]['merchant_id'])) {
                        $getRealDanisman = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id' => $getClientDanisman[0]['refferal_code']], false);
                        $companyName = $getRealDanisman[0]['company_name'];
                    } else {
                        $companyName = $getClientDanisman[0]['company_name'];
                    }
                    echo '<div class="new-table">
                    <div class="table-list" style="margin-top: 0; padding-bottom: 5px;">
                        
                        <div class="table-item" style="width: 180px;">
                            '.$client['name'].' '.$client['surname'].'
                        </div>
                        <div class="table-item" style="width: 170px;">
                            AAAAA
                        </div>
                        <div class="table-item" style="width: 150px;">
                            '.$client['passport_number'].'
                        </div>
                        <div class="table-item" style="width: 150px;">
                            '.$client['phone'].'
                        </div>
                        <div class="table-item" style="width: 120px;">
                            '.date('d.m.Y', strtotime($client['birth_date'])).'
                        </div>
                        
                        <div class="table-item" style="width: 150px;">
                            '.mb_substr($companyName, 0, 12, 'UTF-8').'
                        </div>

                        <div class="rotated-item">
                            <a href="danisman/musteri/musteri-ekle/ilk-ikamet-kayit-formu.html" class="rotated-item-div list-item">
                                <img width="50" height="50" src="https://img.icons8.com/ios-filled/50/search-more.png" alt="search-more">
                            </a>
                            <div class="rotated-item-div list-item">
                                <img onclick="window.open(\'/cdn/appointments/'.$client['appointment_pdf'].'\', \'_blank\', \'width=600,height=400\')" width="50" height="50" src="https://img.icons8.com/material-sharp/24/stack-of-photos.png"
                                    alt="stack-of-photos">
                            </div>
                           
                            
                        </div>
                        <select class="table-item result-select" style="width: 160px; font-size: 14px;" data-client-id="'.$client['id'].'">
                           
                                <option value="">Seçiniz...</option>
                                <option value="1">Olumlu</option>
                                <option value="2">Red</option>
                            
                        </select>
                        <div class="table-item" style="width: 150px;">
                            <input type="date" class="residence-end-date" data-client-id="'.$client['id'].'" style="width: 100%; padding: 5px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                        </div>
                        <div class="table-item" style="width: 150px;">
                            <input type="file" class="result-file-input" data-client-id="'.$client['id'].'" accept=".pdf" style="display: none;">
                            <div class="pdf-upload-btn" data-client-id="'.$client['id'].'" style="cursor: pointer;">E. Görüntüsü</div>
                        </div>
                        <div class="rotated-item-div list-item submit-result-btn" data-client-id="'.$client['id'].'" style="font-size: 13px; cursor: pointer;">
                            <img width="50" height="50" src="https://img.icons8.com/ios/100/instagram-check-mark.png"
                                alt="identification-documents">
                        </div>
                    </div>
        
                </div>';
                }
                
                ?>
               
                
                
            </div>
        </form>

        

        
        <div class="table-buttons-container">
            
            <div class="table-button">
                <img width="25" height="25" src="https://img.icons8.com/material-outlined/50/whatsapp.png" alt="whatsapp" />
                WhatsApp'a Bağlan
            </div>
            <div class="table-button">
                SMS Gönder
            </div>
            <div class="table-button">
                Ana Sayfa
            </div>
        
        
        </div>
    </div>


    

   

    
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

    // Result submission functionality
    $(document).ready(function() {
        // Initialize all residence end date inputs as disabled
        $('.residence-end-date').prop('disabled', true).css({
            'background-color': '#f5f5f5',
            'color': '#999'
        });
        
        // Handle result selection change to enable/disable residence end date
        $(document).on('change', '.result-select', function() {
            var clientId = $(this).data('client-id');
            var result = $(this).val();
            var residenceEndDate = $('.residence-end-date[data-client-id="' + clientId + '"]');
            
            if (result == '1') {
                residenceEndDate.prop('disabled', false);
                residenceEndDate.prop('required', true);
                residenceEndDate.css('background-color', 'white');
                residenceEndDate.css('color', 'black');
            } else {
                residenceEndDate.prop('disabled', true);
                residenceEndDate.prop('required', false);
                residenceEndDate.val('');
                residenceEndDate.css('background-color', '#f5f5f5');
                residenceEndDate.css('color', '#999');
            }
        });
        
        // Handle PDF upload button click
        $(document).on('click', '.pdf-upload-btn', function() {
            var clientId = $(this).data('client-id');
            $('.result-file-input[data-client-id="' + clientId + '"]').click();
        });

        // Handle file selection
        $(document).on('change', '.result-file-input', function() {
            var clientId = $(this).data('client-id');
            var fileName = $(this).val().split('\\').pop();
            if (fileName) {
                $('.pdf-upload-btn[data-client-id="' + clientId + '"]').text('Eklendi');
            }
        });

        // Handle submit button click
        $(document).on('click', '.submit-result-btn', function() {
            var clientId = $(this).data('client-id');
            var resultSelect = $('.result-select[data-client-id="' + clientId + '"]');
            var resultFileInput = $('.result-file-input[data-client-id="' + clientId + '"]');
            var residenceEndDate = $('.residence-end-date[data-client-id="' + clientId + '"]');
            
            var result = resultSelect.val();
            var resultFile = resultFileInput[0].files[0];
            var residenceEndDateValue = residenceEndDate.val();
            
            if (!result) {
                toastr.error('Lütfen sonuç seçiniz.');
                return;
            }
            
            if (!resultFile) {
                toastr.error('Lütfen PDF dosyası seçiniz.');
                return;
            }
            
            // Check if residence end date is required for positive result
            if (result == '1' && !residenceEndDateValue) {
                toastr.error('Olumlu sonuç için ikamet bitiş tarihi gereklidir.');
                return;
            }
            
            // Create FormData
            var formData = new FormData();
            formData.append('action', 'update_client_result');
            formData.append('client_id', clientId);
            formData.append('result', result);
            formData.append('result_file', resultFile);
            formData.append('residence_end_date', residenceEndDateValue);
            
            // Disable submit button to prevent double submission
            $(this).prop('disabled', true);
            
            // Send AJAX request
            $.ajax({
                url: '/api/v1.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    try {
                        var data = response;
                        if (data.status === 'success') {
                            toastr.success(data.message);
                            // Reload page after successful submission
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            toastr.error(data.message);
                        }
                    } catch (e) {
                        toastr.error('Bir hata oluştu.');
                    }
                },
                error: function() {
                    toastr.error('Sunucu hatası oluştu.');
                },
                complete: function() {
                    // Re-enable submit button
                    $('.submit-result-btn[data-client-id="' + clientId + '"]').prop('disabled', false);
                }
            });
        });
    });
</script>



</html>

