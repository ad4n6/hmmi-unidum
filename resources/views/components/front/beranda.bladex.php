<x-front.layout>
	<x-front.header main_route="{{ $main_route }}"></x-front.header>
	
<div class="hero-slider">
	
@foreach ($slider_event as $key=>$value)
	<div class="slider-item th-fullpage hero-area" style="background-image: url({{ asset('storage/'.$value->thumbnail) }});">
		<div class="container">
			<div class="row">
				<div class="col-md-12 text-center">
					<h1 data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".1"><a style="color:white;" href="{{ route('event-post',['slug'=>$value->slug]) }}">{{ $value->judul }}</a></h1>
					<p data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".5">{{ $value->isi_singkat }}
					</p>
					<a data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".8" class="btn btn-main"
						href="{{ route('event-post',['slug'=>$value->slug]) }}">Lihat</a>
				</div>
			</div>
		</div>
	</div>
@endforeach

@foreach ($slider_blog as $key=>$value)
	<div class="slider-item th-fullpage hero-area" style="background-image: url({{ asset('storage/'.$value->thumbnail) }});">
		<div class="container">
			<div class="row">
				<div class="col-md-12 text-center">
					<h1 data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".1">{{ $value->judul }}</h1>
					<p data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".5">{{ $value->isi_singkat }}</p>
					<a data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".8" class="btn btn-main"
						href="{{ route('blog-post',['slug'=>$value->slug]) }}">Lihat</a>
				</div>
			</div>
		</div>
	</div>
@endforeach

@foreach ($slider_karya_ilmiah as $key=>$value)
	<div class="slider-item th-fullpage hero-area" style="background-image: url({{ asset('storage/'.$value->thumbnail) }});">
		<div class="container">
			<div class="row">
				<div class="col-md-12 text-center">
					<h1 data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".1">{{ $value->judul }}</h1>
					<p data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".5">{{ $value->isi_singkat }}</p>
					<a data-duration-in=".3" data-animation-in="fadeInUp" data-delay-in=".8" class="btn btn-main"
						href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">Lihat</a>
				</div>
			</div>
		</div>
	</div>
@endforeach
</div>
	
<section class="services" id="services">
	<div class="container">
		<div class="row justify-content-center">
			<!-- section title -->
			<div class="col-xl-6 col-lg-8">
				<div class="title text-center">
					<h2>HMSI UNIDUM</h2>
					<p>Himpunan Mahasiswa Sistem Informasi Universitas Dumai <br>Berfokus dan Bertujuan Secara Umum Untuk Perkembangan dan Kemajuan <br>Mahasiswa Prodi Sistem Informasi </p>
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
		</div>
		<div class="row ">
			<div class="col-lg-2 mt-4 mt-lg-0"></div>
			<div class="col-lg-3 mt-4 mt-lg-0">
				<img loading="lazy" class="img-fluid text-center" src="{{ asset('storage/unidum.png') }}" alt="Logo UNIDUM">
			</div>
			<div class="col-lg-2 mt-4 mt-lg-0"></div>
			<div class="col-lg-3 mt-4 mt-lg-0">
				<img loading="lazy" class="img-fluid text-center" src="{{ asset('storage/'.$profil_organisasi->logo) }}" alt="Logo HMSI UNIDUM">
			</div>
			<div class="col-lg-2 mt-4 mt-lg-0"></div>
		</div><hr><br>
		<div class="row no-gutters">

			<!-- Single Service Item -->
			<div class="col-lg-4 col-sm-6 mb-4 mb-lg-0">
				<div class="service-block p-4 color-bg text-center">
					<div class="service-icon text-center">
						<i class="tf-ion-ios-copy-outline"></i>
					</div>
					<h3>Wadah Aspirasi</h3>
					<p>Menjadi wadah untuk menampung dan menyalurkan aspirasi, bakat serta minat mahasiswa Prodi Sistem Informasi.</p>
				</div>
			</div>
			<!-- End Single Service Item -->

			<!-- Single Service Item -->
			<div class="col-lg-4 col-sm-6 mb-4 mb-lg-0">
				<div class="service-block p-4 text-center">
					<div class="service-icon text-center">
						<i class="tf-ion-ios-book-outline"></i>
					</div>
					<h3>Pengembangan Akademik</h3>
					<p>Menyelenggarakan pelatihan dan seminar terkait bidang Teknologi Informasi.</p>
				</div>
			</div>
			<!-- End Single Service Item -->

			<!-- Single Service Item -->
			<div class="col-lg-4 col-sm-6 mb-4 mb-lg-0">
				<div class="service-block p-4 color-bg text-center">
					<div class="service-icon text-center">
						<i class="tf-ion-ios-crop"></i>
					</div>
					<h3>Pengembangan Soft Skills &amp; Hard Skill</h3>
					<p>Melatih kemampuan teknis dalam berbagai bidang Teknologi Informasi</p>
				</div>
			</div>
			<!-- End Single Service Item -->

			<!-- Single Service Item -->
			<div class="col-lg-4 col-sm-6 mb-4 mb-lg-0">
				<div class="service-block p-4  text-center">
					<div class="service-icon text-center">
						<i class="tf-ion-ios-briefcase-outline"></i>
					</div>
					<h3>Prestasi & Karya</h3>
					<p>Menghasilkan karya inovatif dalam bidang Sistem Informasi.</p>
				</div>
			</div>
			<!-- End Single Service Item -->

			<!-- Single Service Item -->
			<div class="col-lg-4 col-sm-6 mb-4 mb-lg-0">
				<div class="service-block p-4 color-bg text-center">
					<div class="service-icon text-center">
						<i class="tf-ion-ios-alarm-outline"></i>
					</div>
					<h3>Kompetitif</h3>
					<p>Aktif dalam kompetisi tingkat regional/nasional.</p>
				</div>
			</div>
			<!-- End Single Service Item -->

			<!-- Single Service Item -->
			<div class="col-lg-4 col-sm-6 mb-4 mb-lg-0">
				<div class="service-block p-4 text-center">
					<div class="service-icon text-center">
						<i class="tf-ion-ios-home-outline"></i>
					</div>
					<h3>Kontribusi Sosial</h3>
					<p>Menjalankan program pengabdian masyarakat berbasis IT</p>
				</div>
			</div>
			<!-- End Single Service Item -->

		</div> <!-- End row --><hr><br>
		<div class="row justify-content-center">
			<!-- section title -->
			<div class="col-xl-6 col-lg-8">
				<div class="title title-white text-center ">
					<h3>Visi & Misi HMSI UNIDUM</h3>
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
		</div>
		
		<div class="row">
			<!-- single pricing table -->
			<div class="col-lg-2 col-md-2 " ></div>
			<div class="col-lg-8 col-md-8 " >
				<div class="pricing-item">

					<!-- /plan name & value -->
					{!! $profil_organisasi->visi !!}

				</div>
			</div>
			<div class="col-lg-2 col-md-2 " ></div>
		</div> <!-- End row -->
		<div class="row">
			<!-- single pricing table -->
			<div class="col-lg-2 col-md-2 " ></div>
			<div class="col-lg-8 col-md-8 " >
				<div class="pricing-item">

					<!-- /plan name & value -->
					{!! str_replace('<li>','<li><i class="tf-ion-ios-arrow-forward"></i> &nbsp;',$profil_organisasi->misi) !!}

				</div>
			</div>
			<div class="col-lg-2 col-md-2 " ></div>
		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- End section -->


