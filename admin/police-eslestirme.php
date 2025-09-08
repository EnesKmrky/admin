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




<?php require_once 'header.php'; ?>
    <div class="container-table">
        <div class="header-nav-container">
            <div class="title-box-l">
                <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list" style="width: 390px;">
            Poliçe & Sigorta Eşleştirme
            </div>
        
            <div class="title-box-l">
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>
    </div>
    
    <div class="container-bank-details" style="width: 1240px;">
        
        <div class="form-bank" style="width: 410px;display: flex; gap: 10px; flex-direction: column;">


            
            <div class="table-list" style="gap: 5px;">
                
                <select onchange="addInsuranceCompany()" id="selectedInsuranceCompany" class="table-item" style="width: 400px; margin-bottom: 0;">
                    <?php 
                    $getInsuranceCompanies = StaticFunctions::dbQuery("SELECT * FROM insurance_companies", [], true);
                    foreach($getInsuranceCompanies as $insuranceCompany) {
                        echo '<option value="'.$insuranceCompany['id'].','.$insuranceCompany['company_name'].'">'.$insuranceCompany['company_name'].'</option>';
                    }
                    ?>
                </select>
                <div onclick="window.location.href='/merchant/admin/sigorta-firma-tanimlama.php'" class="table-item" style="width: 100px; cursor: pointer;">
                    Ekle
                </div>
            
            </div>
           
            <div class="table-list" style="gap: 5px;">
                
                <select onchange="addPolicyCompany()" id="selectedPolicyCompany" class="table-item" style="width: 400px; margin-bottom: 0;">
                    <?php 
                    $getPolicies = StaticFunctions::dbQuery("SELECT * FROM policy_companies", [], true);
                    foreach($getPolicies as $policy) {
                        echo '<option value="'.$policy['id'].','.$policy['name'].'">'.$policy['name'].'</option>';
                    }
                    ?>
                </select>
                <div onclick="window.location.href='/merchant/admin/police-firma-tanimlama.php'" class="table-item" style="width: 100px; cursor: pointer;">
                    Ekle
                </div>
            
            </div>

            <div class="table-list" style="gap: 5px;">
                
                <input id="discount-percentage" class="table-item" style="width: 400px; margin-bottom: 0;" placeholder="İndirim Yüzdesi" oninput="formatDiscountInput(this)" onfocus="formatDiscountInput(this)" onblur="formatDiscountInput(this)" />
                <div onclick="applyDiscountToAll()" class="table-item" style="width: 100px; cursor: pointer;">
                    Uygula
                </div>
            
            </div>

            <div class="table-list" style="gap: 5px; display: none;">
                <div class="table-item" style="width: 400px; margin-bottom: 0;">
                    Seçilen Sigorta Şirketi
                </div>
                <div class="table-item" style="width: 400px; margin-bottom: 0;">
                    Seçilen Poliçe
                </div>
            </div>

            <div class="table-list" style="gap: 5px; display: none;">
                <div id="selected-insurance-company" class="table-item" style="width: 400px; margin-bottom: 0;">
                    <span style="color:red">SEÇİLMEDİ</span>
                </div>
                <div id="selected-policy" class="table-item" style="width: 400px; margin-bottom: 0;">
                    <span style="color:red">SEÇİLMEDİ</span>
                </div>
            </div>
            
            
        </div>
        <div class="container-text-shadow" style="width:660px; margin: auto;">
            <div class="new-table" style="padding-right: 5px;">
                <div class="table-list" style="margin-top: 25px; padding-bottom: 20px;">
                    <div class="table-item" style="width: 85px;">
                        Yaş
                    </div>
        
                    <div class="table-item" style="width: 85px;">
                         Yaş
                    </div>
        
                    <div class="table-item" style="width: 85px;">
                        İndirim
                    </div>
        
                    <div class="table-item" style="width: 85px;">
                         1.Sene
                    </div>
        
                    <div class="table-item" style="width: 85px;">
                        2.Sene
                    </div>
                    <div class="table-item" style="width: 90px;">
                        G.Toplam
                    </div>
        
                </div>
        
            </div>
            <form id="form-rows-form" action="#">
                <div class="table-container-fluid" style="height: auto;">
        
        
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    <div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
        
                                <input type="text" class="table-item" style="width: 85px; height: 43px; font-size: 17px;">
                                    
                                </input>
                                <input disabled type="text" class="table-item" style="width: 90px; height: 43px; font-size: 17px;">
                                    
                                </input>
                            </div>
                        </div>        
                    </div>
                    
        
        
                </div>
                <div class="table-buttons-container">
        
                    <a class="table-button" onclick="window.location.href='/merchant/admin'">
                        Ana Sayfa
                    </a>
        
                    <div class="table-button" onclick="window.location.href='/merchant/admin'">
                        Çıkış
                    </div>
                    <div class="table-button" onclick="saveInsuranceMatch()">
                        Kayıt
                    </div>
        
        
                </div>
            </form>
        </div>
    </div>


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
    
    var selectedInsuranceCompanyID = 0;
    var selectedPolicyID = 0;

    function addInsuranceCompany() {
        const selectedInsuranceCompany = $('#selectedInsuranceCompany').val();
        const selectedInsuranceCompanyName = selectedInsuranceCompany.split(',')[1];
        const selectedInsuranceCompanyId = selectedInsuranceCompany.split(',')[0];
        selectedInsuranceCompanyID = parseInt(selectedInsuranceCompanyId);
        $('#selected-insurance-company').html(selectedInsuranceCompanyName);
        if(selectedPolicyID != 0) {
            getInsuranceMatchData();
        }
    }

    function addPolicyCompany() {
        const selectedPolicyCompany = $('#selectedPolicyCompany').val();
        const selectedPolicyCompanyName = selectedPolicyCompany.split(',')[1];
        const selectedPolicyCompanyId = selectedPolicyCompany.split(',')[0];
        selectedPolicyID = parseInt(selectedPolicyCompanyId);
        $('#selected-policy').html(selectedPolicyCompanyName);
        if(selectedInsuranceCompanyID != 0) {
            getInsuranceMatchData();
        }
    }

    setTimeout(() => {
        addInsuranceCompany();
        addPolicyCompany();
    }, 1000);

    function getInsuranceMatchData() {
        if(selectedInsuranceCompanyID == 0 || selectedPolicyID == 0) return;
        $.ajax({
            url: '/api/v1.php',
            method: 'POST',
            data: {
                action: 'get_insurance_match',
                insurance_id: selectedInsuranceCompanyID,
                policy_id: selectedPolicyID
            },
            success: function(res) {
                if(res.success && res.data) {
                    fillTableWithData(res.data);
                    const btn = document.querySelector('.table-button[onclick="saveInsuranceMatch()"]');
                    if(btn) {
                        btn.textContent = 'Güncelle';
                        btn.onclick = updateInsuranceMatch;
                    }
                } else {
                    fillTableWithData([]);
                    const btn = document.querySelector('.table-button[onclick="updateInsuranceMatch()"]') || document.querySelector('.table-button[onclick="saveInsuranceMatch()"]');
                    if(btn) {
                        btn.textContent = 'Kayıt';
                        btn.onclick = saveInsuranceMatch;
                    }
                }
            }
        });
    }

    function fillTableWithData(data) {
        const lists = document.querySelectorAll('#form-rows-form .table-list');
        for(let i=0; i<lists.length; i++) {
            const inputs = lists[i].querySelectorAll('input.table-item');
            if(inputs.length < 6) continue;
            if(data && data[i]) {
                const row = data[i];
                inputs[0].value = typeof row.age_start !== 'undefined' ? row.age_start : '';
                inputs[1].value = typeof row.age_end !== 'undefined' ? row.age_end : '';
                inputs[2].value = typeof row.discount !== 'undefined' ? row.discount + '%' : '';
                inputs[3].value = typeof row.first_year !== 'undefined' ? formatNumber(row.first_year) : '';
                inputs[4].value = typeof row.second_year !== 'undefined' ? formatNumber(row.second_year) : '';
                inputs[5].value = typeof row.total !== 'undefined' ? formatNumber(row.total) : '';
            } else {
                inputs.forEach(inp => inp.value = '');
            }
        }
        updateTotals();
    }

    function updateInsuranceMatch() {
        if(selectedInsuranceCompanyID == 0 || selectedPolicyID == 0) {
            toastr.error('Sigorta ve poliçe seçmelisiniz!');
            return;
        }
        const rows = getTableRows();
        const filledRows = rows.filter(isRowFilled);
        if (filledRows.length === 0) {
            toastr.error('En az bir satır doldurmalısınız!');
            return;
        }
        for (let i = 0; i < filledRows.length; i++) {
            const row = filledRows[i];
            if (!isRowFilled(row)) {
                toastr.error((i+1) + '. satırda eksik alan var!');
                return;
            }
            if (row.age_start === '' || row.age_end === '' || isNaN(row.age_start) || isNaN(row.age_end)) {
                toastr.error((i+1) + '. satırda yaş aralığı hatalı!');
                return;
            }
            if (parseInt(row.age_start) > parseInt(row.age_end)) {
                toastr.error((i+1) + '. satırda yaş başlangıcı, bitişten büyük olamaz!');
                return;
            }
        }
        if (checkAgeOverlap(filledRows)) {
            toastr.error('Yaş aralıkları çakışıyor!');
            return;
        }
        $.ajax({
            url: '/api/v1.php',
            method: 'POST',
            data: {
                action: 'update_insurance_match',
                insurance_id: selectedInsuranceCompanyID,
                policy_id: selectedPolicyID,
                rows: JSON.stringify(filledRows)
            },
            success: function(res) {
                if(res.success) {
                    toastr.success(res.message);
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    toastr.error(res.message || 'Güncelleme başarısız!');
                }
            },
            error: function() {
                toastr.error('Sunucu hatası!');
            }
        });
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

<script>
    
function formatNumber(num) {
    if (num === '' || num === null || num === undefined) return '';
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function parseFormattedNumber(str) {
    if (str === '' || str === null || str === undefined) return '';
    return str.toString().replace(/\./g, '');
}

function formatDiscountInput(input) {
    let value = input.value;
    
    // Remove all non-numeric characters except %
    value = value.replace(/[^0-9.%]/g, '');
    
    // Remove multiple % signs, keep only one at the end
    value = value.replace(/%/g, '');
    
    // If there's a value and it's a valid number, add % at the end
    if (value && !isNaN(value)) {
        input.value = value + '%';
    } else if (value === '') {
        input.value = '';
    } else {
        // If invalid input, clear it
        input.value = '';
    }
}

function applyDiscountToAll() {
    const discountValue = document.getElementById('discount-percentage').value.trim();
    
    if (!discountValue) {
        toastr.error('Lütfen bir indirim yüzdesi girin!');
        return;
    }
    
    // Remove % if user entered it
    let cleanValue = discountValue.replace('%', '');
    
    // Check if it's a valid number
    if (isNaN(cleanValue) || cleanValue === '') {
        toastr.error('Lütfen geçerli bir sayı girin!');
        return;
    }
    
    // Add % to the value
    const formattedValue = cleanValue + '%';
    
    // Find all discount columns (3rd column in each row, index 2)
    const discountInputs = document.querySelectorAll('.new-table input.table-item:nth-child(3)');
    
    // Apply the discount value to all discount columns
    discountInputs.forEach(function(input) {
        input.value = formattedValue;
    });
    
    // Update totals after changing discount values
    updateTotals();
    
    toastr.success('İndirim yüzdesi tüm satırlara uygulandı!');
}

function updateTotals() {
    document.querySelectorAll('.new-table').forEach(function(row) {
        const inputs = row.querySelectorAll('input.table-item');
        if (inputs.length >= 6) {
            const firstYear = parseFloat(parseFormattedNumber(inputs[3].value)) || 0;
            const secondYear = parseFloat(parseFormattedNumber(inputs[4].value)) || 0;
            const total = (inputs[3].value && inputs[4].value) ? (firstYear + secondYear) : '';
            inputs[5].value = total !== '' ? formatNumber(total) : '';
        }
    });
}

document.querySelectorAll('.new-table input.table-item').forEach(function(input) {
    input.addEventListener('input', updateTotals);
});

function getTableRows() {
    const rows = [];
    document.querySelectorAll('.new-table').forEach(function(row) {
        const inputs = row.querySelectorAll('input.table-item');
        if (inputs.length >= 6) {
            const age_start = inputs[0].value.trim();
            const age_end = inputs[1].value.trim();
            const discount = inputs[2].value.trim().replace('%', ''); // Remove % from discount
            const first_year = parseFormattedNumber(inputs[3].value.trim()); // Remove dots from numbers
            const second_year = parseFormattedNumber(inputs[4].value.trim()); // Remove dots from numbers
            const total = parseFormattedNumber(inputs[5].value.trim()); // Remove dots from numbers
            rows.push({age_start, age_end, discount, first_year, second_year, total});
        }
    });
    return rows;
}

function isRowFilled(row) {
    const values = [row.age_start, row.age_end, row.discount, row.first_year, row.second_year];
    const filledCount = values.filter(v => v !== '').length;
    if (filledCount > 0 && values.some(v => v === '')) {
        return false;
    }
    return filledCount > 0;
}

function checkAgeOverlap(rows) {
    const ranges = rows.map(r => [parseInt(r.age_start), parseInt(r.age_end)]);
    for (let i = 0; i < ranges.length; i++) {
        for (let j = i + 1; j < ranges.length; j++) {
            if (
                (ranges[i][0] <= ranges[j][1] && ranges[i][1] >= ranges[j][0])
            ) {
                return true;
            }
        }
    }
    return false;
}

function saveInsuranceMatch() {
    if(selectedInsuranceCompanyID == 0 || selectedPolicyID == 0) {
        toastr.error('Sigorta ve poliçe seçmelisiniz!');
        return;
    }

    const insuranceVal = $('#selectedInsuranceCompany').val();
    const policyVal = $('#selectedPolicyCompany').val();
    if (!insuranceVal || !policyVal) {
        toastr.error('Sigorta ve poliçe seçmelisiniz!');
        return;
    }
    const insurance_id = selectedInsuranceCompanyID;
    const policy_id = selectedPolicyID;
    const rows = getTableRows();
    
    const filledRows = rows.filter(isRowFilled);
    if (filledRows.length === 0) {
        toastr.error('En az bir satır doldurmalısınız!');
        return;
    }
    
    for (let i = 0; i < filledRows.length; i++) {
        const row = filledRows[i];
        if (!isRowFilled(row)) {
            toastr.error((i+1) + '. satırda eksik alan var!');
            return;
        }
        
        if (row.age_start === '' || row.age_end === '' || isNaN(row.age_start) || isNaN(row.age_end)) {
            toastr.error((i+1) + '. satırda yaş aralığı hatalı!');
            return;
        }
        if (parseInt(row.age_start) > parseInt(row.age_end)) {
            toastr.error((i+1) + '. satırda yaş başlangıcı, bitişten büyük olamaz!');
            return;
        }
    }
    
    if (checkAgeOverlap(filledRows)) {
        toastr.error('Yaş aralıkları çakışıyor!');
        return;
    }
    
    $.ajax({
        url: '/api/v1.php',
        method: 'POST',
        data: {
            action: 'save_insurance_match',
            insurance_id: insurance_id,
            policy_id: policy_id,
            rows: JSON.stringify(filledRows)
        },
        success: function(res) {
            try {
                if (res.success) {
                    toastr.success(res.message);
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    toastr.error(data.message || 'Kayıt başarısız!');
                }
            } catch(e) {
                toastr.error('Kayıt başarısız!');
            }
        },
        error: function() {
            toastr.error('Sunucu hatası!');
        }
    });
}

// Add event listeners for automatic formatting
document.querySelectorAll('.new-table input.table-item').forEach(function(input, index) {
    input.addEventListener('input', function() {
        updateTotals();
        
        // Auto-format numbers for 1st year, 2nd year, and total columns (index 3, 4, 5)
        if (index % 6 === 3 || index % 6 === 4 || index % 6 === 5) {
            const value = this.value.replace(/\./g, ''); // Remove existing dots
            if (value && !isNaN(value)) {
                this.value = formatNumber(value);
            }
        }
        
        // Auto-add % for discount column (index 2)
        if (index % 6 === 2) {
            let value = this.value.replace(/%/g, ''); // Remove existing %
            if (value && !isNaN(value)) {
                this.value = value + '%';
            }
        }
    });
    
    // Handle focus events to show raw values for editing
    input.addEventListener('focus', function() {
        if (index % 6 === 3 || index % 6 === 4 || index % 6 === 5) {
            this.value = parseFormattedNumber(this.value);
        } else if (index % 6 === 2) {
            this.value = this.value.replace(/%/g, '');
        }
    });
    
    // Handle blur events to format values
    input.addEventListener('blur', function() {
        if (index % 6 === 3 || index % 6 === 4 || index % 6 === 5) {
            const value = this.value;
            if (value && !isNaN(value)) {
                this.value = formatNumber(value);
            }
        } else if (index % 6 === 2) {
            const value = this.value;
            if (value && !isNaN(value)) {
                this.value = value + '%';
            }
        }
    });
});

updateTotals();
</script>



</html>
