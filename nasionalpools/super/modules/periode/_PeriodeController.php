<?php
//-- router
$app->map('/periode', 'PeriodeCtrl::view')->via('POST', 'GET')->name('periode-view');
$app->map('/periode/add', 'PeriodeCtrl::add')->via('POST', 'GET')->name('periode-insert');
$app->map('/periode/edit/:id', 'PeriodeCtrl::edit')->via('POST', 'GET')->name('periode-edit');

$app->map('/periode/export', 'PeriodeCtrl::exportdata')->via('POST', 'GET')->name('periode-view');
$app->post('/periode/data', 'PeriodeCtrl::fetchdata')->name('periode-view-query');
$app->post('/periode/validate', 'PeriodeCtrl::validate')->name('novalidate');
$app->post('/periode/query-insert', 'PeriodeCtrl::insertdata')->name('periode-insert-query');
$app->post('/periode/query-update', 'PeriodeCtrl::updatedata')->name('periode-update-query');
$app->post('/periode/query-update-nomor', 'PeriodeCtrl::updatenomor')->name('periode-update-query');
$app->post('/periode/query-delete', 'PeriodeCtrl::deletedata')->name('periode-delete-query');
$app->post('/periode/query-delete-selected-items', 'PeriodeCtrl::deleteSelectedItems')->name('periode-delete-query');