<section class="about" id="about">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-xl-6 col-lg-8">
				<!-- section title -->
				<div class="title text-center">
					<h2>Kata Sambutan</h2>
					<div class="border"></div>
				</div>
				<!-- /section title -->
			</div>
		</div>
	</div>
	<section class="testimonial section" id="testimonial">
		<div class="container">
			<div class="row">				
				<div class="col-lg-12">
					<!-- testimonial wrapper -->
					<div class="testimonial-slider">
					
@foreach ($sambutan as $key=>$value)
						<!-- testimonial single -->
						<div class="item text-center">
							<i class="tf-ion-chatbubbles"></i>
							<!-- client info -->
							<div class="client-details">{!! $value->isi !!}</div>
							<!-- /client info -->
							<!-- client photo -->
							<div class="client-thumb">
								<img loading="lazy" src="{{ asset('storage/'.$value->foto) }}" class="img-fluid" alt="{{ $value->pemberi_sambutan }}">
							</div>
							<div class="client-meta">
								<h3>{{ $value->pemberi_sambutan }}</h3>
								<span>{{ $value->jabatan }}</span>
							</div>
							<!-- /client photo -->
						</div>
						<!-- /testimonial single -->
				
@endforeach
					</div>
				</div> 		<!-- end col lg 12 -->
			</div>	    <!-- End row -->
		</div>       <!-- End container -->
	</section>    <!-- End Section -->
 
</section>
<!--
Start Call To Action
==================================== -->
<section class="call-to-action-2 section">
	<div class="container">
		<div class="row">
			<div class="col-md-12 text-center">
				<h5>Kata-Kata Hari Ini</h5>
				<h2>"{{ $quote->isi }}"</h2><hr>
				<h4>{{ $quote->penulis }}</h4>
			</div>
		</div> 		<!-- End row -->
	</div>   	<!-- End container -->
</section>   <!-- End section -->
<!-- Start Testimonial
=========================================== -->

<!-- Start Portfolio Section
		=========================================== -->

