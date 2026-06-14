<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Event;
use App\Models\KaryaIlmiah;
use App\Models\Organisasi;
use App\Models\Quote;
use App\Models\Sambutan;
use App\Models\Periode;

class BerandaController extends Controller
{
	
    public function index(Request $request){
		$main_route = "beranda";
		$slider_event = $this->slider_event();
		$slider_blog = $this->slider_blog();
		$slider_karya_ilmiah = $this->slider_karya_ilmiah();
		$profil_organisasi = $this->profil_organisasi();
        $quote = $this->quote();
		$sambutan = Sambutan::orderBy('id','asc')->get();
		$blog_random = $this->blog_random();
		$event_random = $this->event_random();
		$karya_ilmiah_random = $this->karya_ilmiah_random();
		$periode = Periode::where('status','Aktif')->orderBy('id','desc')->first();
		
        return view('components.front.beranda', compact('main_route','slider_event','slider_blog','slider_karya_ilmiah','profil_organisasi','quote','sambutan','blog_random','event_random','karya_ilmiah_random','periode'));
    }

    private function slider_event(){
        $data = Event::where('featured','Ya')->orderBy('id','desc')->get();

        return $data;
    }
    private function slider_blog(){
        $data = Blog::where('featured','Ya')->orderBy('id','desc')->get();

        return $data;
    }
    private function slider_karya_ilmiah(){
        $data = KaryaIlmiah::where('featured','Ya')->orderBy('id','desc')->get();

        return $data;
    }
	
    private function profil_organisasi(){
        $data = Organisasi::where('status','Aktif')->firstOrFail();

        return $data;
    }
    private function quote(){
        $data = Quote::inRandomOrder()->first();

        return $data;
    }
	
    private function blog_random(){
        $data = Blog::where('status','Published')->orderBy('id','desc')->take(6)->get();

        return $data;
    }
    private function event_random(){
        $data = Event::orderBy('id','desc')->take(6)->get();

        return $data;
    }
    private function karya_ilmiah_random(){
        $data = KaryaIlmiah::orderBy('id','desc')->take(6)->get();

        return $data;
    }
}
