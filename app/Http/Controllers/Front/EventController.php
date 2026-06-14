<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Kepengurusan;

class EventController extends Controller
{
    public function index($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$featured = $this->featured();
		$top_view = $this->top_view();
		$main_route = "event";
		
		if($slug=='semua'){
			$event = Event::orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.event', compact('event','slug','kategori','latest','top_view','main_route','featured'));
		}elseif($slug=='top'){
			$event = Event::orderBy('dilihat','desc')->paginate(10)->withQueryString();
			return view('components.front.event', compact('event','slug','kategori','latest','top_view','main_route','featured'));
		}elseif($slug=='featured'){
			$event = Event::where('featured','Ya')->orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.event', compact('event','slug','kategori','latest','top_view','main_route','featured'));
		}else{
			$event = Event::orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.event', compact('event','slug','kategori','latest','top_view','main_route','featured'));
		}
    }
	
    public function event_kategori($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$featured = $this->featured();
		$top_view = $this->top_view();
		$main_route = "event";
        $kat = KategoriEvent::where('slug',$slug)->firstOrFail();
		
			$event = Event::where('kategori_event_id',$kat->id)->orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.event', compact('event','slug','kategori','latest','top_view','main_route','featured'));
	}
	
    public function post($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$featured = $this->featured();
		$top_view = $this->top_view();
		$main_route = "event";
		
		$event = Event::where('slug',$slug)->firstOrFail();
        //$jabatan = Kepengurusan::where('mahasiswa_id',$event->mahasiswa_id)->orderBy('id','desc')->firstOrFail();
        $this->doViewCounter($event);
		return view('components.front.event-post', compact('event','slug','kategori','latest','top_view','main_route','featured'));
	}
    private function doViewCounter($post){
        $data = [
            'dilihat'=>$post->dilihat + 1
        ];

        Event::where('id', $post->id)->update($data);

    }
	
    private function kategori(){
        $data = KategoriEvent::orderBy('id','asc')->get();

        return $data;
    }
	
    private function latest(){
		$data = Event::orderBy('id','desc')->take(8)->get();

        return $data;
    }
    private function top_view(){
		$data = Event::orderBy('dilihat','desc')->take(8)->get();

        return $data;
    }
    private function featured(){
		$data = Event::where('featured','Ya')->orderBy('id','desc')->take(8)->get();

        return $data;
    }
}
