<?php 
require_once '../../inc/class.functions.php'; 
$user = StaticFunctions::getUserCredentials();
if(!$user) {
    header('Location: /');
    echo "<script>window.close();</script>";
} else {
    if($user['type'] == '2') {
        header('Location: /merchant/sigortaci');
    } else {
        if($user['type'] != '1' && $user['type'] != '4') {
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
    <title>Randevu Personeli Yetkilendirme - ikamethizmetleri.com</title>
    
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
    <div class="container-table" style="max-width: 1450px;">
    <div class="header-nav-container">
        <div class="title-box-l">
            <?php echo $user['name_surname']; ?>
        </div>
        <div class="header-list">
            Randevu Personeli Yetkilendirme
        </div>
    </div>

        <div class="new-table" style="padding-right: 5px; ">
            <div class="table-list" style="margin-top: 150px; padding-bottom: 5px;">
                <div class="table-item" style="width: 200px;">
                    Adı Soyadı
                </div>
               
                <div class="wideomancho" style="width: 400px; display: flex;">
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 200px; top: -99px; height: 40px">
                                Müşteri Kayıt
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 200px; top: -99px; height: 40px">
                                Müşteri Listesi
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 200px; top: -99px; height: 40px">
                                Müşteri Arama
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 200px; top: -99px; height: 40px">
                                Randevu Alma
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 200px; top: -99px; height: 40px">
                                Randevu PDF Ekle
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 200px; top: -99px; height: 40px">
                                Randevu Günü Ekle
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 200px; top: -99px; height: 40px">
                                Dosya Teslim
                            </div>
                        </div>
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text" style="width: 200px; top: -99px; height: 40px">
                                İkamet Hesap. Robotu
                            </div>
                        </div>
                    </div>
               
                </div>
        
                <div class="table-item" style="width: 160px;">
                    Telefon Numarası
                </div>
                <div class="table-item" style="width: 160px;">
                    Kullanılan Şifresi
                </div>
                <div class="table-item" style="width: 140px;">
                    Başlama Tarihi
                </div>
                <div class="table-item" style="width: 140px;">
                    Bitiş Tarihi
                </div>
                
                <div class="table-item" style="width: 80px; visibility: hidden;">
                    Kaydet 
                </div>
                <div class="table-item" style="width: 80px; visibility: hidden;">
                    Engelle
                </div>
                <div class="table-item" style="width: 50px; visibility: hidden;">
                    Sil
                </div>
                
                
            </div>
        
        </div>
        <form action="#">
            <div class="table-container-fluid" style="height: 440px;">

                <?php 
                $userPersonel = StaticFunctions::dbQuery("SELECT * FROM users WHERE cat = 2 AND status != 2", [], true);
                if(empty($userPersonel) || $userPersonel == null) {
                    echo '<div style="text-align: center; margin-top: 10px; padding-bottom: 20px;">
                            Kayıtlı Personel Bulunamadı
                        </div>';
                }
                foreach($userPersonel as $personel) {
                    $userPermissions = json_decode($personel['permissions'], true);
                    if(!is_array($userPermissions)) {
                        $userPermissions = [];
                    }
                    echo '<div class="new-table">
                    <div class="table-list" style="margin-top: 0; padding-bottom: 5px;">
                        <div class="table-item" style="width: 200px;">
                            '.$personel['name_surname'].'
                        </div>
                        
                        <div class="rotated-item">
                            
            
                            <div class="rotated-item-div list-item">
                                <img onclick="preSavePermissions('.$personel['id'].', \'musteri_kayit\')" width="48" height="48" src="https://img.icons8.com/deco-'.(in_array('musteri_kayit', $userPermissions) ? 'glyph' : 'color').'/48/40C057/power-off-button.png" alt="power-off-button"/>
                            </div>
                            <div class="rotated-item-div list-item">
                                <img onclick="preSavePermissions('.$personel['id'].', \'musteri_listesi\')" width="48" height="48" src="https://img.icons8.com/deco-'.(in_array('musteri_listesi', $userPermissions) ? 'glyph' : 'color').'/48/40C057/power-off-button.png" alt="power-off-button"/>
                            </div>
                            <div class="rotated-item-div list-item">
                                <img onclick="preSavePermissions('.$personel['id'].', \'musteri_arama\')" width="48" height="48" src="https://img.icons8.com/deco-'.(in_array('musteri_arama', $userPermissions) ? 'glyph' : 'color').'/48/40C057/power-off-button.png" alt="power-off-button"/>
                            </div>
                            <div class="rotated-item-div list-item">
                                <img onclick="preSavePermissions('.$personel['id'].', \'randevu_alma\')" width="48" height="48" src="https://img.icons8.com/deco-'.(in_array('randevu_alma', $userPermissions) ? 'glyph' : 'color').'/48/40C057/power-off-button.png" alt="power-off-button"/>
                            </div>
                            <div class="rotated-item-div list-item">
                                <img onclick="preSavePermissions('.$personel['id'].', \'randevu_pdf_ekle\')" width="48" height="48" src="https://img.icons8.com/deco-'.(in_array('randevu_pdf_ekle', $userPermissions) ? 'glyph' : 'color').'/48/40C057/power-off-button.png" alt="power-off-button"/>
                            </div>
                            <div class="rotated-item-div list-item">
                                <img onclick="preSavePermissions('.$personel['id'].', \'randevu_gunu_ekle\')" width="48" height="48" src="https://img.icons8.com/deco-'.(in_array('randevu_gunu_ekle', $userPermissions) ? 'glyph' : 'color').'/48/40C057/power-off-button.png" alt="power-off-button"/>
                            </div>
                            <div class="rotated-item-div list-item">
                                <img onclick="preSavePermissions('.$personel['id'].', \'dosya_teslim\')" width="48" height="48" src="https://img.icons8.com/deco-'.(in_array('dosya_teslim', $userPermissions) ? 'glyph' : 'color').'/48/40C057/power-off-button.png" alt="power-off-button"/>
                            </div>
                            <div class="rotated-item-div list-item">
                                <img onclick="preSavePermissions('.$personel['id'].', \'ikamet_hesap_robotu\')" width="48" height="48" src="https://img.icons8.com/deco-'.(in_array('ikamet_hesap_robotu', $userPermissions) ? 'glyph' : 'color').'/48/40C057/power-off-button.png" alt="power-off-button"/>
                            </div>
                            
                        </div>
        
                        <div class="table-item" style="width: 160px;">
                             '.$personel['phone'].'
                        </div>
                        <div class="table-item" style="width: 160px;">
                            '.StaticFunctions::decryptPassword($personel['password']).'
                        </div>
                        <div class="table-item" style="width: 140px;">
                            '.date('d.m.Y', strtotime($personel['creation_date'])).'
                        </div>                       
                        <div class="table-item" style="width: 140px;">
                            00.00.0000
                        </div>
                        <div onclick="savePermissions('.$personel['id'].')" class="table-item" style="width: 80px; cursor: pointer;">
                            Kaydet
                        </div>
                        <div onclick="blockUser('.$personel['id'].')" class="table-item" style="width: 80px; cursor: pointer;">
                            Engelle
                        </div>
                        <div onclick="deleteUser('.$personel['id'].')" class="table-item" style="width: 50px; cursor: pointer;">
                            Sil
                        </div>
                        
                        
                    </div>        
                </div>';
                }
                
                ?>
                
               
               
                
                
                
            </div>
        </form>

        <script>
            document.querySelectorAll('.rotated-item-div').forEach(item => {
                item.addEventListener('click', function () {
                    const img = this.querySelector('img');
                    const currentSrc = img.src;

                    if (currentSrc.includes('deco-color')) {
                        img.src = currentSrc.replace('deco-color', 'deco-glyph');
                    } else if (currentSrc.includes('deco-glyph')) {
                        img.src = currentSrc.replace('deco-glyph', 'deco-color');
                    }
                });
            });

        </script>

        
        <div class="table-buttons-container">
            
            <div class="table-button">
                <img width="25" height="25" src="https://img.icons8.com/material-outlined/50/whatsapp.png" alt="whatsapp" />
                WhatsApp'a Bağlan
            </div>
            <div class="table-button" onclick="window.location.href = '/merchant/danisman/';">
                Ana Sayfa
            </div>
        
        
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

    var userPermissions = {};

    <?php 
    //user permissions var as array
    foreach($userPersonel as $personel) {
        if(!empty($personel['permissions'])) {
            echo 'userPermissions["'.$personel['id'].'_perms"] = '.$personel['permissions'].';';
        } else {
            echo 'userPermissions["'.$personel['id'].'_perms"] = [];';
        }
    }
    
    ?>


    function preSavePermissions(id, permission) {
        if(userPermissions[id + '_perms'].includes(permission)) {
            userPermissions[id + '_perms'] = userPermissions[id + '_perms'].filter(p => p !== permission);
        } else {
            userPermissions[id + '_perms'].push(permission);
        }
    }

    function savePermissions(id) {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'update_user_permissions_admin',
                id: id,
                permissions: JSON.stringify(userPermissions[id + '_perms'])
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(response) {
                toastr.error(response.message);
            }
        });
    }

    function blockUser(id) {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'block_user_admin',
                id: parseInt(id)
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(response) {
                toastr.error(response.message);
            }
        });
    }

    function deleteUser(id) {
        if(confirm('Bu personeli silmek istediğinize emin misiniz?')) {
            $.ajax({
                url: 'api/v1.php',
                type: 'POST',
                data: {
                    action: 'delete_user_admin',
                    id: parseInt(id)
                },
                success: function(response) {
                    if(response.status == 'success') {
                        toastr.success(response.message);
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(response) {
                    toastr.error(response.message);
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

