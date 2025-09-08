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
    <div class="container-table" style="max-width: 1380px;">
        <div class="header-nav-container" > 
            <div class="title-box-l">
            <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list">
                Red Listesi
            </div>
            <div class="title-box-l" >
                <?php echo date('d.m.Y'); ?>
            </div>
           
        </div>

        <div class="new-table" style="padding-right: 5px; padding-bottom: 10px;">
            <div class="table-list" style="margin-top: 80px; padding-bottom: 5px;">
                <div class="table-item" style="width: 180px;">
                    Ad Soyad
                </div>
                <div class="table-item" style="width: 170px;">
                    Başvuru Tarihi
                </div>
                <div class="table-item" style="width: 170px;">
                    Danışman Firma
                </div>
                
                <div class="wideomancho" style="width: 197px; display: flex;">
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 130px; top: -65px; height: 40px">
                                Red Belgesi
                            </div>
                        </div>
                    </div>
                    
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 130px; top: -65px; height: 40px">
                                Randevu PDF
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 130px; top: -65px; height: 40px">
                                Pasaport
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 130px; top: -65px; height: 40px">
                                Sigorta Poliçe
                            </div>
                        </div>
                    </div>
                    
                </div>
        
                <div class="table-item" style="width: 160px;">
                    Poliçe Firması
                </div>
                <div class="table-item" style="width: 130px;">
                    Poliçe Fiyatı
                </div>
                <div class="table-item" style="width: 130px;">
                    İndirim Oranı
                </div>
                <div class="table-item" style="width: 130px;">
                    Sigorta Bedeli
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
                // Get clients with status 7 and result 2 (rejected)
                $getRedClients = StaticFunctions::dbQuery("SELECT * FROM clients WHERE status = 7 AND result = '2'", [], false);
                
                if($getRedClients) {
                    foreach($getRedClients as $client) {
                        // Get consultant company name
                        $getClientDanisman = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id' => $client['created_by']], false);
                        if(empty($getClientDanisman[0]['merchant_id'])) {
                            $getRealDanisman = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id' => $getClientDanisman[0]['refferal_code']], false);
                            $companyName = $getRealDanisman[0]['company_name'];
                        } else {
                            $companyName = $getClientDanisman[0]['company_name'];
                        }
                        
                        // Get insurance data if exists
                        $insuranceData = null;
                        $policyCompanyName = '';
                        $policyPrice = '';
                        $discountRate = '';
                        $insuranceAmount = '';
                        
                        if(!empty($client['insurance_policy'])) {
                            // Get issued insurance data - try both clientId and standalone records
                            $getIssuedInsurance = StaticFunctions::dbQuery("SELECT * FROM issued_insurances WHERE (clientId = :clientId OR (clientId = 0 AND userId = :userId)) AND status = 1", ['clientId' => $client['id'], 'userId' => $client['created_by']], false);
                            
                            if($getIssuedInsurance) {
                                $issuedInsurance = $getIssuedInsurance[0];
                                $getInsuranceMatch = StaticFunctions::dbQuery("SELECT * FROM insurance_match WHERE id = :id", ['id' => $issuedInsurance['matchId']], false);
                                if($getInsuranceMatch) {
                                    $insuranceMatch = $getInsuranceMatch[0];
                                    $getPolicyCompany = StaticFunctions::dbQuery("SELECT * FROM policy_companies WHERE id = :id", ['id' => $insuranceMatch['policy_id']], false);
                                    $getInsuranceCompany = StaticFunctions::dbQuery("SELECT * FROM insurance_companies WHERE id = :id", ['id' => $insuranceMatch['insurance_id']], false);
                                    
                                    if($getPolicyCompany && $getInsuranceCompany) {
                                        $policyCompanyName = $getPolicyCompany[0]['name'];
                                        $policyPrice = number_format($issuedInsurance['price'], 0, ',', '.') . ' TL';
                                        
                                        // Get consultant fee
                                        $consultantFee = 0;
                                        $getConsultant = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id' => $client['created_by']], false);
                                        if($getConsultant) {
                                            $consultant = $getConsultant[0];
                                            if(!empty($consultant['merchant_id'])) {
                                                // Direct consultant
                                                $consultantFee = intval($consultant['fee']);
                                            } else {
                                                // Sub-consultant, get main consultant
                                                $getMainConsultant = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id' => $consultant['refferal_code']], false);
                                                if($getMainConsultant) {
                                                    $consultantFee = intval($getMainConsultant[0]['fee']);
                                                }
                                            }
                                        }
                                        
                                        // Calculate total discount (insurance discount + consultant fee)
                                        $totalDiscount = $insuranceMatch['discount'] + $consultantFee;
                                        $discountRate = $totalDiscount . '%';
                                        $insuranceAmount = number_format($issuedInsurance['price'] * (1 - $totalDiscount/100), 0, ',', '.') . ' TL';
                                    }
                                }
                            }
                        }
                        
                        echo '<div class="new-table">
                        <div class="table-list" style="margin-top: 0; padding-bottom: 5px;">
                            
                            <div class="table-item" style="width: 180px;">
                                '.$client['name'].' '.$client['surname'].'  
                            </div>
                            <div class="table-item" style="width: 170px;">
                                '.date('d.m.Y', strtotime($client['creation_date'])).'
                            </div>
                            <div class="table-item" style="width: 170px;">
                                '.mb_substr($companyName, 0, 12, 'UTF-8').'
                            </div>

                            <div class="rotated-item">
                                <div class="rotated-item-div list-item">
                                    <img onclick="window.open(\'/cdn/result_files/'.$client['result_file'].'\', \'_blank\', \'width=600,height=400\')" width="50" height="50" src="https://img.icons8.com/ios-filled/50/search-more.png" alt="search-more">
                                </div>
                                <div class="rotated-item-div list-item">
                                    <img onclick="window.open(\'/cdn/appointments/'.$client['appointment_pdf'].'\', \'_blank\', \'width=600,height=400\')" width="50" height="50" src="https://img.icons8.com/material-sharp/24/stack-of-photos.png"
                                        alt="stack-of-photos">
                                </div>
                                <div class="rotated-item-div list-item">
                                    <img onclick="window.open(\'/cdn/passport/'.$client['passport_image'].'\', \'_blank\', \'width=600,height=400\')" width="50" height="50" src="https://img.icons8.com/material-sharp/24/stack-of-photos.png"
                                        alt="stack-of-photos">
                                </div>
                                <div class="rotated-item-div list-item">
                                    <img onclick="window.open(\'/cdn/policies/'.$client['insurance_policy'].'\', \'_blank\', \'width=600,height=400\')" width="50" height="50" src="https://img.icons8.com/material-sharp/24/stack-of-photos.png"
                                        alt="stack-of-photos">
                                </div>
                               
                                
                            </div>
                           
                            <div class="table-item" style="width: 160px;">
                                '.$policyCompanyName.'
                            </div>
                            <div class="table-item" style="width: 130px;">
                                '.$policyPrice.'
                            </div>
                            <div class="table-item" style="width: 130px;">
                                '.$discountRate.'
                            </div>
                            <div class="table-item" style="width: 130px;">
                                '.$insuranceAmount.'
                            </div>

                            <div class="rotated-item-div list-item" style="font-size: 13px;">
                                <img width="50" height="50" src="https://img.icons8.com/ios/100/instagram-check-mark.png"
                                    alt="identification-documents">
                            </div>
                        </div>
            
                    </div>';
                    }
                } else {
                    echo '<div class="new-table">
                    <div class="table-list" style="margin-top: 0; padding-bottom: 5px;">
                        <div class="table-item" style="width: 100%; text-align: center; padding: 20px;">
                            Red listesinde kayıt bulunamadı.
                        </div>
                    </div>
                </div>';
                }
                ?>
                

               
                
                
            </div>
        </form>

        

        
        <div class="table-buttons-container">
            
            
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
</script>



</html>

