@extends('home/layout/app')

@section('title','Sewa Kos Murah Berkualitas Karawang dan sekitarnya')

@section('content')
<div class="container-fluid border-top">
  <div class="row px-xl-5">
        <!-- <div class="col-lg-3 d-none d-lg-block">
            <a class="btn shadow-none d-flex align-items-center justify-content-between bg-primary text-white w-100" data-toggle="collapse" href="#" style="height: 65px; margin-top: -1px; padding: 0 30px;">
                <h6 class="m-0 text-white">Kamar Rekomendasi</h6>
            </a>
            <nav class="collapse navbar navbar-vertical navbar-light align-items-start p-0 border border-top-0 border-bottom-0 bg-light" id="navbar-vertical">
                <div class="navbar-nav w-100 overflow-hidden">
                    <a href="" class="nav-item nav-link">ddddd<small style="float: right;">10x digunakan</small></a>
                </div>
            </nav>
          </div> -->
          <div class="col-xl-12">
            <div id="header-carousel" class="carousel slide" data-ride="carousel">
              <div class="carousel-inner" id="carousel-app">
               <div class="carousel-item active carousel-item-app">
                <img class="img-fluid" src="{{asset('carousel/3.jpg')}}" alt="Image">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                  <div class="p-3" style="max-width: 700px;">
                    <h4 class="text-light text-uppercase font-weight-medium mb-3">Cari kos lebih mudah</h4>
                    <h3 class="display-4 text-white font-weight-semi-bold mb-4">Temukan kos impian Anda</h3>
                    <!-- <a href="" class="btn btn-light py-2 px-3">Cari Sekarang</a> -->
                  </div>
                </div>
              </div>
              <div class="carousel-item carousel-item-app">
                <img class="img-fluid" src="{{asset('carousel/2.jpg')}}" alt="Image">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                  <div class="p-3" style="max-width: 700px;">
                    <h4 class="text-light text-uppercase font-weight-medium mb-3">Fleksibel</h4>
                    <h3 class="display-4 text-white font-weight-semi-bold mb-4">Atur jadwal sesuai kebutuhan</h3>
                    <!-- <a href="" class="btn btn-light py-2 px-3">Pelajari Lebih Lanjut</a> -->
                  </div>
                </div>
              </div>
              <div class="carousel-item carousel-item-app">
                <img class="img-fluid" src="{{asset('carousel/1.jpg')}}" alt="Image">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                  <div class="p-3" style="max-width: 700px;">
                    <h4 class="text-light text-uppercase font-weight-medium mb-3">Transaksi lebih mudah</h4>
                    <h3 class="display-4 text-white font-weight-semi-bold mb-4">Proses cepat dan aman</h3>
                    <!-- <a href="" class="btn btn-light py-2 px-3">Transaksi Sekarang</a> -->
                  </div>
                </div>
              </div>

            </div>
            <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
             <span class="carousel-control-prev-icon" aria-hidden="true"></span>
             <span class="sr-only">Previous</span>
           </a>
           <a class="carousel-control-next" href="#header-carousel" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
          </a>
        </div>
      </div>
    </div>
  </div>
  <!--  -->
  <div class="container-fluid py-3">
    <div class="text text-left px-xl-5" style="text-align: left;">
      <h3 class=""><span class="">Semua Fasilitas</span></h3>
      <span>{{count($fasilitas)}} Total Fasilitas</span>
    </div>
    <div class="row px-xl-5 mt-2">
     <div class="col">
      <div class="owl-carousel">
        @foreach($fasilitas as $fst)
        <div class="item"><h4 class="text text-white">{{$fst->nama_fasilitas}}</h4></div>
        @endforeach
      </div>
    </div>
  </div>
</div>

