<x-front.layout>
    <x-slot name="pageTitle">
        {{ "Profil - ".ucwords($slug) }}
    </x-slot>
	<x-front.header main_route="{{ $main_route }}"></x-front.header>
	
  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/page-title-bg.webp);">
      <div class="container position-relative">
        <h1>Profil HMMI</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li class="current">HMMI</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

@if ($slug=='sambutan')
	
    <!-- Testimonials Section -->
    <section class="testimonials-12 testimonials section" id="testimonials">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kata Sambutan</h2>
        <p>Testimoni dari Civitas Akademika Universitas Dumai</p>
      </div><!-- End Section Title -->

      <div class="testimonial-wrap">
        <div class="container">
          <div class="row">
		  
@foreach ($sambutan as $key=>$value)
            <div class="col-md-6 mb-4 mb-md-4">
              <div class="testimonial">
                <img src="{{ asset('storage/'.$value->foto) }}" alt="{{ $value->pemberi_sambutan }}">
                <blockquote>
                  <p>{!! $value->isi !!}</p>
                </blockquote>
                <p class="client-name">{{ $value->pemberi_sambutan }}</p>
                <p>{{ $value->jabatan }}</p>
              </div>
            </div>
@endforeach
          </div>
        </div>
      </div>
    </section><!-- /Testimonials Section -->

@elseif ($slug=='pengurus')

    <!-- Team Section -->
    <section class="team-15 team section" id="team">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Pengurus HMMI</h2>
        <p>Kepengurusan Periode 2025-2026</p>
      </div><!-- End Section Title -->

      <div class="content">
        <div class="container">

          <div class="row">
@foreach ($periode->kepengurusans as $key=>$value)
            <div class="col-lg-4 col-md-6 mb-4">
              <div class="person">
                <figure>
                  <img src="{{ asset('storage/'.$value->mahasiswa->photo) }}" alt="{{ $value->mahasiswa->nama }}" class="img-fluid">
                  <div class="social">
                    <a href="{{ $value->mahasiswa->facebook }}"><span class="bi bi-facebook"></span></a>
                    <a href="{{ $value->mahasiswa->twitter }}"><span class="bi bi-twitter-x"></span></a>
                    <a href="{{ $value->mahasiswa->instagram }}"><span class="bi bi-instagram"></span></a>
                  </div>
                </figure>
                <div class="person-contents">
                  <h3><a href="{{ route('profil-mahasiswa',['slug'=>$value->mahasiswa->slug]) }}">{{ $value->mahasiswa->nama }}</a></h3>
                  <span class="position">{{ $value->jabatan }}</span>
                </div>
              </div>
            </div>
@endforeach
          </div>
        </div>
      </div>

    </section><!-- /Team Section -->


    <section id="contact" class="contact section">
	
      <div class="container" data-aos="fade">

        <div class="row gy-5 gx-lg-5">

          <div class="col-lg-12">

            <div class="info">
              <h3>Riwayat Kepengurusan HMMI</h3>
			  <hr>
@foreach ($periode_all as $key=>$value)
              <div class="info-item d-flex">
                <div>
					<h3><a href="{{ route('profil-kepengurusan',['slug'=>$value->slug]) }}">{{ $value->nama }}</a></h3>
                </div>
              </div><!-- End Info Item -->
@endforeach

            </div>

          </div>

        </div>

      </div>

    </section><!-- /Team Section -->
  
@elseif ($slug=='kepengurusan')

    <!-- Team Section -->
    <section class="team-15 team section" id="team">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Pengurus HMMI</h2>
					<p>Kepengurusan Organisasi HMMI UNIDUM {{ $periode->nama }}</p>
      </div><!-- End Section Title -->

      <div class="content">
        <div class="container">

          <div class="row">
@foreach ($periode->kepengurusans as $key=>$value)
            <div class="col-lg-4 col-md-6 mb-4">
              <div class="person">
                <figure>
                  <img src="{{ asset('storage/'.$value->mahasiswa->photo) }}" alt="{{ $value->mahasiswa->nama }}" class="img-fluid">
                  <div class="social">
                    <a href="{{ $value->mahasiswa->facebook }}"><span class="bi bi-facebook"></span></a>
                    <a href="{{ $value->mahasiswa->twitter }}"><span class="bi bi-twitter-x"></span></a>
                    <a href="{{ $value->mahasiswa->instagram }}"><span class="bi bi-instagram"></span></a>
                  </div>
                </figure>
                <div class="person-contents">
                  <h3><a href="{{ route('profil-mahasiswa',['slug'=>$value->mahasiswa->slug]) }}">{{ $value->mahasiswa->nama }}</a></h3>
                  <span class="position">{{ $value->jabatan }}</span>
                </div>
              </div>
            </div>
@endforeach
          </div>
        </div>
      </div>

    </section><!-- /Team Section -->


    <section id="contact" class="contact section">
	
      <div class="container" data-aos="fade">

        <div class="row gy-5 gx-lg-5">

          <div class="col-lg-12">

            <div class="info">
              <h3>Riwayat Kepengurusan HMMI</h3>
			  <hr>
@foreach ($periode_all as $key=>$value)
              <div class="info-item d-flex">
                <div>
					<h3><a href="{{ route('profil-kepengurusan',['slug'=>$value->slug]) }}">{{ $value->nama }}</a></h3>
                </div>
              </div><!-- End Info Item -->
@endforeach

            </div>

          </div>

        </div>

      </div>

    </section><!-- /Team Section -->

<!--Start Contact Us
	=========================================== -->
 <section class="contact-us" id="contact">
 	<div class="container">
 		<div class="row justify-content-center">
			 <!-- section title -->
 			<div class="col-xl-6 col-lg-8">
				<div class="title text-center">
					<h2>Riwayat Kepengurusan HMMI</h2>
					<div class="border"></div>
					
@foreach ($periode_all as $key=>$value)
					<h3><a href="{{ route('profil-kepengurusan',['slug'=>$value->slug]) }}">{{ $value->nama }}</a></h3><hr>
@endforeach
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
		</div>
 	</div> <!-- end container -->
 </section> <!-- end section -->



@else
	<?php 
	if ($slug=='visi-misi'){
		$content = $profil->visi.''.$profil->misi;
	}elseif ($slug=='sejarah-filosofi'){
		$content = $profil->sejarah.''.$profil->filosofi;
	}elseif ($slug=='arti-logo'){
		$content = $profil->arti_logo;
	}elseif ($slug=='struktur-organisasi'){
		$content = $profil->gambar_struktur;
	}elseif ($slug=='profil-website'){
		$content = $profil->profil_website;
	}else{
		$content = $profil->profil;
	}
	?>
	
    <!-- About 3 Section -->
    <section id="blog-details" class="blog-details section">

      <div class="container">
	   <article class="article">
	    <div class="content">
			{!! $content !!}
        </div>
	   </article>
      </div>
    </section><!-- /About 3 Section -->
    
@endif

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