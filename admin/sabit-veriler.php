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

$data_ic_rate = StaticFunctions::dbQuery("SELECT * FROM settings WHERE master = 'ic_rate'", [], false)[0]['value'];
$data_service_fee = StaticFunctions::dbQuery("SELECT * FROM settings WHERE master = 'service_fee'", [], false)[0]['value'];
$data_card_fee = StaticFunctions::dbQuery("SELECT * FROM settings WHERE master = 'card_fee'", [], false)[0]['value'];
$data_reg_sort = StaticFunctions::dbQuery("SELECT * FROM settings WHERE master = 'reg_sort'", [], false)[0]['value'];
$data_appointment_deadline = StaticFunctions::dbQuery("SELECT * FROM settings WHERE master = 'appointment_deadline'", [], false)[0]['value'];
$data_appointment_pricing = StaticFunctions::dbQuery("SELECT * FROM settings WHERE master = 'appointment_pricing'", [], false)[0]['value'];
$data_appointment_pdf_deposit = StaticFunctions::dbQuery("SELECT * FROM settings WHERE master = 'appointment_pdf_deposit'", [], false)[0]['value'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sabit Veriler (Admin) - ikamethizmetleri.com</title>
    
    <link rel="stylesheet" href="../responsive.css">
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
            <div class="header-list" style="width: 390px;">
                Sabit Veriler
            </div>
        
            <div class="title-box-l">
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>
    </div>
    <div class="container-bank-details">
        
  
       <div class="container-text-shadow" style="width: 500px; margin: auto; margin-top: 25px;">
        
    
            <div class="table-container-fluid" style="max-height: unset;">
                <div class="square-team-squads">
                    <div class="list-table">
                        <div class="table-list">
                            <div class="table-item" style="width: 400px; text-align: left;">
                                Açılış Sigorta Komisyon Oranı
                            </div>
                            <input name="ic_rate" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="<?php echo $data_ic_rate; ?>">
                            
                    
                    
                        </div>
                    </div>
                    <div class="list-table">
                        <div class="table-list">
                            <div class="table-item" style="width: 400px; text-align: left; ">
                                Randevu Alma ve Danışmanlık Hizmeti Ücreti
                            </div>
                            <input name="service_fee" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="<?php echo $data_service_fee; ?>">
                    
                    
                        </div>
                    </div>
                    <div class="list-table">
                        <div class="table-list">
                            <div class="table-item" style="width: 400px; text-align: left;">
                                Kart Ücreti
                            </div>
                            <input name="card_fee" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="<?php echo $data_card_fee; ?>">
                    
                    
                        </div>
                    </div>
                    <div class="list-table">
                        <div class="table-list">
                            <div class="table-item" style="width: 400px; text-align: left;">
                                Müşteri Kayıt Sırası
                            </div>
                            <input name="reg_sort" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="<?php echo $data_reg_sort; ?>">
                    
                    
                        </div>
                    </div>

                    <div class="list-table">
                        <div class="table-list">
                            <div class="table-item" style="width: 400px; text-align: left;">
                                Randevu Pdf Ekleme Aşım Süresi  (Dk)
                            </div>
                            <input name="appointment_deadline" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="<?php echo $data_appointment_deadline; ?>">
                    
                    
                        </div>
                    </div>

                    <div class="list-table">
                        <div class="table-list">
                            <div class="table-item" style="width: 400px; text-align: left;">
                                Randevu Pdf Depozit Ücreti
                            </div>
                            <input name="appointment_pdf_deposit" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="<?php echo $data_appointment_pdf_deposit; ?>">
                    
                    
                        </div>
                    </div>

                    <div class="list-table">
                        <div class="table-list">
                            <div class="table-item" style="width: 400px; text-align: left;">
                                Benim için Randevu Al Hizmeti Ücreti
                            </div>
                            <input name="appointment_pricing" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="<?php echo $data_appointment_pricing; ?>">
                    
                    
                        </div>
                    </div>
                </div>
                <div style="margin-top: 25px;" class="square-team-squads">
                    <div class="table-list">
                        <div class="table-item" style="width: 400px; text-align: left;">
                            Sigorta Hesaplamada Standart Olarak
                        </div>
                        
                        <select style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" name="default_ic_company" id="default_ic_company">
                        <?php 
                            $getCurrentDefaultIcCompany = StaticFunctions::dbQuery("SELECT * FROM settings WHERE master = 'default_ic_company'", [], false);
                            $getInsuranceMatchList = StaticFunctions::dbQuery("SELECT DISTINCT insurance_id FROM insurance_match", [], true);
                            foreach ($getInsuranceMatchList as $key => $value) {
                                $getInsuranceCompanyName = StaticFunctions::dbQuery("SELECT * FROM insurance_companies WHERE id = ?", [$value['insurance_id']], true);
                                echo "<option ".($getCurrentDefaultIcCompany[0]['value'] == $getInsuranceCompanyName[0]['id'] ? "selected" : "")." value='".$getInsuranceCompanyName[0]['id']."'>".$getInsuranceCompanyName[0]['company_name']."</option>";
                            }
                        ?>
                        </select>
                    
                    
                    </div>
                </div>
            </div>
           
        
<div class="table-buttons-container">

    <div onclick="updateTable()" class="table-button">
        Kaydet
    </div>
    <div onclick="window.location.href = '/merchant/admin/'" class="table-button">
        Ana Sayfa
    </div>


</div>
       </div>
    </div>

   

<script>
    function updateTable() {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'update_settings_master',
                ic_rate: $('input[name=ic_rate]').val(),
                service_fee: $('input[name=service_fee]').val(),
                card_fee: $('input[name=card_fee]').val(),
                reg_sort: $('input[name=reg_sort]').val(),
                default_ic_company: $('select[name=default_ic_company]').val(),
                appointment_deadline: $('input[name=appointment_deadline]').val(),
                appointment_pricing: $('input[name=appointment_pricing]').val(),
                appointment_pdf_deposit: $('input[name=appointment_pdf_deposit]').val(),
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(response) {
                toastr.error('Bilinmeyen bir hata oluştu.');
            }
        });
        }
</script>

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