<div class="container-fluid">
  <div class="text-center mb-3" id="list_kamar">
    <span><strong>{{ $kamar->firstItem() }} - {{ $kamar->lastItem() }} Kamar dari {{ $kamar->total() }} Kamar Bisa Anda Sewa</strong></span>
  </div>

  <div class="row px-xl-5 pb-3">
    @foreach($kamar as $kmr)
    <?php  
    $kamar_fasilitas = DB::table('fasilitas')
    ->leftJoin('kamar_fasilitas','kamar_fasilitas.id_fasilitas','=','fasilitas.id_fasilitas')
    ->where('kamar_fasilitas.id_kamar',$kmr->id_kamar)
    ->get();
    ?>
    <div class="col-md-3 col-12 mt-2">
      <a href=" {{route('view',['id_kamar'=>Crypt::encryptString($kmr->id_kamar),'cabang_search' => request()->has('cabang_search') ? request()->input('cabang_search') : null])}} " style="text-decoration: none;">
        <div class="card kos-card h-100 border-0">
          <div class="img-container">
            <img src="{{ asset('gambar_kamar/' . $kmr->foto) }}" class="img-fluid" alt="Kos Image">
          </div>
          <div class="card-body">
           <div class="d-flex justify-content-center gap-2 mb-2">
            <span class="badge bg-warning text-dark">{{$kmr->jenis_kamar}}</span>
          </div>
          <p class="text" style="color: black;">KAMAR {{$kmr->nomor_kamar}} <br>
            <b>{{$kmr->nama_cabang}}</b>
            <br>
            <span class="small text-muted">
              @php
              $totalLength = 0;
              $maxLength = 25;
              @endphp

              @foreach($kamar_fasilitas as $kf)
              @php
              $fasilitas = $kf->nama_fasilitas;
              $remainingLength = $maxLength - $totalLength;

              // Jika menambahkan fasilitas melampaui maxLength, potong teks
              if ($totalLength + mb_strlen($fasilitas) > $maxLength) {
              $fasilitas = mb_substr($fasilitas, 0, $remainingLength) . '...';
            }

            // Perbarui total panjang setelah menambahkan fasilitas
            $totalLength += mb_strlen($fasilitas);
            @endphp

            <span>{{ $fasilitas }}</span>

            @if (!$loop->last && $totalLength + mb_strlen($kf->nama_fasilitas) <= $maxLength)
            ·
            @endif

            @if ($totalLength >= $maxLength)
            @break
            @endif
            @endforeach
          </span>
        </p>
        <h5 class="text-primary mt-3">
          Rp{{ number_format($kmr->harga_kamar ?? 0, 0, ',', '.') }}<span class="small">/bulan</span>
        </h5>
      </div>
    </div>
  </a>
</div>
<!--  -->
@endforeach
</div>

<!-- Custom Pagination -->
<nav aria-label="Page navigation example">
  <ul class="pagination justify-content-center">
    @if ($kamar->onFirstPage())
    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
    @else
    <li class="page-item"><a class="page-link" href="{{ route('home', ['cabang_search' => request()->has('cabang_search') ? request()->input('cabang_search') : null, 'page' => $kamar->currentPage() - 1]) }}#list_kamar">Previous</a></li>
    @endif

    @for ($i = 1; $i <= $kamar->lastPage(); $i++)
    @if ($i == $kamar->currentPage())
    <li class="page-item active"><a class="page-link" href="#">{{ $i }}</a></li>
    @else
    <li class="page-item"><a class="page-link" href="{{ route('home', ['cabang_search' => request()->has('cabang_search') ? request()->input('cabang_search') : null, 'page' => $i]) }}#list_kamar">{{ $i }}</a></li>
    @endif
    @endfor

    @if ($kamar->hasMorePages())
    <li class="page-item"><a class="page-link" href="{{ route('home', ['cabang_search' => request()->has('cabang_search') ? request()->input('cabang_search') : null, 'page' => $kamar->currentPage() + 1]) }}#list_kamar">Next</a></li>
    @else
    <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
    @endif
  </ul>
</nav>
</div>

