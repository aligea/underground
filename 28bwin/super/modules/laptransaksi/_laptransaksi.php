<?php
//-- router
$app->get('/laptransaksi', 'get_laptransaksi')->name('laptransaksi-view');
$app->post('/laptransaksi', 'post_laptransaksi')->name('laptransaksi-view');
$app->post('/laptransaksi/view-data', 'viewdata')->name('laptransaksi-view');
$app->get('/laptransaksi/print', 'printlaptransaksi')->name('laptransaksi-view');
$app->get('/laptransaksi/export', 'exportdata')->name('laptransaksi-view');

//-- controller
function post_laptransaksi() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->display(basepath . '/modules/laptransaksi/view-laptransaksi.tpl');
}

function get_laptransaksi() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('content', basepath . '/modules/laptransaksi/view-laptransaksi.tpl');
    $smarty->display(basepath . "/modules/main.tpl");
}

function viewdata() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());


    $smarty->display(basepath . '/modules/laptransaksi/viewdata-laptransaksi.tpl');
}

function printlaptransaksi() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
    
    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());
    $smarty->assign('tglmulai', $tglmulai);
    $smarty->assign('tglakhir', $tglakhir);
    $smarty->display(basepath . '/modules/laptransaksi/print-laptransaksi.tpl');
}

function fetchdata() {
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $filterdata = $request->params('pilihfilter');
    $halaman = $request->params('halaman');
    $cari = $request->params('cari');
    $tglmulai = ($request->params('tglmulai')!="") ? date('Y-m-d', strtotime($request->params('tglmulai'))) : "" ;
    $tglakhir = ($request->params('tglakhir')!="") ? date('Y-m-d', strtotime($request->params('tglakhir'))) : "" ;


    $jenis = $request->params('jenis_pengiriman');
    $filter_jenis = "";
    if($jenis != ''){
        $filter_jenis = " AND A.jenis_pengiriman = '$jenis' ";
    }

    $filter_range = "";
    if ($tglmulai != "" && $tglakhir !="") {
        $filter_range = " AND A.tanggal BETWEEN '$tglmulai' AND '$tglakhir' ";
    }

    $suratjalan = $request->params('no_suratjalan');
    $filter_suratjalan = "";
    if($suratjalan == 'true') $filter_suratjalan = " AND C.kode_suratjalan IS NOT NULL ";
    if($suratjalan == 'false') $filter_suratjalan = " AND C.kode_suratjalan IS NULL ";

    $filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

    $db = mysqliConnection();
    $sql = "SELECT A.*, B.nama as banktujuan, B.rekening as rekeningtujuan
            FROM tb_headtrans A LEFT JOIN tb_bank B ON A.bank_tujuan = B.id
            WHERE A.id IS NOT NULL $filter_range
            ORDER BY A.tanggal ASC, A.waktu ASC ";

    $databody = izy::getAll($sql);
    $total = $total_kredit = $total_debet = $hasil = 0;
    foreach ($databody as $key => $value) {
        $jumlah = $value['total'];

        if($value['jenis'] == "kredit"){
            $databody[$key]['kredit'] = $jumlah;
            $databody[$key]['debet'] = 0;
            $databody[$key]['kredit_'.$value['nofak']] = $jumlah;
            $kolom_tambahan['kredit_'.$value['nofak']] = 'kredit_'.$value['nofak'];
            $datahead['kredit_'.$value['nofak']] = $value['nofak'];
            $kolom_total['kredit_'.$value['nofak']] += $databody[$key]['kredit_'.$value['nofak']];
        }else{
            $databody[$key]['kredit'] = 0;
            $databody[$key]['debet'] = $jumlah;
            $databody[$key]['debet_'.$value['nofak']] = $jumlah;
            $kolom_tambahan['debet_'.$value['nofak']] = 'debet_'.$value['nofak'];
            $datahead['debet_'.$value['nofak']] = $value['nofak'];
            $kolom_total['debet_'.$value['nofak']] += $databody[$key]['debet_'.$value['nofak']];
        }

        $total_debet = $total_debet + $databody[$key]['debet'];
        $total_kredit = $total_kredit + $databody[$key]['kredit'];
        $total = $total + $value["total"];
        $i++;
    }
    // d(array($databody,$kolom_tambahan,$datahead,$kolom_total));
    $result = array();
    $result['datahead'] = $datahead;
    $result['databody'] = $databody;
    $result['kolom_tambahan'] = $kolom_tambahan;
    $result['kolom_total'] = $kolom_total;
    

    return $result;
}

function exportdata(){
    require_once basepath.'/libraries/class/export-xls.class.php';

    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));

    $filename = $request->params('namafile');
    $filename = ($filename == "") ? "export.xls" : $filename.'.xls';

    $xls = new ExportXLS($filename);

    //-- konfigurasikan header laporan
    $xls -> addHeader(array('Laporan Transaksi'));
    $xls -> addHeader(array('Periode : ', $tglmulai.' / '. $tglakhir));
    $xls -> addHeader(array('Printed on : ', date('Y-m-d H:i:s')));
    $xls->addHeader(array());

    //-- konfigurasikan thead tabel data laporan
    $xls -> addHeader(
        array(
        'No',
        'Tanggal', 
        'Username',
        'Games',
        'IdGames',
        'Bank tujuan/sumber',
        'Debet',
        'Kredit',
        'Deposit',
        'transfer' 
        )
    );

    //-- isi tbody tabel data laporan
    $datalaporan = fetchdata();
    $nomor = 1;
    $debet = $kredit = 0;
    foreach ($datalaporan['databody'] as $laporan) {
        $row = array();
        $row[] = $nomor;
        $row[] = $laporan['tanggal']."-".$laporan['waktu'];
        $row[] = $laporan['username'];
        $row[] = $laporan['games'];
        $row[] = $laporan['idgames'];
        $row[] = $laporan['banktujuan']." / ".$laporan['rekeningtujuan'];
        $row[] = $laporan['debet'];
        $row[] = $laporan['kredit'];

        $warna = ($laporan['debet'] == 0) ? "red" : "green";
        foreach ($datalaporan['kolom_tambahan'] as $tambahan) {
            $namakolom = $laporan['jenis']."_".$laporan['nofak'];
            if ($namakolom == $tambahan) {
                $row[] = $laporan['total'];
            }else{
                $row[] = "-";
            }
        }

        $debit += $laporan['debit'];
        $kredit += $laporan['kredit'];
        $xls-> addRow($row);
        $nomor++;
    }

    //-- konfigurasikan tfoot tabel laporan
    $add_row = array(
        '', 
        '', 
        '', 
        '', 
        '', 
        'total', 
        $debit,
        $kredit,
        );
    foreach ($datalaporan['kolom_total'] as $total) {
        array_push($add_row, $total);
    }


    $xls->addRow($add_row);

    //-- output file
    $xls -> sendFile();
}

?>