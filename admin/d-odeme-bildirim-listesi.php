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

    

<?php require_once 'header.php'; ?>
    
    <div class="container-table" >
        <div class="header-nav-container">
            <div class="title-box-l">
                 <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list" style="width: 390px;">
                <a>Onay Bekleyen Ödeme Listesi</a>
            </div>
            <div class="title-box-l" >
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>
        </div>

            <div class="container-text-shadow" style="width: 70vw;margin: auto">
                <div class="new-table" style="padding-right: 5px;">
                    <div class="table-list" style="margin-top: 55px; padding-bottom: 20px;">
                        <div class="table-item" style="width: 180px;">
                            Firma İsmi
                        </div>
                
                        <div class="table-item" style="width: 130px;">
                            Ödeme Tarihi
                        </div>
                
                        <div class="table-item" style="width: 180px;">
                            Banka
                        </div>

                        <div class="table-item" style="width: 300px;">
                            IBAN
                        </div>
                        <div class="table-item" style="width: 130px;">
                            Geçen Süre
                        </div>
                
                        <div class="table-item" style="width: 100px;">
                            Tutar
                        </div>

                        <div class="table-item" style="width: 300px;">
                            İŞLEMLER
                        </div>
                
                    </div>
                
                </div>
                <form action="#">
                    <div class="table-container-fluid">
                
                
                        <?php 
                        $getPendingPayments = StaticFunctions::dbQuery("SELECT * FROM payments WHERE status = 0",[],false);
                        foreach($getPendingPayments as $index => $payment) {
                            $bankInfo = StaticFunctions::dbQuery("SELECT * FROM bank_accounts WHERE id = ?",[$payment['account']],false);
                            $staffInfo = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = ?",[$payment['owner']],false);
                            $creationDate = strtotime($payment['creation_date']);
                            $now = time();
                            $diff = $now - $creationDate;
                            $minutes = floor($diff / 60);
                            $seconds = $diff % 60;
                            echo '<div class="new-table">
                            <div class="list-table">
                                <div class="table-list">
                                    <div class="table-item" style="width: 180px;">
                                        '.substr($user['company_name'], 0, 15).(strlen($user['company_name']) > 15 ? '...' : '').'
                                    </div>
                                    
                                    <div class="table-item" style="width: 130px;">
                                        '.date('d.m.Y', strtotime($payment['creation_date'])).'
                                    </div>
                                    
                                    <div class="table-item" style="width: 180px;">
                                        '.$bankInfo[0]['bank_name'].'
                                    </div>
                                    
                                    <div class="table-item" style="width: 300px;">
                                        '.$bankInfo[0]['iban'].'
                                    </div>
                                    <div class="table-item" style="width: 130px;">
                                        <span id="time-counter-'.$index.'" data-creation-date="'.$payment['creation_date'].'">'.$minutes.' dk '.$seconds.' sn</span>
                                    </div>
                                    
                                    <div class="table-item" style="width: 100px;">
                                        '.$payment['amount'].' TL
                                    </div>

                                    <div onclick="updatePaymentStatus('.$payment['id'].', 1)" class="table-item" style="width: 150px; cursor: pointer;">
                                        ONAYLA
                                    </div>
                                    <div onclick="updatePaymentStatus('.$payment['id'].', 2)" class="table-item" style="width: 150px; cursor: pointer;">
                                        REDDET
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

<script>
// Canlı süre güncelleme fonksiyonu
function updateTimeCounters() {
    const timeCounters = document.querySelectorAll('[id^="time-counter-"]');
    
    timeCounters.forEach(counter => {
        const creationDate = new Date(counter.getAttribute('data-creation-date'));
        const now = new Date();
        const diff = Math.floor((now - creationDate) / 1000); // saniye cinsinden fark
        
        const minutes = Math.floor(diff / 60);
        const seconds = diff % 60;
        
        counter.textContent = `${minutes} dk ${seconds} sn`;
    });
}

// Her saniye süreleri güncelle
setInterval(updateTimeCounters, 1000);

// Sayfa yüklendiğinde ilk güncellemeyi yap
    document.addEventListener('DOMContentLoaded', updateTimeCounters);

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
</script>


<script>


// Update payment status function
function updatePaymentStatus(paymentId, status) {
    const statusText = status === 1 ? 'onaylanıyor' : 'reddediliyor';
    const actionText = status === 1 ? 'Onaylama' : 'Reddetme';
    
    // Show loading toast
    toastr.warning('İşlem Devam Ediyor', `Ödeme ${statusText}...`);
    
    // Create form data
    const formData = new FormData();
    formData.append('action', 'updatePaymentStatus');
    formData.append('payment_id', paymentId);
    formData.append('status', status);
    
    // Send request
    fetch('/api/v1.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            toastr.success(data.message);
            // Reload page after 1 second
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            toastr.error(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        toastr.error(`${actionText} sırasında bir hata oluştu.`);
    });
}
</script>

</html>