<div class="container-fluid mt-3" id="kamar_rekomendasi">
  <div class="row px-xl-5 pb-3">
   <div class="text-left mb-3 col-xl-12">
    <h2 class="section-title"><span class="">Kamar Rekomendasi</span></h2>
  </div>
  @foreach($rekomendasi as $rekom)
  <?php  
  $kamar_fasilitas = DB::table('fasilitas')
  ->leftJoin('kamar_fasilitas','kamar_fasilitas.id_fasilitas','=','fasilitas.id_fasilitas')
  ->where('kamar_fasilitas.id_kamar',$rekom->id_kamar)
  ->get();
  ?>
  <div class="col">
    <a href=" {{route('view',['id_kamar'=>Crypt::encryptString($rekom->id_kamar),'cabang_search' => request()->has('cabang_search') ? request()->input('cabang_search') : null])}} " style="text-decoration: none;">
      <div class="card kos-card-rekomen">
        <div class="row g-0">
          <div class="col-4">
            <img src="{{asset('gambar_kamar')}}/{{$rekom->foto}}" class="img-fluid rounded-start" alt="Kos Image">
          </div>
          <div class="col-8">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center" style="margin-top: -10px;">
                <span class="badge bg-warning text-dark">{{$rekom->lama_bulan}} bulan paling lama disewa</span>
                <span class="badge bg-secondary text-muted">{{$rekom->jenis_kamar}}</span>
              </div>
              <h5 class="card-title mt-2">Kamar {{$rekom->nomor_kamar}} {{$rekom->nama_cabang}}</h5>
              <p class="small text-muted">
                @php
                $totalLength = 0;
                $maxLength = 25;
                @endphp

                @foreach($kamar_fasilitas as $kf)
                @php
                $fasilitas = $kf->nama_fasilitas;
                $remainingLength = $maxLength - $totalLength;

                // If adding the current fasilitas exceeds the maxLength, limit it
                if ($totalLength + mb_strlen($fasilitas) > $maxLength) {
                $fasilitas = mb_substr($fasilitas, 0, $remainingLength) . '...';
              }

              // Update the total length after adding the current fasilitas
              $totalLength += mb_strlen($fasilitas);
              @endphp

              <span>{{ $fasilitas }}</span>

              @if (!$loop->last && $totalLength + mb_strlen($kf->nama_fasilitas) <= $maxLength)
              ·
              @endif

              @if ($totalLength >= $maxLength)
              @break
              @endif
              @endforeach
            </p>
            <h5 class="text-primary">Rp. {{number_format($rekom->harga_kamar,0,",",".")}}<span class="small">/bulan</span></h5>
            <small class="text text-muted">Disewa sebanyak: x{{$rekom->jumlah_disewa}}</small>
          </div>
        </div>
      </div>
    </div>
  </a>
</div>
@endforeach
</div>
</div>
<!-- menu mobile  -->
<div class="row" style="margin: 0;" id="menu_mobile">
  <nav class="navbar navbar-expand bg-light navbar-light py-0 py-lg-0 fixed-bottom" style="border-top: 1px solid #aaa;border-top-right-radius: 30px;border-top-left-radius: 30px;">
    <ul class="navbar-nav nav-justified w-100">
      <li class="nav-item">
        <a href=" {{route('home')}} " class="nav-link active">
         <i class="fa fa-home" style="font-size: 25px;"></i>
         <br>
         <sup>Beranda</sup>
       </a>
     </li>
     <li class="nav-item">
      @if(empty(Auth::user()))
      <a href=" {{route('login')}} " class="nav-link">
       <i class="fa fa-history" style="font-size: 25px;"></i><br>
       <sup>Penyewaan</sup>
     </a>
     @else

     @if(Auth::user()->level == 'Penghuni')
     <a href=" {{route('penghuni.dashboard')}} " class="nav-link">
       <i class="fa fa-calendar-check" style="font-size: 25px;"></i><br>
       <sup>Penyewan Saya</sup>
     </a>
     @elseif(Auth::user()->level == 'Super Admin')
     <a href=" {{route('index.dashboard')}} " class="nav-link">
       <i class="fa fa-clipboard-list" style="font-size: 25px;"></i><br>
       <sup>Dashboard</sup>
     </a>
     @else
     <a href=" {{route('operator.dashboard')}} " class="nav-link">
       <i class="fa fa-clipboard-list" style="font-size: 25px;"></i><br>
       <sup>Dashboard</sup>
     </a>
     @endif

     @endif
   </li>
   <li class="nav-item">
    <a href=" {{route('myprofil')}} " class="nav-link">
      <i class="fa fa-user" style="font-size: 25px;"></i><br>
      <sup>Profil</sup>
    </a>
  </li>