<section class="blog" id="blog">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-xl-6 col-lg-8">
				<!-- section title -->
				<div class="title text-center ">
					<h2> Aktivitas-<span class="color">Kreatifitas</span></h2>
					<div class="border"></div>
					<p>Himpunan Mahasiswa Sistem Informasi Universitas Dumai.</p>
				</div>
				<!-- /section title -->
			</div>
		</div>

		<div class="row">
			<!-- single blog post -->
			@foreach ($event_random as $key=>$value)
			<article class="col-lg-4 col-md-6">
				<div class="post-item">
					<div class="media-wrapper">
						<img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="{{ $value->judul }}" class="img-fluid">
					</div>

					<div class="content">
						<h3><a href="{{ route('event-post',['slug'=>$value->slug]) }}">{{ $value->judul }}</a></h3>
						<p>{{ $value->isi_singkat }}</p>
						<a class="btn btn-main" href="{{ route('event-post',['slug'=>$value->slug]) }}">Lanjut Baca</a>
					</div>
				</div>
			</article>
			@endforeach
		</div>
		<div class="row">
			
			@foreach ($blog_random as $key=>$value)
			<article class="col-lg-4 col-md-6">
				<div class="post-item">
					<div class="media-wrapper">
						<img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="{{ $value->judul }}" class="img-fluid">
					</div>

					<div class="content">
						<h3><a href="{{ route('blog-post',['slug'=>$value->slug]) }}">{{ $value->judul }}</a></h3>
						<p>{{ $value->isi_singkat }}</p>
						<a class="btn btn-main" href="{{ route('blog-post',['slug'=>$value->slug]) }}">Lanjut Baca</a>
					</div>
				</div>
			</article>
			@endforeach
			
		</div>
		<div class="row">
			@foreach ($karya_ilmiah_random as $key=>$value)
			<article class="col-lg-4 col-md-6">
				<div class="post-item">
					<div class="media-wrapper">
						<img loading="lazy" src="{{ asset('storage/'.$value->thumbnail) }}" alt="{{ $value->judul }}" class="img-fluid">
					</div>

					<div class="content">
						<h3><a href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">{{ $value->judul }}</a></h3>
						<p>{{ $value->isi_singkat }}</p>
						<a class="btn btn-main" href="{{ route('karya-ilmiah-post',['slug'=>$value->slug]) }}">Lanjut Baca</a>
					</div>
				</div>
			</article>
			@endforeach
			<!-- /single blog post -->
		</div>
		
	</div> <!-- end container -->
</section> <!-- End section -->

	
<!-- Start Our Team
		=========================================== -->
<section class="team" id="team">
	<div class="container">
		<div class="row justify-content-center">
			<!-- section title -->
			<div class="col-xl-6 col-lg-8">
				<div class="title text-center ">
					<h2>Pengurus HMSI Periode Saat Ini</h2>
					<p>Kepengurusan Aktif Organisasi HMSI UNIDUM 2024-2025</p>
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
		</div>
		<div class="row">
		
<?php $i=0 ?>
@foreach ($periode->kepengurusans as $key=>$value)
			<!-- team member -->
			<div class="col-lg-4 col-md-6">
				<div class="team-member text-center">
					<div class="member-photo">
						<!-- member photo -->
						<img loading="lazy" class="img-fluid" src="{{ asset('storage/'.$value->mahasiswa->photo) }}" alt="{{ $value->mahasiswa->nama }}">
						<!-- /member photo -->

						<!-- member social profile -->
						<div class="mask">
							<ul class="clearfix">
								<li><a href="{{ $value->mahasiswa->facebook }}" target="_blank"><i class="tf-ion-social-facebook"></i></a></li>
								<li><a href="{{ $value->mahasiswa->twitter }}" target="_blank"><i class="tf-ion-social-twitter"></i></a></li>
								<li><a href="{{ $value->mahasiswa->youtube }}" target="_blank"><i class="tf-ion-social-youtube"></i></a></li>
								<li><a href="{{ $value->mahasiswa->instagram }}" target="_blank"><i class="tf-ion-social-instagram"></i></a></li>
							</ul>
						</div>
						<!-- /member social profile -->
					</div>

					<!-- member name & designation -->
					<div class="member-content">
						<h3><a href="{{ route('profil-mahasiswa',['slug'=>$value->mahasiswa->slug]) }}">{{ $value->mahasiswa->nama }}</a></h3>
						<span>{{ $value->jabatan }}</span>
						<p>{{ $value->detail_jabatan }}</p>
					</div>
					<!-- /member name & designation -->

				</div>
			</div>
			<!-- end team member -->
<?php $i++;
if($i==3){
	break;
}
?>
@endforeach
			
		</div> <!-- End row -->
		<div class="row justify-content-center"><a href="{{ route('profil',['slug'=>'pengurus']) }}" class="btn btn-main mt-20">Lihat Semua Pengurus HMSI</a></div>
	</div> <!-- End container -->
</section> <!-- End section -->

	@include('components.front.contact2-bar')
	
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