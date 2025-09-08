<?php
require_once '../../inc/class.functions.php';
$user = StaticFunctions::getUserCredentials();
if(!$user){ header('Location: /'); echo "<script>window.close();</script>"; exit; }
elseif($user['type']=='1'||$user['type']=='3'){ header('Location: /merchant/danisman'); exit; }
elseif($user['type']=='2'){ header('Location: /merchant/sigortaci'); exit; }
elseif($user['type']!='4'){ header('Location: /'); echo "<script>window.close();</script>"; exit; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width,initial-scale=1.0" />
<title>Red Belgeli Poliçe Listesi</title>

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
<base href="https://ikamethizmetleri.com/">
<link rel="stylesheet" href="style.css" />

<style>
	
/* ================= BASE VARS ================= */
.rbp-table,.rbp-table *{box-sizing:border-box}
.table-item,.rotated-item-text{background:#ffeec2!important}

.rbp-table{
  --gap:clamp(2px,.4vw,6px);
  --row-gap:clamp(24px,.5vw,8px);
  --row-h:clamp(32px,3.8vw,37px);

  /* Ad Soyad %20 küçük */
  --c-name:.65fr;      /* Ad Soyad */
  --c-date:.4fr;       /* B. Tarihi */
  --c-cons:.4fr;      /* Danışman Firma */

  /* 5 dikey kolon (Detaylar + 4 belge) */
  --doc-col:clamp(30px,2.8vw,34px);

  --c-polco:.4fr;     /* Poliçe Firması */
  --c-price:.3fr;     /* Poliçe Fiyatı */
  --c-ins:.3fr;        /* Sigorta Bedeli */
  --c-sel:.25fr;       /* Seçim */

  --doc-size:clamp(22px,2.6vw,30px); /* ikon boyutu */
  --rot-space:clamp(60px,6.2vw,84px);/* başlık üst boşluğu */

  overflow-x:auto; width:100%;
}

/* ================= GRID (başlık+satırlar aynı) ================= */
.rbp-table .table-list{
  display:grid!important;
  grid-template-columns:
    minmax(120px,var(--c-name))
    minmax(90px,var(--c-date))
    minmax(110px,var(--c-cons))
    repeat(5, var(--doc-col))
    minmax(130px,var(--c-polco))
    minmax(86px,var(--c-price))
    40px
    minmax(110px,var(--c-ins))
    minmax(48px,var(--c-sel));
  column-gap:var(--gap);
  row-gap:var(--row-gap);
  align-items:center;
  grid-auto-rows:minmax(var(--row-h),auto);
  width:100%;
}

/* ================= HÜCRELER ================= */
.rbp-table .table-list>*{ width:auto!important; margin-left:0!important; min-width:0; font-size:clamp(10px,1vw,13px) }
.rbp-table .table-item{
  display:flex; align-items:center;
  min-height:var(--row-h);
  padding:0 clamp(4px,.7vw,8px);
  white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
  border-radius:6px;
}
.rbp-table .table-list .col-date{ font-size:clamp(9px,.9vw,12px) }
.rbp-table .table-head .table-list .head-date{ font-weight:600; font-size:clamp(9px,.85vw,11.5px) }
.rbp-table .table-list .col-price{ font-size:clamp(10px,.95vw,13px); white-space:nowrap; overflow:hidden; text-overflow:ellipsis }

/* ================= DİKEY İKON SÜTUNLARI (SATIRLAR) ================= */
.rbp-table .wideomancho,.rbp-table .rotated-item{ display:contents!important }
.rbp-table .list-item{
  width:100% !important;
  aspect-ratio:1/1 !important;              /* kare */
  display:grid; place-items:center; margin:0!important;
}
.rbp-table .list-item img{ width:var(--doc-size); height:var(--doc-size); object-fit:contain }

/* ================= DİKEY BAŞLIK DÜZELTME ================= */
/* Eski temadaki absolute/left/top/rotate vb. her şeyi sıfırla */
.rbp-table .table-head .rotated-item,
.rbp-table .table-head .rotated-item-div,
.rbp-table .table-head .rotated-item-text{
  position: static !important;
  left:auto !important; right:auto !important; top:auto !important; bottom:auto !important;
  margin:0 !important; padding:0 !important;
  transform:none !important;
}
/* Başlık kapsayıcılarını gridden “şeffaf” yap: her başlık kendi kolonuna otursun */
.rbp-table .table-head .wideomancho,
.rbp-table .table-head .rotated-item,
.rbp-table .table-head .rotated-item-div{
  display: contents !important;
}
/* Başlık satırına üst boşluk */
.rbp-table .table-head .table-list{
  margin-top: calc(var(--row-h) + var(--row-gap)) !important;
}
/* Dikey başlık: tam kolon ortası + eşit boy */
.rbp-table .table-head .rotated-item-text{
  writing-mode: vertical-rl;
  text-orientation: mixed;
  inline-size: var(--doc-col);   /* genişlik = ikon kolonu */
  block-size: var(--row-h);      /* yükseklik = satır yüksekliği */
  display: flex; align-items: center; justify-content: center;
  place-self: end center;        /* alt hizalı + yatay ortalı */
  line-height: 1; border-radius: 6px; font-weight: 600; text-align: center;
  background:#ffeec2 !important;
  box-shadow:0 0 0 1px rgba(0,0,0,.04) inset;
  height:100px;
  position:relative;
  margin-top:-60px !important;
}

/* ================= ALT ÖZET BANDI ================= */
.square-team-squads .table-list{
  display:grid!important;
  grid-template-columns:minmax(120px,1.1fr) minmax(120px,1.1fr) minmax(220px,1.8fr) minmax(110px,.9fr) minmax(170px,1fr);
  column-gap:var(--gap); row-gap:var(--row-gap); align-items:center;
}
.square-team-squads .table-item{ background:#ffeec2!important; border-radius:6px }
#bildirimGonderBtn{ display:flex; align-items:center; justify-content:center; padding:0 14px; white-space:nowrap; font-weight:600 }
.select-btn.selected{ background:#4caf50!important }

/* ================= MODAL ================= */
.rbp-modal{ position:fixed; inset:0; background:rgba(0,0,0,.35); display:none !important; align-items:center; justify-content:center; z-index:9999 }
.rbp-modal.is-open{ display:flex !important }
.rbp-modal__card{ background:#fff; color:#222; width:min(700px,92vw); max-height:85vh; overflow:auto; border-radius:12px; padding:18px 20px; box-shadow:0 8px 30px rgba(0,0,0,.25) }
.rbp-modal__card h3{ margin:0 0 10px; font-size:18px }
.rbp-modal__row{ display:grid; grid-template-columns:160px 1fr; gap:8px 14px }
.rbp-modal__row div{ padding:6px 8px; border-radius:6px; background:#f5f5f5 }
.rbp-modal__close{ margin-top:14px; display:inline-block; padding:8px 14px; border-radius:8px; background:#222; color:#fff; cursor:pointer }
.dot-btn{ width:100%; height:100%; display:grid; place-items:center; border-radius:8px; background:#ffeec2; font-weight:700; font-size:16px; line-height:1 }

/* ================= Responsive ================= */
@media (max-width:1200px){
  .rbp-table{ --c-name:1.4fr; --c-date:.72fr; --c-cons:1.05fr; --c-polco:1.0fr; --c-price:.6fr; --c-ins:.85fr }
}
@media (max-width:980px){
  .rbp-table{ --row-h:clamp(30px,5.4vw,38px); --c-name:1.35fr; --c-date:.68fr; --c-cons:.98fr; --c-polco:.95fr; --c-price:.58fr; --c-ins:.8fr }
  .rbp-table .table-list>*{ font-size:clamp(9px,2.2vw,12px) }
}
</style>
</head>
<body>
<?php require_once 'header.php'; ?>

<div class="container-table" style="max-width:1600px">
  <div class="header-nav-container">
    <div class="title-box-l"><?= htmlspecialchars($user['name_surname']??'',ENT_QUOTES,'UTF-8') ?></div>
    <div class="header-list">Red Belgeli Poliçe Listesi</div>
    <div class="title-box-l"><?= date('d.m.Y') ?></div>
  </div>

  <div class="rbp-table">
    <!-- Başlık -->
    <div class="new-table table-head" style="padding-right:4px;padding-bottom:8px">
      <div class="table-list" style="padding-bottom:4px">
        <div class="table-item">Ad Soyad</div>
        <div class="table-item col-date head-date">B. Tarihi</div>
        <div class="table-item">Danışman Firma</div>

        <div class="wideomancho">
          <div class="rotated-item"><div class="rotated-item-div"><div class="rotated-item-text">Detaylar</div></div></div>
          <div class="rotated-item"><div class="rotated-item-div"><div class="rotated-item-text">Red Belgesi</div></div></div>
          <div class="rotated-item"><div class="rotated-item-div"><div class="rotated-item-text">Randevu PDF</div></div></div>
          <div class="rotated-item"><div class="rotated-item-div"><div class="rotated-item-text">Pasaport</div></div></div>
          <div class="rotated-item"><div class="rotated-item-div"><div class="rotated-item-text">Sigorta Poliçe</div></div></div>
        </div>

        <div class="table-item">Poliçe Firması</div>
        <div class="table-item">Poliçe Fiyatı</div>

        <div class="wideomancho">
          <div class="rotated-item"><div class="rotated-item-div"><div class="rotated-item-text">İndirim Oranı</div></div></div>
        </div>

        <div class="table-item">Sigorta Bedeli</div>
        <div class="rotated-item-div list-item" style="visibility:hidden"><img width="40" height="40" src="https://img.icons8.com/ios/100/instagram-check-mark.png" alt=""></div>
      </div>
    </div>

    <!-- İçerik -->
    <form action="#">
      <div class="table-container-fluid">
        <?php
        $renderedCountTotal = 0;
        $rows = StaticFunctions::dbQuery(
          "SELECT * FROM clients WHERE status = 7 AND result = '2' AND insurance_policy IS NOT NULL AND insurance_policy != '' AND refund = 0",
          [], false
        );

        if ($rows) {
          foreach ($rows as $client) {
            $companyName='';
            $u = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id'=>$client['created_by']], false);
            if (isset($u[0]) && empty($u[0]['merchant_id'])) {
              $m = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id'=>$u[0]['refferal_code']], false);
              $companyName = $m[0]['company_name'] ?? '';
            } else { $companyName = $u[0]['company_name'] ?? ''; }

            $policyCompanyName=''; $policyPrice=''; $discountRate=''; $insuranceAmount='';
            $policyPriceRaw=0.0; $insId=''; $insName='';

            if (!empty($client['insurance_policy'])) {
              $issued = StaticFunctions::dbQuery(
                "SELECT * FROM issued_insurances WHERE (clientId = :cid OR (clientId = 0 AND userId = :uid)) AND status = 1",
                ['cid'=>$client['id'],'uid'=>$client['created_by']], false
              );
              if ($issued) {
                $match = StaticFunctions::dbQuery("SELECT * FROM insurance_match WHERE id = :id", ['id'=>$issued[0]['matchId']], false);
                if ($match) {
                  $pol = StaticFunctions::dbQuery("SELECT * FROM policy_companies WHERE id = :id", ['id'=>$match[0]['policy_id']], false);
                  $ins = StaticFunctions::dbQuery("SELECT * FROM insurance_companies WHERE id = :id", ['id'=>$match[0]['insurance_id']], false);
                  if ($pol && $ins) {
                    $policyCompanyName = $pol[0]['name'] ?? '';
                    $insId = $ins[0]['id'] ?? '';
                    $insName = $ins[0]['company_name'] ?? '';
                    $policyPriceRaw = (float)($issued[0]['price'] ?? 0);
                    $priceNoTL = number_format($policyPriceRaw, 0, ',', '.');   /* TL yazısı yok */
                    $policyPrice = mb_substr($priceNoTL, 0, 8, 'UTF-8');

                    /* Danışman fee */
                    $consultantFee = 0;
                    $me = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id'=>$client['created_by']], false);
                    if ($me) {
                      $c = $me[0];
                      if (!empty($c['merchant_id'])) { $consultantFee = (int)($c['fee'] ?? 0); }
                      else {
                        $mc = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = :id", ['id'=>$c['refferal_code'] ?? 0], false);
                        if ($mc) $consultantFee = (int)($mc[0]['fee'] ?? 0);
                      }
                    }
                    $totalDiscount = (float)($match[0]['discount'] ?? 0) + (float)$consultantFee;
                    $discountRate = $totalDiscount.'%';
                    $insuranceAmount = number_format($policyPriceRaw*(1-$totalDiscount/100),0,',','.').' TL';
                  }
                }
              }
            }

            $creationDisplay = isset($client['creation_date']) ? date('d.m.Y', strtotime($client['creation_date'])) : '';
            $creationDisplay = mb_substr($creationDisplay,0,10,'UTF-8');

            $detailPayload = [
              "Ad Soyad"       => trim(($client["name"]??"")." ".($client["surname"]??"")),
              "B. Tarihi"      => $creationDisplay,
              "Danışman Firma" => $companyName,
              "Poliçe Firması" => $policyCompanyName,
              "Poliçe Fiyatı"  => $policyPrice,
              "İndirim Oranı"  => $discountRate,
              "Sigorta Bedeli" => $insuranceAmount
            ];
            ?>
            <div class="new-table">
              <div class="table-list">
                <div class="table-item"><?= htmlspecialchars(($client['name']??'').' '.($client['surname']??''),ENT_QUOTES,'UTF-8') ?></div>
                <div class="table-item col-date"><?= htmlspecialchars($creationDisplay,ENT_QUOTES,'UTF-8') ?></div>
                <div class="table-item"><?= htmlspecialchars(mb_substr($companyName,0,12,'UTF-8'),ENT_QUOTES,'UTF-8') ?></div>

                <div class="rotated-item">
                  <div class="rotated-item-div list-item">
                    <button type="button" class="dot-btn details-btn"
                      data-details='<?= htmlspecialchars(json_encode($detailPayload,JSON_UNESCAPED_UNICODE),ENT_QUOTES,'UTF-8') ?>'>…</button>
                  </div>
                  <div class="rotated-item-div list-item">
                    <img src="https://img.icons8.com/ios-filled/50/search-more.png"
                         onclick="window.open('/cdn/result_files/<?= rawurlencode($client['result_file']??'') ?>','_blank','width=600,height=400')" alt="">
                  </div>
                  <div class="rotated-item-div list-item">
                    <img src="https://img.icons8.com/material-sharp/24/stack-of-photos.png"
                         onclick="window.open('/cdn/appointments/<?= rawurlencode($client['appointment_pdf']??'') ?>','_blank','width=600,height=400')" alt="">
                  </div>
                  <div class="rotated-item-div list-item">
                    <img src="https://img.icons8.com/material-sharp/24/stack-of-photos.png"
                         onclick="window.open('/cdn/passport/<?= rawurlencode($client['passport_image']??'') ?>','_blank','width=600,height=400')" alt="">
                  </div>
                  <div class="rotated-item-div list-item">
                    <img src="https://img.icons8.com/material-sharp/24/stack-of-photos.png"
                         onclick="window.open('/cdn/policies/<?= rawurlencode($client['insurance_policy']??'') ?>','_blank','width=600,height=400')" alt="">
                  </div>
                </div>

                <div class="table-item"><?= htmlspecialchars($policyCompanyName,ENT_QUOTES,'UTF-8') ?></div>
                <div class="table-item col-price"><?= htmlspecialchars($policyPrice,ENT_QUOTES,'UTF-8') ?></div>
                <div class="table-item discount-col"><?= htmlspecialchars($discountRate,ENT_QUOTES,'UTF-8') ?></div>
                <div class="table-item"><?= htmlspecialchars($insuranceAmount,ENT_QUOTES,'UTF-8') ?></div>

                <div class="rotated-item-div list-item select-btn"
                     data-price="<?= htmlspecialchars($policyPriceRaw,ENT_QUOTES,'UTF-8') ?>"
                     data-client-id="<?= (int)($client['id']??0) ?>"
                     data-insurance-company-id="<?= htmlspecialchars($insId,ENT_QUOTES,'UTF-8') ?>"
                     data-insurance-company-name="<?= htmlspecialchars($insName,ENT_QUOTES,'UTF-8') ?>"
                     style="cursor:pointer">
                  <img width="40" height="40" src="https://img.icons8.com/ios/100/instagram-check-mark.png" alt="">
                </div>
              </div>
            </div>
            <?php
          }
          $renderedCountTotal = count($rows);
        }

        /* Boş satırlar – Detaylar butonu yok */
        if ($renderedCountTotal < 10) {
          for ($i=0; $i<10-$renderedCountTotal; $i++) {
            echo '
            <div class="new-table"><div class="table-list">
              <div class="table-item"></div>
              <div class="table-item col-date"></div>
              <div class="table-item"></div>
              <div class="rotated-item">
                <div class="rotated-item-div list-item"></div>
                <div class="rotated-item-div list-item"></div>
                <div class="rotated-item-div list-item"></div>
                <div class="rotated-item-div list-item"></div>
                <div class="rotated-item-div list-item"></div>
              </div>
              <div class="table-item"></div>
              <div class="table-item col-price"></div>
              <div class="table-item discount-col"></div>
              <div class="table-item"></div>
              <div class="rotated-item-div list-item"></div>
            </div></div>';
          }
        }
        ?>
      </div>
    </form>
  </div>

  <!-- Alt band -->
  <div class="table-buttons-container" style="justify-content:space-between">
    <div class="square-team-squads">
      <div class="table-list">
        <div class="table-item">-</div>
        <div class="table-item">-</div>
        <div class="table-item">-</div>
        <div class="table-item" id="toplamFiyat">0 TL</div>
        <div class="table-item" id="bildirimGonderBtn">Bildirim Gönder</div>
      </div>
    </div>
    <div class="buttons-tablemax" style="display:flex;align-items:center;gap:6px">
      <div class="table-button" id="secilenlerSayisi">Seçilenler (0)</div>
      <div class="table-button">Ana Sayfa</div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="rbp-modal" id="rbpModal">
  <div class="rbp-modal__card">
    <h3>Satır Detayları</h3>
    <div class="rbp-modal__row" id="rbpModalContent"></div>
    <span class="rbp-modal__close" id="rbpModalClose">Kapat</span>
  </div>
</div>

<script>
/* kaçak \n temizliği */
document.addEventListener('DOMContentLoaded',function(){
  var r=document.querySelector('.rbp-table'); if(!r) return;
  var w=document.createTreeWalker(r,NodeFilter.SHOW_TEXT,null), fix=[];
  while(w.nextNode()){ var t=w.currentNode; if(t&&t.nodeValue&&t.nodeValue.indexOf('\\n')!==-1) fix.push(t) }
  fix.forEach(function(n){ n.nodeValue=n.nodeValue.replace(/\\n/g,'') })
});

function formatTL(num){ return num.toLocaleString('tr-TR',{maximumFractionDigits:0})+' TL' }
function showToast(m,t){ t=t||'info'; let c=document.getElementById('toast-container'); if(!c){ c=document.createElement('div'); c.id='toast-container'; c.style.cssText='position:fixed;top:20px;right:20px;z-index:9999;max-width:300px'; document.body.appendChild(c) } const x=document.createElement('div'); x.style.cssText='background:'+(t==='success'?'#4CAF50':t==='error'?'#f44336':'#2196F3')+';color:#fff;padding:10px 14px;margin-bottom:8px;border-radius:4px;box-shadow:0 2px 5px rgba(0,0,0,.2);font-size:13px;opacity:0;transform:translateX(100%);transition:all .25s'; x.textContent=m; c.appendChild(x); setTimeout(function(){x.style.opacity='1';x.style.transform='translateX(0)'},80); setTimeout(function(){x.style.opacity='0';x.style.transform='translateX(100%)'; setTimeout(function(){if(x.parentNode)x.parentNode.removeChild(x)},250)},2600) }

function updateSecim(){
  let count=0,total=0, selInsName=null, selInsId=null;
  document.querySelectorAll('.select-btn.selected').forEach(function(btn){
    count++; total += parseFloat(btn.getAttribute('data-price'))||0;
    const iid = btn.getAttribute('data-insurance-company-id');
    if(iid){ if(selInsId===null){ selInsId=iid; selInsName=btn.getAttribute('data-insurance-company-name'); }
      else if(selInsId!==iid){ alert('Farklı sigorta şirketlerinden poliçe seçemezsiniz!'); btn.classList.remove('selected'); return; } }
  });
  document.getElementById('secilenlerSayisi').textContent='Seçilenler ('+count+')';
  document.getElementById('toplamFiyat').textContent=formatTL(total);
  updateInsuranceCompanyInfo(selInsId, selInsName);
}

function updateInsuranceCompanyInfo(id,name){
  const box=document.querySelector('.square-team-squads .table-list');
  if(id&&name){
    const fd=new FormData(); fd.append('action','get_insurance_company_info'); fd.append('insurance_company_id',id);
    fetch('/api/v1.php',{method:'POST',body:fd}).then(r=>r.json()).then(d=>{
      if(d.status==='success'){
        box.innerHTML='<div class="table-item">'+(d.bank||'Banka bilgisi yok')+'</div>'+
                      '<div class="table-item">'+(d.account_holder||'Hesap sahibi yok')+'</div>'+
                      '<div class="table-item">'+(d.iban||'IBAN yok')+'</div>'+
                      '<div class="table-item" id="toplamFiyat">'+document.getElementById('toplamFiyat').textContent+'</div>'+
                      '<div class="table-item" id="bildirimGonderBtn">Bildirim Gönder</div>';
      }
    }).catch(()=>{});
  }else{
    box.innerHTML='<div class="table-item">-</div><div class="table-item">-</div><div class="table-item">-</div><div class="table-item" id="toplamFiyat">0 TL</div><div class="table-item" id="bildirimGonderBtn">Bildirim Gönder</div>';
  }
}

document.addEventListener('click',function(e){
  const btn=e.target.closest('.select-btn'); if(!btn) return;
  const iid=btn.getAttribute('data-insurance-company-id');
  if(!btn.classList.contains('selected')){
    const selected=document.querySelectorAll('.select-btn.selected');
    if(selected.length>0){
      const firstId=selected[0].getAttribute('data-insurance-company-id');
      if(firstId && iid && firstId!==iid){ alert('Farklı sigorta şirketlerinden poliçe seçemezsiniz!'); return; }
    }
  }
  btn.classList.toggle('selected'); updateSecim();
});

document.addEventListener('click',function(e){ if(e.target.id==='bildirimGonderBtn'){ sendPaymentNotification(); } });

function sendPaymentNotification(){
  const selected=document.querySelectorAll('.select-btn.selected');
  if(selected.length===0){ showToast('Lütfen en az bir poliçe seçin!','error'); return; }
  const payload=[]; let insuranceCompanyId=null;
  selected.forEach(function(b){
    const cid=b.getAttribute('data-client-id'); const price=parseFloat(b.getAttribute('data-price'))||0; const iid=b.getAttribute('data-insurance-company-id');
    if(cid) payload.push({clientId:cid,price:price}); if(!insuranceCompanyId) insuranceCompanyId=iid;
  });
  if(payload.length===0){ showToast('Müşteri bilgileri alınamadı!','error'); return; }
  const fd=new FormData(); fd.append('action','send_payment_notification'); fd.append('selected_data',JSON.stringify(payload)); fd.append('insurance_company_id',insuranceCompanyId);
  fetch('/api/v1.php',{method:'POST',body:fd}).then(r=>r.json()).then(d=>{
    if(d.status==='success'){ showToast('Ödeme bildirimi gönderildi!','success'); document.querySelectorAll('.select-btn.selected').forEach(b=>b.classList.remove('selected')); updateSecim(); }
    else{ showToast('Hata: '+d.message,'error'); }
  }).catch(()=>{ showToast('Bildirim gönderilirken bir hata oluştu!','error'); });
}

/* Modal – is-open sınıfı ile */
(function(){
  const modal=document.getElementById('rbpModal');
  const content=document.getElementById('rbpModalContent');
  const closeBtn=document.getElementById('rbpModalClose');

  function openModal(){ modal.classList.add('is-open'); }
  function closeModal(){ modal.classList.remove('is-open'); }

  document.addEventListener('click',function(e){
    const btn=e.target.closest('.details-btn'); if(!btn) return;
    try{
      const data = JSON.parse(btn.getAttribute('data-details')||'{}');
      const rows = Object.entries(data).map(([k,v])=>`<div>${k}</div><div>${v || '-'}</div>`).join('');
      content.innerHTML = rows; openModal();
    }catch(err){ console.error('Detay parse hatası:',err); }
  });

  closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e)=>{ if(e.target===modal) closeModal(); });
})();

updateSecim();
</script>
</body>
</html>