</ul>
</nav>
</div>
<!-- end menu mobile -->
<div class="modal fade" id="modal_form_cari" data-bs-backdrop="static" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title text-white"><i class="fa fa-search"></i> Cari Kos</h5>
        <button type="button" class="close text-white" data-bs-dismiss="modal" aria-label="Close"><span class="fas fa-times" aria-hidden="true"></span></button>
      </div>
      <div class="modal-body">
        <form method="get" action="{{route('home')}}#list_kamar">
          @csrf
          <div class="row">
           <div class="col-lg-12">
            <div class="form-group">
              <label>Cabang</label>
              <select class="form-control" id="cabang" name="cabang_search" style="width: 100%;">
                @foreach($cabang as $cbg)
                <option value="{{$cbg->id_cabang}}">{{$cbg->nama_cabang}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="form-group">
              <label>Harga Awal</label>
              <input type="text" class="form-control range" value="{{request()->has('start') ? request()->input('start') : null}}" name="start">
            </div>
          </div>
          <div class="col-lg-12">
            <div class="form-group">
              <label>Harga Akhir</label>
              <input type="text" class="form-control range" value="{{request()->has('end') ? request()->input('end') : null}}" name="end">
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" data-bs-dismiss="modal">
          <span>Tutup</span>
        </button>
        <button class="btn btn-primary ml-1 text-white submit">
          <i class="fa fa-filter"></i> <span>Tampilkan</span>
        </button>
      </div>
    </form>
  </div>
</div>
</div>
<!--  -->
<div id="popup-overlay" class="popup-overlay"></div>
<div id="popup" class="popup">
  <div class="popup-content">
    <form method="get" action="{{route('home')}}#list_kamar" id="filter-form">
      @csrf
      <div class="row" style="font-family: times new roman;">
        <div class="col-lg-12 text-center mb-3">
          <a href="javascript:void(0)" class="close-btn" type="button" style="background: transparent;"><i class="fa fa-times"></i></a>
        </div>
        <div class="col-lg-12 text-center">
          <div class="form-group">
            <label><b>Cabang</b></label>
            <select class="form-control" id="cabang_m" name="cabang_search" style="width: 100%;">
              @foreach($cabang as $cbg)
              <option value="{{$cbg->id_cabang}}">{{$cbg->nama_cabang}}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-lg-12 text-center">
          <div class="filter-range">
            <label for="price-min">Harga Min:</label>
            <input type="range" id="price-min" name="start" min="0" max="8000000" step="10000" value="{{ request()->has('start') ? request()->input('start') : '0' }}">
            <span id="price-min-value">{{ request()->has('start') ? request()->input('start') : 'Rp 0' }}</span>

            <label for="price-max">Harga Max:</label>
            <input type="range" id="price-max" min="0" name="end" max="8000000" step="10000" value="{{ request()->has('end') ? request()->input('end') : '8000000' }}">
            <span id="price-max-value">{{ request()->has('end') ? request()->input('end') : 'Rp 8.000.000' }}</span>
          </div>
          <button class="btn btn-primary btn-lg w-100 mt-3 rounded-pill text-white">Terapkan Filter</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
@section('css')
<style type="text/css">
  .kos-card-rekomen {
    width: 100%;
    max-width: 600px;
    margin: 0px auto;
    border: 0.1px solid #ddd;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
  }
  .kos-card-rekomen .col-4 {
    position: relative;
    overflow: hidden;  /* Untuk menghindari gambar yang melampaui batas */
  }

  .kos-card-rekomen .img-fluid {
    width: 100%;           /* Memastikan gambar mengisi lebar kontainer */
    height: 100%;          /* Memastikan gambar mengisi tinggi kontainer */
    object-fit: cover;     /* Memastikan gambar tetap mengisi seluruh kontainer tanpa distorsi */
  }
  .search_kos {
    position: fixed;
    display: block;
    right: 30px;
    bottom: 30px;
    z-index: 11;
    /*animation: action 1s infinite alternate;*/
  }

  .img-container {
    width: 100%;
    height: 200px; /* Atur tinggi gambar sesuai kebutuhan */
    overflow: hidden;
    position: relative;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
  }

  .img-container img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Menyesuaikan gambar tanpa distorsi */
  }
  .kos-card .card-body {
    padding: 1rem;
  }

  .kos-card .card-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
  }

  .kos-card .badge {
    font-size: 0.8rem;
    padding: 5px 10px;
  }

  .kos-card h5.text-primary {
    font-weight: bold;
    margin-top: 1rem;
  }
  .owl-carousel .item {
    background: #696cff;
    height: 50px; /* Tinggi tetap */
    border-radius: 30px; /* Membulatkan sudut */
    display: flex; /* Menggunakan Flexbox */
    justify-content: center; /* Konten di tengah horizontal */
    align-items: center; /* Konten di tengah vertikal */
    color: white;
    /*font-size: 20px;*/
    text-align: center;
    cursor: pointer;
    transition: background 0.3s;
    margin: 0 auto; /* Agar item tetap di tengah */
    padding: 0; /* Hilangkan padding */
  }

  .owl-carousel .item h4 {
    margin: 0; /* Pastikan margin teks tidak mengganggu */
    line-height: 50px; /* Samakan tinggi garis dengan tinggi kontainer */
  }

  .owl-carousel {
    width: 100%; /* Pastikan carousel mengambil lebar penuh */
  }

  .carousel-item {
    height: 300px; /* Tinggi tetap untuk carousel */
  }

  .carousel-item img {
    height: 100%; /* Gambar memenuhi tinggi item */
    width: 100%; /* Gambar memenuhi lebar item */
    object-fit: cover; /* Memastikan gambar tetap proporsional dan terpotong jika perlu */
  }
  .whatsapp-fixed {
    position: fixed;
    bottom: 20px;
    left: 20px;  /* Mengubahnya ke kiri */
    z-index: 1000;
  }

  .whatsapp-fixed a img {
    width: 100%;  /* Ukuran gambar standar */
    height: 60px; /* Ukuran gambar standar */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .whatsapp-fixed a img:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
  }
  @media (max-width: 991px) {
    #kamar_rekomendasi{
      margin-bottom: 10%;
    }
    .whatsapp-fixed{
      display: none;
    }
    .search_kos{
      display: none;
    }
    #menu_mobile{
      display: block;
    }
  }
  @media (min-width: 992px) {
   #menu_mobile{
    display: none;
  }
}
.filter-range {
  display: flex;
  flex-direction: column;
  gap: 10px;
  max-width: 300px;
  margin: 20px auto;
}

