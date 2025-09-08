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
$groups = StaticFunctions::dbQuery("SELECT * FROM `groups`",[],false);
$countriesWithGroup = StaticFunctions::dbQuery("SELECT * FROM countries WHERE group_number != 0",[],false);
$countriesWithoutGroup = StaticFunctions::dbQuery("SELECT * FROM countries WHERE group_number = 0",[],false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ülke Eşleştirme (Admin) - ikamethizmetleri.com</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

<base href="https://ikamethizmetleri.com/">
<link rel="stylesheet" href="style.css?v=2">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet"/>
</head>


<body>
    
    
    
<?php require 'header.php'; ?>
   
    <div class="container-table" style="max-width: 58.5%;margin-left: 23vw;">
    <div class="header-nav-container">
        <div class="title-box-l">
            <?php echo $user['name_surname']; ?> (Admin)
        </div>
        <div class="header-list" style="width: 390px;">
            Ülke Eşleştirme
        </div>
    
        <div class="title-box-l">
            <?php echo date('d.m.Y'); ?>
        </div>
    </div>

        <div class="table-form-column" style="
        width: 100vw;
    padding-left: 0vw;
    padding-right: 5vw;
    padding-top: 2vh;
    display: flex;
">
            <div class="table-form-container" style="width: 15vw;">
                <div class="square-team-squads" style="width: 15vw;">
                    
                    <div class="table-form">
                    <span id="group-create-title" style="display: flex; justify-content: center; align-items: center; width: 100%; text-align: center; margin-bottom: 7px; margin-top: 15px; font-size: 19px">Grup Oluşturma</span>
                        <div id="group-edit-mode-close" onclick="closeGroupEditMode()" class="form-first-container" style="text-align: center; display: none; cursor: pointer;">
                             Kapat
                        </div>
                        
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 200px !important;">
                             Grup No:
                        </div>
                        <div class="form-first-container-input">
                            <input type="text" placeholder="" style="width: 100px;" name="group_number">
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 200px !important;">
                             Harç Bedeli:
                        </div>
                        <div class="form-first-container-input">
                            <input type="text" placeholder="" style="width: 100px;" name="main_fee">
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 200px !important;">
                             U. Vize Harcı:
                        </div>
                        <div class="form-first-container-input">
                            <input type="text" placeholder="" style="width: 100px;" name="ext_visa_fee">
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 200px !important;">
                             İlk Vize Harcı:
                        </div>
                        <div class="form-first-container-input">
                            <input type="text" placeholder="" style="width: 100px;" name="first_visa_fee">
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 200px !important;">
                             Kart Ücreti:
                        </div>
                        <div class="form-first-container-input">
                            <input type="text" placeholder="" style="width: 100px;" name="card_fee">
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 200px !important;color: #dfd8c0;background: #dfd8c0;border: none;box-shadow: none;outline: none;">
                             Kart Ücreti:
                        </div>
                        <div class="form-first-container-input">
                            <input id="group-create-save" type="button" style="width: 100px;cursor: pointer;" value="Kaydet" onclick="addGroup()">
                            <input id="group-edit-mode-save" type="button" style="width: 100px;cursor: pointer;display: none;" value="Güncelle" onclick="updateGroup()">
                        </div>
                    </div>
                    
                    
                </div>
                <div class="square-team-squads" style="width: 15vw;">
                    <div class="table-form">
                        <span id="group-create-title" style="display: flex; justify-content: center; align-items: center; width: 100%; text-align: center; margin-bottom: 7px; margin-top: 15px; font-size: 19px">Grupla Ülkeleri Birleştirme:</span>

                    
                    </div>
                    <div class="table-form">
                        <div class="form-first-container">
                             Grup Seçiniz
                        </div>
                        <div class="form-first-container-input" style="width: 6vw;">
                            <select name="match_group_id">
                                <option value="">Seçiniz</option>
                                <?php foreach($groups as $group) { ?>
                                    <option value="<?php echo $group['group_number']; ?>"><?php echo $group['group_number']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container">
                             Ülke Seçiniz
                        </div>
                        <div class="form-first-container-input" style="width: 6vw;">
                            <select name="match_country_id">
                                <option value="">Seçiniz</option>
                                <?php foreach($countriesWithoutGroup as $country) { ?>
                                    <option value="<?php echo $country['id']; ?>"><?php echo $country['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="color: #dfd8c0;background: #dfd8c0;border: none;box-shadow: none;outline: none;">
                             Ü. Seçiniz
                        </div>
                        <div class="form-first-container-input" style="width: 6vw;">
                            <div onclick="addCountryToGroup()" class="form-first-container" style="text-align: center; cursor: pointer;">
                                Kaydet
                            </div>
                        </div>
                    </div>
                    <div class="table-form">
                        
                    
                    </div>
                </div>
                <!--<div class="square-team-squads">
                    <div class="table-form">
                        <div class="form-first-container" style="text-align: center;">
                            Gruptan Ülke Silme
                        </div>
                    
                    </div>
                    <div class="table-form">
                        <div class="form-first-container">
                             Ülke Seçiniz
                        </div>
                        <div class="form-first-container-input">
                            <select name="delete_country_id">
                                <option value="">Seçiniz</option>
                                <?php foreach($countriesWithGroup as $country) { ?>
                                    <option value="<?php echo $country['id']; ?>"><?php echo $country['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="table-form">
                        <div onclick="deleteCountryFromGroup()" class="form-first-container" style="text-align: center; cursor: pointer;">
                            Gruptan Çıkart
                        </div>
                    
                    </div>
                </div>-->
                
            
                
            </div>

            

            <div class="table-form-container" style="width: 20vw; align-items: center;">
                
                <div class="square-team-squads" style="width: 8vw">
                    <div class="table-form">
                    <span style="display: flex; justify-content: center; align-items: center; width: 100%; text-align: center; margin-bottom: 7px; margin-top: 15px; font-size: 19px">Grup Seçiniz</span>

                    
                    </div>
                    <div class="table-form">
                    <div class="form-first-container-input">
                            <select style="width: 7vw; margin: 0 auto; display: block; text-align: center; text-align-last: center;" onchange="getGroupInformation(this.value)">
                                <option value="">Seçiniz</option>
                                <?php foreach($groups as $group) { ?>
                                    <option value="<?php echo $group['group_number']; ?>"><?php echo $group['group_number']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        
                    </div>
                    
                </div>

                <div class="square-team-squads" style="max-height: 62.6% !important; overflow-y: auto; margin: 2px 0px;">
                    <div class="table-form">
                    <span style="display: flex; justify-content: center; align-items: center; width: 100%; text-align: center; margin-bottom: 15px; margin-top: 15px; font-size: 19px;"><?php echo !empty($countriesWithoutGroup) ? 'Grubu Olmayan Ülkeler' : 'Bütün ülkeler gruplarda bulunmaktadır.'; ?></span>
                        
                    </div>
                    <?php
                        foreach($countriesWithoutGroup as $country) {
                            echo '<div class="table-form">
                                <div class="form-first-container" style="width: 300px;">
                                    '.$country['name'].'
                                </div>
                            </div>';
                        }                    
                    ?>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>
                    <div class="table-form">
                        <div class="form-first-container" style="width: 300px; height: 47px;">
                            
                        </div>
                    </div>

                </div>
                
            
            </div>

            <div class="table-form-container" style="width: 25vw;">
                
                <div class="square-team-squads" style="max-height: 79%;overflow-y: auto;max-width: 22.5vw;">
                    <div class="table-form">
                        <span id="inGroupTitle" style="display: flex; justify-content: center; align-items: center; width: 100%; text-align: center; margin-bottom: 11px; margin-top: 15px; font-size: 19px;">Grubu İçerisinde Olan Ülkeler</span>

                    
                    </div>
                    <div id="group-countries-list">
                        <?php
                            foreach($countriesWithGroup as $country) {
                                echo '<div class="table-form">
                                <div class="form-first-container" style="width: 200px;">
                                    '.$country['name'].'
                                </div>
                                <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                    Düz
                                </div>
                                <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover" onclick="deleteCountryFromGroup('. $country['id'] .')">
                                    Sil
                                </div>
                            </div>';
                            }                    
                        ?>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        <div class="table-form" style="margin-top:3px;">
                            <div class="form-first-container" style="width: 200px; height: 47px;">
                                
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover">
                                Sil
                            </div>
                        </div>
                        

                    </div>
                    <div id="group-countries-append-container">
                        
                    </div>
                </div>

               
            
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

    function addGroup() {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'add_group',
                group_number: $('input[name=group_number]').val(),
                main_fee: $('input[name=main_fee]').val(),
                ext_visa_fee: $('input[name=ext_visa_fee]').val(),
                first_visa_fee: $('input[name=first_visa_fee]').val(),
                card_fee: $('input[name=card_fee]').val(),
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

    function addCountryToGroup() {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'add_country_to_group',
                match_group_id: $('select[name=match_group_id]').val(),
                match_country_id: $('select[name=match_country_id]').val(),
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

    function deleteCountryFromGroup(id) {
        if(confirm('Bu ülkeyi gruptan çıkarmak istediğinize emin misiniz?')) {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'delete_country_from_group',
                delete_country_id: (id ? id : $('select[name=delete_country_id]').val()),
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

    var editGroupID = null;
    function getGroupInformation(id) {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'get_group_information',
                group_id: parseInt(id),
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success(response.message);
                    editGroupID = parseInt(response.data.id);
                    $('input[name=group_number]').val(response.data.group_number);
                    $('input[name=main_fee]').val(response.data.main_fee);
                    $('input[name=ext_visa_fee]').val(response.data.ext_visa_fee);
                    $('input[name=first_visa_fee]').val(response.data.first_visa_fee);
                    $('input[name=card_fee]').val(response.data.card_fee);
                    $('#group-create-title').html('<small>Grup Düzenleme</small>');
                    $('#group-edit-mode-close').show();
                    $('#group-edit-mode-save').show();
                    $('#group-create-save').hide();
                    $('#inGroupTitle').text(`${response.data.group_number}. Grubun İçerisinde Olan Ülkeler`);
                    $('#group-countries-list').hide();
                    $('#group-countries-append-container').empty().show();
                    response.countries.forEach(country => {
                        $('#group-countries-append-container').append(`<div class="table-form">
                            <div class="form-first-container" style="width: 300px;">
                                ${country.name}
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover" onclick="deleteCountryFromGroup(${country.id})">
                                Düz
                            </div>
                            <div style="cursor: pointer;" class="form-first-container-input-delete delete-button-hover" onclick="deleteCountryFromGroup(${country.id})">
                                Sil
                            </div>
                        </div>`);
                    });
                } else {
                    toastr.error(response.message);
                    closeGroupEditMode();
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Bir hata oluştu.');
            }
        });
    }

    function closeGroupEditMode() {
        $('#group-create-title').text('Grup Oluşturma');
        $('#group-edit-mode-close').hide();
        $('input[name=group_number]').val('');
        $('input[name=main_fee]').val('');
        $('input[name=ext_visa_fee]').val('');
        $('input[name=first_visa_fee]').val('');
        $('input[name=card_fee]').val('');
        $('#group-create-save').show();
        $('#group-edit-mode-save').hide();
        $('#group-countries-title').text('Ülke Listesi');
    }

    function updateGroup() {
        $.ajax({
            url: 'api/v1.php',
            type: 'POST',
            data: {
                action: 'update_group',
                group_id: $('select[name=group_id]').val(),
                group_number: $('input[name=group_number]').val(),
                main_fee: $('input[name=main_fee]').val(),
                ext_visa_fee: $('input[name=ext_visa_fee]').val(),
                first_visa_fee: $('input[name=first_visa_fee]').val(),
                card_fee: $('input[name=card_fee]').val(),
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
