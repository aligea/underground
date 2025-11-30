<?php
class HomeCtrl{
	static function view(){
	    $smarty = AppModules::init_smarty();

	    $datapasaran = izy::getAll("SELECT * FROM tb_pasaran ORDER BY id ASC");
	    foreach ($datapasaran as $key => $value) {
	    	$pasaran = (object)$value;
	    	$datapasaran[$key]['jadwalhari'] = self::pembilang_jadwal_hari($pasaran->jadwalbuka);
	    	
	    	$limit_tanggal = date('Y-m-d');
	    	if(strtotime(date('Y-m-d '). $pasaran->jamtutup) > strtotime(date('Y-m-d H:i'))){
				$limit_tanggal = date('Y-m-d', strtotime("-1 day"));
			}
			
			//-- ambil data keluaran tanggal terakhir tiap pasaran
	    	$hasilakhir = izy::getRow("SELECT * 
	    		FROM tb_periode 
	    		WHERE tanggal <= ? AND id_pasaran=?
	    		ORDER BY tanggal DESC
	    		LIMIT 1" , array($limit_tanggal, $pasaran->id));

	    	
	    	//-- seleksi tanggal berapa next draw nya, setelah dapat tanggal keluaran terakhir
	    	$finded = false;
	    	$nextdraw = date('Y-m-d H:i:s',
	    		strtotime($hasilakhir['tanggal'] . " " . $pasaran->jamtutup));
	    	while (!$finded) { 
	    		$arrayDayname = json_decode($pasaran->jadwalbuka, true);
	    		$nextdraw = date('Y-m-d H:i:s', strtotime($nextdraw. " +1 day"));
	    		$dayname = strtolower(date('l', strtotime($nextdraw)));
	    		if(in_array($dayname, $arrayDayname)){
	    			$finded = true;
	    		}
	    	}

	    	$hasilakhir['countdown'] = strtotime($nextdraw) - time();
	    	$hasilakhir['nextdraw'] = $nextdraw;
	    	$hasilakhir = (count($hasilakhir) > 0)? $hasilakhir : array();
	    	$datapasaran[$key] = array_merge($datapasaran[$key], $hasilakhir);
	    }


	    $smarty->assign('datapasaran', $datapasaran);

	    $smarty->assign('allbanner', Banner_Model::get_all_banner());
	    $smarty->display(basepath."/templates/$smarty->path_user/index.tpl");
	}

	static function get_nextdraw($tanggal, $jsonDayname){
		$arrayDayname = json_decode($jsonDayname);


	}
	static function pembilang_jadwal_hari($jsonDayname){
	    $jsonDayname = str_replace('monday', 'Senin', $jsonDayname);
	    $jsonDayname = str_replace('tuesday', 'Selasa', $jsonDayname);
	    $jsonDayname = str_replace('wednesday', 'Rabu', $jsonDayname);
	    $jsonDayname = str_replace('thursday', 'Kamis', $jsonDayname);
	    $jsonDayname = str_replace('friday', 'Jumat', $jsonDayname);
	    $jsonDayname = str_replace('saturday', 'Sabtu', $jsonDayname);
	    $jsonDayname = str_replace('sunday', 'Minggu', $jsonDayname);

	    $arrayDayname = json_decode($jsonDayname, true);

	    $result = (count($arrayDayname) == 7) ? 'Setiap Hari' : implode(', ', $arrayDayname);

	    return $result;
	}
}
?>