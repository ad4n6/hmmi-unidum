<x-front.layout>
    <x-slot name="pageTitle">
        {{ $blog->judul }}
    </x-slot>
	<x-front.header main_route="{{ $main_route }}"></x-front.header>
	
<section class="single-page-header">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h2>{{ $blog->judul }}</h2>
				<ol class="breadcrumb header-bradcrumb justify-content-center">
					<li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
					<li class="breadcrumb-item active" aria-current="page">Blog</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<!-- blog details part start -->
<section class="blog-details section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <article class="post">
          <div class="post-image mb-5">
            <img loading="lazy" class="img-fluid w-100" src="{{ asset('storage/'.$blog->thumbnail) }}" alt="{{ $blog->judul }}">
          </div>
          <!-- Post Content -->
          <div class="post-content">
            <h3>{{ $blog->judul }}</h3>
            <ul class="list-inline">
              <li class="list-inline-item">
                <a href="#">{{ $blog->created_at->isoFormat('D MMMM Y') }}</a>&nbsp;/
              </li>
              <li class="list-inline-item">
                <a href="{{ route('profil-mahasiswa',['slug'=>$blog->mahasiswa->slug]) }}">{{ $blog->mahasiswa->nama }}</a>&nbsp;/
              </li>
              <li class="list-inline-item">
                <a href="#">{{ cNumToStr($blog->dilihat) }} dilihat</a>
              </li>
            </ul>
			<?php 
			$isi = str_replace('<img src=','<img loading="lazy" class="img-fluid w-100" src=', $blog->isi_lengkap);
			?>
			{!! $isi !!}
			<hr>

            <h3>Penulis</h3>
            <ul class="comment-list">
              <!-- comment list -->
              <li class="comment-list-item">
                <div class="comment-list-item-image">
                  <img loading="lazy" src="{{ asset('storage/'.$blog->mahasiswa->photo) }}" width="88" alt="{{ $blog->mahasiswa->nama }}">
                </div>
                <div class="comment-list-item-content">
                  <h5>{{ $blog->mahasiswa->nama }}</h5>
                  <h6>{{ $jabatan->jabatan }}</h6>
                  {!! $blog->mahasiswa->profil_singkat !!}
                  <a href="{{ route('profil-mahasiswa',['slug'=>$blog->mahasiswa->slug]) }}" class="comment-btn">Lihat Profil</a>
                </div>
              </li>
            </ul>
            <h5>Ikuti Media Sosial Penulis</h5>
            <ul class="post-content-share list-inline mb-5">
			@isset($blog->mahasiswa->twitter)
              <li class="list-inline-item">
                <a href="{{ $blog->mahasiswa->twitter }}" target="_blank">
                  <i class="tf-ion-social-twitter"></i>
                </a>
              </li>
			@endisset
			@isset($blog->mahasiswa->instagram)
              <li class="list-inline-item">
                <a href="{{ $blog->mahasiswa->instagram }}" target="_blank">
                  <i class="tf-ion-social-instagram"></i>
                </a>
              </li>
			@endisset
			@isset($blog->mahasiswa->facebook)
              <li class="list-inline-item">
                <a href="{{ $blog->mahasiswa->facebook }}" target="_blank">
                  <i class="tf-ion-social-facebook"></i>
                </a>
              </li>
			@endisset
			@isset($blog->mahasiswa->youtube)
              <li class="list-inline-item">
                <a href="{{ $blog->mahasiswa->youtube }}" target="_blank">
                  <i class="tf-ion-social-youtube"></i>
                </a>
              </li>
			@endisset
            </ul>
          </div>
        </article>
      </div>
      <div class="col-lg-4 mt-5 mt-lg-0">
        <!-- sidebar -->
        <aside class="sidebar pl-0 pl-lg-4">
          <div class="widget-categories widget">
            <h2>Kategori</h2>
            <!-- widget categories list -->
            <ul class="widget-categories-list">
			@foreach ($kategori as $key=>$value)
              <li>
                <a href="{{ $value->slug }}">{{ $value->nama }}</a>
              </li>
			@endforeach
            </ul>
          </div>
          <div class="widget-post widget">
            <h2>Trending Post</h2>
            <!-- latest post -->
            <ul class="widget-post-list">
			  @foreach ($trending as $key=>$value)
              <li class="widget-post-list-item">
                <div class="widget-post-image">
                  <a href="{{ route('blog-post',['slug'=>$value->slug]) }}">
                    <img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="post-img">
                  </a>
                </div>
                <div class="widget-post-content">
                  <a href="{{ route('blog-post',['slug'=>$value->slug]) }}">
                    <h5>{{ $value->judul }}</h5>
                  </a>
                  <h6>{{ $value->created_at->isoFormat('D MMMM Y') }}</h6>
                </div>
              </li>
			  @endforeach
            </ul>
          </div>
          <div class="widget-post widget">
            <h2>Latest Post</h2>
            <!-- latest post -->
            <ul class="widget-post-list">
			  @foreach ($latest as $key=>$value)
              <li class="widget-post-list-item">
                <div class="widget-post-image">
                  <a href="{{ route('blog-post',['slug'=>$value->slug]) }}">
                    <img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="post-img">
                  </a>
                </div>
                <div class="widget-post-content">
                  <a href="{{ route('blog-post',['slug'=>$value->slug]) }}">
                    <h5>{{ $value->judul }}</h5>
                  </a>
                  <h6>{{ $value->created_at->isoFormat('D MMMM Y') }}</h6>
                </div>
              </li>
			  @endforeach
            </ul>
          </div>
          <div class="widget-post widget">
            <h2>Top Post</h2>
            <!-- latest post -->
            <ul class="widget-post-list">
			  @foreach ($top_view as $key=>$value)
              <li class="widget-post-list-item">
                <div class="widget-post-image">
                  <a href="{{ route('blog-post',['slug'=>$value->slug]) }}">
                    <img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="post-img">
                  </a>
                </div>
                <div class="widget-post-content">
                  <a href="{{ route('blog-post',['slug'=>$value->slug]) }}">
                    <h5>{{ $value->judul }}</h5>
                  </a>
                  <h6>{{ $value->created_at->isoFormat('D MMMM Y') }}</h6>
                </div>
              </li>
			  @endforeach
            </ul>
          </div>
        </aside>
      </div>
	</div>
  </div>
</section>
<!-- blog details part end -->

	@include('components.front.footer')
	

</x-front.layout>


<?php 
function cNumToStr($num){
    $hsl = 0;
    if($num < 1000){
        $hsl = $num."x";
    }elseif($num < 1000000){
        $hsl = round($num/1000,1)."K";
    }elseif($num < 1000000000){
        $hsl = round($num/1000000,1)."M";
    }
    return $hsl;
}
?>