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
    <title>Poliçe & Sigorta Eşleştirme</title> 
    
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
                Ülke Tanımlama
            </div>
        
            <div class="title-box-l">
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>
    </div>
    <div class="container-bank-details">
        
        <div class="form-bank">


            Ülke Giriniz <input type="text" name="country_name">
            
            <div class="table-buttons-container">
        
                <div onclick="addCountry()" class="table-button">
                    Kaydet
                </div>
                <div onclick="window.location.href='/merchant/admin/'" class="table-button">
                    Ana Sayfa
                </div>
        
        
            </div>
        </div>
       <div class="container-text-shadow" style="width: 640px;">
        <div class="new-table" style="padding-right: 10px;">
            <div class="table-list" style="margin-top: 25px; padding-bottom: 20px;">
                <div class="table-item" style="width: 500px;">
                <div class="table-item">Ad Soyad</div>
        <div class="table-item col-date head-date">B. Tarihi</div>
                    Kayıtlı Ülke Listesi
                </div>
                
                
        
            </div>
        
        </div>
        <form action="#">
            <div class="table-container-fluid">
                <?php 
                
                    $countries = StaticFunctions::dbQuery("SELECT * FROM countries",[],false);
                    if(!$countries || empty($countries)) {
                        echo '<div style="text-align: center; margin-top: 25px; padding-bottom: 20px;">
                            Kayıtlı Ülke Bulunamadı
                        </div>';
                    } else {
                        
                        foreach($countries as $country) {
                           
                            echo '<div class="list-table" id="country-row-'.$country['id'].'">
                                <div class="table-list">
                                <div class="table-item">Ad Soyad</div>
        <div class="table-item col-date head-date">B. Tarihi</div>
                                    <div class="table-item" style="width: 400px;" id="country-name-'.$country['id'].'">
                                        '.htmlspecialchars($country['name']).'
                                    </div>
                                    <div class="table-item" style="width: 100px;">
                                        <span style="cursor: pointer;" class="edit-btn" onclick="editCountry('.$country['id'].', \'' . htmlspecialchars(addslashes($country['name'])) . '\')">Düzenle</span>
                                    </div>
                                    <div style="cursor: pointer;" onclick="deleteCountry('.$country['id'].')" class="table-item" style="width: 100px;">
                                        Sil
                                    </div>
                                    
                                   
                                </div>
                                
                            </div>';                    
                        }
                    }
                ?>
            </div>
        
        </form>
       </div>
    </div>

   
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
    function addCountry() {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'add_country',
                country_name: $('input[name=country_name]').val(),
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
    function deleteCountry(id) {
        if(confirm('Ülke silmek istediğinize emin misiniz?')) {
            $.ajax({
                url: 'api/v1.php',
                type: 'POST',
                data: {
                    action: 'delete_country',
                    id: id,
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
    }

    function editCountry(id, name) {
        // Ülke adını input'a çevir
        const nameDiv = document.getElementById('country-name-' + id);
        nameDiv.innerHTML = `<input type="text" id="edit-country-input-${id}" value="${name}" style="width: 90%">`;
        // Düzenle butonunu kaydet butonuna çevir
        const row = document.getElementById('country-row-' + id);
        const editBtn = row.querySelector('.edit-btn');
        editBtn.textContent = 'Kaydet';
        editBtn.onclick = function() { saveCountry(id); };
    }

    function saveCountry(id) {
        const newName = document.getElementById('edit-country-input-' + id).value;
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'update_country',
                id: id,
                country_name: newName,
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
</script>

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
