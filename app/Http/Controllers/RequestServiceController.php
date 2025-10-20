<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use App\Models\KeteranganService;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

class RequestServiceController extends Controller
{
    public function index_request(){
      $status[] = "";
      $status = [6,7,8,9];
      if(Auth::user()->department_id == 1){
        $jenis_inventaris_id = [4];
      }elseif(Auth::user()->department_id == 4){
        $jenis_inventaris_id = [3];
      }else{
        $jenis_inventaris_id = [3,4];
        $status[] = 5;
      }
      $check_inventaris = Inventaris::whereIn('jenis_inventaris_id', $jenis_inventaris_id)->get();
      foreach($check_inventaris as $val){
        $inventaris_id[] = $val->id;
      }
      $service_requests = Service::whereIn('inventaris_id', $inventaris_id)
                                   ->whereIn('status_id', $status);
      if(Auth::user()->department_id == 7){
        $service_requests = $service_requests->where('biaya_service','<>','0');
      }
        $service_requests = $service_requests->orderby('status_id')
                                   ->orderby('created_at', 'desc')
                                   ->get();
      return view('service.index_request', compact('service_requests'));
    }

    public function onprogress($id){
        $service = Service::find($id);
        $service->status_id = 7;
        $service->teknisi_id = Auth::user()->id;
        $service->tgl_teknisi = date('Y-m-d H:i:s');
        if($service->save()){
            return Redirect::back()->with('success', 'Service Siap DiKerjakan!');
        }
    }

    public function selesai(Request $request){
        $service = Service::find($request->service_id);
        $service->status_id = 8;
        if($service->save()){
          $keterangan = new KeteranganService;
          $keterangan->keterangan = $request->keterangan;
          $keterangan->service_id = $request->service_id;
          $keterangan->user_id = Auth::user()->id;
          if($keterangan->save()){
            return Redirect::back()->with('success', 'Service Telah Selesai DiKerjakan!');
          }
        }
    }

    public function closed(Request $request){
        $service = Service::find($request->service_id);
        $service->status_id = 9;
        $service->teknisi_id = Auth::user()->id;
        $service->tgl_teknisi = date('Y-m-d H:i:s');
        if($service->save()){
          $keterangan = new KeteranganService;
          $keterangan->keterangan = $request->keterangan;
          $keterangan->service_id = $request->service_id;
          $keterangan->user_id = Auth::user()->id;
          if($keterangan->save()){
            return Redirect::back()->with('success', 'Service diTutup atau Tidak Diproses');
          }
        }
    }

    public function lonceng_request_service(Request $request)
    {
      $status = 6;
      if(Auth::user()->department_id == 1){
        $jenis_inventaris_id = [4];
      }elseif(Auth::user()->department_id == 4) {
        $jenis_inventaris_id = [3];
      }else{
        $jenis_inventaris_id = [3,4];
        $status = 5;
      }
      $check_inventaris = Inventaris::whereIn('jenis_inventaris_id', $jenis_inventaris_id)->get();
      foreach($check_inventaris as $val){
        $inventaris_id[] = $val->id;
      }
      $check_data = Service::where('status_id', $status)
                             ->whereIn('inventaris_id', $inventaris_id)
                             ->count();
      return json_encode(['response'  => "success", 'total_data' => $check_data]);
    }

}
