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
    <title>Müşteri Listesi - ikamethizmetleri.com</title>
    
    <link rel="stylesheet" href="../responsive.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

<base href="https://ikamethizmetleri.com/">
<link rel="stylesheet" href="style.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet"/>

<style>
    .bg-red-full {
        background-color: #dfd8c0;
    }

    .bg-red-half {
        background: linear-gradient(to right, #dfd8c0 50%, transparent 50%);
    }

    </style>
</head>


<body>

    


<?php require_once 'header.php'; ?>
    <div class="container-table" style="max-width: 60vw;">
        <div class="header-nav-container">
            <div class="title-box-l">
                 <?php echo $user['name_surname']; ?>
            </div>
            <div class="header-list" style="width: 390px;">
                <a>Silinmiş Müşteri Listesi</a>
            </div>
        </div>

            <div class="new-table" style="padding-right: 5px;">
                <div class="table-list" style="margin-top: 55px; padding-bottom: 20px;">
                    <div class="table-item" style="width: 350px;">
                        Adı Soyadı
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
            
                            <div class="rotated-item-text">
                                Detaylar
                            </div>
                        </div>
                        <div class="rotated-item-div">
            
                            <div class="rotated-item-text">
                                Resim
                            </div>
                        </div>
                        <div class="rotated-item-div">
            
                            <div class="rotated-item-text">
                                Pasaport
                            </div>
                        </div>
                        <div class="rotated-item-div">
            
                            <div class="rotated-item-text">
                                İkamet K.
                            </div>
                        </div>
                    </div>
                    <div class="table-item" style="width: 160px;">
                        Telefon
                    </div>
                    <div class="table-item" style="width: 160px;">
                        Müşteri Türü
                    </div>
                    <div class="rotated-item">
                        <div class="rotated-item-div">
                            <div class="rotated-item-text">
                                Hesapla
                            </div>
                        </div>
                    </div>
                    <div class="table-item" style="width: 80px;">
                        Kategori
                    </div>
                    <div class="table-item" style="width: 50px;">
                        Yaş
                    </div>
                    <div class="table-item" style="width: 70px;">
                        K. Gün
                    </div>
            
                </div>
            
            </div>
            <form action="#">
                <div class="table-container-fluid">
                
                    
                    <?php
                    $userClients = StaticFunctions::dbQuery("SELECT * FROM clients WHERE category = 3", [], false);
                    // Calculate days_left for each client and store in array for sorting
                    $clientsWithDays = [];
                    foreach($userClients as $client) {
                        $birth_date = new DateTime($client['birth_date']);
                        $today = new DateTime();
                        $age = $birth_date->diff($today)->y;
                        $pref_appointment_date = new DateTime($client['pref_appointment_date']);
                        
                        if(empty($client['residence_end_date'])) {
                            $days_left = ($today > $pref_appointment_date) ? -$pref_appointment_date->diff($today)->days : $pref_appointment_date->diff($today)->days;
                        } else {
                            $end_date = new DateTime($client['residence_end_date']); 
                            $days_left = ($today > $end_date) ? -$end_date->diff($today)->days : $end_date->diff($today)->days;
                        }
                        
                        // Store client data with days_left
                        $client['days_left'] = $days_left;
                        $clientsWithDays[] = $client;
                    }

                    // Sort by days_left ascending (negative days first)
                    usort($clientsWithDays, function($a, $b) {
                        return $a['days_left'] - $b['days_left'];
                    });

                    // Now loop through sorted clients
                    foreach($clientsWithDays as $client) {
                        $birth_date = new DateTime($client['birth_date']);
                        $today = new DateTime();
                        $age = $birth_date->diff($today)->y;
                        $days_left = $client['days_left'];

                        echo '<div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item table-name '.($client['status'] == 2 ? 'bg-red-half' : ($client['status'] >= 3 ? 'bg-red-full' : '')).'" style="width: 350px;">
                                    <input id="name" type="checkbox" value="'.$client['name'].' '.$client['surname'].'">
                                    - '.$client['name'].' '.$client['surname'].'
                                </div>
                                <div class="rotated-item">
                                    <a href="/merchant/danisman/'.($client['client_type'] == 'first_time' ? 'ilk-ikamet-kayit-formu.php' : 'uzatma-ikamet-kayit-formu.php').'?client_id='.$client['id'].'" class="rotated-item-div list-item">
                                        <img width="50" height="50" src="https://img.icons8.com/ios-filled/50/search-more.png"
                                            alt="search-more" />
                                    </a>
                                    <div class="rotated-item-div list-item" onclick="window.open(\'/cdn/client_photos/'.$client['client_photo'].'\', \'_blank\', \'width=600,height=400\')">
                                        <img width="50" height="50" src="https://img.icons8.com/material-sharp/24/stack-of-photos.png"
                                            alt="stack-of-photos" />
                                    </div>
                                    <div class="rotated-item-div list-item" onclick="window.open(\'/cdn/passport/'.$client['passport_image'].'\', \'_blank\', \'width=600,height=400\')">
                                        <img width="50" height="50" src="https://img.icons8.com/ios-filled/50/passport.png"
                                            alt="passport" />
                                    </div>
                                    <div class="rotated-item-div list-item" onclick="openResidenceCardModal('.$client['id'].')">
                                        '.(!empty($client['residence_card_front']) && !empty($client['residence_card_back']) ? "<img width=\"50\" height=\"50\"
                                            src=\"https://img.icons8.com/ios-filled/50/identification-documents.png\"
                                            alt=\"identification-documents\" />" : "").'
                                    </div>
                                </div>
                                <div class="table-item" style="width: 160px;">
                                    '.$client['phone'].'
                                </div>
                                <div class="table-item" style="width: 160px;">
                                    '.($client['client_type'] == 'first_time' ? 'İlk İkamet' : 'Uzatma İkamet').'
                                </div>
                                <div class="rotated-item">
                                    <div class="rotated-item-div list-item" onclick="openCalculateModal('.$client['id'].',\''.$client['name'].'\',\''.$client['surname'].'\',\''.$client['phone'].'\',\''.$client['birth_date'].'\',\''.$client['residence_type'].'\',\''.$client['client_type'].'\',\''.$client['country'].'\')">
                                        <img width="50" height="50" src="https://img.icons8.com/ios-filled/50/calculator.png"
                                            alt="calculator" />
                                    </div>
                                </div>
                
                                <div class="table-item" style="width: 80px; cursor: pointer;" onclick="openCategoryModal('.$client['id'].',\''.$client['name'].'\',\''.$client['surname'].'\')">
                                    '.($client['category'] == 1 ? 'Anlaşmazlık' : ($client['category'] == 2 ? 'Karaliste' : 'Tıkla')).'
                                </div>
                
                                <div class="table-item" style="width: 50px;">
                                    '.$age.'
                                </div>
                                <div class="table-item" style="width: 70px;">
                                    '.$days_left.'
                                </div>
                            </div>
                        </div>
                
                    </div>';
                    }
                    ?>
                    
                </div>
                <div class="table-buttons-container">
                    <div class="table-button">
                        <img width="25" height="25" src="https://img.icons8.com/dotty/80/check-all.png" alt="check-all" /> Tümünü Seç
                    </div>
                    <div class="table-button">
                        0
                    </div>
                    <div class="table-button">
                        <img width="25" height="25" src="https://img.icons8.com/material-outlined/50/whatsapp.png" alt="whatsapp" />
                        WhatsApp'a Bağlan
                    </div>
                    <div class="table-button">
                        Filtrele
                    </div>
                    <div class="table-button">
                        Ana Sayfa
                    </div>
                
                
                </div>
            </form>
        
      
        
        
    </div>

    <div id="calculate_modal" class="modal-overlay" style="display: flex;height: 100vh;position: absolute; display: none;">
        <div class="modal-box">
            <div class="hesapla-header" style="text-align: center;">
                Hesaplama Robotu
            </div>
            <div class="hesapla-content">
                <div class="name-sec">
                    <div class="head-hesapla-sec">Ad</div>
                    <div class="alt-hesapla-sec" id="first-name">Gursel</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Soyad</div>
                    <div class="alt-hesapla-sec" id="last-name">Yıldızhan</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Telefon</div>
                    <div class="alt-hesapla-sec" id="phone-number">05326740267</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Doğum Tarihi</div>
                    <div class="alt-hesapla-sec" id="birth-date">19/02/1973 (52)</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">İkamet Türü</div>
                    <div class="alt-hesapla-sec" id="residence-type">Kısa Dönem / İlk Randevu</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Ülke</div>
                    <div class="alt-hesapla-sec" id="country">Özbekistan</div>
                </div>
                <div class="hr-line"></div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">İlk Vize Harç Bedeli</div>
                    <div class="alt-hesapla-sec" id="visa-fee">Hesaplanıyor..</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Harç Bedeli</div>
                    <div class="alt-hesapla-sec" id="fee">Hesaplanıyor..</div>
                </div>
                <div class="name-sec" style="display: flex;align-items: center;justify-content: center;text-align: center;">
                    <div style="cursor:pointer;background: #ddd7bf;" class="head-hesapla-sec" onclick="showOffers()"><span style="float:left">Sigorta Poliçe Bedeli</span></div>
                    <div class="alt-hesapla-sec" style="float: left;justify-content: flex-start;display: flex;" id="insurance-fee">Hesaplanıyor..</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Danışmanlık Ücreti</div>
                    <div class="alt-hesapla-sec" id="consultancy-fee">Hesaplanıyor..</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Kart Ücreti</div>
                    <div class="alt-hesapla-sec" id="card-fee">Hesaplanıyor..

                    </div>
                </div>
                <div class="hr-line"></div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Toplam</div>
                    <div class="alt-hesapla-sec" id="total">Hesaplanıyor..</div>
                </div>
               
                <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: center;">
                    
                    <a target="_blank" id="whatsapp-link" class="table-button">
                        <img width="25" height="25" src="https://img.icons8.com/material-outlined/50/whatsapp.png" alt="whatsapp" />
                        WhatsApp
                    </a>
                    <div class="table-button">
                        SMS Gönder
                    </div>
                    <div class="table-button calc-bot_sigorta" onclick="openSigortaKesFromOffers()">
                        Sigorta Kes
                    </div>
                    <div class="table-button">
                        Yazdır
                    </div>
                    <div class="table-button close-modalbox">
                        Kapat
                    </div>
                
                
                </div>

                <script>
                // HTML'deki değerleri alıyoruz
                const firstName = document.getElementById('first-name').innerText;
                const lastName = document.getElementById('last-name').innerText;
                const phoneNumber = document.getElementById('phone-number').innerText;
                const birthDate = document.getElementById('birth-date').innerText;
                const residenceType = document.getElementById('residence-type').innerText;
                const country = document.getElementById('country').innerText;
                const visaFee = document.getElementById('visa-fee').innerText;
                const fee = document.getElementById('fee').innerText;
                const insuranceFee = document.getElementById('insurance-fee').innerText;
                const consultancyFee = document.getElementById('consultancy-fee').innerText;
                const cardFee = document.getElementById('card-fee').innerText;
                const total = document.getElementById('total').innerText;

                // Telefon numarasına ülke kodu ekliyoruz (Türkiye için +90)
                const formattedPhoneNumber = `+90${phoneNumber.substring(1)}`;

                // WhatsApp mesajını oluşturuyoruz
                const message = `
                    *Ad:* ${firstName} ${lastName}
                    *Telefon:* ${phoneNumber}
                    *Doğum Tarihi (Yaş):* ${birthDate}
                    *İkamet Türü:* ${residenceType}
                    *Ülke:* ${country}
                    *İlk Vize Harç Bedeli:* ${visaFee}
                    *Harç Bedeli:* ${fee}
                    *Sigorta Bedeli:* ${insuranceFee}
                    *Danışmanlık Ücreti:* ${consultancyFee}
                    *Kart Ücreti:* ${cardFee}
                    *Toplam:* ${total}
                `;

                // WhatsApp linkini oluşturuyoruz
                const whatsappLink = `https://wa.me/${formattedPhoneNumber}?text=${encodeURIComponent(message.trim())}`;

                // WhatsApp linkini butona ekliyoruz
                document.getElementById('whatsapp-link').setAttribute('href', whatsappLink);
            </script>
                
            </div>
        </div>
    </div>

    <div id="sigorta-kes-modal" class="sigorta-tarihi-container modal-overlay_sigorta">
        <div class="sigorta-tarihi-content">
            
            <div class="table-buttons-container" style="justify-content: center;">
            
                <div class="orke">
                    <h3>Sigorta Kes</h3>
                    <h4>Tarih Seçiniz</h4>
                    <div class="form-first-container-input" style="width: 150px;">
                        <input id="sigorta-kes-tarihi" style="width: 150px;" type="date" placeholder="Ara.." min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <h4>Süre Seçiniz</h4>
                    <div class="form-first-container-input" style="width: 150px;">
                        <select id="sigorta-kes-suresi" style="width: 150px;">
                            <option value="1">1 Yıl</option>
                            <option value="2">2 Yıl</option>
                        </select>
                    </div>
                </div>
            
            
            
            
            </div>
            
            <div class=" table-buttons-container" style="display: flex; align-items: center; justify-content: center;">
            
                                 <div class="table-button" onclick="cancelSigortaKes()">
                     İptal
                 </div>
                 <div class="table-button" onclick="doSigortaKes()">
                     Kaydet Gönder
                 </div>
                 <div class="table-button" onclick="cancelSigortaKes()">
                     Kapat
                 </div>
            
            
            </div>
        </div>
    </div>

    <div class="sigorta-tarihi-container_sigortabedeli modal-overlay_sigorta_bedeli" id="policy_list">
        <div class="sigorta-tarihi-content_sigortabedeli" style="max-width: 95vw; height: 44vw; overflow-y: auto;">
            
            <div class="hesapla-header" style="text-align: center;">
                Sigorta Teklifleri
            </div>
            
            <div class="hesapla-content">
                <div class="name-sec" style="font-weight: bold; display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px;">
                    <div class="head-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Sigorta Şirketi
                    </div>
                    <div class="alt-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Poliçe Firması
                    </div>
                    <div class="alt-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Zehirname
                    </div>
                    <div class="alt-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Sigorta Poliçe Bedeli
                    </div>
                    <div class="alt-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Genel Toplam
                    </div>
                </div>

                <div id="offers-container">
                    
                </div>
                
                <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: center;">
            
                    
                    <div class="table-button" onclick="selectLowestOffer()" style="cursor: pointer;">
                        En Düşük Poliçe
                    </div>
                    
                    <div class="table-button" onclick="sigortaKesFromOffers()" style="cursor: pointer;">
                        Sigorta Kes
                    </div>
                                         <div class="table-button" onclick="closeOffers()" style="cursor: pointer;">
                         Kapat
                     </div>
            
            
                </div>
            
            </div>
        </div>
    </div>

    <!-- İkamet Kartı Modal -->
    <div id="residence_card_modal" class="modal-overlay" style="display: none; height: 100vh;">
        <div class="modal-box" style="max-width: 90vw; max-height: 90vh;">
            <div class="hesapla-header" style="text-align: center;">
                İkamet Kartı
            </div>
            <div class="hesapla-content" style="display: flex; gap: 20px; justify-content: center; align-items: flex-start;">
                <div style="flex: 1; text-align: center;">
                    <h4 style="margin-bottom: 10px;">Ön Yüz</h4>
                    <img id="residence-card-front" src="" alt="İkamet Kartı Ön Yüz" style="max-width: 100%; max-height: 60vh; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div style="flex: 1; text-align: center;">
                    <h4 style="margin-bottom: 10px;">Arka Yüz</h4>
                    <img id="residence-card-back" src="" alt="İkamet Kartı Arka Yüz" style="max-width: 100%; max-height: 60vh; border: 1px solid #ddd; border-radius: 5px;">
                </div>
            </div>
            <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: center; margin-top: 20px;">
                <div class="table-button close-residence-card-modal">
                    Kapat
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Tanımlama Modal -->
    <div id="category_modal" class="modal-overlay" style="display: none; height: 100vh;">
        <div class="modal-box">
            <div class="hesapla-header" style="text-align: center;">
                Kategori Tanımla
            </div>
            <div class="hesapla-content">
                <div class="name-sec">
                    <div class="head-hesapla-sec">Müşteri</div>
                    <div class="alt-hesapla-sec" id="category-client-name">-</div>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Kategori</div>
                    <select id="category-select">
                        <option value="0">Kategori Seçiniz</option>
                        <option value="1">Anlaşmazlık Listesi</option>
                        <option value="2">Karaliste</option>
                        <option value="3">Silinmiş Müşteriler</option>
                    </select>
                </div>
                <div class="name-sec">
                    <div class="head-hesapla-sec">Açıklama</div>
                    <textarea id="category-description" placeholder="Açıklama giriniz..."></textarea>
                </div>
               
                <div class="table-buttons-container" style="display: flex; align-items: center; justify-content: center;">
                    <div class="table-button" onclick="saveCategory()">
                        Kaydet
                    </div>
                    <div class="table-button close-category-modal">
                        İptal
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
      const calc_btn =  document.querySelectorAll(".calc-bot")
      const modalBox =  document.querySelector(".modal-overlay")
      const modalBoxC =  document.querySelector(".close-modalbox")

        for (let i = 0; i < calc_btn.length; i++) {
            calc_btn[i].addEventListener("click", ()=>{
                modalBox.style.display = "flex"
            })
            
        }
        modalBoxC.addEventListener("click", ()=> {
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

    let allOffers = [];
    let selectedOffer = null;
    let customerInfo = {
        id: '',
        name: '',
        surname: '',
        phone: '',
        birth_date: '',
        residence_type: '',
        client_type: '',
        country: '',
    }
    function openCalculateModal(id, name, surname, phone, birth_date, residence_type, client_type, country) {
        $('#calculate_modal').css('display', 'flex');
        $('#first-name').text(name);
        $('#last-name').text(surname);
        $('#phone-number').text(phone);
        const birthDate = new Date(birth_date);
        const age = new Date().getFullYear() - birthDate.getFullYear();
        const formattedDate = `${birthDate.getDate().toString().padStart(2,'0')}.${(birthDate.getMonth()+1).toString().padStart(2,'0')}.${birthDate.getFullYear()} (${age} Yaş)`;
        $('#birth-date').text(formattedDate);
        $('#residence-type').text(residence_type + ' / ' + (client_type == 'first_time' ? 'İlk Randevu' : 'Uzatma Randevusu'));
        $('#country').text(country);
        $('#client-type').text(client_type);

        customerInfo.id = id;
        customerInfo.name = name;
        customerInfo.surname = surname;
        customerInfo.phone = phone;
        customerInfo.birth_date = birth_date;
        customerInfo.residence_type = residence_type;
        customerInfo.client_type = client_type;
        customerInfo.country = country;

        if(client_type !== 'first_time') {
            $('#visa-fee').hide();
        }

        if(selectedOffer) {
            $('#visa-fee').html(Number(selectedOffer.first_visa_fee).toLocaleString('tr-TR') + "₺");
            $('#fee').html(Number(selectedOffer.main_fee).toLocaleString('tr-TR') + "₺");
            $('#insurance-fee').html(Number(selectedOffer.first_year).toLocaleString('tr-TR') + "₺");
            $('#consultancy-fee').html(Number(selectedOffer.service_fee).toLocaleString('tr-TR') + "₺");
            $('#card-fee').html(Number(selectedOffer.card_fee).toLocaleString('tr-TR') + "₺");
            $('#total').html(Number(selectedOffer.general_total).toLocaleString('tr-TR') + "₺");
            toastr.success('Seçilen teklif güncellendi.');
        } else {
            $.ajax({
            url: '../../api/v1.php',
            type: 'POST',
            data: {
                action: 'get_pricing',
                id: id
            },
            success: function(response) {
                if(response.status == 'success') {                    
                    allOffers = response.data;
                    selectedOffer = response.default;
                    $('#visa-fee').html(parseFloat(response.default.first_visa_fee).toLocaleString('tr-TR') + "₺");
                    $('#fee').html(parseFloat(response.default.main_fee).toLocaleString('tr-TR') + "₺");
                    $('#insurance-fee').html(parseFloat(response.default.first_year).toLocaleString('tr-TR') + "₺");
                    $('#consultancy-fee').html(parseFloat(response.default.service_fee).toLocaleString('tr-TR') + "₺");
                    $('#card-fee').html(parseFloat(response.default.card_fee).toLocaleString('tr-TR') + "₺");
                    $('#total').html(parseFloat(response.default.general_total).toLocaleString('tr-TR') + "₺");
                } else {
                    toastr.error(response.message);
                }
            }
        });
        }
        
    }

    function showOffers() {
        $('#calculate_modal').css('display', 'none');
        $('#policy_list').css('display', 'flex');
        $('#offers-container').html('');
        allOffers.forEach((offer, index) => {
            $('#offers-container').append(`
            <div class="name-sec" style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px;">
                        <div class="head-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="Türkiye Sigorta / Ankara Sigorta">
                            ${offer.insurance_name}
                        </div>
                        <div class="alt-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            ${offer.policy_name}
                        </div>
                        <div class="alt-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            ${offer.total_discount}₺
                        </div>
                        <div class="alt-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            ${offer.first_year}₺
                        </div>
                        <div class="alt-hesapla-sec" style="width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <div class="end-price" style="display: flex; align-items: center; justify-content: space-between; gap: 4px;">
                                <label style="position: relative; transform: translateY(0px);left: 0; pointer-events: auto; color:black" for="offer-${offer.id}">${offer.general_total}₺</label>
                                <input style="box-shadow: 0 0 0; width: 20px;" id="offer-${offer.id}" name="price-sigorta" type="radio" ${index === 0 ? 'checked' : ''}>
                            </div>
                        </div>
                    </div>
            `);
        });
    }

    function selectLowestOffer() {
        const lowestOffer = allOffers.reduce((min, offer) => {
            return parseFloat(offer.general_total) < parseFloat(min.general_total) ? offer : min;
        }, allOffers[0]);

        document.getElementById(`offer-${lowestOffer.id}`).checked = true;
    }

    function changeOffer() {
        const _selectedOfferInput = document.querySelector('input[name="price-sigorta"]:checked');
        const _selectedOfferID = _selectedOfferInput.id.split('-')[1];
        const _selectedOffer = allOffers.find(offer => offer.id == _selectedOfferID);
        selectedOffer = _selectedOffer;
        $('#policy_list').css('display', 'none');
        openCalculateModal(customerInfo.id, customerInfo.name, customerInfo.surname, customerInfo.phone, customerInfo.birth_date, customerInfo.residence_type, customerInfo.client_type, customerInfo.country);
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

    // Kategori Modal Fonksiyonları
    let currentClientId = null;

    function openCategoryModal(id, name, surname) {
        currentClientId = id;
        $('#category-client-name').text(name + ' ' + surname);
        $('#category-select').val('');
        $('#category-description').val('');
        
        // Mevcut kategori bilgisini getir
        $.ajax({
            url: '../../api/v1.php',
            type: 'POST',
            data: {
                action: 'get_client_category',
                client_id: id
            },
            success: function(response) {
                if(response.status == 'success' && response.data) {
                    $('#category-select').val(response.data.category);
                    $('#category-description').val(response.data.cat_desc);
                }
            }
        });
        
        $('#category_modal').css('display', 'flex');
    }

    function saveCategory() {
        const category = $('#category-select').val();
        const description = $('#category-description').val().trim();

        if (!category) {
            toastr.error('Lütfen bir kategori seçiniz.');
            return;
        }

        if (!description) {
            toastr.error('Lütfen açıklama giriniz.');
            return;
        }

        $.ajax({
            url: '../../api/v1.php',
            type: 'POST',
            data: {
                action: 'update_client_category',
                client_id: currentClientId,
                category: category,
                description: description
            },
            success: function(response) {
                if(response.status == 'success') {
                    toastr.success('Kategori başarıyla güncellendi.');
                    $('#category_modal').css('display', 'none');
                    // Sayfayı yenile
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message || 'Bir hata oluştu.');
                }
            },
            error: function() {
                toastr.error('Bir hata oluştu.');
            }
        });
    }

    // İkamet kartı modal fonksiyonları
    function openResidenceCardModal(clientId) {
        // Modal açılmadan önce temizlik yap
        $('#residence-card-front').show();
        $('#residence-card-back').show();
        $('#residence-card-front').parent().find('div').remove();
        $('#residence-card-back').parent().find('div').remove();
        
        $.ajax({
            url: '../../api/v1.php',
            type: 'POST',
            data: {
                action: 'get_residence_card',
                client_id: clientId
            },
            success: function(response) {
                if(response.status == 'success') {
                    if(response.data.residence_card_front) {
                        $('#residence-card-front').attr('src', '/cdn/residence_card/' + response.data.residence_card_front);
                        $('#residence-card-front').show();
                    } else {
                        $('#residence-card-front').hide();
                        $('#residence-card-front').parent().append('<div style="padding: 20px; text-align: center; color: #666; border: 2px dashed #ddd; border-radius: 5px;">Ön yüz bulunamadı</div>');
                    }
                    
                    if(response.data.residence_card_back) {
                        $('#residence-card-back').attr('src', '/cdn/residence_card/' + response.data.residence_card_back);
                        $('#residence-card-back').show();
                    } else {
                        $('#residence-card-back').hide();
                        $('#residence-card-back').parent().append('<div style="padding: 20px; text-align: center; color: #666; border: 2px dashed #ddd; border-radius: 5px;">Arka yüz bulunamadı</div>');
                    }
                    
                    $('#residence_card_modal').css('display', 'flex');
                } else {
                    toastr.error(response.message || 'İkamet kartı bilgileri alınamadı.');
                }
            },
            error: function() {
                toastr.error('Bir hata oluştu.');
            }
        });
    }

    // İkamet kartı modal kapatma
    $(document).on('click', '.close-residence-card-modal', function() {
        $('#residence_card_modal').css('display', 'none');
        // Modal kapatıldığında temizlik yap
        $('#residence-card-front').show();
        $('#residence-card-back').show();
        $('#residence-card-front').parent().find('div').remove();
        $('#residence-card-back').parent().find('div').remove();
    });

    // Kategori modal kapatma
    $(document).on('click', '.close-category-modal', function() {
        $('#category_modal').css('display', 'none');
    });

    function openSigortaKesFromOffers() {
        // Önce sigorta teklifleri listesini aç
        showOffers();
    }

    function sigortaKesFromOffers() {
        const _selectedOfferInput = document.querySelector('input[name="price-sigorta"]:checked');
        if (!_selectedOfferInput) {
            toastr.error('Lütfen bir sigorta teklifi seçiniz.');
            return;
        }
        
        const _selectedOfferID = _selectedOfferInput.id.split('-')[1];
        const _selectedOffer = allOffers.find(offer => offer.id == _selectedOfferID);
        selectedOffer = _selectedOffer;
        
        // Teklif modalını kapat ve sigorta kes modalını aç
        $('#policy_list').hide();
        $('#sigorta-kes-modal').css('display', 'flex');
        $('#calculate_modal').hide();
    }

    function cancelSigortaKes() {
        $('#sigorta-kes-modal').hide()
        $('#policy_list').show()
        $('#sigorta-kes-tarihi').val('')
        $('#sigorta-kes-suresi').val('1')
    }

    function doSigortaKes() {
        const tarih = $('#sigorta-kes-tarihi').val()
        const sure = $('#sigorta-kes-suresi').val()
        if(!tarih) {
            toastr.error('Lütfen tarih seçiniz.')
            return
        }
        if(!sure) {
            toastr.error('Lütfen süre seçiniz.')
            return
        }

        if(tarih && sure) {
            console.log(selectedOffer)
            $.ajax({
                url: '../../api/v1.php',
                type: 'POST',
                data: {
                    action: 'sigorta_kes',
                    paket: selectedOffer.id,
                    tarih: tarih,
                    sure: sure,
                    client_id: customerInfo.id
                }
            }).done(function(response) {
                if(response.status == 'success') {
                    toastr.success('Sigorta kesim işlemi başarıyla tamamlandı.')
                    $('#sigorta-kes-modal').hide()
                    $('#calculate_modal').hide()
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message)
                }
            })
        }        
    }

    function closeOffers() {
        $('#policy_list').hide()
        $('#calculate_modal').css('display', 'flex')
    }
</script>



</html>
