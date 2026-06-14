<x-front.layout>
    <x-slot name="pageTitle">
        {{ "Karya - ".ucwords($slug) }}
    </x-slot>
	<x-front.header main_route="{{ $main_route }}"></x-front.header>
	
<section class="single-page-header">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h2>Karya Ilmiah</h2>
				<ol class="breadcrumb header-bradcrumb justify-content-center">
					<li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
					<li class="breadcrumb-item active" aria-current="page">Karya Ilmiah</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<section class="posts section">
	<div class="container">
		<div class="row">
		  
		  <div class="col-lg-8">
		  @foreach ($karya_ilmiah as $key=>$value)
			<article class="col-lg-12 col-md-12">
				<div class="post-item">
					<div class="media-wrapper">
						<img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="{{ $value->judul }}" class="img-fluid">
					</div>

					<div class="content">
						<h3><a href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">{{ $value->judul }}</a></h3>
						
            <ul class="list-inline">
              <li class="list-inline-item">
                {{ $value->created_at->isoFormat('D MMMM Y') }}&nbsp;/
              </li>
              <li class="list-inline-item">
                <a href="{{ route('profil-mahasiswa',['slug'=>$value->mahasiswa->slug]) }}">{{ $value->mahasiswa->nama }}</a>&nbsp;/
              </li>
              <li class="list-inline-item">
                {{ cNumToStr($value->dilihat) }} views&nbsp;
              </li>
            </ul>
						<p>{{ $value->isi_singkat }}</p>
						<a class="btn btn-main" href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">Baca</a>
					</div>
				</div>
			</article>
		  @endforeach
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
            <h2>Featured Post</h2>
            <!-- latest post -->
            <ul class="widget-post-list">
			  @foreach ($featured as $key=>$value)
              <li class="widget-post-list-item">
                <div class="widget-post-image">
                  <a href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">
                    <img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="post-img">
                  </a>
                </div>
                <div class="widget-post-content">
                  <a href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">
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
                  <a href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">
                    <img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="post-img">
                  </a>
                </div>
                <div class="widget-post-content">
                  <a href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">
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
                  <a href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">
                    <img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="post-img">
                  </a>
                </div>
                <div class="widget-post-content">
                  <a href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">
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