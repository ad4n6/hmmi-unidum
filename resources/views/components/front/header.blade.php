@props(['main_route'])

  <header id="header" class="header d-flex align-items-center position-relative">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="{{ url('/') }}" class=" d-flex align-items-center" >
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="{{ asset('storage/logo/hmmi.png') }}" alt="HMMI UNIDUM" height="80" >
        <!-- <h1 class="sitename">AgriCulture</h1>  -->
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ url('/') }}" 
          @if ($main_route=='profil')
            class="active"
          @endif
            >Beranda</a></li>
          <li class="dropdown"><a href="#" 
		  @if ($main_route=='profil')
            class="active"
          @endif
		  ><span>Profil</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="{{ route('profil',['slug'=>'hmmi']) }}">HMMI</a></li>
              <li><a href="{{ route('profil',['slug'=>'visi-misi']) }}">Visi Misi</a></li>
              <li><a href="{{ route('profil',['slug'=>'sejarah-filosofi']) }}">Sejarah & Filosofi</a></li>
              <li><a href="{{ route('profil',['slug'=>'arti-logo']) }}">Arti Logo</a></li>
              <li><a href="{{ route('profil',['slug'=>'struktur-organisasi']) }}">Struktur Organisasi</a></li>
              <li><a href="{{ route('profil',['slug'=>'pengurus']) }}">Pengurus HMMI</a></li>
              <li><a href="{{ route('profil',['slug'=>'sambutan']) }}">Sambutan</a></li>
              <li><a href="{{ route('profil',['slug'=>'profil-website']) }}">Website HMMI</a></li>
            </ul>
          </li>
          <li class="dropdown"><a href="#" 
		  @if ($main_route=='event')
            class="active"
          @endif
		  ><span>Kegiatan</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="{{ route('event',['slug'=>'semua']) }}">Semua</a></li>
              <li><a href="{{ route('event-kategori',['slug'=>'sidang-rapat']) }}">Sidang / Rapat</a></li>
              <li><a href="{{ route('event-kategori',['slug'=>'seminar-webinar']) }}">Seminar / Webinar</a></li>
              <li><a href="{{ route('event-kategori',['slug'=>'pelatihan']) }}">Pelatihan</a></li>
              <li><a href="{{ route('event-kategori',['slug'=>'sosial']) }}">Sosial</a></li>
            </ul>
          </li>
		  
          <li class="dropdown"><a href="#" 
		  @if ($main_route=='blog')
            class="active"
          @endif
		  ><span>Blog</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="{{ route('blog',['slug'=>'semua']) }}">Semua</a></li>
              <li><a href="{{ route('blog-kategori',['slug'=>'artikel']) }}">Artikel</a></li>
              <li><a href="{{ route('blog-kategori',['slug'=>'berita']) }}">Berita</a></li>
              <li><a href="{{ route('blog-kategori',['slug'=>'informasi']) }}">Informasi</a></li>
            </ul>
          </li>
		  
          <li class="dropdown"><a href="#" 
		  @if ($main_route=='karya-ilmiah')
            class="active"
          @endif
		  ><span>Karya</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="{{ route('karya-ilmiah',['slug'=>'semua']) }}">Semua</a></li>
              <li><a href="{{ route('karya-ilmiah-kategori',['slug'=>'apilkasi']) }}">Aplikasi</a></li>
              <li><a href="{{ route('karya-ilmiah-kategori',['slug'=>'makalah']) }}">Makalah</a></li>
              <li><a href="{{ route('karya-ilmiah-kategori',['slug'=>'paper']) }}">Paper</a></li>
              <li><a href="{{ route('karya-ilmiah-kategori',['slug'=>'tugas-akhir']) }}">Tugas Akhir</a></li>
            </ul>
          </li>
		  
          <li><a target="_blank" href="https://universitasdumai.ac.id">Universitas Dumai</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>