//-- controller
class PeriodeCtrl{
	static function view(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$smarty = newSmarty();

		$smarty->assign('datapasaran', izy::find('tb_pasaran'));
	
		if($app->request->isAjax()){
			$smarty->display(basepath.'/modules/periode/view-periode.tpl');
		}else{
			$smarty->assign('content', basepath.'/modules/periode/view-periode.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}	
	}

	static function add(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();

		$smarty = newSmarty();

		$smarty->assign('datapasaran', izy::find('tb_pasaran'));
	
		if($app->request->isAjax()){
			$smarty->display(basepath.'/modules/periode/add-periode.tpl');
		}else{
			$smarty->assign('content', basepath.'/modules/periode/add-periode.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}
	}

	static function edit($id){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();

		$smarty = newSmarty();

		$datapasaran = izy::getAll("SELECT id, kodepasaran, nama
			FROM tb_pasaran
			ORDER BY id ASC");

		$smarty->assign('datapasaran', $datapasaran);
		$smarty->assign('data', izy::load('tb_periode', $id));
	
		if($app->request->isAjax()){
			$smarty->display(basepath.'/modules/periode/edit-periode.tpl');
		}else{
			$smarty->assign('content', basepath.'/modules/periode/edit-periode.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}
	}

	static function validate(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$id = $request->params('id');

		$arrayToJs = array();
		$i = 0;

		$row = izy::findOne('tb_periode', 'periode=?', array($request->params('periode')));

		if($row->id >0 && $row->id != $id){
			$arrayToJs[$i][0] = 'periode';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "This name is already taken.!";
		}else{
			$arrayToJs[$i][0] = 'periode';
			$arrayToJs[$i][1] = true;
		}

		echo json_encode($arrayToJs);	
	}

	static function insertdata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$tglmulai = date('Y-m-d', strtotime($request->params('tglmulai')));
		$tglakhir = date('Y-m-d', strtotime($request->params('tglakhir')));

		$pasaran = izy::load('tb_pasaran', $request->params('id_pasaran'));

		$tanggalperiode = $tglmulai;
		$dataperiode = array();
		while ($tanggalperiode <= $tglakhir) {
			$namahari = date('l', strtotime($tanggalperiode));
			$jadwalbuka = json_decode($pasaran->jadwalbuka, true);
			if(!in_array(strtolower($namahari), $jadwalbuka)){
				$tanggalperiode = date('Y-m-d', strtotime($tanggalperiode . "+1 days"));
				continue;
			}

			$pasaran->counter += 1;

			//-- akan menimpa data yg lama jika ada
			$aliasperiode = $pasaran->id."_".$tanggalperiode;
			$cekrow = izy::getRow("SELECT id FROM tb_periode WHERE alias=?", array($aliasperiode));
			
			$periode = izy::load('tb_periode', $cekrow['id']);

			$periode->id_pasaran = $pasaran->id;
			$periode->periode = sprintf($pasaran->kodepasaran."-%04d", $pasaran->counter);
			$periode->alias = $aliasperiode;
			$periode->tanggal = $tanggalperiode;
			$periode->jam = $pasaran->jambuka;
			$periode->nomor = self::angkaacak($pasaran->jumlahangka);
			$periode->nomor2 = self::angkaacak($pasaran->jumlahangka);
			$periode->nomor3 = self::angkaacak($pasaran->jumlahangka);

			$periode->s1a = self::angkaacak($pasaran->jumlahangka);
			$periode->s2a = self::angkaacak($pasaran->jumlahangka);
			$periode->s3a = self::angkaacak($pasaran->jumlahangka);
			$periode->s4a = self::angkaacak($pasaran->jumlahangka);
			$periode->s5a = self::angkaacak($pasaran->jumlahangka);

			$periode->s1b = self::angkaacak($pasaran->jumlahangka);
			$periode->s2b = self::angkaacak($pasaran->jumlahangka);
			$periode->s3b = self::angkaacak($pasaran->jumlahangka);
			$periode->s4b = self::angkaacak($pasaran->jumlahangka);
			$periode->s5b = self::angkaacak($pasaran->jumlahangka);

			$periode->c1a = self::angkaacak($pasaran->jumlahangka);
			$periode->c2a = self::angkaacak($pasaran->jumlahangka);
			$periode->c3a = self::angkaacak($pasaran->jumlahangka);
			$periode->c4a = self::angkaacak($pasaran->jumlahangka);
			$periode->c5a = self::angkaacak($pasaran->jumlahangka);

			$periode->c1b = self::angkaacak($pasaran->jumlahangka);
			$periode->c2b = self::angkaacak($pasaran->jumlahangka);
			$periode->c3b = self::angkaacak($pasaran->jumlahangka);
			$periode->c4b = self::angkaacak($pasaran->jumlahangka);
			$periode->c5b = self::angkaacak($pasaran->jumlahangka);

			$dataperiode[] = $periode;
			$tanggalperiode = date('Y-m-d', strtotime($tanggalperiode . "+1 days"));
		}

		$result = "";
		izy::begin();
		try {
			izy::store($pasaran);
			foreach ($dataperiode as $periode) {
				izy::store($periode);
			}
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function updatedata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$periode = izy::load('tb_periode', $request->params('id'));
		$periode->id_pasaran = $request->params('id_pasaran');
		$periode->periode = $request->params('periode');
		$periode->tanggal = date('Y-m-d', strtotime($request->params('tanggal')));;
		$periode->alias = $periode->id_pasaran."_".$periode->tanggal;
		
		$periode->nomor = $request->params('nomor');
		$periode->nomor2 = $request->params('nomor2');
		$periode->nomor3 = $request->params('nomor3');

		$periode->s1a = $request->params('s1a');
		$periode->s2a = $request->params('s2a');
		$periode->s3a = $request->params('s3a');
		$periode->s4a = $request->params('s4a');
		$periode->s5a = $request->params('s5a');

		$periode->s1b = $request->params('s1b');
		$periode->s2b = $request->params('s2b');
		$periode->s3b = $request->params('s3b');
		$periode->s4b = $request->params('s4b');
		$periode->s5b = $request->params('s5b');

		$periode->c1a = $request->params('c1a');
		$periode->c2a = $request->params('c2a');
		$periode->c3a = $request->params('c3a');
		$periode->c4a = $request->params('c4a');
		$periode->c5a = $request->params('c5a');

		$periode->c1b = $request->params('c1b');
		$periode->c2b = $request->params('c2b');
		$periode->c3b = $request->params('c3b');
		$periode->c4b = $request->params('c4b');
		$periode->c5b = $request->params('c5b');

		$result = "";
		izy::begin();
		try {
			izy::store($periode);
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function fetchdata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$barisdiinginkan = $request->params('jumlahbaris');
		$filterdata = $request->params('pilihfilter');
		$halaman = $request->params('halaman');
		$cari = $request->params('cari');

		$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
		$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
		$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

		//--filter tanggal, yang di kirim pake format dd-mm-yyyy sehingga di ubah jadi format sql yyyy-mm-dd
		$filter_tanggal = "";
		$tglmulai  = date('Y-m-d', strtotime($request->params('tglmulai')));
		$tglakhir  = date('Y-m-d', strtotime($request->params('tglakhir')));
		if($_REQUEST['tglmulai'] != "" && $_REQUEST['tglakhir'] != ""){
			$filter_tanggal = " AND A.tanggal >='$tglmulai' AND A.tanggal <='$tglakhir' ";
		}

		//-- filter id pasaran
		$id_pasaran = $request->params('id_pasaran') ;
		$filter_pasaran = "";
		if($id_pasaran != ""){
			$filter_pasaran = " AND A.id_pasaran = '$id_pasaran' ";
		}

		$db = mysqliConnection();
		$sql = "SELECT A.*
		FROM tb_periode A
		WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_pasaran
		ORDER BY A.tanggal DESC, A.id_pasaran ASC
		";
		
		$rs = $db->query($sql) or die($db->error);

		$jumlahdata = $rs->num_rows;
		$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

		$databody = izy::getAll($sql.$limit_query);
		$datasetting["jumlahdata"] = $jumlahdata;
		$datasetting["jumlahhalaman"] = $jumlahhalaman;

		//-- penyesuaian data
		foreach ($databody as $key => $value) {
			$databody[$key]['namahari'] = namahari_indo($databody[$key]['tanggal']);
			$databody[$key]['special'] = "A : ".$value["s1a"] . ", ". $value["s2a"]. ", ". $value["s3a"]. ", ". $value["s4a"]. ", ". $value["s5a"]. " <br> B : ". $value["s1b"] . ", ". $value["s2b"]. ", ". $value["s3b"]. ", ". $value["s4b"]. ", ". $value["s5b"];
			$databody[$key]["consolation"] = "A : ".$value["c1a"] . ", ". $value["c2a"]. ", ". $value["c3a"]. ", ". $value["c4a"]. ", ". $value["c5a"]. " <br> B : ". $value["c1b"] . ", ". $value["c2b"]. ", ". $value["c3b"]. ", ". $value["c4b"]. ", ". $value["c5b"];
		}

		$result = array();
		$result['datahead'] = array();
		$result['databody'] = $databody;
		$result['datasetting'] = $datasetting;
		echo json_encode($result);
	}

	static function deletedata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$dataid = $request->params('id');
		$data = izy::load('tb_transaksi_periode', $dataid);
		$result = "";
		izy::begin();
		try {
			izy::exec('delete from tb_transaksi_periode where id=?', array($dataid));	
			izy::exec('delete from tb_transaksi_periode_detail where kode_periode=?', array($data['kode_periode']));	
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}
	static function updatenomor(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$dataid = $request->params('id');
		$periode = izy::load('tb_periode', $request->params('id'));
		$periode->nomor = $request->params('nomor');

		$result = "";
		izy::begin();
		try {
			izy::store($periode);			

			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}
	static function deleteSelectedItems(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		izy::begin();
		try {
			$dataid = $request->params('dataid');
			foreach ($dataid as $key => $value) {
				izy::exec('delete from tb_periode where id=?', array($value));
			}
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function angkaacak($jumlahdigit){
	    $hasil = '';
	    for ($i=0; $i < $jumlahdigit; $i++) { 
	        $hasil .= rand(0, 9);
	    }
	    return $hasil;
	}
	static function exportdata(){
	    require_once basepath.'/libraries/class/export-xls.class.php';

	    $app = \Slim\Slim::getInstance();
	    $request = $app->request();

	    $filename = $request->params('namafile');
	    $filename = ($filename == "") ? "export.xls" : $filename.'.xls';

	    $xls = new ExportXLS($filename);

	    //-- konfigurasikan thead tabel data
	    $xls -> addHeader(
	        array(
	        'Periode',
	        'Hari',
	        'Tanggal',
	        'Jam',
	        'Nomor 1',
	        'Nomor 2',
	        'Nomor 3',
	        'S 1 A',
	        'S 2 A',
	        'S 3 A',
	        'S 4 A',
	        'S 5 A',
	        'S 1 B',
	        'S 2 B',
	        'S 3 B',
	        'S 4 B',
	        'S 5 B',
	        'C 1 A',
	        'C 2 A',
	        'C 3 A',
	        'C 4 A',
	        'C 5 A',
	        'C 1 B',
	        'C 2 B',
	        'C 3 B',
	        'C 4 B',
	        'C 5 B'
	        )
	    );

	     //-- filter query
		$filterdata = $request->params('pilihfilter');
		$cari = $request->params('cari');
		$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

		//--filter tanggal, yang di kirim pake format dd-mm-yyyy sehingga di ubah jadi format sql yyyy-mm-dd
		$filter_tanggal = "";
		$tglmulai  = date('Y-m-d', strtotime($request->params('tglmulai')));
		$tglakhir  = date('Y-m-d', strtotime($request->params('tglakhir')));
		if($_REQUEST['tglmulai'] != "" && $_REQUEST['tglakhir'] != ""){
			$filter_tanggal = " AND A.tanggal >='$tglmulai' AND A.tanggal <='$tglakhir' ";
		}

		//-- filter id pasaran
		$id_pasaran = $request->params('id_pasaran') ;
		$filter_pasaran = "";
		if($id_pasaran != ""){
			$filter_pasaran = " AND A.id_pasaran = '$id_pasaran' ";
		}
		$sql = "SELECT A.*
		FROM tb_periode A
		WHERE A.id IS NOT NULL $filter_query $filter_tanggal $filter_pasaran
		ORDER BY A.tanggal DESC, A.id_pasaran ASC
		";
		$datalaporan = izy::getAll($sql);

	    //-- isi tbody tabel data laporan
	    foreach ($datalaporan as $laporan) {
	        $laporan = (object)$laporan;
	        $row = array();
	        $row[] = $laporan->periode;
	        $row[] = namahari_indo($laporan->tanggal);
	        $row[] = $laporan->tanggal;
	        $row[] = $laporan->jam;
	        $row[] = "'".$laporan->nomor;
	        $row[] = "'".$laporan->nomor2;
	        $row[] = "'".$laporan->nomor3;

	        $row[] = "'".$laporan->s1a;
	        $row[] = "'".$laporan->s2a;
	        $row[] = "'".$laporan->s3a;
	        $row[] = "'".$laporan->s4a;
	        $row[] = "'".$laporan->s5a;

	        $row[] = "'".$laporan->s1b;
	        $row[] = "'".$laporan->s2b;
	        $row[] = "'".$laporan->s3b;
	        $row[] = "'".$laporan->s4b;
	        $row[] = "'".$laporan->s5b;

	        $row[] = "'".$laporan->c1a;
	        $row[] = "'".$laporan->c2a;
	        $row[] = "'".$laporan->c3a;
	        $row[] = "'".$laporan->c4a;
	        $row[] = "'".$laporan->c5a;

	        $row[] = "'".$laporan->c1b;
	        $row[] = "'".$laporan->c2b;
	        $row[] = "'".$laporan->c3b;
	        $row[] = "'".$laporan->c4b;
	        $row[] = "'".$laporan->c5b;

	        $xls-> addRow($row);
	    }

	    //-- sisip footer
	    $xls-> addRow(array());
	    $xls-> addRow(array('', 'Exported on '. date('Y-m-d H:i:s')));

	    //-- output file
	    $xls -> sendFile();
	}
}

?>