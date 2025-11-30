<?php
//-- router
$app->get('/lapdeposit', 'get_lapdeposit')->name('lapdeposit-view');
$app->post('/lapdeposit', 'post_lapdeposit')->name('lapdeposit-view');
$app->post('/lapdeposit/view-data', 'viewdata')->name('lapdeposit-view');
$app->get('/lapdeposit/print', 'printlapdeposit')->name('lapdeposit-view');
$app->get('/lapdeposit/export', 'exportdata')->name('lapdeposit-view');

//-- controller
function post_lapdeposit() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    $smarty = newSmarty();

    $dataproduk = izy::getAll("SELECT DISTINCT produk FROM tb_transaksi 
                                WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 ORDER BY produk ASC ");

    $dataapproveby = izy::getAll("SELECT DISTINCT approveby FROM tb_transaksi 
                                    WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 ORDER BY approveby ASC ");

    $smarty->assign('dataproduk',$dataproduk);
    $smarty->assign('dataapproveby',$dataapproveby);
    $smarty->display(basepath . '/modules/lapdeposit/view-lapdeposit.tpl');
}

function get_lapdeposit() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    $smarty = newSmarty();

    $dataproduk = izy::getAll("SELECT DISTINCT produk FROM tb_transaksi 
                                WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 ORDER BY produk ASC ");

    $dataapproveby = izy::getAll("SELECT DISTINCT approveby FROM tb_transaksi 
                                    WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 ORDER BY approveby ASC ");

    $smarty->assign('dataproduk',$dataproduk);
    $smarty->assign('dataapproveby',$dataapproveby);
    $smarty->assign('content', basepath . '/modules/lapdeposit/view-lapdeposit.tpl');
    $smarty->display(basepath . "/modules/main.tpl");
}

function viewdata() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());


    $smarty->display(basepath . '/modules/lapdeposit/viewdata-lapdeposit.tpl');
}

function printlapdeposit() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
    
    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());
    $smarty->assign('tglmulai', $tglmulai);
    $smarty->assign('tglakhir', $tglakhir);
    $smarty->display(basepath . '/modules/lapdeposit/print-lapdeposit.tpl');
}

function fetchdata() {
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = ($request->params('tglmulai')!="") ? date('Y-m-d', strtotime($request->params('tglmulai'))) : "" ;
    $tglakhir = ($request->params('tglakhir')!="") ? date('Y-m-d', strtotime($request->params('tglakhir'))) : "" ;


    $bank = $request->params('bank');
    $filter_bank = "";
    if($bank != ''){
        $filter_bank = " AND bank = '$bank' ";
    }

    $produk = $request->params('produk');
    $filter_produk = "";
    if($produk != ''){
        $filter_produk = " AND produk = '$produk' ";
    }

    $approve = $request->params('approveby');
    $filter_approve = "";
    if($approve != ''){
        $filter_approve = " AND approveby = '$approve' ";
    }

    $filter_range = "";
    if ($tglmulai != "" && $tglakhir !="") {
        $filter_range = " AND tanggal BETWEEN '$tglmulai' AND '$tglakhir' ";
    }


    $db = mysqliConnection();
    $sql = "SELECT id, tanggal, approvedate, waktu, username, bank, no_rekening, jumlah, approveby, status, periode  
            FROM tb_transaksi
            WHERE approveby !='' AND jenis = 'deposit' and jumlah > 0 $filter_range $filter_bank $filter_produk $filter_approveby
            ORDER BY tanggal DESC, waktu DESC ";

    $databody = izy::getAll($sql);

    $result = array();
    $result['datahead'] = array();
    $result['databody'] = $databody;
    $result['datasetting'] = $datasetting;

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
    $xls -> addHeader(array('Laporan Deposit'));
    $xls -> addHeader(array('Periode : ', $tglmulai.' / '. $tglakhir));
    $xls -> addHeader(array('Printed on : ', date('Y-m-d H:i:s')));
    $xls->addHeader(array());

    //-- konfigurasikan thead tabel data laporan
    $xls -> addHeader(
        array(
        'Tanggal',
        'Approved On', 
        'Username',
        'Bank/Rekening',
        'Approved By',
        'Jumlah' 
        )
    );

    //-- isi tbody tabel data laporan
    $datalaporan = fetchdata();
    $total = 0;
    foreach ($datalaporan['databody'] as $laporan) {
        $row = array();
        $row[] = $laporan['tanggal']."-".$laporan['waktu'];
        $row[] = $laporan['approvedate'];
        $row[] = $laporan['username'];
        $row[] = $laporan['bank']." / ".$laporan['no_rekening'];
        $row[] = $laporan['approveby'];
        $row[] = $laporan['jumlah'];
        $total += $laporan['jumlah'];

        $xls-> addRow($row);
    }

    //-- konfigurasikan tfoot tabel laporan
    $xls->addRow(
        array(
        '', 
        '', 
        '', 
        '', 
        'Total',
        $total
        )
    );

    //-- output file
    $xls -> sendFile();
}

?>