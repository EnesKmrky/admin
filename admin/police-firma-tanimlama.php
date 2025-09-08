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
    <title>Poliçe Firma Tanımlama (Admin) - ikamethizmetleri.com</title>
    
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
    <div class="container-table" style="max-width: 1200px;">
        <div class="header-nav-container">
            <div class="title-box-l">
                <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list" style="width: 390px;">
                Poliçe Firma Tanımlama
            </div>
        
            <div class="title-box-l">
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>
    </div>
    
    <div class="container-bank-details">
        
        <div class="form-bank">


            Poliçe Firma İsmi Giriniz <input type="text" name="company_name">
            
            <div class="table-buttons-container">
        
                <div onclick="create_policy_compaines()" class="table-button">
                    Kaydet
                </div>
                <div class="table-button" onclick="window.location.href='/merchant/admin/'">
                    Ana Sayfa
                </div>
        
        
            </div>
        </div>
       <div class="container-text-shadow" style="width: 640px;">
        <div class="new-table" style="padding-right: 10px;">
            <div class="table-list" style="margin-top: 25px; padding-bottom: 20px;">
                <div class="table-item" style="width: 500px;">
                    Sigorta Poliçe Firma İsmi Listesi
                </div>
                
                
        
            </div>
        
        </div>
        <form action="#">
            <div class="table-container-fluid">
                
            <?php 
            $policy_companies = StaticFunctions::dbQuery("SELECT * FROM policy_companies", [], false);
            if(!$policy_companies || empty($policy_companies)) {
                echo '<div style="text-align: center; margin-top: 25px; padding-bottom: 20px;">
                        Kayıtlı Poliçe Firma Bulunamadı
                    </div>';
            } else {
                foreach($policy_companies as $policy_company) {
                    echo '<div class="list-table">
                    <div class="table-list" data-id="'.$policy_company['id'].'">
                        <div class="table-item company-name" style="width: 400px;">
                            '.htmlspecialchars($policy_company['name']).'
                        </div>
                        <div class="table-item edit-btn" style="width: 100px; cursor:pointer; color:#007bff;" onclick="edit_policy_company(this, '.$policy_company['id'].', \'' . htmlspecialchars(addslashes($policy_company['name'])) . '\')">Düzenle</div>
                        <div class="table-item" style="width: 50px; cursor:pointer; color:#dc3545;" onclick="delete_policy_company('.$policy_company['id'].')">Sil</div>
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

    function create_policy_compaines() {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'create_policy_compaines',
                company_name: $('input[name=company_name]').val()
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

    function delete_policy_company(id) {
        if(confirm('Poliçe firma silmek istediğinize emin misiniz?')) {
            $.ajax({
                url: 'api/v1.php',
                type: 'POST',
                data: {
                    action: 'delete_policy_company',
                    id: id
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
    
    function edit_policy_company(btn, id, currentName) {
        var row = $(btn).closest('.table-list');
        var nameCell = row.find('.company-name');
        if(row.hasClass('editing')) return;
        row.addClass('editing');
        var input = $('<input type="text" class="edit-input" style="width:90%">').val(currentName);
        nameCell.html(input);
        var editBtn = row.find('.edit-btn');
        editBtn.text('Kaydet');
        editBtn.off('click').on('click', function() {
            var newName = input.val().trim();
            if(!newName) {
                toastr.error('Firma ismi boş olamaz.');
                return;
            }
            $.ajax({
                url: 'api/v1.php',
                type: 'POST',
                data: {
                    action: 'update_policy_company',
                    id: id,
                    company_name: newName
                },
                success: function(response) {
                    if(response.status == 'success') {
                        toastr.success(response.message);
                        setTimeout(() => { window.location.reload(); }, 1000);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    toastr.error('Bir hata oluştu.');
                }
            });
        });
    }
</script>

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
