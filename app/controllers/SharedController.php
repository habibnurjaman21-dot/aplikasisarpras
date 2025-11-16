<?php

/**
 * SharedController Controller
 * @category  Controller / Model
 */
class SharedController extends BaseController
{
	
	/**
	 * barang_Ruang_option_list Model Action
	 * @return array
	 */
	function barang_Ruang_option_list()
	{
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT nama_ruangan AS value, nama_ruangan AS label FROM ruangan ORDER BY id ASC";
		return $db->rawQuery($sqltext, null);
	}

	/**
	 * barang_Kondisi_option_list Model Action
	 * @return array
	 */
	function barang_Kondisi_option_list()
	{
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT kondisi AS value, kondisi AS label FROM kondisi_barang ORDER BY id ASC";
		return $db->rawQuery($sqltext, null);
	}

	/**
	 * gedung_option_list Model Action
	 * @return array
	 */


	// Function to get gedung options for dropdown
	function gedung_option_list()
	{
		$db = $this->GetModel();
		$sqltext = "
            SELECT 
                id_gedung AS value, 
                nama_gedung AS label 
            FROM gedung 
            ORDER BY nama_gedung ASC
        ";
		return $db->rawQuery($sqltext, null);
	}



	/**
	 * getcount_gedung Model Action
	 * @return int
	 */
	public function getcount_gedung()
	{
		$db = $this->GetModel();
		$tablename = 'gedung';

		// Hitung jumlah total gedung
		$count = $db->getValue($tablename, "COUNT(*)");

		return intval($count);
	}

	/**
	 * getcount_kib_d Model Action
	 * @return int
	 */
	public function getcount_kib_d()
	{
		$db = $this->GetModel();
		$tablename = 'kib_d';

		// Gunakan withTotalCount() dengan benar
		$tc = $db->withTotalCount();
		$db->get($tablename, 1); // Ambil hanya 1 record untuk efisiensi

		// Ambil totalCount setelah get() dipanggil
		return intval($tc->totalCount);
	}

	/**
	 * user_user_role_id_option_list Model Action
	 * @return array
	 */
	function user_user_role_id_option_list()
	{
		$db = $this->GetModel();
		$sqltext = "SELECT role_id AS value, role_name AS label FROM roles";
		return $db->rawQuery($sqltext, null);
	}

	/**
	 * user_username_value_exist Model Action
	 * @return bool
	 */
	function user_username_value_exist($val)
	{
		$db = $this->GetModel();
		$db->where("username", $val);
		return $db->has("user");
	}

	/**
	 * user_email_value_exist Model Action
	 * @return bool
	 */
	function user_email_value_exist($val)
	{
		$db = $this->GetModel();
		$db->where("email", $val);
		return $db->has("user");
	}

	/**
	 * peminjaman_nama_barang_option_list Model Action
	 * @return array
	 */
	function peminjaman_nama_barang_option_list()
	{
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT nama_barang AS value, nama_barang AS label FROM barang ORDER BY nama_barang ASC";
		return $db->rawQuery($sqltext, null);
	}

	/**
	 * getcount_barang Model Action
	 * @return int
	 */
	function getcount_barang()
	{
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM barang";
		$val = $db->rawQueryValue($sqltext, null);
		return is_array($val) ? intval($val[0]) : intval($val);
	}

	/**
	 * getcount_ruangan Model Action
	 * @return int
	 */
	function getcount_ruangan()
	{
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM ruangan";
		$val = $db->rawQueryValue($sqltext, null);
		return is_array($val) ? intval($val[0]) : intval($val);
	}

	/**
	 * getcount_buku Model Action
	 * @return int
	 */
	function getcount_buku()
	{
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM buku";
		$val = $db->rawQueryValue($sqltext, null);
		return is_array($val) ? intval($val[0]) : intval($val);
	}

	/**
	 * getcount_peminjaman Model Action
	 * @return int
	 */
	function getcount_peminjaman()
	{
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM peminjaman";
		$val = $db->rawQueryValue($sqltext, null);
		return is_array($val) ? intval($val[0]) : intval($val);
	}

}

?>