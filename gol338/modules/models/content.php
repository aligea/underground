<?php
class Content_Model{
	static function artikel_terakhir($jumlah_item = 4){
		$sql  = "SELECT A.id, A.name as judul, A.alias, A.description AS keterangan, DATE_FORMAT(A.tanggal,'%d-%m-%Y') AS tanggal, A.waktu, A.viewed,A.oleh,A.images,A.simple,C.description, C.name as jenisberita, concat(A.tanggal, ' ', A.waktu) as tanggalwaktu
		  FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id 
		  inner join tb_catcontent C ON B.category_id=C.id 
		  WHERE C.name='News' AND A.status = '1'
		  ORDER BY A.id DESC
		  LIMIT $jumlah_item";

		$result = izy::getAll($sql);

		foreach ($result as $key => $value) {
			$image = str_replace('..', '', $result[$key]['images']);
			$image = str_replace('[baseurlroot]', baseurl, $image);
			$result[$key]['url_gambar'] = Helper::fix_url($image);
			$result[$key]['fakefilename'] = Helper::create_fake_filename($image);
		}
		
		return $result;
	}
	static function fetch_content($rowindex = 0, $rowperview= 6){
		$sql  = "SELECT A.id, A.name as judul, A.alias, A.description AS keterangan, DATE_FORMAT(A.tanggal,'%d-%m-%Y') AS tanggal, A.viewed,A.oleh,A.images,A.simple,C.description, C.name as jenisberita 
		  FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id 
		  inner join tb_catcontent C ON B.category_id=C.id 
		  WHERE C.name='News' AND A.status = '1'
		  ORDER BY A.id DESC
		  LIMIT $rowindex, $rowperview";

		$result = izy::getAll($sql);

		foreach ($result as $key => $value) {
			$image = str_replace('..', '', $result[$key]['images']);
			$image = str_replace('[baseurlroot]', baseurl, $image);
			$result[$key]['url_gambar'] = Helper::fix_url($image);
			$result[$key]['fakefilename'] = Helper::create_fake_filename($image);
		}
		
		return $result;
	}	
	static function fetch_by_alias($alias){
		$sql = "SELECT id, alias, name, tanggal, description, images, keyword, metadesc
		FROM tb_content 
		WHERE alias=?";
		$row =  izy::getRow($sql, array($alias));
		$row['images'] = Helper::fix_url($row['images']);
		$row['description'] = Helper::fix_content_url($row['description']);
		return $row;
	}
	static function get_total_row(){
		$db = mysqliConnection();
		$sql = "SELECT A.id 
		FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id 
		inner join tb_catcontent C ON B.category_id=C.id 
		WHERE C.name='News' AND A.status = '1'
		";
		$rs = $db->query($sql) or die($db->error);

		$jumlahdata = $rs->num_rows;
		$db = null;
		return $jumlahdata;
	}
	static function fetch_by_id($id){
		$sql = "SELECT id, alias, name, tanggal, description, images, keyword, metadesc
		FROM tb_content 
		WHERE id=?";
		$row = izy::getRow($sql, array($id));
		$row['images'] = Helper::fix_url($row['images']);
		$row['description'] = Helper::fix_content_url($row['description']);
		
		return $row;
	}
}
?>