<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\KategoriBlog;
use App\Models\Kepengurusan;
use App\Models\BlogDilihatPerTanggal;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function index($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$trending = $this->trending();
		$top_view = $this->top_view();
		$main_route = "blog";
		
		if($slug=='semua'){
			$blog = Blog::where('status','Published')->orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.blog', compact('blog','slug','kategori','latest','trending','top_view','main_route'));
		}elseif($slug=='trending'){
			$blog = Blog::where('status','Published')->orderBy('trending','desc')->paginate(10)->withQueryString();
			return view('components.front.blog', compact('blog','slug','kategori','latest','trending','top_view','main_route'));
		}elseif($slug=='top'){
			$blog = Blog::where('status','Published')->orderBy('dilihat','desc')->paginate(10)->withQueryString();
			return view('components.front.blog', compact('blog','slug','kategori','latest','trending','top_view','main_route'));
		}elseif($slug=='featured'){
			$blog = Blog::where('status','Published')->where('featured','Ya')->orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.blog', compact('blog','slug','kategori','latest','trending','top_view','main_route'));
		}else{
			$blog = Blog::where('status','Published')->orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.blog', compact('blog','slug','kategori','latest','trending','top_view','main_route'));
		}
    }
    public function blog_kategori($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$trending = $this->trending();
		$top_view = $this->top_view();
		$main_route = "blog";
        $kat = KategoriBlog::where('slug',$slug)->firstOrFail();
		
			$blog = Blog::where('status','Published')->where('kategori_blog_id',$kat->id)->orderBy('id','desc')->paginate(10)->withQueryString();
			return view('components.front.blog', compact('blog','slug','kategori','latest','trending','top_view','main_route'));
	}
	
    public function post($slug){
		$kategori = $this->kategori();
		$latest = $this->latest();
		$trending = $this->trending();
		$top_view = $this->top_view();
		$main_route = "blog";
		
		$blog = Blog::where('status','Published')->where('slug',$slug)->firstOrFail();
        $jabatan = Kepengurusan::where('mahasiswa_id',$blog->mahasiswa_id)->orderBy('id','desc')->firstOrFail();
        $this->doViewCounter($blog);
		return view('components.front.blog-post', compact('blog','slug','kategori','latest','trending','top_view','main_route','jabatan'));
	}
    private function doViewCounter($post){
        $data = [
            'dilihat'=>$post->dilihat + 1
        ];

        Blog::where('id', $post->id)->update($data);

        $row = BlogDilihatPerTanggal::where('blog_id', $post->id)->where('tanggal',date("Y-m-d"))->latest()->first();
        $jml = 0;
        if($row){
            $jml = $row->count();
        }

        if($jml>0){
            $data = [
                'dilihat'=>$row->dilihat + 1
            ];
            BlogDilihatPerTanggal::where('blog_id', $post->id)->where('tanggal',date("Y-m-d"))->update($data);
        }else{
            $data = [
                'blog_id'=>$post->id,
                'tanggal'=>date("Y-m-d"),
                'dilihat'=>1
            ];
            BlogDilihatPerTanggal::create($data);

        }

        $sql = "update blogs set 
		`trending`= (SELECT sum(`dilihat`) as JML FROM `blog_dilihat_per_tanggals` 
			where (tanggal between date_sub(now(),INTERVAL 1 WEEK) and now()) 
			and blog_id=".$post->id." GROUP by blog_id) 
		where id= ".$post->id;
        $affected = DB::update($sql);
    }
	
    private function kategori(){
        $data = KategoriBlog::orderBy('id','asc')->get();

        return $data;
    }
	
    private function latest(){
		$data = Blog::where('status','Published')->orderBy('id','desc')->take(8)->get();

        return $data;
    }
    private function trending(){
		$data = Blog::where('status','Published')->orderBy('trending','desc')->take(8)->get();

        return $data;
    }
    private function top_view(){
		$data = Blog::where('status','Published')->orderBy('dilihat','desc')->take(8)->get();

        return $data;
    }
}
