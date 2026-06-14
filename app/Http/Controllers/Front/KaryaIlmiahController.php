<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KaryaIlmiah;
use App\Models\KategoriKaryaIlmiah;
use App\Models\Kepengurusan;

class KaryaIlmiahController extends Controller
{
    public function index($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$featured = $this->featured();
		$top_view = $this->top_view();
		$main_route = "karya-ilmiah";
		
		if($slug=='semua'){
			$karya_ilmiah = KaryaIlmiah::orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.karya-ilmiah', compact('karya_ilmiah','slug','kategori','latest','top_view','main_route','featured'));
		}elseif($slug=='top'){
			$karya_ilmiah = KaryaIlmiah::orderBy('dilihat','desc')->paginate(10)->withQueryString();
			return view('components.front.karya-ilmiah', compact('karya_ilmiah','slug','kategori','latest','top_view','main_route','featured'));
		}elseif($slug=='featured'){
			$karya_ilmiah = KaryaIlmiah::where('featured','Ya')->orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.karya-ilmiah', compact('karya_ilmiah','slug','kategori','latest','top_view','main_route','featured'));
		}else{
			$karya_ilmiah = KaryaIlmiah::orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.karya-ilmiah', compact('karya_ilmiah','slug','kategori','latest','top_view','main_route','featured'));
		}
    }
	
    public function karya_ilmiah_kategori($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$featured = $this->featured();
		$top_view = $this->top_view();
		$main_route = "karya-ilmiah";
        $kat = KategoriKaryaIlmiah::where('slug',$slug)->firstOrFail();
		
			$karya_ilmiah = KaryaIlmiah::where('kategori_karya_ilmiah_id',$kat->id)->orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.karya-ilmiah', compact('karya_ilmiah','slug','kategori','latest','top_view','main_route','featured'));
	}
	
    public function post($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$featured = $this->featured();
		$top_view = $this->top_view();
		$main_route = "karya-ilmiah";
		
		$karya_ilmiah = KaryaIlmiah::where('slug',$slug)->firstOrFail();
        $jabatan = Kepengurusan::where('mahasiswa_id',$karya_ilmiah->mahasiswa_id)->orderBy('id','desc')->firstOrFail();
        $this->doViewCounter($karya_ilmiah);
		return view('components.front.karya-ilmiah-post', compact('karya_ilmiah','slug','kategori','latest','top_view','main_route','jabatan','featured'));
	}
    private function doViewCounter($post){
        $data = [
            'dilihat'=>$post->dilihat + 1
        ];

        KaryaIlmiah::where('id', $post->id)->update($data);

    }
	
    private function kategori(){
        $data = KategoriKaryaIlmiah::orderBy('id','asc')->get();

        return $data;
    }
	
    private function latest(){
		$data = KaryaIlmiah::orderBy('id','desc')->take(8)->get();

        return $data;
    }
    private function top_view(){
		$data = KaryaIlmiah::orderBy('dilihat','desc')->take(8)->get();

        return $data;
    }
    private function featured(){
		$data = KaryaIlmiah::where('featured','Ya')->orderBy('id','desc')->take(8)->get();

        return $data;
    }
}
