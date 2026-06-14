<x-front.layout>
    <x-slot name="pageTitle">
        {{ "Kegiatan - ".ucwords($slug) }}
    </x-slot>
	<x-front.header main_route="{{ $main_route }}"></x-front.header>
	
  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/page-title-bg.webp);">
      <div class="container position-relative">
        <h1>Kegiatan</h1>
        <p>
          {{ "Kegiatan - ".ucwords($slug) }}</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li class="current">Kegiatan</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Blog Posts 2 Section -->
    <section id="blog-posts-2" class="blog-posts-2 section">

      <div class="container">
        <div class="row gy-4">

		  @foreach ($event as $key=>$value)
          <div class="col-lg-6">
            <article class="position-relative h-100">

              <div class="post-img position-relative overflow-hidden">
                <img src="{{ asset('storage/'.$value->thumbnail) }}" class="img-fluid" alt="{{ $value->judul }}">
              </div>

              <div class="meta d-flex align-items-end">
                <span class="post-date"><span>{{ $value->created_at->isoFormat('D') }}</span>{{ $value->created_at->isoFormat('MMMM Y') }}</span>
                <div class="d-flex align-items-center">
                  <i class="bi bi-person"></i> <span class="ps-2">{{ $value->mahasiswa->nama }}</span>
                </div>
                <span class="px-3 text-black-50">/</span>
                <div class="d-flex align-items-center">
                  <i class="bi bi-folder2"></i> <span class="ps-2">{{ $value->kategori_event->nama }}</span>
                </div>
                <span class="px-3 text-black-50">/</span>
                <div class="d-flex align-items-center">
                  <i class="bi bi-eye"></i> <span class="ps-2">Dilihat {{ cNumToStr($value->dilihat) }}</span>
                </div>
              </div>

              <div class="post-content d-flex flex-column">

                <h3 class="post-title">{{ $value->judul }}</h3>
                <a href="{{ route('event-post',['slug'=>$value->slug]) }}" class="readmore stretched-link"><span>Baca</span><i class="bi bi-arrow-right"></i></a>

              </div>

            </article>
          </div><!-- End post list item -->

		  @endforeach
		  
        </div>
      </div>

    </section><!-- /Blog Posts 2 Section -->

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