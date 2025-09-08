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
    <title>Ana Sayfa (Admin) - ikamethizmetleri.com</title>
    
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
    .table-item {
        border-radius: 4px !important;
    }

    /* allow cells to shrink for proper ellipsis */
    .table-list .table-item { min-width: 0 !important; }

    .table-container-fluid {
        overflow: visible !important;
        max-height: none !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        padding-bottom: 10px;
    }

    .list-table { box-shadow: unset !important; }
    /* Name/Date badges a bit smaller */
    .header-nav-container .title-box-l {
        font-size: 0.82rem; /* slightly smaller */
        padding: 8px 12px;
        min-width: 140px;
    }
    /* Force single-line cells with ellipsis and align with headers */
    .table-list { display: flex; flex-wrap: nowrap; gap: 6px; align-items: stretch; width: 100%; }
    .table-list .table-item { box-sizing: border-box; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.2; min-width: 0; flex: 0 1 auto; padding: 0 6px !important; }
    /* Company name (first cell) ellipsis */
    .list-table .table-list .table-item:first-child { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-align: left; }
    /* IBAN ellipsis */
    .list-table .table-list .table-item:nth-child(4) { white-space: nowrap; overflow: visible; text-overflow: clip; }
    /* Match header/data heights */
    :root { --row-h: clamp(40px, 4.2vw, 48px); --row-font: clamp(12px, 1.05vw, 15px); }
    .new-table > .table-list .table-item,
    .table-container-fluid .table-list .table-item { height: var(--row-h) !important; font-size: var(--row-font) !important; padding: 0 6px !important; }
    /* header cells slightly more rounded */
    .new-table > .table-list .table-item { border-radius: 8px; }
    /* Ensure overall container width follows navbar limits even if inline style differs */
    .container-table[style] { max-width: var(--content-max, 1180px) !important; }
    </style>
</head>


<body>

    


