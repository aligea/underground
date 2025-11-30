<?php
class ImageCtrl extends AppModules{
	static function product($id){
		$app = \Slim\Slim::getInstance();
		$app->response->headers->set('Content-Type', 'image/jpg');

	    $setting = izy::getRow('SELECT * FROM tb_setting');
	    $allsettings = json_decode($setting['allsettings'], true);

	    $width = (intval($allsettings['image_product_width']) > 0)? $allsettings['image_product_width'] : 300;
	    $height = (intval($allsettings['image_product_height']) > 0)? $allsettings['image_product_height'] : 250;

	    $obj = izy::getRow('SELECT images FROM tb_products WHERE id=?', array($id));

		//$source = urldecode($_REQUEST['file']);
		$source = $obj['images'];
		$source = str_replace('[baseurlroot]', basepath, $source);
		$source = str_replace('..', basepath, $source);
		$source = str_replace(baseurlroot, basepath, $source);

		if(!is_file($source)){
			$source =  str_replace('[baseurlroot]', basepath, $allsettings['logo']);
		}

		$img = new SimpleImage;
		$img->load($source);
		$img->resize($width, $height);
		$img->output();
	}
	static function banner($id){
		$app = \Slim\Slim::getInstance();
		$app->response->headers->set('Content-Type', 'image/jpg');

	    $setting = izy::getRow('SELECT * FROM tb_setting');
	    $allsettings = json_decode($setting['allsettings'], true);

	    $width = (intval($allsettings['image_banner_width']) > 0)? $allsettings['image_banner_width'] : 500;
	    $height = (intval($allsettings['image_banner_height']) > 0)? $allsettings['image_banner_height'] : 500;

	    $obj = izy::getRow('SELECT banner FROM tb_banner WHERE id=?', array($id));

		//$source = urldecode($_REQUEST['file']);
		$source = $obj['banner'];
		$source = str_replace('[baseurlroot]', basepath, $source);
		$source = str_replace('..', basepath, $source);
		$source = str_replace(baseurlroot, basepath, $source);

		if(!is_file($source)){
			$source =  str_replace('[baseurlroot]', basepath, $allsettings['logo']);
		}

		$img = new SimpleImage;
		$img->load($source);
		$img->resize($width, $height);
		$img->output();
	}

	static function resize(){
		require basepath.'/libraries/class/classimage.php';
		$app = \Slim\Slim::getInstance();
		$app->response->headers->set('Content-Type', 'image/jpg');
	   
	    $width = $_GET['w'];
	    $height = $_GET['h'];
		$source = $_REQUEST['file'];

		if($source == ''){
			return $source;
		}
		$source = Helper::fix_url($source);
		$sourcepath = Helper::fix_path($source);

		if(is_file($sourcepath)){
			$source = $sourcepath;
		}


		$cache_directory = self::create_temp_directory($width, $height);
		$cache_filename = self::create_cache_file($source);
		$cache_path = $cache_directory.'/'.$cache_filename;//-- bentuk path local komputer/bukan url
		if(is_file($cache_path)){
			return self::outputImage($cache_path);
		}
	

		$img = new SimpleImage;
		$img->load($source);
		$img->resize($width, $height);
		$img->save($cache_path);
		$img->output();
	}
	static function create_temp_directory($width, $height){
		//-- jika folder images/ temp tidak ada, maka create folder tsb dulu
		if(!is_dir(basepath.'/images/temp')){
			mkdir(basepath.'/images/temp');
		}

		//-- sesuaikan nama folder dengan ukuran gambar
		$foldername = $width.'x'.$height;
		$directory_path = basepath.'/images/temp/'.$foldername;
		if(!is_dir($directory_path)){
			mkdir($directory_path);
		}
		return $directory_path;
	}
	static function create_cache_file($source){
		//-- sesuaikan nama file gambar yang baru
		$uniqmaker = substr(crypt($source, 'izy'), 0, 8);
		$filename = $uniqmaker.'_'.Helper::friendlyString(pathinfo($source, PATHINFO_FILENAME));
		$newfilename = $filename.'.'.pathinfo($source, PATHINFO_EXTENSION);
		return $newfilename;
	}

	static function outputImage($outputfile){
		//$outputfile = Helper::fix_url($outputfile);
		$outputfile = Helper::fix_path($outputfile);
		header('Content-Type:image/jpeg');
		header('Content-Length: ' . filesize($outputfile));
		readfile($outputfile);
	}
	
}

?>