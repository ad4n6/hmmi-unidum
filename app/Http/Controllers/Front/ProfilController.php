<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Organisasi;
use App\Models\Periode;
use App\Models\Mahasiswa;
use App\Models\Kepengurusan;
use App\Models\Sambutan;

class ProfilController extends Controller
{
    public function index($slug){
		$main_route = "profil";
		
		if($slug=='pengurus'){
			$periode = Periode::where('status','Aktif')->orderBy('id','desc')->first();
			$periode_all = Periode::orderBy('id','asc')->get();
			return view('components.front.profil', compact('periode_all','periode','slug','main_route'));
		}
		if($slug=='sambutan'){
			$sambutan = Sambutan::orderBy('id','asc')->get();
			return view('components.front.profil', compact('sambutan','slug','main_route'));
		}
        $profil = Organisasi::orderBy('id','asc')->first();
        return view('components.front.profil', compact('profil','slug','main_route'));
    }
	
    public function mahasiswa($slug){
		$main_route = "profil";
        $mahasiswa = Mahasiswa::where('slug',$slug)->firstOrFail();
        $jabatan = Kepengurusan::where('mahasiswa_id',$mahasiswa->id)->orderBy('id','desc')->firstOrFail();
        return view('components.front.profil-mahasiswa', compact('mahasiswa','main_route','jabatan'));
    }
	
    public function kepengurusan($slug){
		$main_route = "profil";
			
			$periode = Periode::where('slug',$slug)->orderBy('id','desc')->first();
			if(!$periode){
				return redirect()->route('profil',['slug'=>'pengurus']);
			}
			
			$periode_all = Periode::orderBy('id','asc')->get();
			$slug = 'kepengurusan';
			return view('components.front.profil', compact('periode_all','periode','slug','main_route'));
		
    }
}
