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
    <title>Sigorta Firma Listesi (Admin) - ikamethizmetleri.com</title>
    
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
    <div class="container-table" style="max-width: 70vw;">
        <div class="header-nav-container" > 
            <div class="title-box-l">
                <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list">
                Sigorta Firma Listesi
            </div>
            <div class="title-box-l" >
                <?php echo date('d.m.Y'); ?>
            </div>
           
        </div>

    <div class="container-text-shadow" style="margin: auto;">
        <div class="new-table" style="padding-right: 10px;">
            <div class="table-list" style="margin-top: 55px; padding-bottom: 20px;">
                <div class="table-item" style="width: 200px;">
                    Firma İsmi
                </div>
    
                <div class="table-item" style="width: 150px;">
                    Yetkili Kişi
                </div>
    
                <div class="table-item" style="width: 170px;">
                    Telefon Numarası
                </div>

                <div class="table-item" style="width: 150px;">
                    Şifre
                </div>
                <div class="table-item" style="width: 150px;">
                    Poliçe Sayısı
                </div>
                <div class="table-item" style="width: 120px;">
                    Bakiyesi
                </div>
                <div class="table-item" style="width: 120px; visibility: hidden;">
                    Ödeme Yap
                </div>
                <div class="table-item" style="width: 80px; visibility: hidden;">
                    Kaydet
                </div>     
                <div class="table-item" style="width: 80px; visibility: hidden;">
                    Detay
                </div>           
                <div class="table-item" style="width: 50px; visibility: hidden;">
                    Sil
                </div>
    
            </div>
    
        </div>
        <form action="#">
            <div class="table-container-fluid">
    
    
                <?php
                $users = StaticFunctions::dbQuery("SELECT * FROM users WHERE type=2 AND merchant_id IS NOT NULL", [], false);
                if(!$users || empty($users)) {
                    echo '<div style="text-align: center; margin-top: 25px; padding-bottom: 20px;">
                            Kayıtlı Sigorta Firması Bulunamadı
                        </div>';
                } else {
                    foreach ($users as $user) {
                        $balance = json_decode($user['balance'], true);
                        echo '<div class="new-table">
                            <div class="list-table">
                                <div class="table-list" style="padding-right: 6px;">
                                    <input name="company_name_'.$user['id'].'" class="table-item" style="width: 200px; font-size: 16px;" value="'.$user['company_name'].'">
                                    
                                    <input name="name_surname_'.$user['id'].'" class="table-item" style="width: 150px; font-size: 16px;" value="'.$user['name_surname'].'">
                                    
                                    <input name="phone_'.$user['id'].'" class="table-item" style="width: 170px; font-size: 16px;" value="'.$user['phone'].'">
                                    
                                    <input name="password_'.$user['id'].'" class="table-item" style="width: 150px; font-size: 16px;" value="" placeholder="D. için giriniz..">
                                    <div class="table-item" style="width: 150px;">
                                        352
                                    </div>
                                    <div class="table-item" style="width: 120px;" title="Ana Bakiye: '.$balance['reel'].' Blokeli Bakiye: '.$balance['blocked'].'">
                                        '.($balance === null ? '---' : $balance['reel']).'
                                    </div>
                                    <div class="table-item" style="width: 120px; cursor: pointer;" onclick="window.location.href=\'/merchant/admin/s-odeme-bildirim-formu.php?id='.$user['id'].'\'">
                                        Ödeme Yap
                                    </div>
                                    <div class="table-item" style="width: 80px; cursor: pointer;" onclick="updateUser('.$user['id'].')">
                                        Kaydet
                                    </div>
                                    <div class="table-item" style="width: 80px; cursor: pointer;">
                                        Detay
                                    </div>
                                    <div class="table-item" style="width: 50px; cursor: pointer;" onclick="deleteUser('.$user['id'].')">
                                        Sil
                                    </div>
                                </div>
                            </div>    
                        </div>';
                    }
                } 
               ?>
            </div>
            <div class="table-buttons-container">
    
                <a href="/merchant/admin/sigorta-firma-yetkili-olustur.php" class="table-button">
                    Yetkili Ekle
                </a>
    
                <div class="table-button" onclick="window.location.href='/merchant/admin'">
                    Ana Sayfa
                </div>
    
    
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

    function updateUser(id) {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'update_user_sigorta',
                id: id,
                company_name: $('input[name=company_name_'+id+']').val(),
                name_surname: $('input[name=name_surname_'+id+']').val(),
                phone: $('input[name=phone_'+id+']').val(),
                fee: $('input[name=fee_'+id+']').val(),
                password: $('input[name=password_'+id+']').val(),
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                    setTimeout(function() {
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

    function deleteUser(id) {
        if(confirm('Sigorta firmasını silmek istediğinize emin misiniz?')) {
            $.ajax({
                url: 'api/v1.php',
                type: 'POST',
                data: {
                    action: 'delete_user_sigorta',
                    id: id
                },
                success: function(response) {
                    if(response.status == 'success') {
                        toastr.success(response.message);
                        setTimeout(function() {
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
</script>



</html>

