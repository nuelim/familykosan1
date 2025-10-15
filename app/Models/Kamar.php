<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;

class Kamar extends Model
{
    // use HasFactory;
	protected $table="kamar";
	protected $primaryKey="id_kamar";

	public static function getKamar($request)
	{
		$data = Kamar::leftJoin('cabang','cabang.id_cabang','=','kamar.id_cabang')
		->leftJoin('kamar_fasilitas','kamar_fasilitas.id_kamar','=','kamar.id_kamar')
		->leftJoin('fasilitas','fasilitas.id_fasilitas','=','kamar_fasilitas.id_fasilitas')
		// ->where(function ($query) {
		// 	$query->whereNotExists(function ($subquery) {
		// 		$subquery->select(\DB::RAW(1))
		// 		->from('penyewaan')
		// 		->whereColumn('penyewaan.id_kamar', '=', 'kamar.id_kamar')
		// 		->where('penyewaan.status_penyewaan','!=','I');
		// 		// ->where('kamar_foto.tipe','utama');
		// 	})->orWhereNull('kamar.id_kamar');
		// })
		->select(
			\DB::RAW('kamar.id_kamar as id_kamar'),
			\DB::RAW('kamar.nomor_kamar as nomor_kamar'),
			\DB::RAW('kamar.status_kamar as status_kamar'),
			\DB::RAW('kamar.harga_kamar as harga_kamar'),
			\DB::RAW('kamar.jenis_kamar as jenis_kamar'),
			\DB::RAW('cabang.nama_cabang as nama_cabang'),
			\DB::RAW('cabang.id_cabang as id_cabang'),
			\DB::RAW('kamar.keterangan_kamar as keterangan_kamar'),
			\DB::RAW('COUNT(kamar_fasilitas.id_fasilitas) as jumlah_fasilitas')
		)
		->groupBy('kamar.id_kamar','kamar.nomor_kamar','kamar.status_kamar','cabang.id_cabang','kamar.keterangan_kamar','cabang.nama_cabang','kamar.harga_kamar','kamar.jenis_kamar');
		if (empty($request->access)) {
			$data->whereIn('kamar.id_cabang',session('site'));
		}else{
			if (Auth::user()->level == 'Super Admin') {
				$data->where('cabang.kode_cabang',$request->access);
			}
		}
		if (!empty($request->keyword)) {
			$data->where('kamar.status_kamar',$request->keyword);
		}
		$data = $data->get();
		return $data;
	}
	// public static function getKamar($request)
	// {
	// 	
	public static function getEditKamar($id_kamar)
	{
		$data = Kamar::leftJoin('cabang','cabang.id_cabang','=','kamar.id_cabang')
		->where('kamar.id_kamar',$id_kamar)
		->get();
		$kamar_fasilitas = Kamar::leftJoin('cabang','cabang.id_cabang','=','kamar.id_cabang')
		->leftJoin('kamar_fasilitas','kamar_fasilitas.id_kamar','=','kamar.id_kamar')
		->leftJoin('fasilitas','fasilitas.id_fasilitas','=','kamar_fasilitas.id_fasilitas')
		->where('kamar.id_kamar',$id_kamar)
		->get();
		$kamar_foto = Kamar::leftJoin('kamar_foto','kamar_foto.id_kamar','=','kamar.id_kamar')
		->where('kamar_foto.id_kamar',$id_kamar)
		->get();
		return ['data'=>$data,'kamar_fasilitas'=>$kamar_fasilitas,'kamar_foto'=>$kamar_foto];
	}
	public static function getViewKamar($id_kamar)
	{
		$result = Kamar::leftJoin('cabang','cabang.id_cabang','=','kamar.id_cabang')
		->where(function ($query) {
			$query->whereNotExists(function ($subquery) {
				$subquery->select(\DB::RAW(1))
				->from('penyewaan')
				->whereColumn('penyewaan.id_kamar', '=', 'kamar.id_kamar')
				->where('penyewaan.status_penyewaan','!=','I');
			})->orWhereNull('kamar.id_kamar');
		})
		->where('kamar.id_kamar',Crypt::decryptString($id_kamar));
		$data = clone $result;
		$data = $data->leftJoin('kamar_foto','kamar_foto.id_kamar','=','kamar.id_kamar')
		->select(
			\DB::RAW('kamar.created_at as created_at'),
			\DB::RAW('kamar.id_kamar as id_kamar'),
			\DB::RAW('kamar.nomor_kamar as nomor_kamar'),
			\DB::RAW('cabang.nama_cabang as nama_cabang'),
			\DB::RAW('cabang.alamat_cabang as alamat_cabang'),
			\DB::RAW('kamar.jenis_kamar as jenis_kamar'),
			\DB::RAW('kamar.keterangan_kamar as keterangan_kamar'),
			\DB::RAW('kamar.harga_kamar as harga_kamar'),
			\DB::RAW('kamar_foto.foto as foto')
		)
		->groupBy('kamar.id_kamar','kamar.nomor_kamar','kamar.harga_kamar','kamar_foto.foto','jenis_kamar','kamar.created_at','cabang.nama_cabang','kamar.keterangan_kamar','cabang.alamat_cabang')
		->where('kamar_foto.tipe','utama')
		->get();
		$foto = clone $result;
		$foto = $foto->leftJoin('kamar_foto','kamar_foto.id_kamar','=','kamar.id_kamar')
		->select(
			\DB::RAW('kamar_foto.foto as foto')
		)
		->groupBy('kamar_foto.foto')
		->where('kamar_foto.tipe','lainnya')
		->get();
		$fasilitas = clone $result;
		$fasilitas = $result
		->leftJoin('kamar_fasilitas','kamar_fasilitas.id_kamar','=','kamar.id_kamar')
		->leftJoin('fasilitas','fasilitas.id_fasilitas','=','kamar_fasilitas.id_fasilitas')
		->select(
			\DB::RAW('fasilitas.nama_fasilitas as nama_fasilitas')
		)
		->groupBy('fasilitas.nama_fasilitas')
		->get();
		return ['data'=>$data,'foto'=>$foto,'fasilitas'=>$fasilitas];
	}
}
