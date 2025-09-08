<?php 
$redListeCount = StaticFunctions::dbQuery("SELECT COUNT(*) as count FROM clients WHERE status = 7 AND result = '2'", [], false)[0]['count'];
$olumluListeCount = StaticFunctions::dbQuery("SELECT COUNT(*) as count FROM clients WHERE status = 7 AND result = '1'", [], false)[0]['count'];
$getClientsStatus6Count = StaticFunctions::dbQuery("SELECT COUNT(*) as count FROM clients WHERE status = 6", [], false)[0]['count'];
?>

<?php if($user['type'] == '4') { ?>
<div style="position: fixed; top: 10px; right: 10px; z-index: 1000; display: flex; gap: 5px;">
    <button onclick="window.location.href='/merchant/admin/'" style="background: #4CAF50; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 11px; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.2); transition: all 0.3s ease;" onmouseover="this.style.background='#45a049'" onmouseout="this.style.background='#4CAF50'">Admin</button>
    <button onclick="window.location.href='/merchant/danisman/'" style="background: #2196F3; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 11px; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.2); transition: all 0.3s ease;" onmouseover="this.style.background='#1976D2'" onmouseout="this.style.background='#2196F3'">Danışman</button>
    <button onclick="window.location.href='/merchant/sigortaci/'" style="background: #FF9800; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 11px; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.2); transition: all 0.3s ease;" onmouseover="this.style.background='#F57C00'" onmouseout="this.style.background='#FF9800'">Sigortacı</button>
</div>
<?php } ?>