.filter-range label {
  font-weight: bold;
  margin-bottom: 5px;
}

.filter-range input[type="range"] {
  -webkit-appearance: none;
  width: 100%;
  height: 8px;
  background: #ddd;
  border-radius: 5px;
  outline: none;
  margin-bottom: 5px;
}

.filter-range input[type="range"]::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 20px;
  height: 20px;
  background: #007bff;
  border-radius: 50%;
  cursor: pointer;
}

.filter-range input[type="range"]::-moz-range-thumb {
  width: 20px;
  height: 20px;
  background: #007bff;
  border-radius: 50%;
  cursor: pointer;
}

.filter-button {
  text-align: center;
}

.filter-button button {
  background-color: #007bff;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
}

.filter-button button:hover {
  background-color: #0056b3;
}

</style>
@endsection
@section('scripts')
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script type="text/javascript">
  document.addEventListener("DOMContentLoaded", function() {
    var openBtn = document.getElementsByClassName("popup-trigger");
    var closeBtn = document.querySelector(".close-btn");

    $(".popup-trigger").click(function() {
      var popupOverlay = document.getElementById("popup-overlay");
      var popup = document.getElementById("popup");
      popupOverlay.style.display = "block";
      $("#menu_mobile").css('display','none');
      setTimeout(function() {
        popup.classList.add("open");
      }, 100);
    });
    $(".close-btn").click(function() {
      var popupOverlay = document.getElementById("popup-overlay");
      var popup = document.getElementById("popup");
      popup.classList.remove("open");
      $("#menu_mobile").show();
      setTimeout(function() {
        popupOverlay.style.display = "none";
      }, 300);
    });
  });
