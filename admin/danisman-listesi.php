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
    <title>Danışman Listesi (Admin) - ikamethizmetleri.com</title>
    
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
    <div class="container-table" style="max-width: 74vw;">
        <div class="header-nav-container" > 
            <div class="title-box-l">
                <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list">
                Danışman Listesi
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
    
                <div class="table-item" style="width: 60px;">
                    Oranı
                </div>
    
                <div class="table-item" style="width: 150px;">
                    Şifre
                </div>
                <div class="table-item" style="width: 300px;">
                    E-Posta Adresi
                </div>
                <div class="table-item" style="width: 120px;">
                    Bakiyesi
                </div>
                <div class="table-item" style="width: 80px; visibility: hidden">
                    Sabitler
                </div>
                <div class="table-item" style="width: 80px; visibility: hidden">
                    Kaydet
                </div>
                <div class="table-item" style="width: 50px; visibility: hidden">
                    Sil
                </div>
    
            </div>
    
        </div>
        <form action="#">
            <div class="table-container-fluid">
    
    
                <?php
                $users = StaticFunctions::dbQuery("SELECT * FROM users WHERE type=1", [], false);
                if(!$users || empty($users)) {
                    echo '<div style="text-align: center; margin-top: 25px; padding-bottom: 20px;">
                            Kayıtlı Danışman Bulunamadı
                        </div>';
                } else {
                    foreach ($users as $user) {
                        $balance = json_decode($user['balance'], true);
                        $passwordDecrypted = StaticFunctions::decryptPassword($user['password']);
                        echo '<div class="new-table">
                            <div class="list-table">
                                <div class="table-list" style="padding-right: 6px;">
                                    <input name="company_name_'.$user['id'].'" class="table-item" style="width: 200px; font-size: 16px;" value="'.$user['company_name'].'">
                                    
                                    <input name="name_surname_'.$user['id'].'" class="table-item" style="width: 150px; font-size: 16px;" value="'.$user['name_surname'].'">
                                    
                                    <input name="phone_'.$user['id'].'" class="table-item" style="width: 170px; font-size: 16px;" value="'.$user['phone'].'">

                                    <input name="fee_'.$user['id'].'" class="table-item" style="width: 60px; font-size: 16px;" value="'.$user['fee'].'">
                                    
                                    <input name="password_'.$user['id'].'" class="table-item" style="width: 150px; font-size: 16px;" value="'.$passwordDecrypted.'" placeholder="D. için giriniz..">
                                    <div class="table-item" style="width: 300px;">
                                        '.$user['email'].'
                                    </div>
                                    <div class="table-item" style="width: 120px;" title="Ana Bakiye: '.$balance['reel'].' Blokeli Bakiye: '.$balance['blocked'].'">
                                        '.($balance === null ? '---' : $balance['reel']).'
                                    </div>
                                    <div class="table-item" style="width: 80px;" onclick="openConstantsModal('.$user['id'].')">
                                        Sabitler
                                    </div>
                                    <div class="table-item" style="width: 80px;" onclick="updateUser('.$user['id'].')">
                                        Kaydet
                                    </div>
                                    <div class="table-item" style="width: 50px;" onclick="deleteUser('.$user['id'].')">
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
    
                <a href="/merchant/admin/danisman-yetkili-olustur.php" class="table-button">
                    Yetkili Ekle
                </a>
    
                <div class="table-button" onclick="window.location.href='/merchant/admin'">
                    Ana Sayfa
                </div>
    
    
            </div>
        </form>
    </div>

       
    </div>

    <!-- Constants Modal -->
    <div id="constantsModal" class="modal-overlay" style="display: none; height: 100vh;">
        <div class="modal-content" style="width: 600px; max-width: 90vw;">
            <div class="modal-header">
                <h3>Danışman Sabitleri</h3>
                <span class="close-modalbox" onclick="closeConstantsModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="container-text-shadow" style="width: 100%; margin: auto;">
                    <div class="table-container-fluid" style="max-height: unset;">
                        <div>
                            <div class="list-table">
                                <div class="table-list">
                                    <div class="table-item" style="width: 400px; text-align: left;">
                                        Randevu Pdf Ekleme Aşım Süresi (Dk)
                                    </div>
                                    <input id="appointment_deadline" name="appointment_deadline" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="0">
                                </div>
                            </div>
                            <div class="list-table">
                                <div class="table-list">
                                    <div class="table-item" style="width: 400px; text-align: left;">
                                        Randevu Pdf Depozit Ücreti
                                    </div>
                                    <input id="appointment_pdf_deposit" name="appointment_pdf_deposit" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="0">
                                </div>
                            </div>
                            <div class="list-table">
                                <div class="table-list">
                                    <div class="table-item" style="width: 400px; text-align: left;">
                                        Benim için Randevu Al Hizmeti Ücreti
                                    </div>
                                    <input id="appointment_pricing" name="appointment_pricing" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="0">
                                </div>
                            </div>
                            <div class="list-table">
                                <div class="table-list">
                                    <div class="table-item" style="width: 400px; text-align: left;">
                                        İade Oranı (%)
                                    </div>
                                    <input id="refund_rate" name="refund_rate" class="table-item" style="width: 100px; text-align: left; font-size: 16px; margin-left: 5px;" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="table-buttons-container">
                    <div class="table-button" onclick="saveConstants()">
                        Kaydet
                    </div>
                    <div class="table-button" onclick="closeConstantsModal()">
                        Kapat
                    </div>
                </div>
            </div>
        </div>
    </div>

    

   
<style>
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background: #fff7dc;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #eee;
    border-radius: 8px 8px 0 0;
}

.modal-header h3 {
    margin: 0;
    color: #333;
    font-weight: 600;
}

.close-modalbox {
    font-size: 24px;
    cursor: pointer;
    color: #999;
    font-weight: bold;
}

.close-modalbox:hover {
    color: #333;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 20px;
    border-top: 1px solid #eee;
    border-radius: 0 0 8px 8px;
}

.square-team-squads .list-table {
    margin-bottom: 10px;
}

.square-team-squads .table-list {
    display: flex;
    align-items: center;
    padding: 10px;
}

.square-team-squads .table-item {
    padding: 8px;
    border: none;
    background: transparent;
}

.square-team-squads input.table-item {
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 8px 12px;
}

.square-team-squads input.table-item:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
}
</style>

    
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

    let currentUserId = null;

    function openConstantsModal(userId) {
        currentUserId = userId;
        
        // Kullanıcının constants verilerini getir
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'get_user_constants',
                user_id: userId
            },
            success: function(response) {
                if(response.status == 'success') {
                    const constants = response.constants;
                    $('#appointment_deadline').val(constants.appointment_deadline || 0);
                    $('#appointment_pdf_deposit').val(constants.appointment_pdf_deposit || 0);
                    $('#appointment_pricing').val(constants.appointment_pricing || 0);
                    $('#refund_rate').val(constants.refund_rate || 0);
                } else {
                    // Varsayılan değerler
                    $('#appointment_deadline').val(0);
                    $('#appointment_pdf_deposit').val(0);
                    $('#appointment_pricing').val(0);
                    $('#refund_rate').val(0);
                }
                $('#constantsModal').show();
            },
            error: function() {
                // Hata durumunda varsayılan değerler
                $('#appointment_deadline').val(0);
                $('#appointment_pdf_deposit').val(0);
                $('#appointment_pricing').val(0);
                $('#refund_rate').val(0);
                $('#constantsModal').show();
            }
        });
    }

    function closeConstantsModal() {
        $('#constantsModal').hide();
        currentUserId = null;
    }

    function saveConstants() {
        if (!currentUserId) {
            toastr.error('Kullanıcı ID bulunamadı.');
            return;
        }

        const constants = {
            appointment_deadline: parseInt($('#appointment_deadline').val()) || 0,
            appointment_pdf_deposit: parseInt($('#appointment_pdf_deposit').val()) || 0,
            appointment_pricing: parseInt($('#appointment_pricing').val()) || 0,
            refund_rate: parseInt($('#refund_rate').val()) || 0
        };

        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'update_user_constants',
                user_id: currentUserId,
                constants: JSON.stringify(constants)
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                    closeConstantsModal();
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Bir hata oluştu.');
            }
        });
    }

    function updateUser(id) {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'update_user_danisman',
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
        if(confirm('Danışmanı silmek istediğinize emin misiniz?')) {
            $.ajax({
                url: 'api/v1.php',
                type: 'POST',
                data: {
                    action: 'delete_user_danisman',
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