<style>
.root {}
.root {}
:root { --text-dark: #1f1f1f; --page-max: 1180px; --overlay-bg: #f6f1e1; --page-gutter: clamp(12px, 2vw, 24px); /* will be set via JS to nav width */ --content-max: 1180px; --cell-h: clamp(34px, 3.8vw, 46px); --cell-font: clamp(11px, 0.95vw, 14px); --active-bg: #ffeec2; }
.admin-navbar { width: 100% !important; padding: 0 var(--page-gutter) !important; margin: 25px auto 0; display: flex; justify-content: center; box-sizing: border-box; background: transparent !important; border: 0 !important; max-width: var(--page-max); position: relative; z-index: 10010; }
.admin-navbar ul { list-style: none; margin: 0; padding: 0; }
.admin-navbar > ul { display: flex; justify-content: center; gap: clamp(18px, 2.2vw, 32px); align-items: center; margin: 0 auto; }
    .admin-navbar a { text-decoration: none; display: inline-flex; align-items: center; gap: clamp(8px, 1vw, 14px); padding: clamp(10px, 1.2vw, 16px) clamp(16px, 1.8vw, 28px); border-radius: clamp(10px, 1vw, 14px); font-size: clamp(15px, 1.4vw, 20px); font-weight: 600; line-height: 1.2; color: var(--text-dark); background: transparent; box-shadow: none; transition: color .15s ease, transform .15s ease, background-color .15s ease; border: 0; outline: none; background-clip: padding-box; -webkit-tap-highlight-color: transparent; }
    .admin-navbar a:hover { transform: translateY(-1px); color: #000; }
    .admin-navbar > ul > li > a:hover { background: #ffd987ff; color: #000; }
    .admin-navbar a.aktif { font-weight: 600; }
.admin-navbar > ul > li { position: relative; }
.admin-navbar li > ul { display: none; position: absolute; top: calc(100% - 2px); left: 50%; transform: translateX(-50%); min-width: 240px; padding: 4px 0 0 0; border-radius: 8px; background: transparent; border: 0; box-shadow: none; filter: drop-shadow(0 8px 14px rgba(0,0,0,.10)); z-index: 10013; background-clip: padding-box; }
.admin-navbar li.open > ul { display: block; }
.admin-navbar li > ul > li { position: relative; padding: 0; margin: 4px 0 0 0; background: transparent; border: 0; line-height: 1; border-radius: 6px; overflow: visible; }
.admin-navbar li > ul > li:first-child { margin-top: 0; }
    /* first-level dropdown items (smaller than main navbar) */
    .admin-navbar li > ul > li > a { display: flex; width: 100%; justify-content: space-between; align-items: center; padding: 8px 10px; border-radius: 10px; background: #fff7dc; color: var(--text-dark); border: 0.5px solid rgba(0,0,0,.7); font-weight: 600; box-shadow: 0 4px 12px rgba(0,0,0,.12); transition: background .12s ease, box-shadow .12s ease; outline: none; background-clip: border-box; transform: translateZ(0); z-index: 10018; font-size: 14px; }
    .admin-navbar li > ul > li > a:hover { background: #ffeec2; box-shadow: none; }
    
/* sub-submenu sits slightly closer and aligned to parent li to reduce large gaps */
.admin-navbar li > ul > li > ul { top: 4px; left: calc(100% + 6px); margin-left: 0; z-index: 10050; box-shadow: 0 6px 14px rgba(0,0,0,0.12); border-radius: 6px; }
/* For left-edge top-level dropdowns (like the left-most 'Firmalar'), ensure nested menus are offset further right and slightly lower
   so they do not visually overlap the parent rounded button. */
.admin-navbar > ul > li:first-child ul > li > ul,
.admin-navbar > ul > li:first-child > ul > li > ul {
    /* anchor this submenu directly to the right edge of the parent LI
       use left:100% so it always sits beside the parent element, add a small gap */
    left: 100% !important;
    margin-left: 6px !important;
    top: 2px !important;
    transform: none !important;
    z-index: 10060 !important;
}
/* Always open sub-submenus to the right; remove left-opening behavior */
.admin-navbar li > ul > li > ul { left: calc(100% + 4px) !important; right: auto !important; }
/* remove hover gutters tied to left/right variants */
.admin-navbar li > ul > li > ul:before { content: none !important; }

/* slight nudge so submenus don't visually overlap the rounded box of their parent */
.admin-navbar li > ul > li > a { position: relative; z-index: 10022; }
/* sub-submenu links: slightly smaller than first-level dropdown */
.admin-navbar li > ul > li > ul li a { font-size: 13px; padding: 7px 10px; }
.admin-navbar a.current { background: transparent; color: #000; font-weight: 700; text-decoration: none; }
/* Top-level active (the section currently viewed): pill, yellow and bold */
.admin-navbar > ul > li.current-parent > a {
  background: #ffeec2;
  color: #000;
  border-radius: 999px;
}
/* Force 'Muhasebe' top-level button to use the provided color at all times */
/* Removed forced color for 2nd (Muhasebe) item to rely solely on active state */
/* Second-level active (dropdown containing current page): clearer highlight */
.admin-navbar li.current-section > a { background: #ffd987ff; color: #000; border: 0.5px solid rgba(0,0,0,.6); }
/* Inside an active second-level: siblings default görünümünü korur (yalnızca hover/aktif belirgin) */
/* While navigating the dropdown: hover is lighter, open is active yellow */
.admin-navbar li > ul > li:hover > a:not(.current) { background: #ffeec2 !important; color: #000; border-color: rgba(0,0,0,.65); box-shadow: 0 4px 12px rgba(0,0,0,.18); }
.admin-navbar li > ul > li.open > a { background: var(--active-bg) !important; color: #000; border-color: rgba(0,0,0,.65); box-shadow: 0 4px 12px rgba(0,0,0,.18); }
/* Third-level: hover lighter, open = active yellow */
.admin-navbar li > ul > li > ul > li:hover > a:not(.current) { background: #ffeec2 !important; color: #000; border-color: rgba(0,0,0,.5); box-shadow: 0 4px 12px rgba(0,0,0,.14); }
.admin-navbar li > ul > li > ul > li.open > a { background: var(--active-bg) !important; color: #000; border-color: rgba(0,0,0,.5); box-shadow: 0 4px 12px rgba(0,0,0,.14); }
/* Exact current link: strongest contrast, always overrides hover (nokta işaretini kaldırdık) */
.admin-navbar li > ul a.current { background: #ffd987ff !important; color: #000 !important; border: 0 !important; box-shadow: 0 6px 18px rgba(0,0,0,.18) !important; font-weight: 800 !important; }
/* Top-level açıkken (open) de aktif sayılır: sarı kal */
.admin-navbar > ul > li.open > a { background: var(--active-bg); color: #000; border-radius: 999px; border: 1px solid rgba(0,0,0,.2); box-shadow: 0 4px 14px rgba(0,0,0,.10); }
@media (max-width: 992px) {
  .admin-navbar > ul { flex-wrap: wrap; gap: 10px; }
  .admin-navbar li > ul { position: static; box-shadow: none; border: 0; padding: 6px 0 10px; background: transparent; }
  .admin-navbar li > ul > li > a:hover { background: #ffe9b0; }
}
/* Remove obsolete page title boxes across admin */
.title-box-1, .title-box-l { display: none !important; }
body > div[style*="position: fixed"][style*="right: 10px"] { display: none !important; }
.container-table, .container-text-shadow, .header-nav-container, .list-table, .table-container-fluid { max-width: var(--content-max, var(--page-max)) !important; margin-left: auto !important; margin-right: auto !important; box-sizing: border-box; padding-left: 0; padding-right: 0; }
.container-text-shadow { width: auto !important; }
.table-container-fix { box-sizing: border-box; }
.container-table, .container-text-shadow, .header-nav-container, .list-table, .table-container-fluid { max-width: var(--content-max, var(--page-max)) !important; margin-left: auto !important; margin-right: auto !important; }
/* Normalize table layout so headers align with rows */
.table-list { display: flex; flex-wrap: nowrap; gap: 0; align-items: stretch; position: relative; }
.table-list .table-item { box-sizing: border-box; margin: 0 !important; border: 1px solid #cfcab3; border-left-width: 0; background: inherit; height: var(--cell-h); display: flex; align-items: center; justify-content: center; line-height: 1.2; padding: 0 clamp(6px, 0.8vw, 10px); font-size: var(--cell-font); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; min-width: 0; }
.table-list .table-item:first-child { border-left-width: 1px; border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
.table-list .table-item:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
/* Header row appearance (usually first table-list after section title) */
.new-table > .table-list .table-item { background: #f3eedc; font-weight: 500; }
/* Data rows keep white background */
.table-container-fluid .table-list .table-item { background: inherit; font-weight: 500; }
/* Remove unintended inner paddings that break width sums */
.new-table { padding-left: 0 !important; padding-right: 0 !important; }
.list-table { box-shadow: none !important; margin: 0 !important; }
.table-container-fluid { overflow: visible !important; max-height: none !important; padding-left: 0 !important; padding-right: 0 !important; }
/* Ensure parent containers don't clip expanded inline cells */
.container-text-shadow, .container-table { overflow: visible !important; }
/* Responsive overflow controls: allow horizontal scroll instead of spilling */
/* Constrain tables within container without horizontal scrolling */
.table-container-fluid { overflow: visible !important; }
/* Compact layout without horizontal scroll: let columns flex-shrink and rebalance space */
@media (max-width: 1320px) {
  .table-list .table-item { flex: 1 1 0; }
  /* Give more room to Firma İsmi (1) and IBAN (4) */
  .table-list .table-item:nth-child(1) { flex: 2 1 0; }
  .table-list .table-item:nth-child(4) { flex: 2 1 0; }
  /* Banka (3) slightly smaller */
  .table-list .table-item:nth-child(3) { flex: .8 1 0; max-width: clamp(70px, 10vw, 120px); }
  /* İşlemler (7) a bit compact */
  .table-list .table-item:nth-child(7) { flex: .9 1 0; }
}
/* Prefer explicit data-col mapping if present */
.table-list .table-item[data-col="2"] { max-width: clamp(70px, 10vw, 120px) !important; flex: .8 1 0 !important; }
.table-list .table-item[data-col="0"] { flex: 2 1 0 !important; }
.table-list .table-item[data-col="3"] { flex: 2 1 0 !important; }
@media (max-width: 980px) {
  :root { --cell-h: clamp(30px, 6vw, 40px); --cell-font: clamp(10px, 1.8vw, 13px); }
  .table-list .table-item { padding: 0 clamp(3px, 1.2vw, 6px); }
}
.root {}
/* when a cell is expanded ensure it can overflow and wrap */
.table-item[data-expanded="1"] {
    overflow: visible !important;
    white-space: normal !important;
    z-index: 10060 !important;
    background: #fff !important;
}
.nav-backdrop { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: #fff7dc; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); z-index: 10005; opacity: 0; pointer-events: none; transition: opacity .18s ease; }
.nav-backdrop.show { opacity: 1; pointer-events: auto; }
.admin-navbar > ul > li:nth-of-type(1) > a::before,
.admin-navbar > ul > li:nth-of-type(2) > a::before,
.admin-navbar > ul > li:nth-of-type(3) > a::before,
.admin-navbar > ul > li:nth-of-type(4) > a::before,
.admin-navbar > ul > li:nth-of-type(5) > a::before {
    content: '';
    display: inline-block;
    width: clamp(16px, 1.2vw, 18px); height: clamp(16px, 1.2vw, 18px); margin-right: 6px; opacity: .9;
    background-repeat: no-repeat; background-position: center; background-size: contain;
}
.admin-navbar > ul > li:nth-of-type(1) > a::before {
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path fill='currentColor' d='M10 4l2 2h7a2 2 0 0 1 2 2v9a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h4z'/></svg>");
}
.admin-navbar > ul > li:nth-of-type(2) > a::before {
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path fill='currentColor' d='M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v3H2V6a2 2 0 0 1 2-2h1V3a1 1 0 1 1 2 0v1zM2 10h20v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8zm5 3a1 1 0 1 0 0 2h3a1 1 0 1 0 0-2H7z'/></svg>");
}
.admin-navbar > ul > li:nth-of-type(3) > a::before {
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path fill='currentColor' d='M3 6a3 3 0 0 1 3-3h12a1 1 0 1 1 0 2H6a1 1 0 0 0 0 2h13a2 2 0 0 1 2 2v7a3 3 0 0 1-3 3H7a4 4 0 0 1-4-4V6zm16 5h-3a1 1 0 1 0 0 2h3a1 1 0 1 0 0-2z'/></svg>");
}
.admin-navbar > ul > li:nth-of-type(4) > a::before {
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><g fill='currentColor'><path d='M4 6h9a2 2 0 1 0 0-2H4a1 1 0 0 0 0 2z'/><circle cx='15' cy='4' r='2'/><path d='M4 13h5a2 2 0 1 0 0-2H4a1 1 0 1 0 0 2z'/><circle cx='9' cy='12' r='2'/><path d='M4 20h13a2 2 0 1 0 0-2H4a1 1 0 0 0 0 2z'/><circle cx='17' cy='18' r='2'/></g></svg>");
}
.admin-navbar > ul > li:nth-of-type(5) > a::before {
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><g fill='currentColor'><path d='M4 20a1 1 0 0 1-1-1V5a1 1 0 1 1 2 0v14a1 1 0 0 1-1 1z'/><rect x='6' y='12' width='4' height='6' rx='1'/><rect x='11' y='9' width='4' height='9' rx='1'/><rect x='16' y='6' width='4' height='12' rx='1'/></g></svg>");
}
/* Relocated page subtitle (formerly header-list) */
.page-subtitle { 
  display: block; 
  margin: 10px 0 6px; 
  font-weight: 700; 
  font-size: clamp(13px, 1.2vw, 16px); 
  color: #000; 
}
/* Compact header-list when it stays in place */
.header-nav-container .header-list, .header-list {
  font-size: clamp(12px, 1.1vw, 15px);
  padding: 4px 8px;
}
</style>

<nav class="admin-navbar" style="width: 63.3vw; padding-left: 5vw;" role="navigation" aria-label="Yönetim menüsü">
    <ul>
        <li><a class="aktif">Firmalar</a>
            <ul>
                <li class="aktif"><a>Danışman</a>
                    <ul>
                        <li><a href="/merchant/admin/danisman-firma-olustur.php" class="alt-li aktif">Danışman Firma Oluştur</a></li>
                        <li><a href="/merchant/admin/danisman-listesi.php" class="alt-li aktif">Danışman Listesi</a></li>
                    </ul>
                </li>
                <li><a class="aktif">Sigorta Firması</a>
                    <ul>
                        <li><a href="/merchant/admin/sigorta-firma-olustur.php" class="alt-li aktif">Sigorta Firma Oluştur</a></li>
                        <li><a href="/merchant/admin/sigorta-firma-listesi.php" class="alt-li aktif">Sigorta Firma Listesi</a></li>
                    </ul>
                </li>
                <li><a class="aktif">Randevu Personel</a>
                    <ul>
                        <li><a href="/merchant/admin/randevu-personel-olustur.php" class="alt-li aktif">Randevu Personeli Oluştur</a></li>
                        <li><a href="/merchant/admin/randevu-personel-listesi.php" class="alt-li aktif">Randevu Personel Listesi</a></li>
                        <li><a href="/merchant/admin/randevu-personel-yetkilendirme.php" class="alt-li aktif">Randevu Personel Yetkilendirme</a></li>
                    </ul>
                </li>
                <li><a class="aktif">Pazarlamacı</a>
                    <ul>
                        <li><a href="/merchant/admin/pazarlamaci-olustur.php" class="alt-li aktif">Pazarlamacı Oluştur</a></li>
                        <li><a href="/merchant/admin/pazarlamaci-listesi.php" class="alt-li aktif">Pazarlamacı Listesi</a></li>
                    </ul>
                </li>
                <li><a class="aktif" href="/logout.php">Çıkış Yap</a></li>
            </ul>
        </li>
          <li><a class="aktif">Muhasebe</a>
            <ul>
                <li><a class="">Ran. Personel Muhasebe</a>
                    <ul>
                        <li><a href="#" class="alt-li">Onay Bekleyen Ödemeler</a></li>
                        <li><a href="#" class="alt-li">Ödeme Listesi</a></li>
                        <li><a href="#" class="alt-li">Hakedişler</a></li>
                    </ul>
                </li>
                <li class="aktif"><a>Danışman Muhasebe</a>
                    <ul>
                        <li><a href="/merchant/admin/d-odeme-bildirim-listesi.php" class="alt-li aktif">Ödeme Bildirim Listesi</a></li>
                        <li><a href="/merchant/admin/d-onaylanan-odeme-listesi.php" class="alt-li aktif">Onaylanan Ödeme Listesi</a></li>
                        <li><a href="/merchant/admin/d-reddedilen-odeme-listesi.php" class="alt-li aktif">Reddedilen Ödeme Listesi</a></li>
                    </ul>
                </li>
                <li class="aktif"><a>Sigorta Muhasebe</a>
                    <ul>
                        <li><a href="/merchant/admin/s-odeme-bildirim-listesi.php" class="alt-li aktif">Onay Bekleyen Ödemeler</a></li>
                        <li><a href="/merchant/admin/s-onaylanan-odeme-listesi.php" class="alt-li aktif">Onaylanan Ödeme Listesi</a></li>
                        <li><a href="/merchant/admin/s-reddedilen-odeme-listesi.php" class="alt-li aktif">Reddedilen Ödeme Listesi</a></li>
                        <li><a href="/merchant/admin/s-odeme-bildirim-formu.php" class="alt-li aktif">Ödeme Bildirim Formu</a></li>
                    </ul>
                </li>
            </ul>
        </li>
        <li><a class="aktif">Sigorta</a>
            <ul>
                <li><a class="aktif" href="/merchant/admin/onay-belgeli-police-listesi.php">Onay Belgeli Poliçe Listesi</a></li>
                <li><a class="aktif" href="/merchant/admin/red-belgeli-police-listesi.php">Red Belgeli Poliçe Listesi</a></li>
                <li><a class="aktif" href="/merchant/admin/iadesi-yapilmis-police-listesi.php">İadesi Yapılmış Poliçe Listesi</a></li>
                <li><a class="aktif" href="/merchant/admin/sigorta-hesaplama-robotu.php">Sigorta Hesaplama Robotu</a></li>
            </ul>
        </li>
        <li><a class="aktif">Tanımlama</a>
            <ul>
                <li class="aktif">
                    <a class="alt-li aktif">Banka İşlemleri</a>
                    <ul>
                        <li><a href="/merchant/admin/banka-tanimlama.php" class="alt-li aktif">Banka Tanımlama</a></li>
                        <li><a href="/merchant/admin/banka-listesi.php" class="alt-li aktif">Banka Listesi</a></li>
                    </ul>
                </li>
                <li><a class="aktif">Sigorta</a>
                    <ul>
                        <li><a href="/merchant/admin/sigorta-firma-tanimlama.php" class="alt-li aktif">Sigorta Firma Tanımlama</a></li>
                        <li><a href="/merchant/admin/police-firma-tanimlama.php" class="alt-li aktif">Poliçe Firma Tanınmlama</a></li>
                        <li><a href="/merchant/admin/police-eslestirme.php" class="alt-li aktif">Poliçe Eşleştirme</a></li>
                    </ul>
                </li>
                <li class="aktif"><a>Ülke & Harçlar</a>
                    <ul>
                        <li><a href="/merchant/admin/ulke-tanimlama.php" class="alt-li aktif">Ülke Tanımlama</a></li>
                        <li><a href="/merchant/admin/ulke-eslestirme.php" class="alt-li aktif">Ülke Eşleştirme</a></li>
                    </ul>
                </li>
                <li class="aktif"><a>Menü</a>
                    <ul>
                        <li><a class="alt-li aktif" href="/merchant/danisman">Danışman Girişi</a></li>
                        <li><a class="alt-li aktif" href="/merchant/sigortaci">Sigortacı Girişi</a></li>
                        <li><a class="alt-li aktif" href="/merchant/danisman">Pazarlamacı </a></li>
                    </ul>
                </li>
                <li><a href="/merchant/admin/sabit-veriler.php" class="alt-li aktif">Sabit Veriler</a></li>
            </ul>
        </li>
                <li><a class="aktif">Randevu</a>
            <ul>
                <li><a class="aktif" href="/merchant/admin/alinan-randevu-listesi.php">Alınan Randevu Listesi <?php if($getClientsStatus6Count > 0) { echo '<span style="color: red;">('.$getClientsStatus6Count.')</span>'; } ?></a></li>
                <li><a class="aktif" href="/merchant/admin/red-listesi.php">Red Listesi <?php if($redListeCount > 0) { echo '<span style="color: red;">('.$redListeCount.')</span>'; } ?></a></li>
                <li><a class="aktif" href="/merchant/admin/olumlu-liste.php">Olumlu Liste <?php if($olumluListeCount > 0) { echo '<span style="color: green;">('.$olumluListeCount.')</span>'; } ?></a></li>
                <li><a class="aktif" href="/merchant/admin/silinmis-musteri-listesi.php">Silinmiş Müşteri Listesi</a></li>
                <li><a class="aktif" href="/merchant/admin/ikamet-hesaplama-robotu.php">İkamet Hesaplama Robotu</a></li>
            </ul>
        </li>
    </ul>
</nav>

<script>
(function() {
    var root = document.currentScript.previousElementSibling;
    if (!root || !root.classList.contains('admin-navbar')) return;
    // Width sync: lock content width to nav UL width
    function applyContentWidthFromNav() {
        try {
            var ul = root.querySelector(':scope > ul');
            if (!ul) return;
            var rect = ul.getBoundingClientRect();
            var navW = (rect && rect.width) ? Math.round(rect.width) : 0;
            // keep content close to nav width but allow slightly larger (78% of viewport) so tables aren't too large
            var preferW = Math.round(window.innerWidth * 0.78);
            var finalW = Math.max(navW, Math.min(preferW, window.innerWidth - 40), 760);
            // never exceed viewport minus small margin
            finalW = Math.min(finalW, window.innerWidth - 40);
            document.documentElement.style.setProperty('--content-max', finalW + 'px');
        } catch(e){}
    }
    window.addEventListener('load', applyContentWidthFromNav);
    window.addEventListener('resize', function(){
        clearTimeout(window.__navSizeTimer);
        window.__navSizeTimer = setTimeout(applyContentWidthFromNav, 50);
    });
    applyContentWidthFromNav();
    var backdrop = document.querySelector('.nav-backdrop');
    if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.className = 'nav-backdrop';
        // insert backdrop before the nav so nav and dropdowns (higher z-index) appear above it
        document.body.insertBefore(backdrop, root);
    }
    function updateBackdrop() {
        var anyOpen = root.querySelector('li.open');
        if (anyOpen) backdrop.classList.add('show'); else backdrop.classList.remove('show');
    }
    function hasDropdown(link) { return link && link.parentElement && link.parentElement.querySelector(':scope > ul'); }
    function toggleOpen(li) {
        var parent = li.parentElement;
        Array.prototype.forEach.call(parent.children, function(sib) { if (sib !== li) sib.classList.remove('open'); });
        li.classList.toggle('open');
        updateBackdrop();
    }
    try {
        var here = location.pathname.replace(/\/+$/, '');
        var links = root.querySelectorAll('a[href]');
        links.forEach(function(a){
            var href = a.getAttribute('href');
            if (!href || href === '#') return;
            var url = new URL(href, location.origin);
            var path = url.pathname.replace(/\/+$/, '');
            var same = (here === path) || (here === '/merchant/admin' && path === '/merchant/admin/index.php') || (here === '/merchant/admin/' && path === '/merchant/admin/index.php');
            if (same) {
                a.classList.add('current');
                var li = a.closest('li');
                // find top-level ancestor <li>
                var top = li;
                while (top && !(top.parentElement && top.parentElement.parentElement && top.parentElement.parentElement.classList && top.parentElement.parentElement.classList.contains('admin-navbar'))) {
                    top = top.parentElement && top.parentElement.closest('li');
                }
                if (top) top.classList.add('current-parent');
                // find second-level ancestor <li> (the dropdown directly under top-level)
                var section = null;
                var cur = li;
                while (cur) {
                    var parentLi = cur && cur.parentElement && cur.parentElement.parentElement;
                    if (parentLi && parentLi.tagName && parentLi.tagName.toLowerCase() === 'li') {
                        var maybeNav = parentLi.parentElement && parentLi.parentElement.parentElement;
                        if (maybeNav && maybeNav.classList && maybeNav.classList.contains('admin-navbar')) {
                            section = cur; // cur is a second-level li
                            break;
                        }
                        // climb up by one level
                        cur = parentLi;
                    } else {
                        break;
                    }
                }
                if (section && !section.classList.contains('current-parent')) section.classList.add('current-section');
            }
        });
    } catch(e) {}
    // Move header-list under the table when page has a table, otherwise keep compact in place
    function relocateHeaderList() {
        try {
            var h = document.querySelector('.header-nav-container .header-list') || document.querySelector('.header-list');
            if (!h) return;
            // find a suitable container that holds the table/content
            var container = document.querySelector('.container-text-shadow') || document.querySelector('.container-table') || document.querySelector('.table-container-fluid');
            if (container) {
                // create target element and move text content
                var subtitle = document.createElement('div');
                subtitle.className = 'page-subtitle';
                // keep inner text only to avoid carrying inline widths
                subtitle.textContent = h.textContent.trim();
                // insert before first header row (.new-table) if exists; else at top
                var ref = container.querySelector('.new-table');
                if (ref && ref.parentElement === container) {
                    container.insertBefore(subtitle, ref);
                } else {
                    container.insertBefore(subtitle, container.firstChild);
                }
                // hide original header-list
                h.style.display = 'none';
            } else {
                // no table container on this page; just ensure header-list is compact
                h.classList.add('hl-compact');
            }
        } catch(err) {}
    }
    window.addEventListener('load', function(){ setTimeout(relocateHeaderList, 0); });
    // also attempt immediately in case target exists already (e.g., SSR order)
    relocateHeaderList();
    // reflect any pre-opened menus (server-side classes) in backdrop state
    updateBackdrop();
    root.addEventListener('click', function(e) {
        var a = e.target.closest('a');
        if (!a || !root.contains(a)) return;
        if (hasDropdown(a)) {
            e.preventDefault();
            toggleOpen(a.parentElement);
        }
    });
    // only clicks control open/close now; hovering won't open or close menus
    // Hover aç/kapa devre dışı: sadece tıklama ile kontrol
    // clicking on backdrop closes immediately
    backdrop.addEventListener('click', function(){
        root.querySelectorAll('li.open').forEach(function(li){ li.classList.remove('open'); });
        updateBackdrop();
    });

    // Hover behavior: open on pointerenter, close when leaving the nav area.
    // Also provide a touch fallback: pointerdown toggles on touch devices.
    // attach hover/touch handlers to any LI that has a direct submenu so nested menus open on hover
    try {
        var dropdownLis = root.querySelectorAll('li');
        dropdownLis.forEach(function(li){
            if (!li.querySelector(':scope > ul')) return; // no direct submenu
            // when pointer enters this li, open it and close siblings at same level
            li.addEventListener('pointerenter', function(e){
                Array.prototype.forEach.call(li.parentElement.children, function(sib){ if (sib !== li) sib.classList.remove('open'); });
                li.classList.add('open');
                updateBackdrop();
            });
            // touch devices: tap toggles this li
            li.addEventListener('pointerdown', function(e){
                if (e.pointerType === 'touch') {
                    e.preventDefault();
                    var opened = li.classList.contains('open');
                    Array.prototype.forEach.call(li.parentElement.children, function(sib){ if (sib !== li) sib.classList.remove('open'); });
                    if (!opened) li.classList.add('open'); else li.classList.remove('open');
                    updateBackdrop();
                }
            });
        });
    } catch(e) {}

    // Removed left/right auto-direction logic; submenus always open to the right

    // NOTE: do not auto-close on pointerleave — menus remain open until user clicks outside/backdrop

    // immediate close when clicking anywhere outside the nav
    document.addEventListener('click', function(e) {
        if (root.contains(e.target)) return; // clicks inside nav do nothing
        root.querySelectorAll('li.open').forEach(function(li){ li.classList.remove('open'); });
        updateBackdrop();
    });
    // Truncation helper: add title to truncated items and allow click-to-view full text
    function assignTruncationTitles() {
        // target common table items in page (not modifying server side)
        var items = document.querySelectorAll('.table-item');
        items.forEach(function(it){
            try {
                // skip truncation for known full-text columns: company name (col 0) and IBAN (col 3)
                // pages using .table-item often set a data-col attribute; prefer that, fallback to heuristic
                var col = it.getAttribute('data-col');
                if (col === '0' || col === '3' || it.classList.contains('no-trunc')) {
                    // ensure any previous handlers are removed
                    it.removeAttribute('data-fulltext');
                    it.removeAttribute('title');
                    if (it.__hasFullTextHandler) {
                        it.removeEventListener('click', showFullTextOnClick);
                        it.__hasFullTextHandler = false;
                    }
                    it.style.cursor = '';
                    return;
                }
                // reset attributes
                it.removeAttribute('data-fulltext');
                it.removeAttribute('title');
                // if overflowed horizontally, store full text
                if (it.scrollWidth > it.clientWidth) {
                    var txt = it.textContent.trim();
                    it.setAttribute('data-fulltext', txt);
                    it.setAttribute('title', txt);
                    // allow click to show a temporary popup with full text
                    it.style.cursor = 'pointer';
                    // attach listener only once
                    if (!it.__hasFullTextHandler) {
                        it.addEventListener('click', showFullTextOnClick);
                        it.__hasFullTextHandler = true;
                    }
                } else {
                    it.style.cursor = '';
                    if (it.__hasFullTextHandler) {
                        it.removeEventListener('click', showFullTextOnClick);
                        it.__hasFullTextHandler = false;
                    }
                }
            } catch(e){}
        });
    }
    function showFullTextOnClick(e) {
        var el = e.currentTarget;
        var txt = el.getAttribute('data-fulltext');
        if (!txt) return;
        var popup = document.createElement('div');
        popup.className = 'tmp-fulltext-popup';
        popup.textContent = txt;
        document.body.appendChild(popup);
        var rect = el.getBoundingClientRect();
        popup.style.position = 'fixed';
        popup.style.left = Math.min(rect.left, window.innerWidth - 360) + 'px';
        popup.style.top = Math.max(8, rect.bottom + 6) + 'px';
        popup.style.maxWidth = '340px';
        popup.style.background = '#fff';
        popup.style.border = '1px solid rgba(0,0,0,0.12)';
        popup.style.padding = '8px 10px';
        popup.style.boxShadow = '0 6px 18px rgba(0,0,0,0.12)';
        popup.style.zIndex = 11000;
        popup.style.borderRadius = '6px';
    // do NOT close when clicking inside the popup; clicking outside will close it
    // auto remove after 6s
    setTimeout(function(){ try{ if (popup && popup.parentNode) popup.remove(); }catch(e){} }, 6000);
        e.stopPropagation();
    }
    // run on load and resize (few ms debounce)
    window.addEventListener('load', assignTruncationTitles);
    window.addEventListener('resize', function(){ clearTimeout(window.__truncTimer); window.__truncTimer = setTimeout(assignTruncationTitles, 80); });
    // expose helpers so outer pages can re-run truncation logic after layout changes
    try { window.assignTruncationTitles = assignTruncationTitles; window.showFullTextOnClick = showFullTextOnClick; } catch(e){}
    // close full-text popups when clicking outside them or outside the triggering table items
    document.addEventListener('click', function(ev){
        // if click is inside a popup or on a table-item with data-fulltext, do nothing
        if (ev.target.closest && (ev.target.closest('.tmp-fulltext-popup') || ev.target.closest('.table-item[data-fulltext]'))) return;
        var popups = document.querySelectorAll('.tmp-fulltext-popup');
        popups.forEach(function(p){ try{ p.remove(); }catch(e){} });
    });
})();
</script>