</script>
<script type="text/javascript">
  $(document).ready(function(){
   $(".owl-carousel").owlCarousel({
    loop: true, // Loop carousel
    margin: 10, // Margin antar item
    autoplay: true, // Autoplay
    autoplayTimeout: 1500, // Waktu autoplay
    autoplayHoverPause: true, // Pause saat hover
    responsive: {
      0: {
            items: 2 // 2 items on mobile (screen width <= 800px)
          },
          801: {
            items: 4 // 4 items on desktop (screen width > 800px)
          }
        }
      });
 });
  function formatRupiah(angka, prefix) {
    let numberString = angka.replace(/[^,\d]/g, '').toString(),
    split = numberString.split(','),
    sisa = split[0].length % 3,
    rupiah = split[0].substr(0, sisa),
    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
      let separator = sisa ? '.' : '';
      rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
    return prefix === undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
  }
  $(document).on('keyup','.range',function() {
    $(this).val(formatRupiah($(this).val(), 'Rp. '));
  });
  $("#beranda").addClass('active');
  var cabang_home = "{{request()->has('cabang_search') ? request()->input('cabang_search') : null}}";
  $("#cabang").select2({
    placeholder: ".: PILIH CABANG KOS :.",
    allowClear: true,
    dropdownParent: $("#modal_form_cari")
  }).val(cabang_home).trigger('change');
  $("#cabang_m").select2({
    placeholder: ".: PILIH CABANG KOS :.",
    allowClear: true,
  }).val(cabang_home).trigger('change');
  
  // Fungsi untuk memformat nilai menjadi Rupiah
  function formatCurrency(value) {
    return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

// Ambil elemen range dan span untuk harga
const priceMin = document.getElementById('price-min');
const priceMax = document.getElementById('price-max');
const priceMinValue = document.getElementById('price-min-value');
const priceMaxValue = document.getElementById('price-max-value');

// Fungsi untuk mengupdate posisi value dan span
function updateSliderPosition(slider, valueElement) {
  const min = slider.min;
  const max = slider.max;
  const value = slider.value;

  // Update text value
  valueElement.textContent = formatCurrency(value);

  // Menghitung lebar berdasarkan nilai range dan ukuran slider
  const percentage = (value - min) / (max - min) * 100;
  valueElement.style.left = `calc(${percentage}% - ${valueElement.offsetWidth / 2}px)`; // Centerkan span di atas slider
}

// Event listener untuk input range Harga Min dan Max
priceMin.addEventListener('input', () => {
  if (parseInt(priceMin.value) > parseInt(priceMax.value)) {
    priceMin.value = priceMax.value;
  }
  updateSliderPosition(priceMin, priceMinValue);
});

priceMax.addEventListener('input', () => {
  if (parseInt(priceMax.value) < parseInt(priceMin.value)) {
    priceMax.value = priceMin.value;
  }
  updateSliderPosition(priceMax, priceMaxValue);
});

// Menetapkan posisi untuk elemen yang sudah dipilih pada halaman pertama kali
window.addEventListener('load', () => {
  updateSliderPosition(priceMin, priceMinValue);
  updateSliderPosition(priceMax, priceMaxValue);
});


filterForm.addEventListener('submit', function (event) {
  event.preventDefault(); // Prevent default form submission

  const formData = new FormData(filterForm);
  const url = new URL(window.location.href);

  // Loop through all form data and update URL parameters
  formData.forEach((value, key) => {
    // Format value for price range fields
    if (key === 'start' || key === 'end') {
      value = formatCurrency(value);
    }

    // Update the URL parameter with the key and formatted value
    url.searchParams.set(key, value);
  });

  // Redirect to the updated URL
  window.location.href = url.toString();
});

// Format the value when the user manually types or moves the slider


// Apply filter (example function)
// function applyFilter() {
//   const min = priceMin.value;
//   const max = priceMax.value;
//   alert(`Filter diterapkan: Harga minimum ${formatCurrency(min)}, harga maksimum ${formatCurrency(max)}`);
// }

</script>
@endsection