<?php
//-- router
$app->get('/lapwithdraw', 'get_lapwithdraw')->name('lapwithdraw-view');
$app->post('/lapwithdraw', 'post_lapwithdraw')->name('lapwithdraw-view');
$app->post('/lapwithdraw/view-data', 'viewdata')->name('lapwithdraw-view');
$app->get('/lapwithdraw/print', 'printlapwithdraw')->name('lapwithdraw-view');
$app->get('/lapwithdraw/export', 'exportdata')->name('lapwithdraw-view');

//-- controller
function post_lapwithdraw() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    $smarty = newSmarty();

    $dataproduk = izy::getAll("SELECT DISTINCT produk FROM tb_transaksi 
                                WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 ORDER BY produk ASC ");

    $dataapproveby = izy::getAll("SELECT DISTINCT approveby FROM tb_transaksi 
                                    WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 ORDER BY approveby ASC ");

    $smarty->assign('dataproduk',$dataproduk);
    $smarty->assign('dataapproveby',$dataapproveby);
    $smarty->display(basepath . '/modules/lapwithdraw/view-lapwithdraw.tpl');
}

function get_lapwithdraw() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    $smarty = newSmarty();

    $dataproduk = izy::getAll("SELECT DISTINCT produk FROM tb_transaksi 
                                WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 ORDER BY produk ASC ");

    $dataapproveby = izy::getAll("SELECT DISTINCT approveby FROM tb_transaksi 
                                    WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 ORDER BY approveby ASC ");

    $smarty->assign('dataproduk',$dataproduk);
    $smarty->assign('dataapproveby',$dataapproveby);
    $smarty->assign('content', basepath . '/modules/lapwithdraw/view-lapwithdraw.tpl');
    $smarty->display(basepath . "/modules/main.tpl");
}

function viewdata() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';

    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());


    $smarty->display(basepath . '/modules/lapwithdraw/viewdata-lapwithdraw.tpl');
}

function printlapwithdraw() {
    require_once basepath . '/libraries/smarty/Smarty.class.php';
    
    $app = \Slim\Slim::getInstance();
    $request = $app->request();

    $tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
    $tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));
    
    $smarty = newSmarty();
    $smarty->assign('datalaporan', fetchdata());
    $smarty->assign('tglmulai', $tglmulai);
    $smarty->assign('tglakhir', $tglakhir);
    $smarty->display(basepath . '/modules/lapwithdraw/print-lapwithdraw.tpl');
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
            WHERE approveby !='' AND jenis = 'withdraw' and jumlah > 0 $filter_range $filter_bank $filter_produk $filter_approveby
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
    $xls -> addHeader(array('Laporan Withdraw'));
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