<?php require 'header.php'; ?>
    <div class="container-table" style="max-width: 100vw;">
        <div class="header-nav-container">
            <div class="title-box-l">
                <?php echo $user['name_surname']; ?>
            </div>
        
            <div class="title-box-l">
                <?php echo date('d.m.Y'); ?>
            </div>
        </div>

        <div class="container-text-shadow" style="width: 62vw; margin: auto">
           
            <form action="#">
            <div class="new-table" style="padding-right: 10px; padding-left: 8px;">
                    <div class="table-list" style="margin-top: 55px; padding-bottom: 20px;">
                        <div class="table-item" data-col="0" style="width: 250px; text-align: left;">
                            Firma İsmi
                        </div>
                
                        <div class="table-item" data-col="1" style="width: 130px; text-align: center;">
                            Ödeme Tarihi
                        </div>
                
                        <div class="table-item" data-col="2" style="width: 230px; text-align: left;">
                            Banka
                        </div>

                        <div class="table-item" data-col="3" style="width: 230px; text-align: left;">
                            IBAN
                        </div>
                        <div class="table-item" data-col="4" style="width: 130px; text-align: center;">
                            G. Süre
                        </div>
                
                        <div class="table-item" data-col="5" style="width: 125px; text-align: right;">
                            Tutar
                        </div>

                        <div class="table-item" data-col="6" style="width: 160px; text-align: center;">
                            İŞLEMLER
                        </div>

                    </div>

                </div>
                <div class="table-container-fluid">

                
            
            
                    <?php 
                    $getPendingPayments = StaticFunctions::dbQuery("SELECT * FROM payments WHERE status = 0",[],false);
                    if(empty($getPendingPayments)) {
                        echo '<div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item" style="width: 250px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 125px;">
                                    &nbsp;
                                </div>

                                <div class="" style="width: 160px;display: flex;gap: 10px;">
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>            
                    </div><div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item" style="width: 250px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 125px;">
                                    &nbsp;
                                </div>

                                <div class="" style="width: 160px;display: flex;gap: 10px;">
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>            
                    </div><div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item" style="width: 250px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 125px;">
                                    &nbsp;
                                </div>

                                <div class="" style="width: 160px;display: flex;gap: 10px;">
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>            
                    </div><div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item" style="width: 250px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 125px;">
                                    &nbsp;
                                </div>

                                <div class="" style="width: 160px;display: flex;gap: 10px;">
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>            
                    </div><div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item" style="width: 250px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 125px;">
                                    &nbsp;
                                </div>

                                <div class="" style="width: 160px;display: flex;gap: 10px;">
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>            
                    </div><div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item" style="width: 250px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 125px;">
                                    &nbsp;
                                </div>

                                <div class="" style="width: 160px;display: flex;gap: 10px;">
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>            
                    </div><div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item" style="width: 250px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 230px;">
                                    &nbsp;
                                </div>
                                <div class="table-item" style="width: 130px;">
                                    &nbsp;
                                </div>
                                
                                <div class="table-item" style="width: 125px;">
                                    &nbsp;
                                </div>

                                <div class="" style="width: 160px;display: flex;gap: 10px;">
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                    <div class="table-item" style="cursor: pointer;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>            
                    </div>';
                    }
                    foreach($getPendingPayments as $index => $payment) {
                        $bankInfo = StaticFunctions::dbQuery("SELECT * FROM bank_accounts WHERE id = ?",[$payment['account']],false);
                        $staffInfo = StaticFunctions::dbQuery("SELECT * FROM users WHERE id = ?",[$payment['owner']],false);
                        $creationDate = strtotime($payment['creation_date']);
                        $now = time();
                        $diff = $now - $creationDate;
                        $minutes = floor($diff / 60);
                        $seconds = $diff % 60;
                        // prepare display-friendly bank name (remove A.Ş. etc) and compact IBAN before output
                        $bn = preg_replace('/\b(a\.?s\.?|a\.\s?ş\.?|a\.ş\.|aş)\b/iu','',$bankInfo[0]['bank_name']);
                        $bn = trim($bn);
                        $iban_no_spaces = str_replace(' ','',$bankInfo[0]['iban']);
                        echo '<div class="new-table">
                        <div class="list-table">
                            <div class="table-list">
                                <div class="table-item" data-col="0" style="width: 250px; text-align: left; overflow: hidden;">'.htmlspecialchars($user['company_name'], ENT_QUOTES).'</div>
                                <div class="table-item" style="width: 130px;">'.date('d.m.Y', strtotime($payment['creation_date'])).'</div>
                                <div class="table-item" style="width: 180px; text-align: left;">'.htmlspecialchars($bn, ENT_QUOTES).'</div>
                                <div class="table-item" style="width: 200px; text-align: left; white-space: nowrap;">'.htmlspecialchars($iban_no_spaces, ENT_QUOTES).'</div>
                                <div class="table-item" style="width: 130px;"><span id="time-counter-'.$index.'" data-creation-date="'.$payment['creation_date'].'">'.$minutes.' dk</span></div>
                                <div class="table-item" style="width: 100px; text-align: right;">'.number_format($payment['amount'], 0, ',', '.').'</div>
                                <div class="" style="width: 160px;display: flex;gap: 10px;">
                                    <div onclick="updatePaymentStatus('.$payment['id'].', 1)" class="table-item" style="cursor: pointer; padding: 6px 8px;">ONAY</div>
                                    <div onclick="updatePaymentStatus('.$payment['id'].', 2)" class="table-item" style="cursor: pointer; padding: 6px 8px;">RED</div>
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
// Canlı süre güncelleme fonksiyonu
// Canlı süre güncelleme fonksiyonu (gün, saat, dakika formatında)
function updateTimeCounters() {
    const timeCounters = document.querySelectorAll('[id^="time-counter-"]');

    timeCounters.forEach(counter => {
        const creationDate = new Date(counter.getAttribute('data-creation-date'));
        const now = new Date();
        let diff = Math.floor((now - creationDate) / 1000); // seconds

        const days = Math.floor(diff / 86400);
        diff = diff % 86400;
        const hours = Math.floor(diff / 3600);
        diff = diff % 3600;
        const minutes = Math.floor(diff / 60);

    var parts = [];
    if (days > 0) parts.push(days + 'g');
    if (hours > 0) parts.push(hours + 's');
    counter.textContent = parts.join(' ');
    });
}

// Her saniye süreleri güncelle
setInterval(updateTimeCounters, 10000);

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
// Sync header column widths & text alignment to all data rows so columns line up
function syncTableColumns() {
    var header = document.querySelector('.new-table > .table-list');
    if (!header) return;
    var cols = header.querySelectorAll('.table-item[data-col]');
    var rows = document.querySelectorAll('.table-container-fluid .new-table .table-list');
    // build map colIndex -> {width, align}
    var map = {};
    cols.forEach(function(h){
        var idx = h.getAttribute('data-col');
        if (idx === null) return;
        var w = Math.max(0, Math.round(h.getBoundingClientRect().width));
        var align = window.getComputedStyle(h).textAlign || 'left';
        map[idx] = { width: w, align: align };
    });
    // apply map to rows by finding the first child with matching data-col or falling back by index
    rows.forEach(function(row){
        // collect direct child cells that represent columns (either .table-item or wrapper with .table-item children)
        var children = Array.prototype.slice.call(row.children);
        // if row children include wrapper for actions (no data-col), we will attempt to map by data-col attr on child elements
        Object.keys(map).forEach(function(colIdx){
            var info = map[colIdx];
            // find a child that has data-col == colIdx
            var target = children.find(function(ch){ return ch.getAttribute && ch.getAttribute('data-col') === colIdx; });
            if (!target) {
                // fallback: try to find .table-item inside children whose data-col matches
                for (var ci=0; ci<children.length; ci++){
                    var found = children[ci].querySelector && children[ci].querySelector('.table-item[data-col="' + colIdx + '"]');
                    if (found) { target = found; break; }
                }
            }
            // final fallback: try by numeric index position
            if (!target) {
                var pos = parseInt(colIdx,10);
                target = children[pos] || null;
            }
            if (!target) return;
            try{
                target.style.width = info.width + 'px';
                target.style.textAlign = info.align;
                // do not force ellipsis for company (0) and IBAN (3)
                if (colIdx === '0' || colIdx === '3') {
                    target.style.overflow = 'visible';
                    target.style.whiteSpace = 'nowrap';
                    target.style.textOverflow = 'clip';
                } else {
                    target.style.overflow = 'hidden';
                    target.style.textOverflow = 'ellipsis';
                    target.style.whiteSpace = 'nowrap';
                }
            }catch(e){}
        });
    });
}
window.addEventListener('load', function(){ setTimeout(syncTableColumns, 60); });
window.addEventListener('resize', function(){ clearTimeout(window.__syncCols); window.__syncCols = setTimeout(syncTableColumns, 120); });
// Re-run truncation helper (exposed by header.php) after syncing widths
window.addEventListener('load', function(){ setTimeout(function(){ try{ if (window.assignTruncationTitles) window.assignTruncationTitles(); }catch(e){} }, 140); });
</script>

<script>
// Abbreviate certain long fields (company name in col 0 and IBAN in col 3)
function abbreviateText(str) {
    if (!str) return '';
    // remove common words to shorten (Turkish examples)
    var stop = ['danışmanlık','danışman','ticaret','tic.','tac.','limited','ltd','ltd.','a.ş.','a.s.','anonim','kolektif','ve','&'];
    var s = str.toLowerCase();
    stop.forEach(function(w){ s = s.replace(new RegExp('\\b'+w+'\\b','gi'), ''); });
    s = s.replace(/\s{2,}/g,' ').trim();
    if (s.length <= 24) return s;
    // keep first 12 and last 8
    return s.substr(0,12).trim() + '…' + s.substr(-8).trim();
}

// Abbreviate certain long fields (company name in col 0 and IBAN in col 3)
function abbreviateColumns() {
    // abbreviations disabled per UI request — company name and IBAN show full values
    return;
}

window.addEventListener('load', function(){ setTimeout(function(){ try{ syncTableColumns(); abbreviateColumns(); if (window.assignTruncationTitles) window.assignTruncationTitles(); }catch(e){} }, 160); });
window.addEventListener('resize', function(){ clearTimeout(window.__abbr); window.__abbr = setTimeout(function(){ try{ syncTableColumns(); abbreviateColumns(); if (window.assignTruncationTitles) window.assignTruncationTitles(); }catch(e){} }, 200); });
</script>

<script>
// Toggle expansion inline for cells with data-fulltext
function collapseAllExpanded() {
    var expanded = document.querySelectorAll('.table-item[data-fulltext][data-expanded="1"]');
    expanded.forEach(function(cell){
        var abbr = cell.getAttribute('data-abbr') || cell.getAttribute('data-fulltext') || cell.textContent;
        cell.textContent = abbr;
        cell.setAttribute('data-expanded', '0');
        cell.style.whiteSpace = 'nowrap';
        cell.style.overflow = 'hidden';
    // restore visual styles
    cell.style.position = '';
    cell.style.left = '';
    cell.style.top = '';
    cell.style.zIndex = '';
    cell.style.background = '';
    cell.style.maxWidth = '';
    // restore synced width
    try{ syncTableColumns(); }catch(e){}
    });
}

function toggleExpandInline(e) {
    e.stopPropagation();
    var cell = e.currentTarget;
    var full = cell.getAttribute('data-fulltext');
    if (!full) return;
    var expanded = cell.getAttribute('data-expanded') === '1';
    if (expanded) {
        // collapse
        var abbr = cell.getAttribute('data-abbr') || full;
        cell.textContent = abbr;
        cell.setAttribute('data-expanded', '0');
        cell.style.whiteSpace = 'nowrap';
        cell.style.overflow = 'hidden';
        try{ syncTableColumns(); if (window.assignTruncationTitles) window.assignTruncationTitles(); }catch(e){}
    } else {
        // expand inline
        // collapse others first
        collapseAllExpanded();
        cell.textContent = full;
        cell.setAttribute('data-expanded', '1');
        cell.style.whiteSpace = 'normal';
        cell.style.overflow = 'visible';
        // position absolute inside the row so it overlays neighbors without affecting layout
        try{
            var row = cell.closest('.table-list');
            if(row){
                var crect = row.getBoundingClientRect();
                var crel = cell.getBoundingClientRect();
                cell.style.position = 'absolute';
                // align vertically to row top
                cell.style.top = '0px';
                // align left to current offset within row
                cell.style.left = (crel.left - crect.left) + 'px';
                cell.style.zIndex = 10080;
                cell.style.background = '#fff';
                // allow wide overlay up to viewport edge
                var avail = Math.max(360, window.innerWidth - crel.left - 32);
                cell.style.maxWidth = avail + 'px';
            } else {
                cell.style.position = 'relative';
            }
        }catch(e){ cell.style.position = 'relative'; }
        // remove fixed width so content can size
        cell.style.width = 'auto';
    }
}

// clicking outside any data-fulltext cell collapses expanded ones
document.addEventListener('click', function(ev){
    if (ev.target.closest && ev.target.closest('.table-item[data-fulltext]')) return;
    collapseAllExpanded();
});
</script>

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
