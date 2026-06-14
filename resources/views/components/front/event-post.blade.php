<x-front.layout>
    <x-slot name="pageTitle">
        {{ $event->judul }}
    </x-slot>
	<x-front.header main_route="{{ $main_route }}"></x-front.header>
	
  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/page-title-bg.webp);">
      <div class="container position-relative">
        <h1>Detail Kegiatan</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li class="current">Detail Kegiatan</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <div class="container">
      <div class="row">

        <div class="col-lg-8">

          <!-- Blog Details Section -->
          <section id="blog-details" class="blog-details section">
            <div class="container">

              <article class="article">

                <div class="post-img">
                  <img src="{{ asset('storage/'.$event->thumbnail) }}" alt="{{ $event->judul }}" class="img-fluid">
                </div>

                <h2 class="title">{{ $event->judul }}</h2>

                <div class="meta-top">
                  <ul>
                    <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a href="{{ route('profil-mahasiswa',['slug'=>$event->mahasiswa->slug]) }}">{{ $event->mahasiswa->nama }}</a></li>
                    <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a href="#"><time datetime="{{ $event->created_at->isoFormat('D MMMM Y') }}">{{ $event->created_at->isoFormat('D MMMM Y') }}</time></a></li>
                    <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a href="#">{{ cNumToStr($event->dilihat) }} dilihat</a></li>
                  </ul>
                </div><!-- End meta top -->

                <div class="content">
				
			<?php 
			$isi = str_replace('<img src=','<img loading="lazy" class="img-fluid w-100" src=', $event->isi_lengkap);
			?>
			{!! $isi !!}

                </div><!-- End post content -->

                <div class="meta-bottom">
                  <i class="bi bi-folder"></i>
                  <ul class="cats">
                    <li><a href="#">{{ $event->kategori_event->nama }}</a></li>
                  </ul>

                </div><!-- End meta bottom -->

              </article>

            </div>
          </section><!-- /Blog Details Section -->

        </div>

        <div class="col-lg-4 sidebar">

          <div class="widgets-container">

            <!-- Blog Author Widget -->
            <div class="blog-author-widget widget-item">

              <div class="d-flex flex-column align-items-center">
                <div class="d-flex align-items-center w-100">
                  <img src="{{ asset('storage/'.$event->mahasiswa->photo) }}" class="rounded-circle flex-shrink-0" alt="{{ $event->mahasiswa->nama }}">
                  <div>
                    <h4>{{ $event->mahasiswa->nama }}</h4>
                    <div class="social-links">
			@isset($event->mahasiswa->twitter)
                      <a href="{ $event->mahasiswa->twitter }}"><i class="bi bi-twitter-x"></i></a>
			@endisset
			@isset($event->mahasiswa->instagram)
                      <a href="{ $event->mahasiswa->instagram }}"><i class="bi bi-instagram"></i></a>
			@endisset
			@isset($event->mahasiswa->facebook)
                      <a href="{ $event->mahasiswa->facebook }}"><i class="bi bi-facebook"></i></a>
			@endisset
			@isset($event->mahasiswa->youtube)
                      <a href="{ $event->mahasiswa->youtube }}"><i class="bi bi-youtube"></i></a>
			@endisset
                    </div>
                  </div>
                </div>

                <p>
                  {!! $event->mahasiswa->profil_singkat !!}
				</p>

              </div>

            </div><!--/Blog Author Widget -->

            <!-- Categories Widget -->
            <div class="categories-widget widget-item">

              <h3 class="widget-title">Kategori</h3>
              <ul class="mt-3">
			@foreach ($kategori as $key=>$value)
                <li><a href="#">{{ $value->nama }} </a></li>
			@endforeach
              </ul>

            </div><!--/Categories Widget -->

            <!-- Recent Posts Widget 2 -->
            <div class="recent-posts-widget-2 widget-item">

              <h3 class="widget-title">Kegiatan Terbaru</h3>

		  @foreach ($latest as $key=>$value)
              <div class="post-item">
                <h4><a href="{{ route('event-post',['slug'=>$value->slug]) }}">{{ $value->judul }}</a></h4>
                <time datetime="2020-01-01">{{ $value->created_at->isoFormat('D MMMM Y') }}</time>
              </div><!-- End recent post item-->
		  @endforeach
            </div><!--/Recent Posts Widget 2 -->
			
            <!-- Recent Posts Widget 2 -->
            <div class="recent-posts-widget-2 widget-item">

              <h3 class="widget-title">Top Kegiatan</h3>

		  @foreach ($top_view as $key=>$value)
              <div class="post-item">
                <h4><a href="{{ route('event-post',['slug'=>$value->slug]) }}">{{ $value->judul }}</a></h4>
                <time datetime="2020-01-01">{{ $value->created_at->isoFormat('D MMMM Y') }}</time>
              </div><!-- End recent post item-->
		  @endforeach
            </div><!--/Recent Posts Widget 2 -->
          </div>

        </div>

      </div>
    </div>

  </main>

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